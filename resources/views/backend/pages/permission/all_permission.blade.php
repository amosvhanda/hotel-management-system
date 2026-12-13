@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content"> 
	
@php
    $hmsPageActions = '<a href="'.route('add.permission').'" class="btn btn-primary">Add permission </a> </div> <div class="btn-group"> <a href="'.route('import.permission').'" class="btn btn-outline-primary">Import </a> </div> <div class="btn-group"> <a href="'.route('export').'" class="btn btn-outline-primary">Export </a>';
@endphp
@include('admin.partials.page_header', ['title' => 'Permissions', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Permission Name </th>
                            <th>Permission Group</th> 
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach ($permissions as $key=> $item ) 
                        <tr>
                            <td>{{ $key+1 }}</td> 
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->group_name }}</td> 
                            <td>
    <a href="{{ route('edit.permission',$item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    <a href="{{ route('delete.permission',$item->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>

                            </td>
                        </tr>
                        @endforeach 
                      
                    </tbody>
                 
                </table>
            </div>
        </div>
    </div>
     
    <hr/>
     
</div>




@endsection