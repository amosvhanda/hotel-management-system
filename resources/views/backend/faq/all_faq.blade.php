@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    
@php
    $hmsPageActions = '<a href="'.route('add.faq').'" class="btn btn-primary">Add question</a>';
@endphp
@include('admin.partials.page_header', ['title' => 'FAQ', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Question</th>
                            <th>Answer</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($faqs as $item)
                            <tr>
                                <td>{{ $item->sort_order }}</td>
                                <td>{{ $item->question }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->answer, 120) }}</td>
                                <td>
                                    <a href="{{ route('edit.faq', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="{{ route('delete.faq', $item->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>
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
