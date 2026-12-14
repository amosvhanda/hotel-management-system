<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Booking;
use Illuminate\Console\Command;

/**
 * Cancel unpaid Pending bookings whose stay has already ended.
 * Frees room dates and removes them from "Needs your attention".
 */
class ExpireStalePendingBookings extends Command
{
    protected $signature = 'bookings:expire-stale-pending';

    protected $description = 'Cancel unpaid Pending bookings past check-out and free the rooms';

    public function handle(): int
    {
        $today = today();
        $stale = Booking::query()
            ->where('status', Booking::STATUS_PENDING)
            ->where('payment_status', 0)
            ->whereDate('check_out', '<', $today)
            ->orderBy('id')
            ->get();

        if ($stale->isEmpty()) {
            $this->info('No stale pending bookings.');

            return self::SUCCESS;
        }

        $count = 0;
        foreach ($stale as $booking) {
            $booking->cancelAndRelease();
            AuditLog::note($booking->fresh(), 'Expired (stay dates passed while still Pending / Unpaid)');
            $count++;
            $this->line("Expired booking #{$booking->code} ({$booking->check_in} → {$booking->check_out}).");
        }

        $this->info("Expired {$count} stale pending booking(s).");

        return self::SUCCESS;
    }
}
