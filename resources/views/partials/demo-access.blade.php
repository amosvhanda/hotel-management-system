@php
    $demoGuest = config('demo.guest_email');
    $demoAdmin = config('demo.admin_email');
    $demoPassword = config('demo.password');
@endphp

<aside class="hms-demo-banner" role="note" aria-label="Demo login details">
    <div class="container hms-demo-banner__inner">
        <p class="hms-demo-banner__label"><strong>Live demo</strong> — try the guest and staff portals with these accounts:</p>
        <ul class="hms-demo-banner__list">
            <li>
                <span>Guest</span>
                <code>{{ $demoGuest }}</code>
                <code>{{ $demoPassword }}</code>
                <a href="{{ route('login') }}">Sign in</a>
            </li>
            <li>
                <span>Staff</span>
                <code>{{ $demoAdmin }}</code>
                <code>{{ $demoPassword }}</code>
                <a href="{{ route('admin.login') }}">Admin</a>
            </li>
        </ul>
    </div>
</aside>
