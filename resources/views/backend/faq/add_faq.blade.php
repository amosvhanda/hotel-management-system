@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    
@include('admin.partials.page_header', ['title' => 'Add question'])

<div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <form action="{{ route('faq.store') }}" method="post">
                        @csrf
                        <div class="card-body">
                            @include('backend.faq._fields')
                            <button type="submit" class="btn btn-primary px-4">Save question</button>
                            <a href="{{ route('all.faq') }}" class="btn btn-outline-dark ms-3 px-4">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
