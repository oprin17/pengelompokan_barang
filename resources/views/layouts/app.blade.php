<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Waroeng Jersey - K-Means Clustering')</title>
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
            min-height: 100vh;
        }

        /* Navbar Modern */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
            border-bottom: 1px solid rgba(44, 125, 160, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #1f5e7a, #2c7da0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: #2c3e50;
            transition: 0.2s;
            margin: 0 6px;
            border-radius: 30px;
            padding: 8px 18px;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(44, 125, 160, 0.1);
            color: #1f5e7a;
        }

        .navbar-nav .nav-link i {
            margin-right: 6px;
            font-size: 0.9rem;
        }

        .btn-logout-nav {
            background: linear-gradient(105deg, #e74c3c, #c0392b);
            border: none;
            padding: 6px 18px;
            border-radius: 30px;
            color: white !important;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-logout-nav:hover {
            transform: translateY(-1px);
            background: linear-gradient(105deg, #c0392b, #a93226);
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);
        }

        /* Main Container */
        .main-content {
            padding: 30px 20px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Card Style */
        .card-modern {
            background: #ffffff;
            border-radius: 28px;
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }

        .card-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .card-header-custom {
            background: rgba(44, 125, 160, 0.05);
            border-bottom: 1px solid rgba(44, 125, 160, 0.1);
            padding: 18px 24px;
            font-weight: 600;
            color: #1f5e7a;
        }

        /* Table Style */
        .table-custom {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .table-custom thead th {
            background: #f1f5f9;
            color: #1e293b;
            font-weight: 600;
            padding: 14px 12px;
            border-bottom: 2px solid #e2e8f0;
            font-size: 0.9rem;
        }

        .table-custom tbody tr {
            transition: background 0.2s;
        }

        .table-custom tbody tr:hover {
            background: #f8fafc;
        }

        .table-custom td {
            padding: 12px;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f7;
        }

        .btn-action {
            padding: 6px 14px;
            border-radius: 30px;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-action i {
            margin-right: 4px;
        }

        /* Pagination */
        .pagination-custom {
            margin-top: 25px;
            justify-content: flex-end;
        }

        .pagination-custom .page-link {
            border-radius: 30px;
            margin: 0 3px;
            color: #1f5e7a;
            border: 1px solid #e2e8f0;
        }

        .pagination-custom .page-item.active .page-link {
            background: #2c7da0;
            border-color: #2c7da0;
            color: white;
        }

        /* Import Excel area */
        .import-card {
            background: #f8fafc;
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        @media (max-width: 768px) {
            .navbar-nav {
                margin-top: 12px;
            }
            .main-content {
                padding: 20px 15px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-boxes me-2"></i> Waroeng Jersey
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('barang.index') }}">
                        <i class="fas fa-database"></i> Data Barang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kmeans.index') }}">
                        <i class="fas fa-chart-line"></i> K-Means
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kmeans.hasil') }}">
                        <i class="fas fa-chart-pie"></i> Hasil Cluster
                    </a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link btn-logout-nav" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-pill shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-pill shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>