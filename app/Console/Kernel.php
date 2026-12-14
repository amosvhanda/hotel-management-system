<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Guest reminders (pre-arrival, check-in day, rate your stay). Hotel time zone.
        $schedule->command('guests:send-messages')->everyFifteenMinutes()->withoutOverlapping();

        // Free rooms blocked by abandoned Paynow / EcoCash checkouts (default 30 min hold).
        $schedule->command('bookings:release-expired-holds')->everyFiveMinutes()->withoutOverlapping();

        // Cancel unpaid Pending bookings whose stay already ended.
        $schedule->command('bookings:expire-stale-pending')->hourly()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
