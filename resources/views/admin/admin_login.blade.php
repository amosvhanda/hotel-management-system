@php
    $site = App\Models\SiteSetting::current();
    $cover = App\Models\Room::whereNotNull('image')->latest()->value('image');
    $demoAdmin = config('demo.admin_email');
    $demoPassword = config('demo.password');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.favicons', ['iconSite' => $site])
    <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT@9..144,300;9..144,400&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('hms-tokens.css') }}?v=2" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/hms-admin.css') }}?v=2" rel="stylesheet">
	<link href="{{ asset('backend/assets/css/hms-admin-premium.css') }}?v=5" rel="stylesheet" />
	@include('partials.theme-vars')
    <title>Staff Sign In | {{ $site->name }}</title>
</head>

<body>
    <div class="hms-auth">
        <div class="hms-auth-side" style="background-image:url('{{ $cover ? url('upload/roomimg/' . $cover) : '' }}')">
            <span class="badge bg-light text-dark mb-3 align-self-start">Staff portal</span>
            <h1>{{ $site->name }}</h1>
            <p>Manage bookings, rooms, guests and payments in one place.</p>
        </div>

        <div class="hms-auth-form">
            <div class="inner">
                <div class="mb-4">
                    <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" style="max-height:44px" class="mb-3">
                    <h3 class="fw-bold mb-1">Welcome back</h3>
                    <p class="text-secondary mb-0">Sign in with your staff account.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                <div class="alert alert-success border mb-3" role="note">
                    <strong class="d-block mb-1">Working demo login</strong>
                    <span class="d-block">Email: <code>{{ $demoAdmin }}</code></span>
                    <span class="d-block">Password: <code>{{ $demoPassword }}</code></span>
                    <span class="d-block small text-muted mt-1">Use the button below — do not rely on a saved browser password.</span>
                </div>

                <form method="POST" action="{{ route('login') }}" class="row g-3" id="demo-login-form" autocomplete="off">
                    @csrf
                    <div class="col-12">
                        <label for="login" class="form-label">Email, username or phone</label>
                        <input type="text" name="login" id="login" value="{{ old('login', $demoAdmin) }}" autofocus autocomplete="off"
                               class="form-control @error('login') is-invalid @enderror" placeholder="{{ $demoAdmin }}">
                        @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group" id="show_hide_password">
                            <input type="text" name="password" id="password" value="{{ old('password', $demoPassword) }}" autocomplete="off"
                                   class="form-control border-end-0 @error('password') is-invalid @enderror" placeholder="{{ $demoPassword }}">
                            <a href="javascript:;" class="input-group-text bg-transparent" aria-label="Hide password"><i class="bx bx-show"></i></a>
                        </div>
                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>
                    <div class="col-12 d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" id="demo-sign-in">
                            <i class="bx bx-lock-open-alt"></i> Sign in with demo account
                        </button>
                    </div>
                </form>

                <p class="text-secondary small mt-4 mb-0">
                    <a href="{{ route('home') }}"><i class="bx bx-arrow-back"></i> Back to website</a>
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('backend/assets/js/jquery.min.js') }}"></script>
    <script>
        (function () {
            var email = @json($demoAdmin);
            var password = @json($demoPassword);
            var form = document.getElementById('demo-login-form');
            form.addEventListener('submit', function () {
                document.getElementById('login').value = email;
                document.getElementById('password').value = password;
            });
            $('#show_hide_password a').on('click', function (e) {
                e.preventDefault();
                var input = $('#show_hide_password input');
                var icon = $('#show_hide_password i');
                var hide = input.attr('type') === 'text';
                input.attr('type', hide ? 'password' : 'text');
                icon.toggleClass('bx-show', hide).toggleClass('bx-hide', !hide);
            });
        })();
    </script>
</body>
</html>
