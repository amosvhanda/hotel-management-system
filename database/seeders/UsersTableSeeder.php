<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Starter accounts on our own domain (config app.domain, e.g. hotel.synccode.co.zw).
     *
     * This is a public demo: both accounts are always reset to a known password so the
     * credentials printed on the login pages keep working after every deploy.
     *
     *   Admin: ADMIN_EMAIL from .env, else admin@<domain> / "password"
     *   Guest: guest@<domain> / "password"
     *
     * Passwords are always reset to "password" so the public demo login cards stay true.
     * (ADMIN_PASSWORD is ignored for these seeded demo accounts.)
     *
     * Older installs had admin@gmail.com / user@gmail.com; those are moved to the new
     * addresses. Safe to run again.
     */
    public function run(): void
    {
        $domain = config('app.domain');
        $adminEmail = env('ADMIN_EMAIL') ?: "admin@{$domain}";
        $guestEmail = "guest@{$domain}";
        $demoPassword = 'password';

        $this->moveLegacy('admin@gmail.com', $adminEmail);
        $this->moveLegacy('user@gmail.com', $guestEmail);

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin',
                'password' => Hash::make($demoPassword),
                'role' => 'admin',
                'status' => 'active',
            ]
        );
        $admin->assignRole('Super Admin');

        User::updateOrCreate(
            ['email' => $guestEmail],
            [
                'name' => 'Guest User',
                'password' => Hash::make($demoPassword),
                'role' => 'user',
                'status' => 'active',
            ]
        );
    }

    private function moveLegacy(string $old, string $new): void
    {
        $user = User::where('email', $old)->first();
        if (! $user || User::where('email', $new)->exists()) {
            return;
        }

        $user->email = $new;
        $user->save();
    }
}
