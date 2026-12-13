@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content"> 
	
@php
    $hmsPageActions = '<a href="'.route('add.admin').'" class="btn btn-primary">Add staff </a>';
@endphp
@include('admin.partials.page_header', ['title' => 'All Admin User', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Image </th>
                            <th>Name </th> 
                            <th>Email </th>
                            <th>Phone </th>
                            <th>Role </th> 
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach ($alladmin as $key=> $item ) 
        <tr>
            <td>{{ $key+1 }}</td>
            <td> <img src="{{ (!empty($item->photo)) ? url('upload/admin_images/'.$item->photo) : url('upload/no_image.jpg') }}" alt="" class="hms-thumb"> </td>  
            <td>{{ $item->name }}</td> 
            <td>{{ $item->email }}</td> 
            <td>{{ $item->phone }}</td> 
            <td>
             @foreach ($item->roles as $role)
                 <span class="badge bg-primary-subtle text-primary">{{ $role->name }}</span>
             @endforeach   
            
            </td>  
            <td>
<a href="{{ route('edit.admin',$item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<a href="{{ route('delete.admin',$item->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>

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