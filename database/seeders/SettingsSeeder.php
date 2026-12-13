<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        if (! SiteSetting::exists()) {
            SiteSetting::create([
                'site_name'        => 'Sync Code Hotel',
                'tagline'          => 'Hotel booking demo by Sync Code Enterprise',
                'site_description' => 'Live hotel management demo from Sync Code Enterprise — comfortable rooms, friendly staff and simple online booking.',
                'phone'            => '+263 775 021912',
                'whatsapp_number'  => '+263 775 021912',
                'email'            => 'info@sync-code.co.zw',
                'facebook'         => 'https://www.facebook.com/profile.php?id=61568173688420',
                'address'          => 'Harare, Zimbabwe',
                'copyright'        => '© ' . date('Y') . ' Sync Code Enterprise. All rights reserved.',
            ]);
        }

        // Leave host empty so .env mail settings are used until SMTP is filled in from the admin panel.
        if (! SmtpSetting::exists()) {
            SmtpSetting::create(['mailer' => 'smtp', 'port' => '587', 'encryption' => 'tls']);
        }
    }
}
