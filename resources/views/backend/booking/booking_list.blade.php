@extends('admin.admin_dashboard')
@section('title', 'All bookings')
@section('admin')

@php
    $hmsPageActions = '<a href="'.route('add.room.list').'" class="btn btn-primary"><i class="bx bx-plus"></i> New booking</a>';
@endphp

<div class="page-content">
    @include('admin.partials.page_header', [
        'title' => 'All bookings',
        'lead' => 'Confirm stays, collect payment, and assign rooms.',
        'actions' => $hmsPageActions,
    ])

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table hms-table-mobile" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>Booking</th>
                            <th>Guest</th>
                            <th>Room</th>
                            <th>Stay</th>
                            <th class="text-end">Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allData as $item)
                            <tr>
                                <td data-label="Booking" data-order="{{ $item->id }}">
                                    <a href="{{ route('edit_booking', $item->id) }}" class="fw-semibold">#{{ $item->code }}</a><br>
                                    <small class="text-secondary">{{ $item->created_at?->format('d M Y') }}</small>
                                </td>
                                <td data-label="Guest">{{ $item->name }}<br><small class="text-secondary">{{ $item->phone }}</small></td>
                                <td data-label="Room">{{ $item->room->type->name ?? '—' }}<br><small class="text-secondary">{{ $item->number_of_rooms }} room(s) · {{ $item->persion }} guest(s)</small></td>
                                <td data-label="Stay" data-order="{{ $item->check_in }}">
                                    {{ \Carbon\Carbon::parse($item->check_in)->format('d M') }} – {{ \Carbon\Carbon::parse($item->check_out)->format('d M Y') }}<br>
                                    <small class="text-secondary">{{ $item->total_night }} night(s)</small>
                                </td>
                                <td class="text-end fw-semibold" data-label="Total" data-order="{{ $item->total_price }}">${{ number_format((float) $item->total_price, 2) }}</td>
                                <td data-label="Payment">
                                    @if ((int) $item->payment_status === 1)
                                        <span class="badge bg-success-subtle text-success">Paid</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Unpaid</span>
                                    @endif
                                    <br><small class="text-secondary">{{ $item->payment_method === 'COD' ? 'Cash on arrival' : $item->payment_method }}</small>
                                </td>
                                <td data-label="Status">
                                    <span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
                                </td>
                                <td class="text-end text-nowrap" data-label="Actions">
                                    <a href="{{ route('edit_booking', $item->id) }}" class="btn btn-sm btn-primary">Manage</a>
                                    <a href="{{ route('download.invoice', $item->id) }}" class="btn btn-sm btn-light" title="Download invoice" aria-label="Download invoice"><i class="bx bx-download"></i></a>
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
