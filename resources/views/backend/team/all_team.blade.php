@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">

    
@php
    $hmsPageActions = '<a href="'.route('add.team').'" class="btn btn-primary">Add team member</a>';
@endphp
@include('admin.partials.page_header', ['title' => 'Team', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Facebook</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($team as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ asset($item->image ?? 'upload/no_image.jpg') }}" alt="Team Image" class="hms-thumb">
                                </td>
                                <td>{{ $item->name ?? 'N/A' }}</td>
                                <td>{{ $item->postion ?? 'N/A' }}</td>
                                <td>
                                    @if($item->facebook)
                                        <a href="{{ $item->facebook }}" target="_blank">{{ $item->facebook }}</a>
                                    @else
                                        <span class="text-muted">No link</span>
                                    @endif
                                </td>
                                <td>
                                    @can('team.edit')
                                        <a href="{{ route('edit.team', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endcan

                                    @can('team.delete')
                                        <a href="{{ route('delete.team', $item->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No team members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <hr/>

</div>
@endsection
