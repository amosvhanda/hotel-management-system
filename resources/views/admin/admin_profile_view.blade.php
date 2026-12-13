@extends('admin.admin_dashboard')
@section('title', 'Profile')
@section('admin')

@php
    $site = App\Models\SiteSetting::current();
    $photo = filled($profileData->photo)
        ? url('upload/admin_images/' . $profileData->photo)
        : $site->logo_url;
@endphp

<div class="page-content">
    <div class="hms-dash-head mb-4">
        <div class="hms-dash-brand">
            <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" class="hms-dash-logo">
            <div>
                <h4>Your profile</h4>
                <p class="text-secondary mb-0">Update how you appear in the Sync Code Hotel staff portal.</p>
            </div>
        </div>
        <div class="hms-dash-actions">
            <a href="{{ route('admin.change.password') }}" class="btn btn-outline-primary">Change password</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center hms-admin-profile-card">
                    <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" class="hms-admin-profile-logo mb-3">
                    <img id="sidePreview" src="{{ $photo }}" alt="{{ $profileData->name }}" class="hms-admin-profile-photo {{ filled($profileData->photo) ? '' : 'is-logo' }}">
                    <h5 class="mt-3 mb-1">{{ $profileData->name }}</h5>
                    <p class="text-secondary mb-2">{{ $profileData->email }}</p>
                    @if ($profileData->phone)
                        <p class="text-secondary small mb-0">{{ $profileData->phone }}</p>
                    @endif
                    <hr class="my-3">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.change.password') }}" class="btn btn-sm btn-outline-primary">Change password</a>
                        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">View website</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Staff details</h6>
                </div>
                <form action="{{ route('admin.profile.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="f-name">Name</label>
                                <input id="f-name" type="text" name="name" class="form-control" value="{{ old('name', $profileData->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-email">Email</label>
                                <input id="f-email" type="email" name="email" class="form-control" value="{{ old('email', $profileData->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-phone">Phone</label>
                                <input id="f-phone" type="text" name="phone" class="form-control" value="{{ old('phone', $profileData->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-address">Address</label>
                                <input id="f-address" type="text" name="address" class="form-control" value="{{ old('address', $profileData->address) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-instagram">Instagram URL</label>
                                <input id="f-instagram" type="url" name="instagram" class="form-control" value="{{ old('instagram', $profileData->instagram) }}" placeholder="https://">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-facebook">Facebook URL</label>
                                <input id="f-facebook" type="url" name="facebook" class="form-control" value="{{ old('facebook', $profileData->facebook) }}" placeholder="https://">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="image">Photo <span class="text-muted fw-normal">(optional)</span></label>
                                <input class="form-control" name="photo" type="file" id="image" accept="image/*">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <img id="showImage" src="{{ $photo }}" alt="Preview" class="hms-preview {{ filled($profileData->photo) ? '' : 'is-logo' }}">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save profile</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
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
            document.getElementById('showImage').classList.remove('is-logo');
            var side = document.getElementById('sidePreview');
            if (side) {
                side.src = ev.target.result;
                side.classList.remove('is-logo');
            }
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection
