<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\GuestMessenger;
use App\Services\PaynowGateway;
use Illuminate\Console\Command;

/**
 * Free rooms left hanging after an abandoned Paynow / EcoCash attempt.
 *
 * Flow for online pay: checkout creates the booking and blocks dates immediately,
 * then the guest is sent to Paynow or gets an EcoCash PIN prompt. If they never
 * finish, those dates would stay blocked forever without this job.
 *
 * Cash-on-arrival (COD) is left alone — that hold is intentional until staff
 * confirm, cancel, or the guest cancels.
 */
class ReleaseExpiredOnlineHolds extends Command
{
    protected $signature = 'bookings:release-expired-holds
                            {--minutes= : Override config hotel.online_payment_hold_minutes}';

    protected $description = 'Cancel unpaid Paynow/EcoCash bookings whose payment hold has expired and free the rooms';

    public function handle(PaynowGateway $paynow, GuestMessenger $messenger): int
    {
        $minutes = max(1, (int) ($this->option('minutes') ?: config('hotel.online_payment_hold_minutes', 30)));
        $before = now()->subMinutes($minutes);

        $candidates = Booking::query()
            ->expiredOnlineHolds($before)
            ->with('room.type')
            ->orderBy('id')
            ->get();

        if ($candidates->isEmpty()) {
            $this->info('No expired online holds.');

            return self::SUCCESS;
        }

        $released = 0;

        foreach ($candidates as $booking) {
            // One last poll — payment may have cleared without a callback.
            if ($paynow->configured() && filled($booking->paynow_poll_url)) {
                try {
                    $paynow->refresh($booking);
                } catch (\Throwable $e) {
                    report($e);
                }
                $booking->refresh();
            }

            if ((int) $booking->payment_status === 1 || $booking->isCancelled()) {
                continue;
            }

            $booking->cancelAndRelease();
            $messenger->send($booking->fresh('room.type'), 'booking_cancelled');
            $released++;

            $this->line("Released booking #{$booking->code} (held since {$booking->created_at}).");
        }

        $this->info("Released {$released} expired online hold(s).");

        return self::SUCCESS;
    }
}
