<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\SettingsSeeder;
use Database\Seeders\SyncCodeHotelBrandingSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesHotelData;
use Tests\TestCase;

class GuestDashboardTest extends TestCase
{
    use RefreshDatabase, CreatesHotelData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(SettingsSeeder::class);
        $this->seed(UsersTableSeeder::class);
        $this->seed(SyncCodeHotelBrandingSeeder::class);
    }

    public function test_guest_dashboard_shows_brand_logo_and_empty_or_next_stay(): void
    {
        $guest = User::where('email', config('demo.guest_email'))->firstOrFail();

        $this->actingAs($guest)->get('/dashboard')
            ->assertOk()
            ->assertSee('synccode-hotel-logo', false)
            ->assertSee('Your stays')
            ->assertDontSee('Total bookings')
            ->assertDontSee('bx-calendar');
    }

    public function test_guest_dashboard_shows_next_stay_when_booked(): void
    {
        $guest = User::factory()->create(['role' => 'user', 'status' => 'active', 'name' => 'Demo Guest']);
        $room = $this->makeRoom(2, ['type' => 'Deluxe Double Room']);
        $this->makeBooking($room, $guest, $this->date(5), $this->date(7));

        $this->actingAs($guest)->get('/dashboard')
            ->assertOk()
            ->assertSee('Next stay')
            ->assertSee('Deluxe Double Room')
            ->assertSee('synccode-hotel-logo', false);
    }

    public function test_guest_bookings_and_profile_pages_use_account_logo(): void
    {
        $guest = User::where('email', config('demo.guest_email'))->firstOrFail();

        $this->actingAs($guest)->get('/user/booking')->assertOk()->assertSee('synccode-hotel-logo', false);
        $this->actingAs($guest)->get('/profile')->assertOk()->assertSee('Your details')->assertSee('Save profile');
        $this->actingAs($guest)->get('/user/change/password')->assertOk()->assertSee('Update your password')->assertDontSee('User Change Password');
    }
}
