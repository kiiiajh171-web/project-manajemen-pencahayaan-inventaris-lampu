<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - LUMINA</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/lumina.css') }}" rel="stylesheet">
</head>
<body class="lumina-login">
<div class="lumina-login-page">
    <div class="lumina-login-card">
        <div class="lumina-login-brand">
            <x-lumina-logo :href="route('admin.login')" size="lg" />
        </div>

        <h1 class="lumina-login-title">Selamat datang kembali</h1>
        <p class="lumina-login-subtitle">Masuk ke sistem manajemen pencahayaan LUMINA</p>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.authenticate') }}" method="POST">
            @csrf
            <div class="lumina-field">
                <label class="form-label" for="login">Username atau Email</label>
                <input id="login" type="text" name="login" class="form-control" value="{{ old('login') }}" placeholder="nama pengguna atau email" required autofocus>
            </div>
            <div class="lumina-field">
                <label class="form-label" for="password">Password</label>
                <div class="input-group lumina-login-input">
                    <input id="password" type="password" name="password" class="form-control" placeholder="kata sandi" required>
                    <button class="btn lumina-login-toggle" type="button" id="togglePassword" aria-pressed="false" aria-label="Tampilkan kata sandi">
                        <svg class="lumina-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="2.8"/>
                        </svg>
                        <span id="togglePasswordLabel">Tampilkan</span>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn lumina-login-submit">Masuk</button>
        </form>

        <p class="lumina-login-footnote">LUMINA · Manajemen pencahayaan &amp; inventaris lampu</p>
    </div>
</div>
<script>
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordLabel = document.getElementById('togglePasswordLabel');

    togglePassword.addEventListener('click', () => {
        const visible = password.type === 'text';

        password.type = visible ? 'password' : 'text';
        togglePasswordLabel.textContent = visible ? 'Tampilkan' : 'Sembunyikan';
        togglePassword.setAttribute('aria-pressed', String(!visible));
        togglePassword.setAttribute('aria-label', visible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    });
</script>
</body>
</html>
