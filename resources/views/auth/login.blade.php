@extends('auth.layout')
@section('title', 'Sign in')
@section('content')
    @php
        $demoGuest = config('demo.guest_email');
        $demoPassword = config('demo.password');
    @endphp
    <h1>Welcome back</h1>
    <p class="lead">Sign in to manage your stays.</p>

    <aside class="hms-demo-creds" role="note">
        <strong>Working demo login</strong>
        <span>Email: <code>{{ $demoGuest }}</code></span>
        <span>Password: <code>{{ $demoPassword }}</code></span>
        <span class="text-muted" style="font-size:13px">Use the button below — ignore any saved browser password.</span>
    </aside>

    <form method="POST" action="{{ route('login') }}" novalidate id="demo-login-form" autocomplete="off">
        @csrf
        <div class="field">
            <label for="login">Email, username or phone</label>
            <input type="text" name="login" id="login" value="{{ old('login', $demoGuest) }}" required autofocus autocomplete="off" placeholder="{{ $demoGuest }}" @error('login') aria-invalid="true" @enderror>
            @error('login')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <div class="pw">
                <input type="text" name="password" id="password" value="{{ old('password', $demoPassword) }}" required autocomplete="off" @error('password') aria-invalid="true" @enderror>
                <button type="button" aria-pressed="true">Hide</button>
            </div>
            @error('password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="row-split">
            <label class="check"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Keep me signed in</label>
            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button type="submit" class="btn">Sign in with demo account</button>
    </form>
    <p class="alt">New here? <a href="{{ route('register') }}">Create an account</a></p>
    <script>
        (function () {
            var email = @json($demoGuest);
            var password = @json($demoPassword);
            var form = document.getElementById('demo-login-form');
            if (form) {
                form.addEventListener('submit', function () {
                    document.getElementById('login').value = email;
                    document.getElementById('password').value = password;
                });
            }
        })();
    </script>
@endsection
