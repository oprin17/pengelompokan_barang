@extends('layouts.app')

@section('title', 'Dashboard - Waroeng Jersey')

@section('content')
<div class="container py-4">
    <!-- Selamat Datang -->
    <div class="welcome-section mb-4">
        <h4 class="fw-bold text-primary">Selamat Datang, {{ Auth::user()->name }}!</h4>
        <p class="text-muted">Sistem Pengelompokan Stok Barang dengan Algoritma K-Means</p>
    </div>

    <!-- Ringkasan Data -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-boxes fa-2x text-primary mb-3"></i>
                    <h2 class="fw-bold">{{ $totalBarang }}</h2>
                    <p class="text-muted mb-0">Total Barang</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-warehouse fa-2x text-success mb-3"></i>
                    <h2 class="fw-bold">{{ number_format($totalStokAwal, 0, ',', '.') }}</h2>
                    <p class="text-muted mb-0">Total Stok Awal</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-2x text-warning mb-3"></i>
                    <h2 class="fw-bold">{{ number_format($totalStokKeluar, 0, ',', '.') }}</h2>
                    <p class="text-muted mb-0">Total Terjual</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-chart-pie fa-2x text-info mb-3"></i>
                    <h2 class="fw-bold">
                        @if($clusterData['cluster1'] + $clusterData['cluster2'] + $clusterData['cluster3'] > 0)
                            {{ $clusterData['cluster1'] + $clusterData['cluster2'] + $clusterData['cluster3'] }}
                        @else
                            -
                        @endif
                    </h2>
                    <p class="text-muted mb-0">Telah Tercluster</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Hasil Clustering Ringkasan (jika sudah ada) -->
    @if($clusterData['cluster1'] + $clusterData['cluster2'] + $clusterData['cluster3'] > 0)
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-danger bg-opacity-10">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                    <h3 class="fw-bold text-danger">{{ $clusterData['cluster1'] }}</h3>
                    <p class="mb-0">Kurang Laris (C1)</p>
                    <small class="text-muted">Perlu strategi promosi</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning bg-opacity-10">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-2x text-warning mb-3"></i>
                    <h3 class="fw-bold text-warning">{{ $clusterData['cluster2'] }}</h3>
                    <p class="mb-0">Cukup Laris (C2)</p>
                    <small class="text-muted">Pertahankan stok</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <i class="fas fa-star fa-2x text-success mb-3"></i>
                    <h3 class="fw-bold text-success">{{ $clusterData['cluster3'] }}</h3>
                    <p class="mb-0">Paling Laris (C3)</p>
                    <small class="text-muted">Prioritas restock</small>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Langkah Cepat & Informasi -->
    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-bold"><i class="fas fa-rocket me-2 text-primary"></i>Langkah Cepat</h5>
                </div>
                <div class="card-body pt-0 px-4 pb-4">
                    <ol class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-database text-primary me-2"></i> 1. Kelola data barang di menu <strong>Data Barang</strong></li>
                        <li class="mb-2"><i class="fas fa-bullseye text-primary me-2"></i> 2. Pilih 3 centroid awal di menu <strong>K-Means</strong></li>
                        <li class="mb-2"><i class="fas fa-play text-primary me-2"></i> 3. Klik <strong>Proses Clustering</strong> untuk menjalankan K-Means</li>
                        <li class="mb-2"><i class="fas fa-chart-bar text-primary me-2"></i> 4. Lihat hasil dan rekomendasi di menu <strong>Hasil Cluster</strong></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-bold"><i class="fas fa-info-circle me-2 text-info"></i>Tentang Aplikasi</h5>
                </div>
                <div class="card-body pt-0 px-4 pb-4">
                    <p>Aplikasi ini menggunakan algoritma <strong>K-Means Clustering</strong> untuk mengelompokkan stok barang menjadi 3 kategori:</p>
                    <ul>
                        <li><strong class="text-danger">Kurang Laris</strong> (overstock) → hentikan restock, promosi</li>
                        <li><strong class="text-warning">Cukup Laris</strong> → pertahankan stok, pantau rutin</li>
                        <li><strong class="text-success">Paling Laris</strong> → prioritas restock, jaga ketersediaan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection