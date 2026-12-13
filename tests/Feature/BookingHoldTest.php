<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\Concerns\CreatesHotelData;
use Tests\TestCase;

/**
 * When rooms are blocked, when they free up, and unpaid online-hold expiry.
 */
class BookingHoldTest extends TestCase
{
    use RefreshDatabase, CreatesHotelData;

    private function startBooking(User $user, $room, int $from = 10, int $to = 12)
    {
        return $this->actingAs($user)->post('/booking/store/', [
            'room_id' => $room->id,
            'check_in' => $this->date($from),
            'check_out' => $this->date($to),
            'persion' => 1,
            'number_of_rooms' => 1,
        ]);
    }

    public function test_searching_or_starting_checkout_does_not_block_the_room(): void
    {
        $guest = User::factory()->create();
        $room = $this->makeRoom(1);

        $this->actingAs($guest)->post('/booking/store/', [
            'room_id' => $room->id,
            'check_in' => $this->date(10),
            'check_out' => $this->date(12),
            'persion' => 1,
            'number_of_rooms' => 1,
        ])->assertRedirect(route('checkout'));

        $this->assertSame(1, Booking::availableRooms($room->id, $this->date(10), $this->date(12)));
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_confirming_cash_checkout_blocks_the_room_immediately(): void
    {
        $guest = User::factory()->create();
        $room = $this->makeRoom(1);
        $this->startBooking($guest, $room);

        $this->actingAs($guest)->post('/checkout/store/', [
            'name' => $guest->name,
            'email' => $guest->email,
            'phone' => '0771234567',
            'country' => 'Zimbabwe',
            'state' => 'Harare',
            'address' => '1 Test Street',
            'payment_method' => 'COD',
        ])->assertRedirect(route('user.booking'));

        $this->assertSame(0, Booking::availableRooms($room->id, $this->date(10), $this->date(12)));
        $this->assertDatabaseHas('bookings', [
            'user_id' => $guest->id,
            'payment_method' => 'COD',
            'payment_status' => 0,
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_peak_night_availability_not_sum_of_disjoint_bookings(): void
    {
        // Two rooms. Booking A takes one room early; booking B takes one room later.
        // A longer stay still has 1 free room every night — not 0.
        $room = $this->makeRoom(2);
        $this->makeBooking($room, User::factory()->create(), $this->date(10), $this->date(12), ['number_of_rooms' => 1]);
        $this->makeBooking($room, User::factory()->create(), $this->date(12), $this->date(14), ['number_of_rooms' => 1]);

        $this->assertSame(1, Booking::availableRooms($room->id, $this->date(10), $this->date(14)));
        $this->assertSame(1, Booking::availabilityMap([$room->id], $this->date(10), $this->date(14))[$room->id]);
    }

    public function test_expired_unpaid_online_hold_is_released_by_the_scheduler_command(): void
    {
        $room = $this->makeRoom(1);
        $booking = $this->makeBooking($room, User::factory()->create(), $this->date(10), $this->date(12), [
            'payment_method' => 'EcoCash',
            'payment_status' => 0,
            'status' => Booking::STATUS_PENDING,
            'paynow_status' => 'Sent',
        ]);
        $booking->forceFill(['created_at' => now()->subMinutes(45)])->save();

        $this->assertSame(0, Booking::availableRooms($room->id, $this->date(10), $this->date(12)));

        Artisan::call('bookings:release-expired-holds', ['--minutes' => 30]);

        $this->assertTrue($booking->fresh()->isCancelled());
        $this->assertSame(0, $booking->bookedDates()->count());
        $this->assertSame(1, Booking::availableRooms($room->id, $this->date(10), $this->date(12)));
    }

    public function test_cash_on_arrival_is_not_auto_released(): void
    {
        $room = $this->makeRoom(1);
        $booking = $this->makeBooking($room, User::factory()->create(), $this->date(10), $this->date(12), [
            'payment_method' => 'COD',
            'payment_status' => 0,
        ]);
        $booking->forceFill(['created_at' => now()->subHours(5)])->save();

        Artisan::call('bookings:release-expired-holds', ['--minutes' => 30]);

        $this->assertSame(Booking::STATUS_PENDING, (int) $booking->fresh()->status);
        $this->assertSame(0, Booking::availableRooms($room->id, $this->date(10), $this->date(12)));
    }

    public function test_fresh_online_hold_is_kept_until_the_window_passes(): void
    {
        $room = $this->makeRoom(1);
        $booking = $this->makeBooking($room, User::factory()->create(), $this->date(10), $this->date(12), [
            'payment_method' => 'Paynow',
            'payment_status' => 0,
            'paynow_status' => 'Sent',
        ]);

        Artisan::call('bookings:release-expired-holds', ['--minutes' => 30]);

        $this->assertSame(Booking::STATUS_PENDING, (int) $booking->fresh()->status);
        $this->assertSame(0, Booking::availableRooms($room->id, $this->date(10), $this->date(12)));
    }

    public function test_checkout_refuses_when_the_last_room_was_taken(): void
    {
        $guest = User::factory()->create();
        $room = $this->makeRoom(1);
        $this->startBooking($guest, $room);

        // Someone else takes the only room before this guest confirms.
        $this->makeBooking($room, User::factory()->create(), $this->date(10), $this->date(12));

        $this->actingAs($guest)->post('/checkout/store/', [
            'name' => $guest->name,
            'email' => $guest->email,
            'phone' => '0771234567',
            'country' => 'Zimbabwe',
            'state' => 'Harare',
            'address' => '1 Test Street',
            'payment_method' => 'COD',
        ])->assertRedirect(route('froom.all'))
            ->assertSessionHas('alert-type', 'error');

        $this->assertSame(1, Booking::where('rooms_id', $room->id)->count());
    }
}
