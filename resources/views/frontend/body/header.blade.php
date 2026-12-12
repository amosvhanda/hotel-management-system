@php
    $setting = App\Models\SiteSetting::current();
    $publicPhone = $setting->publicPhone();
    $tel = $publicPhone ? preg_replace('/[^0-9+]/', '', $publicPhone) : null;
@endphp

{{-- Quiet top line: address + real phone + account. Demo placeholder numbers stay hidden. --}}
<header class="top-header top-header-bg">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-4 pr-0 hms-tb-tagline">
                @if ($setting->tagline)
                    <p class="hms-topline">{{ $setting->tagline }}</p>
                @endif
            </div>

            <div class="col-lg-7 col-md-8 col-12">
                <div class="header-right">
                    <ul>
                        @if ($setting->address)
                            <li class="hms-tb-address">
                                <i class='bx bx-map-pin' aria-hidden="true"></i>
                                <a href="{{ route('contact.us') }}">{{ $setting->address }}</a>
                            </li>
                        @endif
                        @if ($publicPhone)
                            <li class="hms-tb-phone">
                                <i class='bx bx-phone-call' aria-hidden="true"></i>
                                <a href="tel:{{ $tel }}" aria-label="Call {{ $publicPhone }}">{{ $publicPhone }}</a>
                            </li>
                        @endif

                        @auth
                            <li class="hms-tb-account">
                                <i class='bx bx-user' aria-hidden="true"></i>
                                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}">My Account</a>
                            </li>
                            <li class="hms-tb-secondary">
                                <i class='bx bx-log-out' aria-hidden="true"></i>
                                <a href="{{ Auth::user()->role === 'admin' ? route('admin.logout') : route('user.logout') }}">Logout</a>
                            </li>
                        @else
                            <li class="hms-tb-account">
                                <i class='bx bx-log-in' aria-hidden="true"></i>
                                <a href="{{ route('login') }}">Sign in</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
