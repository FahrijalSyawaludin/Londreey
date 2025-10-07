<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome - Londreey</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome1.css') }}">
</head>
<body>
    <header class="header">
        <img src="/img/londreey-logo.png" alt="Londreey Logo" class="logo">
        <nav class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#services">Layanan</a>
            <a href="#benefits">Fitur</a>
            <a href="#steps">Panduan</a>
            <a href="{{ route('welcome2') }}">Login</a>
        </nav>        
    </header>

    <main class="main-content">
        <section id="beranda" class="hero">
            <h1>Kelola Laundry Tanpa Ribet Lagi!</h1>
            <p>Lupakan pencatatan manual. Dengan aplikasi ini, semua tercatat rapi dan bisnis berjalan lancar.</p>
            <a href="{{ route('welcome2') }}" class="btn-primary">Sudah punya akun? Masuk</a>
        </section>

        <section class="about" id="tentang">            
            <div class="about-container">
                <div class="about-image">
                    <img src="/img/kotor.png" alt="Ilustrasi tumpukan baju" class="about-img">
                </div>
                <div class="about-text">
                    <h2>Tentang Londreey</h2>
                    <p>Londreey adalah aplikasi web pencatatan laundry yang dirancang khusus untuk pemilik usaha laundry agar lebih mudah mengelola transaksi, pelanggan, dan operasional harian.</p>
                    <p>Dengan Londreey, pemilik laundry dapat mencatat pesanan, memantau status pencucian, mengelola keuangan, serta menyimpan data pelanggan dalam satu platform yang praktis dan efisien. Tak perlu lagi repot mencatat manual—cukup gunakan Londreey untuk mengoptimalkan bisnis laundry Anda dengan lebih rapi dan profesional!</p>
                </div>
            </div>
        </section>        

        <section id="services" class="hero services">
            <h2>Layanan Laundry Terbaik untuk Kebutuhan Anda</h2>
            <div class="service-cards">
                <div class="card">
                    <img src="/img/baju.png" alt="Pakaian" onerror="this.src='/img/default.png'">
                    <span>Pakaian</span>
                </div>
                <div class="card">
                    <img src="/img/sepatu.png" alt="Sepatu" onerror="this.src='/img/default.png'">
                    <span>Sepatu</span>
                </div>
                <div class="card">
                    <img src="/img/selimut.png" alt="Selimut" onerror="this.src='/img/default.png'">
                    <span>Selimut</span>
                </div>
                <div class="card">
                    <img src="/img/sprei.png" alt="Sprei" onerror="this.src='/img/default.png'">
                    <span>Sprei</span>
                </div>
                <div class="card">
                    <img src="/img/boneka.png" alt="Boneka" onerror="this.src='/img/default.png'">
                    <span>Boneka</span>
                </div>
                <div class="card">
                    <img src="/img/tas.png" alt="Tas" onerror="this.src='/img/default.png'">
                    <span>Tas</span>
                </div>
            </div>
        </section>              

        <section id="benefits" class="benefits">
            <h2>Keuntungan Aplikasi Londreey</h2>
            <div class="benefit-items">
                <div>
                    <img src="/img/mudah.png" alt="Mudah Digunakan">
                    <h3>Mudah Digunakan</h3>
                    <p>Antarmuka sederhana dan mudah dipahami bahkan oleh pemula.</p>
                </div>
                <div>
                    <img src="/img/org.png" alt="Pencatatan Praktis">
                    <h3>Pencatatan Praktis</h3>
                    <p>Catat pesanan pelanggan, status pembayaran, dan notifikasi hanya dalam beberapa klik.</p>
                </div>
                <div>
                    <img src="/img/notifikasi.png" alt="Notifikasi Pengingat">
                    <h3>Notifikasi Pengingat</h3>
                    <p>Ingatkan pelanggan saat laundry selesai atau mendekati waktu pengambilan.</p>
                </div>
            </div>
        </section>

        <section id="steps" class="steps">
            <h2>Cara Menggunakan Aplikasi</h2>
            <div class="step-list">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <p>Daftar atau Masuk Akun</p>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <p>Input Data Pelanggan</p>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <p>Kelola Pesanan Laundry</p>
                </div>
                <div class="step-item">
                    <div class="step-number">4</div>
                    <p>Pantau Keuangan & Notifikasi</p>
                </div>
                <div class="step-item">
                    <div class="step-number">5</div>
                    <p>Cetak Nota & Selesaikan Transaksi</p>
                </div>
            </div>
        </section>
        
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="/img/londreey-logo.png" alt="Londreey Logo" class="footer-logo">
                <strong>LONDREEY NOTES</strong>
                <p>Aplikasi pencatatan laundry yang praktis & efisien. Catat pesanan, pantau status, dan kelola pembayaran dalam satu platform digital.</p>
            </div>
            <div class="footer-info">
                <h4>Dibuat Oleh</h4>
                <p>Aisyah Putri Nuraini & Adinda Alif Viya</p>
                <p>© 2025 Londreey Notes. All rights reserved.</p>
            </div>
        </div>
    </footer>        

</body>
</html>
