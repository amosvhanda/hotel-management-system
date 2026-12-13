@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content">
				
@include('admin.partials.page_header', ['title' => 'Add permission'])

<div class="container">
					<div class="main-body">
						<div class="row">
						 
    <div class="col-lg-12">
        
        <div class="card">

            <div class="card-body p-4">
                
       <form  class="row g-3" action="{{ route('store.permission') }}" method="post" enctype="multipart/form-data">
         @csrf

                 
    
    <div class="col-md-6">
        <label for="f-name" class="form-label">Permission Name </label>
        <input id="f-name" type="text" name="name" class="form-control"   >
         
    </div>

    <div class="col-md-6">
        <label for="f-group_name" class="form-label">Permission Group </label>
        <select id="f-group_name" name="group_name" class="form-select mb-3" aria-label="Default select example">
            <option selected="">Select Group </option>
            <option value="Team">Team </option>
            <option value="Book Area">Book Area</option>
            <option value="Manage Room">Manage Room</option>
            <option value="Booking">Booking</option>
            <option value="RoomList">RoomList</option>
            <option value="Setting">Setting</option>
            <option value="Tesimonial">Tesimonial</option>
            <option value="Blog">Blog</option>
            <option value="Manage Comment">Manage Comment</option>
            <option value="Booking Report">New search</option>
            <option value="Hotel Gallery ">Hotel Gallery </option>
            <option value="Contact Message ">Contact Message </option>
            <option value="Role and Permission">Role and Permission </option>
        </select>
         
    </div>
    
 
                 
                    <div class="col-md-12">
                        <div class="d-md-flex d-grid align-items-center gap-3">
                            <div class="hms-form-actions w-100"><button type="submit" class="btn btn-primary px-4">Add permission</button></div>
                            
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </div>
						</div>
					</div>
				</div>
			</div>


            

@endsection