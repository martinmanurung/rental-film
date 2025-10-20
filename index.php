<?php
// index.php
// Halaman utama / Landing Page CinePam
// Tampilan awal sebelum user login/register

session_start();

// Cek apakah user sudah login
if (isset($_SESSION['user_id'])) {
    // Redirect ke dashboard sesuai role
    if ($_SESSION['role'] === 'admin') {
        header('Location: views/admin/dashboard.php');
    } else {
        header('Location: views/user/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CinePam - Platform rental film online terbaik dengan koleksi film terlengkap">
    <title>CinePam - Rental Film Online</title>
    <link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>
    <!-- Header / Navigation -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">CinePam</div>
            <div class="nav-buttons">
                <a href="views/login.php" class="btn btn-outline">Masuk</a>
                <a href="views/register.php" class="btn btn-primary">Daftar Gratis</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Nikmati Film Favorit Kapan Saja, Di Mana Saja</h1>
            <p class="hero-subtitle">
                Ribuan film berkualitas siap menemani waktu santaimu. 
                Sewa film favorit dengan mudah dan nikmati pengalaman menonton tanpa batas.
            </p>
            <div class="hero-buttons">
                <a href="views/register.php" class="btn btn-primary btn-large">Mulai Sekarang</a>
                <a href="views/login.php" class="btn btn-outline btn-large">Sudah Punya Akun?</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <h2 class="section-title">Kenapa Memilih CinePam?</h2>
            <p class="section-subtitle">Platform rental film online terpercaya dengan berbagai keunggulan</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎬</div>
                    <h3 class="feature-title">Koleksi Film Lengkap</h3>
                    <p class="feature-description">
                        Ribuan film dari berbagai genre, mulai dari action, drama, comedy, hingga sci-fi. 
                        Selalu update dengan film-film terbaru.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3 class="feature-title">Harga Terjangkau</h3>
                    <p class="feature-description">
                        Sewa film dengan harga yang sangat terjangkau. Nikmati film berkualitas tanpa perlu 
                        mengeluarkan biaya mahal.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Akses Cepat & Mudah</h3>
                    <p class="feature-description">
                        Proses penyewaan yang simpel dan cepat. Cukup beberapa klik, film favorit siap kamu tonton 
                        kapan saja.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3 class="feature-title">Multi Platform</h3>
                    <p class="feature-description">
                        Akses dari berbagai perangkat, baik smartphone, tablet, maupun laptop. 
                        Pengalaman menonton yang optimal di semua device.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h3 class="feature-title">Aman & Terpercaya</h3>
                    <p class="feature-description">
                        Data dan transaksi kamu dijamin aman dengan sistem keamanan terbaik. 
                        Privasi terjaga dengan baik.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3 class="feature-title">Rekomendasi Personal</h3>
                    <p class="feature-description">
                        Dapatkan rekomendasi film sesuai dengan preferensi dan histori tontonan kamu. 
                        Temukan film baru yang pasti kamu suka.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <div class="cta-content">
            <h2 class="cta-title">Siap Memulai Petualangan Film?</h2>
            <p class="cta-description">
                Daftar sekarang dan dapatkan akses ke ribuan film berkualitas. 
                Gratis untuk pendaftaran, bayar hanya saat menyewa!
            </p>
            <a href="views/register.php" class="btn btn-white btn-large">Daftar Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">CinePam</div>
            <p class="footer-text">
                © <?= date('Y') ?> CinePam. Platform Rental Film Online Terpercaya.
            </p>
            <p class="footer-text" style="margin-top: 8px; font-size: 12px;">
                Dibuat dengan ❤️ sebagai proyek tugas akhir kelompok
            </p>
        </div>
    </footer>

    <script>
        // Smooth scroll untuk anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to header
        let lastScroll = 0;
        const header = document.querySelector('.header');
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll <= 0) {
                header.style.boxShadow = 'none';
            } else {
                header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.3)';
            }
            
            lastScroll = currentScroll;
        });
    </script>
</body>
</html>
