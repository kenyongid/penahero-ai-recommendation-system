<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Penahero</title>
    @include('layouts.favicon')
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Instrument+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-login.css') }}">
</head>
<body class="storefront admin-login">
    <main class="login-card" aria-labelledby="login-title">
        <a class="brand-logo" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Penahero">
        </a>
        <h1 id="login-title">Masuk admin</h1>
        <p class="muted">Kelola koleksi dan pesanan Penahero.</p>

        @if(session('error'))
            <p class="form-error" role="alert">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <label for="login-email">Email</label>
            <input id="login-email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required
                @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror>
            @error('email')<p id="login-email-error" class="form-error">{{ $message }}</p>@enderror

            <label for="login-password">Kata sandi</label>
            <div class="login-password">
                <input id="login-password" type="password" name="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror>
                <button type="button" aria-label="Tampilkan kata sandi" aria-controls="login-password" aria-pressed="false" hidden>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="2.5"/>
                        <path class="login-eye-slash" d="m4 4 16 16"/>
                    </svg>
                </button>
            </div>
            @error('password')<p id="login-password-error" class="form-error">{{ $message }}</p>@enderror

            <label class="login-remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>

            <button type="submit" class="shop-button">Masuk ke dashboard</button>
        </form>

        <a class="text-link" href="{{ route('home') }}">Kembali ke toko</a>
    </main>
    <script>
        const password = document.getElementById('login-password');
        const toggle = document.querySelector('.login-password button');
        toggle.hidden = false;

        toggle.addEventListener('click', () => {
            const showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(showPassword));
        });
    </script>
</body>
</html>
