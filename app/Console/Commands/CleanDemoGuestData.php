<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Console\Command;

/**
 * Soft-clean obvious demo guest clutter before go-live.
 * Does not delete the documented demo login accounts.
 */
class CleanDemoGuestData extends Command
{
    protected $signature = 'hotel:clean-demo-guests {--force : Actually delete matching rows}';

    protected $description = 'List or remove demo-ish guest users/bookings (Guest User name, etc.)';

    public function handle(): int
    {
        $keepEmails = [
            'guest@hotel.synccode.co.zw',
            'info@sync-code.co.zw',
            strtolower((string) env('ADMIN_EMAIL')),
        ];

        $users = User::query()
            ->where('role', '!=', 'admin')
            ->where(function ($q) {
                $q->where('name', 'Guest User')
                    ->orWhere('name', 'like', 'Guest %')
                    ->orWhere('email', 'like', '%@example.com')
                    ->orWhere('email', 'like', '%@guest.test');
            })
            ->whereNotIn('email', array_filter($keepEmails))
            ->get();

        $this->info('Matching guest users: '.$users->count());
        foreach ($users as $u) {
            $this->line("  #{$u->id} {$u->name} <{$u->email}>");
        }

        if (! $this->option('force')) {
            $this->warn('Dry run only. Re-run with --force to delete these users and their unpaid Pending bookings.');

            return self::SUCCESS;
        }

        foreach ($users as $u) {
            Booking::where('user_id', $u->id)->where('status', Booking::STATUS_PENDING)->where('payment_status', 0)
                ->each(fn (Booking $b) => $b->cancelAndRelease());
            $u->delete();
        }

        $this->info('Demo guest users removed.');

        return self::SUCCESS;
    }
}
