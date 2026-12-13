@extends('frontend.main_master')
@section('title', 'My profile')
@section('main')

@php($site = App\Models\SiteSetting::current())
@include('frontend.body.page_head', [
    'kicker' => $site->name,
    'title' => 'My profile',
    'class' => 'hms-page-head--booking',
])

<div class="pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                @include('frontend.dashboard.user_menu')
            </div>
            <div class="col-lg-9">
                <div class="hms-card">
                    <h3>Your details</h3>
                    <form action="{{ route('profile.store') }}" method="post" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $profileData->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $profileData->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $profileData->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="address">Address</label>
                            <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $profileData->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="image">Photo <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="file" name="photo" class="form-control" id="image" accept="image/*">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <img id="showImage"
                                 src="{{ $profileData->photo ? url('upload/user_images/' . $profileData->photo) : $site->logo_url }}"
                                 alt="{{ $profileData->name }}"
                                 class="hms-profile-preview">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="default-btn btn-bg-one border-radius-5">Save profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('image')?.addEventListener('change', function (e) {
        var file = e.target.files?.[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (ev) {
            document.getElementById('showImage').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection