<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Gallery;
use App\Models\Room;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Keeps the live demo branded as Sync Code Hotel with the same contact details
 * as Sync Code Enterprise. Safe to run on every deploy — name, contact, meta,
 * logo, and a sample upcoming booking for the demo guest.
 */
class SyncCodeHotelBrandingSeeder extends Seeder
{
    public function run(): void
    {
        $site = SiteSetting::orderBy('id')->first() ?? new SiteSetting();

        $site->fill([
            'site_name'        => 'Sync Code Hotel',
            'tagline'          => 'Hotel booking demo by Sync Code Enterprise',
            'site_description' => 'Sync Code Hotel is the live hotel-management demo from Sync Code Enterprise — book rooms online, manage the back office, and pay with Paynow, EcoCash, or cash on arrival.',
            'address'          => 'Harare, Zimbabwe',
            'phone'            => '+263 775 021912',
            'whatsapp_number'  => '+263 775 021912',
            'email'            => 'info@sync-code.co.zw',
            'facebook'         => 'https://www.facebook.com/profile.php?id=61568173688420',
            'meta_title'       => 'Sync Code Hotel | Hotel booking demo by Sync Code',
            'meta_description' => 'Live hotel management demo from Sync Code Enterprise. Book rooms in Harare, manage stays, and pay with Paynow, EcoCash or cash on arrival.',
            'meta_keywords'    => 'Sync Code Hotel, Sync Code Enterprise, hotel booking Harare, hotel management system Zimbabwe',
            'timezone'         => 'Africa/Harare',
            'default_currency' => 'USD',
            'copyright'        => '© ' . date('Y') . ' Sync Code Enterprise. All rights reserved.',
        ]);

        $logo = 'upload/site/synccode-hotel-logo.png';
        if (is_file(public_path($logo))) {
            $site->logo = $logo;
        }

        $favicon = 'upload/site/synccode-hotel-favicon.png';
        if (is_file(public_path($favicon))) {
            $site->favicon = $favicon;
        }

        $home = is_array($site->homepage) ? $site->homepage : SiteSetting::HOME_DEFAULTS;
        $home['hero_kicker'] = 'Sync Code';
        $home['hero_title'] = $home['hero_title'] ?: 'A quiet room in the middle of Harare.';
        $home['hero_text'] = 'Comfortable rooms in Harare, clear USD rates, and a booking you can pay with Paynow, EcoCash, or in cash when you arrive — a live Sync Code Enterprise demo.';
        $home['contact_hours'] = 'Monday to Saturday, 08:00–17:00. WhatsApp answered outside those hours when we can.';
        $home['footer_plan'] = 'Check availability and book online, or call / WhatsApp Sync Code on +263 775 021912.';
        $site->homepage = $home;

        $site->save();
        SiteSetting::flushCurrent();

        Gallery::query()
            ->where('caption', 'like', '%Samora Machel%')
            ->update(['caption' => 'The lobby at Sync Code Hotel']);

        $this->ensureDemoGuestBooking();
    }

    /** One upcoming cash booking for the public demo guest so /dashboard is not empty. */
    private function ensureDemoGuestBooking(): void
    {
        $email = (string) config('demo.guest_email', 'guest@'.config('app.domain'));
        $guest = User::where('email', $email)->first();
        $room = Room::with('type')->where('status', 1)->orderBy('id')->first();

        if (! $guest || ! $room) {
            return;
        }

        $hasUpcoming = Booking::query()
            ->where('user_id', $guest->id)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->whereDate('check_out', '>=', today())
            ->whereHas('room')
            ->exists();

        if ($hasUpcoming) {
            return;
        }

        $checkIn = now()->addDays(5)->toDateString();
        $checkOut = now()->addDays(7)->toDateString();
        $nights = Booking::stayNights($checkIn, $checkOut);
        $price = (float) ($room->price ?: 65);
        $discount = (float) ($room->discount ?: 0);
        $subtotal = $price * $nights;
        $total = max(0, $subtotal - ($subtotal * $discount / 100));

        $booking = Booking::create([
            'rooms_id' => $room->id,
            'user_id' => $guest->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'persion' => 1,
            'number_of_rooms' => 1,
            'total_night' => $nights,
            'actual_price' => $price,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_price' => round($total, 2),
            'payment_method' => 'COD',
            'transation_id' => '',
            'payment_status' => 0,
            'name' => $guest->name,
            'email' => $guest->email,
            'phone' => $guest->phone ?: '+263 775 021912',
            'country' => 'Zimbabwe',
            'state' => 'Harare',
            'address' => 'Harare, Zimbabwe',
            'code' => Booking::generateCode(),
            'status' => Booking::STATUS_PENDING,
        ]);
        $booking->syncBookedDates();
    }
}
