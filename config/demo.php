<?php

/**
 * Public demo logins shown on the site. Keep these in sync with UsersTableSeeder.
 */
return [
    'admin_email' => env('DEMO_ADMIN_EMAIL', 'info@sync-code.co.zw'),
    'guest_email' => env('DEMO_GUEST_EMAIL', 'guest@'.env('DOMAIN', 'hotel.synccode.co.zw')),
    // Always the literal password shown on login pages (not ADMIN_PASSWORD).
    'password' => 'password',
];
