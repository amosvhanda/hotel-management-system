@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content"> 
	
@php
    $hmsPageActions = '<a href="'.route('add.roles.permission').'" class="btn btn-primary">Add role in Permission </a>';
@endphp
@include('admin.partials.page_header', ['title' => 'All Roles Permission', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Roles Name </th> 
                            <th>Permission </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach ($roles as $key=> $item ) 
                        <tr>
                            <td>{{ $key+1 }}</td> 
                            <td>{{ $item->name }}</td> 

                            <td>
                            @foreach ($item->permissions as $perm)
       <span class="badge bg-primary-subtle text-primary">{{ $perm->name  }}</span>                         
                            @endforeach    
                            </td> 



                            <td>
    <a href="{{ route('admin.edit.roles',$item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    <a href="{{ route('admin.delete.roles',$item->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>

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