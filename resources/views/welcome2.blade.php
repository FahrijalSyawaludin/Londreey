<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Londreey Notes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome2.css') }}">
</head>
<body>
    <div class="card-wrapper">
        <div class="card">
            <!-- Back Arrow Link inside the card -->
            <div class="back-arrow">
                <a href="{{ route('welcome1') }}">
                    &#8592; <!-- Left arrow symbol -->
                </a>
            </div>
            <div class="container">

                <div class="image-side">
                    <img src="/img/laundry-woman.png" alt="Londreey Logo">
                </div>
                <div class="text-side">
                    <h1>Selamat datang, Bunda!</h1>

                    @if (session('status'))
                        <div class="alert-success" style="color: green; font-weight: 600;">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="divider">Buat akun</div>
                    <a href="{{ route('register') }}" class="btn">Daftar</a>

                    <div class="divider">Sudah punya akun?</div>
                    <a href="{{ route('login') }}" class="btn">Masuk</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
