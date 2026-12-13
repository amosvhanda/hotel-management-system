@extends('frontend.main_master')
@section('title', 'My Account')
@section('main')

@php
    $site = App\Models\SiteSetting::current();
    $first = \Illuminate\Support\Str::before(Auth::user()->name, ' ') ?: Auth::user()->name;
    $waDigits = $site->whatsappDigits();
    $wa = $waDigits
        ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hello, I would like to ask about a stay at ' . $site->name . '.')
        : null;
@endphp

@include('frontend.body.page_head', [
    'kicker' => $site->name,
    'title' => 'Your stays, ' . $first,
    'lead' => $summary['total']
        ? $summary['total'] . ' booking' . ($summary['total'] === 1 ? '' : 's') . ' · ' . $summary['upcoming'] . ' upcoming'
        : 'Book a room, then manage your stays here.',
    'class' => 'hms-page-head--booking',
])

<div class="pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                @include('frontend.dashboard.user_menu')
            </div>

            <div class="col-lg-9">
                <div class="hms-summary-strip">
                    <div class="hms-summary-strip__item"><small>Upcoming</small><strong>{{ $summary['upcoming'] }}</strong></div>
                    <div class="hms-summary-strip__item"><small>Past</small><strong>{{ $summary['past'] }}</strong></div>
                    <div class="hms-summary-strip__item"><small>Cancelled</small><strong>{{ $summary['cancelled'] ?? 0 }}</strong></div>
                </div>
                @if ($nextStay)
                    @php($roomName = $nextStay->room?->type?->name ?? 'Room')
                    @php($roomImg = $nextStay->room?->image ? url('upload/roomimg/' . $nextStay->room->image) : null)
                    <div class="hms-card hms-next-stay mb-4">
                        <div class="hms-next-stay__brand">
                            <img src="{{ $site->logo_url }}" alt="{{ $site->name }}">
                            <span>Next stay</span>
                        </div>
                        <div class="row align-items-center g-4">
                            @if ($roomImg)
                                <div class="col-md-4">
                                    <img class="hms-next-stay__photo" src="{{ $roomImg }}" alt="{{ $roomName }}">
                                </div>
                            @endif
                            <div class="{{ $roomImg ? 'col-md-8' : 'col-12' }}">
                                <h3 class="mb-1">{{ $roomName }}</h3>
                                <p class="text-muted mb-2">Booking #{{ $nextStay->code }} · {{ $nextStay->number_of_rooms }} room(s) · {{ $nextStay->persion }} guest(s)</p>
                                @include('frontend.dashboard._booking_badges', ['item' => $nextStay])
                                <div class="hms-dates mt-3 mb-3">
                                    <div><small>Check-in</small><strong>{{ \Carbon\Carbon::parse($nextStay->check_in)->format('D, d M Y') }}</strong></div>
                                    <div><small>Check-out</small><strong>{{ \Carbon\Carbon::parse($nextStay->check_out)->format('D, d M Y') }}</strong></div>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('user.invoice', $nextStay->id) }}" class="hms-btn">Invoice</a>
                                    <a href="{{ route('user.booking') }}" class="hms-btn hms-btn--secondary">All bookings</a>
                                    @if ($nextStay->guestCanCancel())
                                        <form method="POST" action="{{ route('user.booking.cancel', $nextStay->id) }}" class="d-inline"
                                              onsubmit="return confirm('Cancel booking #{{ $nextStay->code }}?');">
                                            @csrf
                                            <button type="submit" class="hms-btn hms-btn--danger hms-btn--sm">Cancel</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="hms-card hms-empty hms-empty--brand mb-4">
                        <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" class="hms-empty__logo">
                        <h3>No upcoming stay yet</h3>
                        <p>Browse rooms, pick your dates, and confirm online. Pay with Paynow, EcoCash, or cash on arrival.</p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
                            <a href="{{ route('froom.all') }}" class="hms-btn">Browse rooms</a>
                            @if ($wa)
                                <a href="{{ $wa }}" class="hms-btn hms-btn--secondary" target="_blank" rel="noopener">WhatsApp</a>
                            @endif
                            <a href="{{ route('contact.us') }}" class="hms-btn hms-btn--ghost hms-btn--sm">Contact</a>
                        </div>
                    </div>
                @endif

                <div class="hms-card">
                    <h3 class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        Recent bookings
                        <a href="{{ route('user.booking') }}" class="fs-6">View all</a>
                    </h3>
                    @include('frontend.dashboard._booking_table', ['bookings' => $recentBookings])
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
