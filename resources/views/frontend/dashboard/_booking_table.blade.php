@php($site = App\Models\SiteSetting::current())
@if ($bookings->isEmpty())
    <div class="hms-empty hms-empty--brand hms-empty--compact">
        <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" class="hms-empty__logo">
        <p class="mb-0">No bookings yet. Your reservations will appear here.</p>
        <div class="mt-3"><a href="{{ route('froom.all') }}" class="default-btn btn-bg-one border-radius-5">Browse rooms</a></div>
    </div>
@else
    <div class="table-responsive">
        <table class="hms-table hms-table--cards">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Room</th>
                    <th>Stay</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $item)
                    <tr>
                        <td data-label="Booking"><strong>#{{ $item->code }}</strong><br><small class="text-muted">{{ $item->created_at?->format('d M Y') }}</small></td>
                        <td data-label="Room">{{ $item->room?->type?->name ?? 'Room' }}<br><small class="text-muted">{{ $item->number_of_rooms }} room(s) · {{ $item->persion }} guest(s)</small></td>
                        <td data-label="Stay">{{ \Carbon\Carbon::parse($item->check_in)->format('d M') }} – {{ \Carbon\Carbon::parse($item->check_out)->format('d M Y') }}<br><small class="text-muted">{{ $item->total_night }} night(s)</small></td>
                        <td data-label="Total"><strong>{{ $site->formatMoney($item->total_price, 2) }}</strong></td>
                        <td data-label="Status">@include('frontend.dashboard._booking_badges')</td>
                        <td class="text-end text-nowrap hms-td-actions">
                            @if ($item->paynow_poll_url && (int) $item->payment_status !== 1 && ! in_array(strtolower((string) $item->paynow_status), ['cancelled', 'failed']))
                                <a href="{{ route('paynow.return', $item->id) }}" class="btn btn-sm btn-outline-secondary">Check payment</a>
                            @endif
                            @if ($item->review)
                                <span class="hms-badge ok" title="{{ $item->review->statusLabel() }}">Reviewed {{ $item->review->rating }}★</span>
                            @elseif ($item->guestCanReview())
                                <a href="{{ route('user.review.create', $item->id) }}" class="btn btn-sm btn-outline-success">Rate stay</a>
                            @endif
                            @if ($item->guestCanCancel())
                                <form method="POST" action="{{ route('user.booking.cancel', $item->id) }}" class="d-inline"
                                      onsubmit="return confirm('Cancel booking #{{ $item->code }}? The room will be released.');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            @endif
                            <a href="{{ route('user.invoice', $item->id) }}" class="btn btn-sm btn-outline-dark">Invoice</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
