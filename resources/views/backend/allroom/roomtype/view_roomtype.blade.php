@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content"> 
	
@php
    $hmsPageActions = '<a href="'.route('add.room.type').'" class="btn btn-primary">Add room type</a>';
@endphp
@include('admin.partials.page_header', ['title' => 'Room types', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:56px">#</th>
                            <th>Image</th>
                            <th>Name</th> 
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach ($allData as $key=> $item ) 
        @php
            $rooms = App\Models\Room::where('roomtype_id',$item->id)->get();
        @endphp

                        <tr>
    <td>{{ $key+1 }}</td>
    <td> <img src="{{ (!empty($item->room->image)) ? url('upload/roomimg/'.$item->room->image) : url('upload/no_image.jpg') }}" alt="" class="hms-thumb" >   </td>
                            <td>{{ $item->name }}</td> 
                            <td>

     @foreach ($rooms as $roo) 
    <a href="{{ route('edit.room',$roo->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    <a href="{{ route('delete.room',$roo->id) }}" class="btn btn-sm btn-outline-danger" id="delete">Delete</a>
    @endforeach  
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