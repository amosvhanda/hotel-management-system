@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content">
				
@include('admin.partials.page_header', ['title' => 'Edit Roles'])

<div class="container">
					<div class="main-body">
						<div class="row">
						 
    <div class="col-lg-12">
        
        <div class="card">

            <div class="card-body p-4">
                
       <form  class="row g-3" action="{{ route('update.roles') }}" method="post" enctype="multipart/form-data">
         @csrf

        <input type="hidden" name="id" value="{{ $roles->id }}">  
    
    <div class="col-md-6">
        <label for="f-name" class="form-label">Roles Name </label>
        <input id="f-name" type="text" name="name" class="form-control" value="{{ $roles->name }}"   >
         
    </div> 
 
                 
                    <div class="col-md-12">
                        <div class="d-md-flex d-grid align-items-center gap-3">
                            <div class="hms-form-actions w-100"><button type="submit" class="btn btn-primary px-4">Save changes</button></div>
                            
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