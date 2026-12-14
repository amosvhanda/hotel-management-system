<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use \App\Models\Concerns\Auditable;

    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // status: 0 = pending, 1 = complete/confirmed, 2 = cancelled
    // payment_status: 0 = unpaid, 1 = paid
    public const STATUS_PENDING = 0;
    public const STATUS_COMPLETE = 1;
    public const STATUS_CANCELLED = 2;

    /** Mark paid and stamp paid_at (idempotent if already paid). */
    public function markPaid(): void
    {
        $attrs = ['payment_status' => 1];
        if (! $this->paid_at) {
            $attrs['paid_at'] = now();
        }
        $this->update($attrs);
    }

    /** Cash on arrival may only be marked Paid once the stay has started (check-in day or later). */
    public function cashMayBeMarkedPaid(): bool
    {
        if ($this->payment_method !== 'COD') {
            return true;
        }

        return Carbon::parse($this->check_in)->startOfDay()->lte(today());
    }

    /** Bookings that still count: everything except cancelled. */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }

    /** Name and colour per status, in one place (views use these instead of repeating @if blocks). */
    public const STATUS_INFO = [
        self::STATUS_PENDING   => ['label' => 'Pending',   'tone' => 'wait'],
        self::STATUS_COMPLETE  => ['label' => 'Confirmed', 'tone' => 'ok'],
        self::STATUS_CANCELLED => ['label' => 'Cancelled', 'tone' => 'muted'],
    ];

    public function statusLabel(): string
    {
        return self::STATUS_INFO[(int) $this->status]['label'] ?? 'Unknown';
    }

    /** ok | wait | bad | info | muted */
    public function statusTone(): string
    {
        return self::STATUS_INFO[(int) $this->status]['tone'] ?? 'muted';
    }

    /** Bootstrap badge classes for the admin side. */
    public function statusBadgeClass(): string
    {
        return [
            'ok' => 'bg-success-subtle text-success', 'wait' => 'bg-warning-subtle text-warning',
            'bad' => 'bg-danger-subtle text-danger', 'info' => 'bg-info-subtle text-info',
            'muted' => 'bg-secondary-subtle text-secondary',
        ][$this->statusTone()];
    }

    public function messageLogs()
    {
        return $this->hasMany(MessageLog::class)->latest('id');
    }

    public function isCancelled(): bool
    {
        return (int) $this->status === self::STATUS_CANCELLED;
    }

    /** A guest may cancel their own booking until check-in day, unless it is already paid. */
    public function guestCanCancel(): bool
    {
        return (int) $this->status === self::STATUS_PENDING
            && (int) $this->payment_status !== 1
            && Carbon::parse($this->check_in)->startOfDay()->isAfter(today());
    }

    /** Cancel and free the room: blocked nights and room-number assignments are removed. */
    public function cancelAndRelease(): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () {
            $this->update(['status' => self::STATUS_CANCELLED]);
            $this->bookedDates()->delete();
            $this->assign_rooms()->delete();
        });
    }

    public function assign_rooms()
    {
        return $this->hasMany(BookingRoomList::class, 'booking_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'rooms_id', 'id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /** Guests can review a stay once check-out day has come, unless it was cancelled. One review per booking. */
    public function guestCanReview(): bool
    {
        return ! $this->isCancelled()
            && Carbon::parse($this->check_out)->startOfDay()->lte(today())
            && ! ($this->relationLoaded('review') ? $this->review : $this->review()->exists());
    }

    public function bookedDates()
    {
        return $this->hasMany(RoomBookedDate::class, 'booking_id');
    }

    /**
     * Whole nights between two dates. Always a positive integer, on Carbon 2 and Carbon 3 alike
     * (Carbon 3 made diffInDays() return a signed float).
     */
    public static function stayNights($checkIn, $checkOut): int
    {
        $start = Carbon::parse($checkIn)->startOfDay();
        $end = Carbon::parse($checkOut)->startOfDay();

        return (int) round(abs($start->diffInDays($end)));
    }

    /**
     * Every night between check-in (inclusive) and check-out (exclusive), as Y-m-d strings.
     */
    public static function nightsBetween(string $checkIn, string $checkOut): array
    {
        $start = Carbon::parse($checkIn)->startOfDay();
        $end = Carbon::parse($checkOut)->startOfDay()->subDay();

        if ($end->lt($start)) {
            return [];
        }

        return collect(CarbonPeriod::create($start, $end))
            ->map(fn ($day) => $day->format('Y-m-d'))
            ->all();
    }

    /**
     * How many rooms of this room type are still free for the whole stay.
     *
     * Rule: a stay needs a free room on EVERY night. We take the busiest night
     * in the range (peak concurrent rooms booked) and subtract that from the
     * active room-number count. Unpaid pending bookings still block dates —
     * they are released on Paynow cancel/fail, guest/admin cancel, or the
     * online-hold expiry command. Cancelled bookings do not count (their
     * room_booked_dates rows are deleted).
     */
    public static function availableRooms(int $roomId, string $checkIn, string $checkOut, ?int $ignoreBookingId = null): int
    {
        $room = Room::withCount(['room_numbers' => fn ($q) => $q->where('status', 'Active')])->find($roomId);

        if (! $room) {
            return 0;
        }

        $nights = static::nightsBetween($checkIn, $checkOut);

        if ($nights === []) {
            return 0;
        }

        $peak = static::peakReservedRooms([$roomId], $nights, $ignoreBookingId)[$roomId] ?? 0;

        return max(0, (int) $room->room_numbers_count - $peak);
    }

    /**
     * Availability for many room types at once.
     * Same peak-night rule as availableRooms().
     *
     * @param  array<int,int>  $roomIds
     * @return array<int,int>  room id => rooms still free for the whole stay
     */
    public static function availabilityMap(array $roomIds, string $checkIn, string $checkOut): array
    {
        if ($roomIds === []) {
            return [];
        }

        $nights = static::nightsBetween($checkIn, $checkOut);

        $totals = Room::withCount(['room_numbers' => fn ($q) => $q->where('status', 'Active')])
            ->whereIn('id', $roomIds)
            ->get()
            ->pluck('room_numbers_count', 'id');

        $peaks = $nights === []
            ? []
            : static::peakReservedRooms($roomIds, $nights);

        $map = [];
        foreach ($roomIds as $id) {
            $map[$id] = max(0, (int) ($totals[$id] ?? 0) - (int) ($peaks[$id] ?? 0));
        }

        return $map;
    }

    /**
     * Peak rooms reserved on any single night in the stay, per room type.
     *
     * @param  array<int,int>  $roomIds
     * @param  array<int,string>  $nights
     * @return array<int,int>  room id => peak reserved rooms
     */
    protected static function peakReservedRooms(array $roomIds, array $nights, ?int $ignoreBookingId = null): array
    {
        $pairs = RoomBookedDate::query()
            ->whereIn('room_id', $roomIds)
            ->whereIn('book_date', $nights)
            ->when($ignoreBookingId, fn ($q) => $q->where('booking_id', '!=', $ignoreBookingId))
            ->get(['room_id', 'booking_id', 'book_date']);

        if ($pairs->isEmpty()) {
            return array_fill_keys($roomIds, 0);
        }

        $roomsPerBooking = static::query()
            ->whereIn('id', $pairs->pluck('booking_id')->unique())
            ->where('status', '!=', self::STATUS_CANCELLED)
            ->pluck('number_of_rooms', 'id');

        // room_id => book_date => booking_id => rooms (dedupe a booking once per night)
        $byRoomNight = [];
        foreach ($pairs as $pair) {
            $rooms = (int) ($roomsPerBooking[$pair->booking_id] ?? 0);
            if ($rooms < 1) {
                continue;
            }
            $byRoomNight[$pair->room_id][$pair->book_date][$pair->booking_id] = $rooms;
        }

        $peaks = array_fill_keys($roomIds, 0);
        foreach ($byRoomNight as $roomId => $nightsMap) {
            $peak = 0;
            foreach ($nightsMap as $bookingRooms) {
                $peak = max($peak, array_sum($bookingRooms));
            }
            $peaks[$roomId] = $peak;
        }

        return $peaks;
    }

    /** Unpaid online (Paynow / EcoCash) holds that have outlived the configured wait. */
    public function scopeExpiredOnlineHolds($query, ?\Carbon\CarbonInterface $before = null)
    {
        $before ??= now()->subMinutes(max(1, (int) config('hotel.online_payment_hold_minutes', 30)));

        return $query
            ->where('status', self::STATUS_PENDING)
            ->where('payment_status', 0)
            ->whereIn('payment_method', ['Paynow', 'EcoCash'])
            ->where('created_at', '<=', $before);
    }

    /**
     * (Re)write the nightly rows that block this booking's dates.
     */
    public function syncBookedDates(): void
    {
        $this->bookedDates()->delete();

        foreach (static::nightsBetween($this->check_in, $this->check_out) as $night) {
            RoomBookedDate::create([
                'booking_id' => $this->id,
                'room_id' => $this->rooms_id,
                'book_date' => $night,
            ]);
        }
    }

    public static function generateCode(): string
    {
        do {
            $code = (string) random_int(100000000, 999999999);
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
