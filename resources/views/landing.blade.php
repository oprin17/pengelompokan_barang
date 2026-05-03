<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waroeng Jersey - Pengelompokan Stok Barang</title>
    <!-- Google Fonts & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2f6 100%);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-landing {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            background: linear-gradient(135deg, #1f5e7a, #2c7da0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-link {
            font-weight: 500;
            color: #2c3e50;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #1f5e7a;
        }

        /* Hero Section */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, rgba(44,125,160,0.05) 0%, rgba(31,94,122,0.1) 100%);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/images/toko.jpg') center/cover no-repeat;
            opacity: 0.15;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 40px 20px;
            animation: fadeInUp 1s ease-out;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #1f5e7a, #2c7da0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #4a5b6e;
            max-width: 700px;
            margin: 0 auto 2rem;
            line-height: 1.6;
        }

        .btn-custom {
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 10px;
        }

        .btn-primary-custom {
            background: linear-gradient(105deg, #2c7da0, #1f5e7a);
            border: none;
            color: white;
            box-shadow: 0 8px 20px rgba(31, 94, 122, 0.3);
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            background: linear-gradient(105deg, #3587a8, #266b8a);
            box-shadow: 0 12px 25px rgba(31, 94, 122, 0.4);
        }

        .btn-outline-custom {
            border: 2px solid #2c7da0;
            background: transparent;
            color: #1f5e7a;
        }

        .btn-outline-custom:hover {
            background: rgba(44,125,160,0.1);
            transform: translateY(-3px);
        }

        /* Feature Section */
        .features {
            padding: 80px 0;
            background: #ffffff;
        }

        .feature-card {
            background: white;
            border-radius: 28px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(44,125,160,0.1);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: rgba(44,125,160,0.2);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(145deg, #eef2f6, #e2e8f0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: #2c7da0;
        }

        .feature-title {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #1e293b;
        }

        .feature-desc {
            color: #6c7a8a;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Footer */
        .footer {
            background: #1e293b;
            color: #cbd5e1;
            padding: 40px 0;
            text-align: center;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            .hero-subtitle {
                font-size: 1rem;
            }
            .btn-custom {
                padding: 10px 24px;
                margin: 0 5px;
            }
            .feature-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-landing sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-tshirt me-2"></i> Waroeng Jersey
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container hero-content">
            <h1 class="hero-title">Pengelompokan Stok Barang<br>dengan Algoritma K-Means</h1>
            <p class="hero-subtitle">
                Optimalkan pengelolaan stok jersey dan perlengkapan olahraga di Waroeng Jersey. Identifikasi produk kurang laris, cukup laris, dan paling laris dengan metode clustering modern.
            </p>
            <div>
                <a href="{{ route('login') }}" class="btn btn-custom btn-primary-custom">
                    <i class="fas fa-chart-line me-2"></i> Mulai Analisis
                </a>
                <a href="#features" class="btn btn-custom btn-outline-custom">
                    <i class="fas fa-info-circle me-2"></i> Pelajari lebih lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Feature Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #1f5e7a;">Mengapa Aplikasi Ini?</h2>
                <p class="text-muted">Sistem pendukung keputusan berbasis data untuk manajemen stok yang efisien</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h5 class="feature-title">Analisis Otomatis</h5>
                        <p class="feature-desc">Proses clustering menggunakan algoritma K-Means untuk mengelompokkan stok secara otomatis.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h5 class="feature-title">Manajemen Stok</h5>
                        <p class="feature-desc">Identifikasi produk yang menumpuk (overstock) dan yang cepat habis (out of stock).</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="feature-title">Rekomendasi Strategis</h5>
                        <p class="feature-desc">Dapatkan saran prioritas restock, promosi, dan pengendalian stok berdasarkan hasil cluster.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Waroeng Jersey. Dibangun dengan <i class="fas fa-heart text-danger"></i> untuk pengelolaan stok yang lebih baik.</p>
            <p class="small">STMIK Triguna Dharma - Sistem Informasi</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>