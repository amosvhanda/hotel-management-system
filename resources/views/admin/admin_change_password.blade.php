@extends('admin.admin_dashboard')
@section('title', 'Change password')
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
                <h4>Change password</h4>
                <p class="text-secondary mb-0">Keep your Sync Code Hotel staff account secure.</p>
            </div>
        </div>
        <div class="hms-dash-actions">
            <a href="{{ route('admin.profile') }}" class="btn btn-outline-primary">Back to profile</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center hms-admin-profile-card">
                    <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" class="hms-admin-profile-logo mb-3">
                    <img src="{{ $photo }}" alt="{{ $profileData->name }}" class="hms-admin-profile-photo {{ filled($profileData->photo) ? '' : 'is-logo' }}">
                    <h5 class="mt-3 mb-1">{{ $profileData->name }}</h5>
                    <p class="text-secondary mb-0">{{ $profileData->email }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Update password</h6>
                </div>
                <form action="{{ route('admin.password.update') }}" method="post" autocomplete="off">
                    @csrf
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="old_password">Current password</label>
                                <input type="password" name="old_password" class="form-control @error('old_password') is-invalid @enderror" id="old_password" required>
                                @error('old_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="new_password">New password</label>
                                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" required minlength="8">
                                @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="new_password_confirmation">Confirm new password</label>
                                <input type="password" name="new_password_confirmation" class="form-control" id="new_password_confirmation" required minlength="8">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save password</button>
                        <a href="{{ route('admin.profile') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
