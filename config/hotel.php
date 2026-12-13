<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Online payment hold (minutes)
    |--------------------------------------------------------------------------
    |
    | When a guest starts Paynow or EcoCash, the room is blocked immediately so
    | nobody else can take it. If they never finish paying (close the tab,
    | decline the PIN, abandon Paynow), release the room after this many minutes.
    | Cash-on-arrival bookings are NOT auto-released — staff manage those.
    |
    */
    'online_payment_hold_minutes' => (int) env('HOTEL_ONLINE_HOLD_MINUTES', 30),

];
