@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content"> 
	
@php
    $hmsPageActions = '<a href="'.route('add.room.list').'" class="btn btn-primary">New booking</a>';
@endphp
@include('admin.partials.page_header', ['title' => 'All Room List', 'actions' => $hmsPageActions])

<div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-middle hms-table" style="width:100%">
                    <thead>
                        <tr>
                            <th class="hms-col-num">#</th>
                            <th>Room Type</th>
                            <th>Room Number</th>
                            <th>B Status </th>
                            <th>In/Out Date</th>
                            <th>Booking No</th>
                            <th>Customer</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach ($room_number_list as $key=> $item ) 
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td> {{ $item->name }}  </td>
                            <td>{{ $item->room_no }}</td>
                            <td>
                            @if ($item->booking_id != '')
                                @if ($item->booking_stauts == 1)
                                <span class="badge bg-danger-subtle text-danger">Booked</span>
                                 @else   
                                 <span class="badge bg-warning-subtle text-warning">Pending</span>
                                @endif 
                                @else
                                <span class="badge bg-success-subtle text-success">Available</span>
                            @endif    
                            </td>

                            <td>
                             @if ($item->booking_id != '')
                             <span class="badge rounded-pill bg-light text-dark">
                                {{ date('d-m-Y', strtotime($item->check_in)) }}
                             </span>
                                 to 
                                 <span class="badge rounded-pill bg-info-subtle text-info">
                                    {{ date('d-m-Y', strtotime($item->check_out)) }}
                                 </span>
                             @endif   
                            </td>

                            <td>
                        @if ($item->booking_id != '')
                        {{ $item->booking_no }} 
                        @endif 
                            </td>

                             <td>
                                @if ($item->booking_id != '')
                                {{ $item->customer_name }} 
                                @endif 
                              </td>

                              <td>
                                @if ($item->status == 'Active')
                                <span class="badge bg-success-subtle text-success">Published</span>
                                  @else
                                  <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                @endif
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