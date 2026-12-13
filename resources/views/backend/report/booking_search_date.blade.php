@extends('admin.admin_dashboard')
@section('title', 'Booking report results')
@section('admin')

@php
    $total = $bookings->sum(fn ($b) => (float) $b->total_price);
    $paid = $bookings->where('payment_status', 1)->sum(fn ($b) => (float) $b->total_price);
    $hmsPageActions = '<a href="'.route('booking.report').'" class="btn btn-outline-primary">New search</a>';
@endphp

<div class="page-content">
    @include('admin.partials.page_header', [
        'title' => 'Report results',
        'lead' => $bookings->count().' booking(s) in this range · $'.number_format($total, 2).' total',
        'actions' => $hmsPageActions,
    ])

    <div class="row row-cols-1 row-cols-md-3 g-3 mb-3">
        <div class="col">
            <div class="hms-stat-card">
                <div>
                    <p>Bookings</p>
                    <h3>{{ $bookings->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="hms-stat-card">
                <div>
                    <p>Gross total</p>
                    <h3>${{ number_format($total, 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="hms-stat-card">
                <div>
                    <p>Paid</p>
                    <h3>${{ number_format($paid, 0) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Code</th>
                            <th>Guest</th>
                            <th>Email</th>
                            <th>Payment</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td><a href="{{ route('edit_booking', $item->id) }}" class="fw-semibold">#{{ $item->code }}</a></td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->payment_method === 'COD' ? 'Cash on arrival' : $item->payment_method }}</td>
                                <td class="text-end fw-semibold">${{ number_format((float) $item->total_price, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('download.invoice', $item->id) }}" class="btn btn-sm btn-light"><i class="bx bx-download"></i> Invoice</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
