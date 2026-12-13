@extends('frontend.main_master')
@section('title', 'Available rooms')
@section('main')

@php
    $site = App\Models\SiteSetting::current();
@endphp
@include('frontend.body.page_head', [
    'kicker' => $site->home('rooms_page_kicker'),
    'title' => $site->home('rooms_page_title'),
    'lead' => \Carbon\Carbon::parse($checkIn)->format('d M').' to '.\Carbon\Carbon::parse($checkOut)->format('d M Y').', '.$nights.($nights === 1 ? ' night' : ' nights').', '.$guests.($guests === 1 ? ' guest' : ' guests'),
])

<section class="hms-band hms-band--paper">
    <div class="container">
        @include('frontend.room._filters', [
            'action' => route('booking.search'),
            'resetUrl' => route('booking.search', ['check_in' => $checkIn, 'check_out' => $checkOut, 'persion' => 1]),
            'showDates' => false,
            'count' => $rooms->count(),
        ])

        <p class="mb-3" id="results">
            @if ($rooms->count())
                <strong>{{ $rooms->count() }}</strong> {{ $rooms->count() === 1 ? 'room' : 'rooms' }} available for your dates.
            @else
                <span class="text-muted">No rooms match your dates and filters.</span>
            @endif
        </p>

        <div class="hms-room-grid">
            @forelse ($rooms as $item)
                @include('frontend.room._tile', [
                    'room' => $item,
                    'url' => route('search_room_details', $item->id).'?'.$stayQuery,
                    'left' => $item->rooms_left,
                ])
            @empty
                <div class="hms-empty">
                    <p class="mb-2">No rooms are free for {{ \Carbon\Carbon::parse($checkIn)->format('d M') }} to {{ \Carbon\Carbon::parse($checkOut)->format('d M Y') }}.</p>
                    <p class="text-muted mb-0">Adjust your dates above or browse all rooms.</p>
                    <div class="mt-3"><a href="{{ route('froom.all') }}" class="hms-btn hms-btn--secondary">Browse all rooms</a></div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
