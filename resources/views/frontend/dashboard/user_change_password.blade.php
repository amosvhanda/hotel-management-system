@extends('frontend.main_master')
@section('title', 'Change password')
@section('main')

@php($site = App\Models\SiteSetting::current())
@include('frontend.body.page_head', [
    'kicker' => $site->name,
    'title' => 'Change password',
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
                    <h3>Update your password</h3>
                    <form action="{{ route('password.change.store') }}" method="post" class="row g-3" autocomplete="off">
                        @csrf
                        <div class="col-12">
                            <label class="form-label" for="old_password">Current password</label>
                            <input type="password" name="old_password" id="old_password" class="form-control @error('old_password') is-invalid @enderror" required>
                            @error('old_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="new_password">New password</label>
                            <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" required minlength="8">
                            @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="new_password_confirmation">Confirm new password</label>
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required minlength="8">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="default-btn btn-bg-one border-radius-5">Save password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
