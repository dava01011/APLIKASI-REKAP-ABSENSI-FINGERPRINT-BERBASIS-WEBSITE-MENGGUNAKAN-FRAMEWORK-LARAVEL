<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sistem Absensi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2B2D42 0%, #1a1c2f 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
        }

        .welcome-container {
            max-width: 600px;
            width: 100%;
            padding: 2rem;
        }

        .logo {
            margin-bottom: 2rem;
        }

        .logo-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .app-name {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--success) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .welcome-message {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .feature {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 120px;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.8rem;
            font-size: 1.5rem;
            color: var(--primary);
        }

        .feature-text {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-enter {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: background-color 0.2s ease;
            border: 2px solid transparent;
        }

        .btn-enter:hover {
            background: var(--secondary);
        }

        .btn-enter:active {
            transform: scale(0.98);
            background: var(--secondary);
        }

        .footer {
            margin-top: 3rem;
            opacity: 0.7;
            font-size: 0.9rem;
        }

        /* Animasi minimal */
        .fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-container {
                padding: 1rem;
            }

            .logo-icon {
                font-size: 3rem;
            }

            .app-name {
                font-size: 2rem;
            }

            .welcome-message {
                font-size: 1rem;
            }

            .features {
                gap: 1.5rem;
            }

            .feature-icon {
                width: 60px;
                height: 60px;
                font-size: 1.3rem;
            }

            .btn-enter {
                padding: 0.9rem 1.8rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            .features {
                flex-direction: column;
                align-items: center;
                gap: 1.5rem;
            }

            .feature {
                flex-direction: row;
                max-width: 100%;
                gap: 1rem;
            }

            .feature-icon {
                margin-bottom: 0;
                flex-shrink: 0;
            }
        }
    </style>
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

        <a href="{{ url('/login') }}" class="btn-enter fade-in delay-2">
            <i class="fas fa-sign-in-alt"></i>
            Masuk ke Aplikasi
        </a>
    </div>

    <div class="footer fade-in delay-3">
        <p>&copy; 2025 SmartAbsen. Hak Cipta Dilindungi.</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const enterBtn = document.querySelector('.btn-enter');

            // Efek klik sederhana
            if (enterBtn) {
                enterBtn.addEventListener('click', function(e) {
                    // Hanya tambah efek tekan sederhana
                    this.style.transform = 'scale(0.98)';

                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            }
        });
    </script>
</body>
</html>
