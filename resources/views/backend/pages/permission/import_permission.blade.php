@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content">
				
@include('admin.partials.page_header', ['title' => 'Import Permission'])

<div class="container">
					<div class="main-body">
						<div class="row">
						 
    <div class="col-lg-12">
        
        <div class="card">

            <div class="card-body p-4">
                
       <form  class="row g-3" action="{{ route('import') }}" method="post" enctype="multipart/form-data">
         @csrf

                 
    
    <div class="col-md-6">
        <label for="f-import_file" class="form-label">Xlsx File Import</label>
        <input id="f-import_file" type="file" name="import_file" class="form-control"   >
         
    </div>
 
                 
                    <div class="col-md-12">
                        <div class="d-md-flex d-grid align-items-center gap-3">
                            <div class="hms-form-actions w-100"><button type="submit" class="btn btn-primary px-4">Upload</button></div>
                            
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