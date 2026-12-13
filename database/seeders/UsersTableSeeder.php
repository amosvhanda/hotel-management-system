<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Public demo accounts — password is always reset so the login cards stay true.
     *
     *   Staff: info@sync-code.co.zw (and admin@<domain> as a backup) / "password"
     *   Guest: guest@<domain> / "password"
     */
    public function run(): void
    {
        $domain = config('app.domain');
        $password = (string) config('demo.password', 'password');
        $primaryAdmin = (string) config('demo.admin_email', 'info@sync-code.co.zw');
        $guestEmail = (string) config('demo.guest_email', "guest@{$domain}");
        $legacyAdmin = "admin@{$domain}";

        $this->moveLegacy('admin@gmail.com', $primaryAdmin);
        $this->moveLegacy('user@gmail.com', $guestEmail);

        foreach (array_unique([$primaryAdmin, $legacyAdmin]) as $email) {
            $admin = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Admin',
                    // Plain string — User model casts password to hashed (do not Hash::make here).
                    'password' => $password,
                    'role' => 'admin',
                    'status' => 'active',
                ]
            );
            $admin->assignRole('Super Admin');
        }

        User::updateOrCreate(
            ['email' => $guestEmail],
            [
                'name' => 'Guest User',
                'password' => $password,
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
