<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingComplete;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesHotelData;
use Tests\TestCase;

class Phase1DeskFixesTest extends TestCase
{
    use RefreshDatabase, CreatesHotelData;

    public function test_stale_pending_bookings_expire_and_free_rooms(): void
    {
        $room = $this->makeRoom(1);
        $guest = User::factory()->create();
        $stale = $this->makeBooking($room, $guest, $this->date(-10), $this->date(-8), [
            'status' => Booking::STATUS_PENDING,
            'payment_status' => 0,
            'code' => 'STALE1',
        ]);
        $future = $this->makeBooking($room, $guest, $this->date(5), $this->date(7), [
            'status' => Booking::STATUS_PENDING,
            'payment_status' => 0,
            'code' => 'FUTURE1',
        ]);

        $this->artisan('bookings:expire-stale-pending')->assertSuccessful();

        $this->assertTrue($stale->fresh()->isCancelled());
        $this->assertSame(0, $stale->fresh()->bookedDates()->count());
        $this->assertFalse($future->fresh()->isCancelled());
    }

    public function test_new_cash_booking_notifies_admins(): void
    {
        Notification::fake();
        $admin = $this->superAdmin();
        $guest = User::factory()->create();
        $room = $this->makeRoom(2);

        $this->actingAs($guest)->post('/booking/store/', [
            'room_id' => $room->id,
            'check_in' => $this->date(10),
            'check_out' => $this->date(12),
            'persion' => 2,
            'number_of_rooms' => 1,
        ]);
        $this->post('/checkout/store/', [
            'name' => 'Tariro Ncube',
            'email' => 'tariro@guest.test',
            'phone' => '0771234567',
            'country' => 'Zimbabwe',
            'state' => 'Harare',
            'address' => 'Avondale',
            'payment_method' => 'COD',
        ])->assertRedirect();

        Notification::assertSentTo($admin, BookingComplete::class);
    }

    public function test_due_upcoming_excludes_past_unpaid(): void
    {
        $admin = $this->superAdmin();
        $guest = User::factory()->create();
        $room = $this->makeRoom(2);
        $this->makeBooking($room, $guest, $this->date(-5), $this->date(-3), [
            'payment_status' => 0,
            'total_price' => 65,
            'status' => Booking::STATUS_PENDING,
        ]);
        $this->makeBooking($room, $guest, $this->date(3), $this->date(5), [
            'payment_status' => 0,
            'total_price' => 130,
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Due (upcoming stays)')
            ->assertSee('$130');
    }

    public function test_past_check_in_edit_requires_override(): void
    {
        $admin = $this->superAdmin();
        $booking = $this->makeBooking($this->makeRoom(1), User::factory()->create(), $this->date(2), $this->date(4));

        $this->actingAs($admin)->post('/update/booking/'.$booking->id, [
            'check_in' => $this->date(-2),
            'check_out' => $this->date(1),
            'number_of_rooms' => 1,
        ])->assertSessionHas('alert-type', 'error');

        $this->actingAs($admin)->post('/update/booking/'.$booking->id, [
            'check_in' => $this->date(-2),
            'check_out' => $this->date(1),
            'number_of_rooms' => 1,
            'allow_past_dates' => 1,
        ])->assertSessionHas('alert-type', 'success');
    }
}
