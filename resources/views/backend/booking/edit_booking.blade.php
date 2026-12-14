@extends('admin.admin_dashboard')
@section('title', 'Booking #'.$editData->code)
@section('admin')

@php
    $site = App\Models\SiteSetting::current();
    $money = fn ($v) => '$' . number_format((float) $v, 2);
    $roomName = $editData->room->type->name ?? 'Room';
    $waGuest = \App\Support\Phone::whatsappLink(
        $editData->phone,
        'Hi ' . strtok((string) $editData->name, ' ') . ', this is ' . $site->name . ' about your booking #' . $editData->code . ' (' . \Carbon\Carbon::parse($editData->check_in)->format('d M') . ' – ' . \Carbon\Carbon::parse($editData->check_out)->format('d M Y') . ').'
    );
    $assign_rooms = App\Models\BookingRoomList::with('room_number')->where('booking_id', $editData->id)->get();
    $guest = $editData->user;
@endphp

<div class="page-content">
    @include('admin.partials.page_header', [
        'title' => 'Booking #'.$editData->code,
        'lead' => $roomName.' · '.$editData->name,
        'actions' => '<a href="'.route('booking.list').'" class="btn btn-outline-primary">All bookings</a>',
    ])

    <div class="hms-booking-head">
        <div class="hms-booking-head__top">
            <div>
                <h1>#{{ $editData->code }}</h1>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="badge {{ $editData->statusBadgeClass() }}">{{ $editData->statusLabel() }}</span>
                    @if ((int) $editData->payment_status === 1)
                        <span class="badge bg-success-subtle text-success">Paid</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger">Unpaid</span>
                    @endif
                    <span class="text-secondary small">Booked {{ \Carbon\Carbon::parse($editData->created_at)->format('d M Y') }}</span>
                </div>
            </div>
            <div class="text-end">
                <div class="text-secondary small">Total</div>
                <strong style="font-family:var(--ad-display);font-size:28px;font-weight:400">{{ $money($editData->total_price) }}</strong>
            </div>
        </div>

        <div class="hms-booking-head__meta">
            <div><small>Guest</small><strong>{{ $editData->name }}</strong></div>
            <div><small>Phone</small><strong>{{ $editData->phone ?: '—' }}</strong></div>
            <div><small>Room</small><strong>{{ $roomName }} · {{ $editData->number_of_rooms }} room(s)</strong></div>
            <div><small>Stay</small><strong>{{ \Carbon\Carbon::parse($editData->check_in)->format('d M Y') }} – {{ \Carbon\Carbon::parse($editData->check_out)->format('d M Y') }}</strong></div>
            <div><small>Nights</small><strong>{{ $editData->total_night }}</strong></div>
            <div><small>Payment</small><strong>{{ $editData->payment_method === 'COD' ? 'Cash on arrival' : $editData->payment_method }}</strong></div>
        </div>

        <div class="hms-booking-actions">
            <a href="javascript:void(0)" class="btn btn-primary assign_room"><i class="bx bx-bed"></i> Assign room</a>
            <a href="{{ route('download.invoice', $editData->id) }}" class="btn btn-outline-primary"><i class="bx bx-download"></i> Invoice</a>
            @if ($waGuest)
                <a href="{{ $waGuest }}" target="_blank" rel="noopener" class="btn btn-outline-primary"><i class="bx bxl-whatsapp"></i> WhatsApp guest</a>
            @endif
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h6 class="mb-0">Stay summary</h6></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Room type</th>
                                    <th>Rooms</th>
                                    <th>Rate</th>
                                    <th>Check-in / out</th>
                                    <th>Nights</th>
                                    <th class="text-end">Line total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $roomName }}</td>
                                    <td>{{ $editData->number_of_rooms }}</td>
                                    <td>{{ $money($editData->actual_price) }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($editData->check_in)->format('d M Y') }}
                                        <span class="text-secondary">→</span>
                                        {{ \Carbon\Carbon::parse($editData->check_out)->format('d M Y') }}
                                    </td>
                                    <td>{{ $editData->total_night }}</td>
                                    <td class="text-end">{{ $money((float) $editData->actual_price * (int) $editData->number_of_rooms) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <table class="table table-sm w-auto mb-0">
                            <tr><td class="text-secondary">Subtotal</td><td class="text-end fw-semibold">{{ $money($editData->subtotal) }}</td></tr>
                            <tr><td class="text-secondary">Discount</td><td class="text-end">{{ $money($editData->discount) }}</td></tr>
                            <tr><td class="fw-semibold">Grand total</td><td class="text-end fw-semibold">{{ $money($editData->total_price) }}</td></tr>
                        </table>
                    </div>

                    <h6 class="mt-4 mb-2">Assigned rooms</h6>
                    @if ($assign_rooms->count())
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Room number</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assign_rooms as $assign_room)
                                    <tr>
                                        <td>{{ $assign_room->room_number->room_no ?? '—' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('assign_room_delete', $assign_room->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Remove</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning mb-0">No room numbers assigned yet. Use Assign room above.</div>
                    @endif

                    <form action="{{ route('update.booking.status', $editData->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label" for="payment_status">Payment status</label>
                                <select name="payment_status" id="payment_status" class="form-select">
                                    <option value="0" @selected((int) $editData->payment_status === 0)>Unpaid</option>
                                    <option value="1" @selected((int) $editData->payment_status === 1)>Paid</option>
                                </select>
                                @if ($editData->payment_method === 'COD')
                                    <div class="form-text">Cash on arrival: mark Paid on check-in day or later only.</div>
                                @endif
                                @if ($editData->paid_at)
                                    <div class="form-text">Paid at {{ $editData->paid_at->format('d M Y H:i') }}</div>
                                @endif
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="booking_status">Booking status</label>
                                <select name="status" id="booking_status" class="form-select">
                                    <option value="0" @selected((int) $editData->status === 0)>Pending</option>
                                    <option value="1" @selected((int) $editData->status === 1)>Confirmed (emails guest)</option>
                                    <option value="2" @selected((int) $editData->status === 2)>Cancelled (frees the room)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="hms-form-actions">
                                    <button type="submit" class="btn btn-primary">Save status</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h6 class="mb-0">Change dates or rooms</h6></div>
                <div class="card-body">
                    <form action="{{ route('update.booking', $editData->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="check_in">Check-in</label>
                            <input type="date" required name="check_in" id="check_in" class="form-control" value="{{ $editData->check_in }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="check_out">Check-out</label>
                            <input type="date" required name="check_out" id="check_out" class="form-control" value="{{ $editData->check_out }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="number_of_rooms">Number of rooms</label>
                            <input type="number" required name="number_of_rooms" id="number_of_rooms" class="form-control" value="{{ $editData->number_of_rooms }}" min="1">
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" name="allow_past_dates" id="allow_past_dates" value="1" @checked(old('allow_past_dates'))>
                            <label class="form-check-label" for="allow_past_dates">Allow past check-in dates</label>
                        </div>
                        <input type="hidden" name="available_room" id="available_room">
                        <p class="mb-3">Availability: <strong class="text-success availability">—</strong></p>
                        <button type="submit" class="btn btn-primary w-100">Save stay details</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h6 class="mb-0">Guest details</h6></div>
                <div class="card-body">
                    <ul class="hms-guest-dl">
                        <li><span>Name</span><strong>{{ $guest->name ?? $editData->name }}</strong></li>
                        <li><span>Email</span><strong>{{ $guest->email ?? $editData->email }}</strong></li>
                        <li><span>Phone</span><strong>{{ $guest->phone ?? $editData->phone }}</strong></li>
                        <li><span>Country</span><strong>{{ $editData->country ?: '—' }}</strong></li>
                        <li><span>Province</span><strong>{{ $editData->state ?: '—' }}</strong></li>
                        <li><span>Zip</span><strong>{{ $editData->zip_code ?: '—' }}</strong></li>
                        <li><span>Address</span><strong>{{ $editData->address ?: '—' }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @include('backend.booking._timeline')
</div>

<div class="modal fade myModal" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>

<script>
$(function () {
    getAvaility();
    $('#check_in, #check_out').on('change', getAvaility);

    $('.assign_room').on('click', function () {
        $.ajax({
            url: "{{ route('assign_room', $editData->id) }}",
            success: function (data) {
                $('.myModal .modal-body').html(data);
                $('.myModal').modal('show');
            }
        });
        return false;
    });
});

function getAvaility() {
    $.ajax({
        url: "{{ route('check_room_availability') }}",
        data: {
            room_id: "{{ $editData->rooms_id }}",
            check_in: $('#check_in').val(),
            check_out: $('#check_out').val()
        },
        success: function (data) {
            $('.availability').text(data['available_room']);
            $('#available_room').val(data['available_room']);
        }
    });
}
</script>
@endsection
