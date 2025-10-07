<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Londreey Notes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="auth-container">

            <!-- Back Arrow Link inside the card -->
            <div class="back-arrow">
                <a href="{{ route('welcome2') }}">
                    &#8592; <!-- Left arrow symbol -->
                </a>
            </div>

            <!-- Logo -->
            <img src="/img/londreey-logo.png" alt="Londreey Logo" class="auth-logo">

            <!-- Judul -->
            <h1 class="auth-title">Daftar Akun</h1>

            @if (session('status'))
                <div class="alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <input type="text" name="name" placeholder="Nama Lengkap" class="auth-input" value="{{ old('name') }}" required autocomplete="name">
                @error('name')
                    <div class="input-error">{{ $message }}</div>
                @enderror

                <input type="email" name="email" placeholder="Email" class="auth-input" value="{{ old('email') }}" required autocomplete="email">
                @error('email')
                    <div class="input-error">{{ $message }}</div>
                @enderror

                <input type="text" name="username" placeholder="Username" class="auth-input" value="{{ old('username') }}" required autocomplete="username">
                @error('username')
                    <div class="input-error">{{ $message }}</div>
                @enderror

                <input type="password" name="password" placeholder="Kata Sandi" class="auth-input" required autocomplete="new-password">
                @error('password')
                    <div class="input-error">{{ $message }}</div>
                @enderror

                <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi" class="auth-input" required autocomplete="new-password">
                @error('password_confirmation')
                    <div class="input-error">{{ $message }}</div>
                @enderror


                <button type="submit" class="auth-button">Daftar</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <span>Sudah punya akun? </span>
                <a href="{{ route('login') }}" style="color: #0A2B7E; font-weight: 600; text-decoration: none;">Masuk</a>
            </div>
        </div>
    </div>
</body>
</html>
