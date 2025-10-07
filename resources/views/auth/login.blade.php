<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - Londreey Notes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <!-- Back Arrow Link inside the card -->
            <div class="back-arrow">
                <a href="{{ route('welcome2') }}">
                    &#8592; <!-- Left arrow symbol -->
                </a>
            </div>

            <!-- Logo centered inside the card -->
            <div class="logo-container">
                <img src="/img/londreey-logo.png" alt="Logo Londreey Notes" class="auth-logo">
            </div>

            <div class="auth-title">Masuk Akun</div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Input -->
                <input type="email" name="email" placeholder="Email" class="auth-input" value="{{ old('email') }}" required>
                @error('email')
                    <div class="input-error">{{ $message }}</div>
                @enderror

                <!-- Password Input -->
                <input type="password" name="password" placeholder="Password" class="auth-input" required>
                @error('password')
                    <div class="input-error">{{ $message }}</div>
                @enderror

                <!-- Remember Me Checkbox -->
                <div class="auth-remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="auth-button">Masuk</button>
            </form>

            <!-- Forgot Password Link -->
            <div class="auth-footer">
                <a href="{{ route('password.request') }}" class="auth-link">Lupa kata sandi?</a>
            </div>
        </div>
    </div>
</body>
</html>
