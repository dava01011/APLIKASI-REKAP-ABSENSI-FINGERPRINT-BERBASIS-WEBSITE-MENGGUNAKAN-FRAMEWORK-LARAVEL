<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sistem Absensi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="welcome.css">
</head>
<body>
    <div class="welcome-container">
        <div class="logo fade-in">
            <div class="logo-icon">
                <i class="fas fa-fingerprint"></i>
            </div>
            <h1 class="app-name">SmartAbsen</h1>
        </div>

        <p class="welcome-message fade-in delay-1">
            Sistem absensi modern untuk sekolah dan institusi pendidikan.
            Kelola kehadiran dengan mudah dan efisien.
        </p>

        <div class="features">
            <div class="feature fade-in delay-1">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="feature-text">Absensi Real-time</div>
            </div>
            <div class="feature fade-in delay-2">
                <div class="feature-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div class="feature-text">Laporan Detail</div>
            </div>
            <div class="feature fade-in delay-3">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="feature-text">Notifikasi</div>
            </div>
        </div>

        <a href="/dashboard" class="btn-enter fade-in delay-2">
            <i class="fas fa-sign-in-alt"></i>
            Masuk ke Aplikasi
        </a>
    </div>

    <div class="footer fade-in delay-3">
        <p>&copy; 2023 SmartAbsen. Hak Cipta Dilindungi.</p>
    </div>

    <script>
        // Animasi untuk elemen
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.fade-in');

            animatedElements.forEach(el => {
                el.style.opacity = 0;
            });

            setTimeout(function() {
                animatedElements.forEach(el => {
                    el.style.opacity = 1;
                });
            }, 100);
        });
    </script>
</body>
</html>
