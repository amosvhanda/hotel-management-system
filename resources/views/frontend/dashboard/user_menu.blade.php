@php
    $me = Auth::user();
    $site = App\Models\SiteSetting::current();
    $link = fn ($route) => request()->routeIs($route) ? 'active' : '';
@endphp

<div class="hms-card hms-account-card">
    <div class="hms-account-head">
        <img class="hms-account-logo" src="{{ $site->logo_url }}" alt="{{ $site->name }}">
        <h4>{{ $me->name }}</h4>
        <p>{{ $me->email }}</p>
        @if ($me->photo)
            <img class="hms-account-avatar" src="{{ url('upload/user_images/' . $me->photo) }}" alt="{{ $me->name }}">
        @endif
    </div>

    <ul class="hms-account-nav">
        <li><a href="{{ route('dashboard') }}" class="{{ $link('dashboard') }}">Overview</a></li>
        <li><a href="{{ route('user.booking') }}" class="{{ $link('user.booking') }}">My bookings</a></li>
        <li><a href="{{ route('user.profile') }}" class="{{ $link('user.profile') }}">My profile</a></li>
        <li><a href="{{ route('user.change.password') }}" class="{{ $link('user.change.password') }}">Change password</a></li>
        <li><a href="{{ route('user.logout') }}">Sign out</a></li>
    </ul>
</div>
