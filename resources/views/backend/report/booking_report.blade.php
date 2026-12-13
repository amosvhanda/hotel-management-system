@extends('admin.admin_dashboard')
@section('title', 'Booking report')
@section('admin')

<div class="page-content">
    @include('admin.partials.page_header', [
        'title' => 'Booking report',
        'lead' => 'Pick a date range to see bookings that started in that period.',
    ])

    <div class="card">
        <div class="card-body">
            <form class="row g-3 align-items-end" action="{{ route('search-by-date') }}" method="post">
                @csrf
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start date</label>
                    <input type="date" name="start_date" class="form-control" id="start_date" required value="{{ old('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End date</label>
                    <input type="date" name="end_date" class="form-control" id="end_date" required value="{{ old('end_date') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Search bookings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
