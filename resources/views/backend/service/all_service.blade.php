@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">

    
@php
    $hmsPageActions = '<a href="'.route('add.service').'" class="btn btn-primary">Add service</a>';
@endphp
@include('admin.partials.page_header', ['title' => 'All Services', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $key => $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $service->display_image }}" alt="" class="hms-thumb">
                                    @unless ($service->image)<br><small class="text-secondary">auto image</small>@endunless
                                </td>
                                <td>{{ $service->title }}</td>
                                <td>{{ Str::limit($service->description, 60) }}</td>
                                <td>
                                    @can('service.edit')
                                        <a href="{{ route('edit.service', $service->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endcan

                                    @can('service.delete')
                                        <a href="{{ route('delete.service', $service->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No services found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
