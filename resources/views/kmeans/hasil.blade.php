@extends('layouts.app')

@section('title', 'Hasil Clustering - Waroeng Jersey')

@section('content')
<div class="card-modern">
    <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <i class="fas fa-chart-pie me-2 fa-lg"></i>
            <strong>Hasil Pengelompokan Stok Barang</strong>
        </div>
        <div>
            <a href="{{ route('cetak.laporan') }}" class="btn btn-outline-primary btn-sm rounded-pill shadow-sm" target="_blank">
                <i class="fas fa-print"></i> Cetak PDF
            </a>
        </div>
    </div>
    <div class="p-4">

        @if($iterasiDetail)
            <div class="alert alert-secondary rounded-4 mb-4">
                <i class="fas fa-info-circle me-2"></i> Proses clustering telah selesai dengan konvergensi pada iterasi ke-{{ count($iterasiDetail) }}.
            </div>
        @endif

        <!-- CHART SECTION -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="fw-bold text-center mb-3"><i class="fas fa-chart-bar me-2"></i>Jumlah Produk per Cluster</h6>
                        <canvas id="barChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="fw-bold text-center mb-3"><i class="fas fa-chart-pie me-2"></i>Proporsi Cluster</h6>
                        <canvas id="pieChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
<!-- ========================================== -->
<!-- Card Evaluasi Kualitas Cluster (BCV, WCV, dll) -->
<!-- ========================================== -->
@if(isset($bcv) && isset($wcv) && isset($rasio) && isset($jumlahIterasi))
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i>Evaluasi Kualitas Cluster</h5>
    </div>
    <div class="card-body pt-0 px-4 pb-4">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="border rounded-3 p-3">
                    <small class="text-muted">BCV (Jarak Antar Cluster)</small>
                    <h4 class="fw-bold text-primary">{{ is_numeric($bcv) ? number_format($bcv, 4) : $bcv }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded-3 p-3">
                    <small class="text-muted">WCV (Kekompakan Cluster)</small>
                    <h4 class="fw-bold text-warning">{{ is_numeric($wcv) ? number_format($wcv, 4) : $wcv }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded-3 p-3">
                    <small class="text-muted">Rasio BCV / WCV</small>
                    <h4 class="fw-bold text-success">{{ is_numeric($rasio) ? number_format($rasio, 6) : $rasio }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded-3 p-3">
                    <small class="text-muted">Jumlah Iterasi</small>
                    <h4 class="fw-bold text-info">{{ $jumlahIterasi }}</h4>
                </div>
            </div>
        </div>
        <div class="mt-3 small text-muted text-center">
            * BCV = Between-Cluster Variation (semakin besar semakin baik), WCV = Within-Cluster Variation (semakin kecil semakin baik), Rasio = BCV / WCV (semakin tinggi kualitas cluster semakin baik)
        </div>
    </div>
</div>
@endif
        <!-- Cluster 1 -->
        <div class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-exclamation-triangle me-1"></i> Cluster 1</span>
                <span class="text-muted small">Kurang Laris</span>
            </div>
            <div class="table-responsive">
                <table class="table-custom table table-sm">
                    <thead>
                        <tr><th>Kode</th><th>Nama Barang</th><th>Jarak (Min)</th><th>Cluster</th></tr>
                    </thead>
                    <tbody>
                        @forelse($cluster1 as $item)
                            <tr>
                                <td>{{ $item->kode_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ number_format($item->distance, 6) }}</td>
                                <td><span class="badge bg-danger-subtle text-danger">{{ $item->cluster }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Cluster 2 -->
        <div class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-warning rounded-pill px-3 py-2"><i class="fas fa-chart-line me-1"></i> Cluster 2</span>
                <span class="text-muted small">Cukup Laris</span>
            </div>
            <div class="table-responsive">
                <table class="table-custom table table-sm">
                    <thead>
                        <tr><th>Kode</th><th>Nama Barang</th><th>Jarak (Min)</th><th>Cluster</th></tr>
                    </thead>
                    <tbody>
                        @forelse($cluster2 as $item)
                            <tr>
                                <td>{{ $item->kode_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ number_format($item->distance, 6) }}</td>
                                <td><span class="badge bg-warning-subtle text-warning">{{ $item->cluster }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Cluster 3 -->
        <div class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-star me-1"></i> Cluster 3</span>
                <span class="text-muted small">Paling Laris</span>
            </div>
            <div class="table-responsive">
                <table class="table-custom table table-sm">
                    <thead>
                        <tr><th>Kode</th><th>Nama Barang</th><th>Jarak (Min)</th><th>Cluster</th></tr>
                    </thead>
                    <tbody>
                        @forelse($cluster3 as $item)
                            <tr>
                                <td>{{ $item->kode_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ number_format($item->distance, 6) }}</td>
                                <td><span class="badge bg-success-subtle text-success">{{ $item->cluster }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rekomendasi -->
        <div class="alert alert-success rounded-4 mt-5 border-0 shadow-sm" role="alert">
            <h5 class="fw-bold mb-3"><i class="fas fa-lightbulb me-2"></i>Rekomendasi Strategis Berdasarkan Cluster</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 bg-light">
                        <div class="card-body">
                            <span class="badge bg-danger mb-2">Cluster 1 – Kurang Laris</span>
                            <p class="small">Produk dengan penjualan rendah dan stok menumpuk.<br>
                            <strong class="text-danger">Potensi overstock tinggi.</strong></p>
                            <ul class="small mb-0">
                                <li>Hentikan sementara <em>restock</em></li>
                                <li>Lakukan promosi (bundling/diskon)</li>
                                <li>Evaluasi kelayakan produk</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 bg-light">
                        <div class="card-body">
                            <span class="badge bg-warning mb-2">Cluster 2 – Cukup Laris</span>
                            <p class="small">Permintaan stabil, stok seimbang.<br>
                            <strong class="text-warning">Pengelolaan rutin diperlukan.</strong></p>
                            <ul class="small mb-0">
                                <li>Pertahankan stok ideal</li>
                                <li>Pantau setiap 2 minggu</li>
                                <li>Gunakan data historis untuk prediksi</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 bg-light">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">Cluster 3 – Paling Laris</span>
                            <p class="small">Penjualan tinggi, stok cepat habis.<br>
                            <strong class="text-success">Risiko out of stock.</strong></p>
                            <ul class="small mb-0">
                                <li>Prioritaskan <em>restock</em> cepat</li>
                                <li>Jalin kerja sama erat dengan supplier</li>
                                <li>Pastikan ketersediaan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('kmeans.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Pemilihan Centroid
            </a>
            <a href="{{ route('cetak.laporan') }}" class="btn btn-primary rounded-pill" target="_blank">
                <i class="fas fa-download"></i> Download Laporan PDF
            </a>
        </div>
    </div>
</div>
<div class="alert alert-secondary rounded-4 mt-3 text-center small">
    <i class="fas fa-check-circle text-success me-1"></i> Penelitian ini berhasil mengidentifikasi produk berpotensi overstock/out of stock dan memberikan rekomendasi strategis.
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cluster1 = {{ $cluster1->count() }};
        const cluster2 = {{ $cluster2->count() }};
        const cluster3 = {{ $cluster3->count() }};
        const total = cluster1 + cluster2 + cluster3;

        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Kurang Laris (C1)', 'Cukup Laris (C2)', 'Paling Laris (C3)'],
                datasets: [{
                    label: 'Jumlah Produk',
                    data: [cluster1, cluster2, cluster3],
                    backgroundColor: ['#FFB3BA', '#FFDFBA', '#BAFFC9'],
                    borderColor: ['#E57373', '#FFB74D', '#81C784'],
                    borderWidth: 1,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { callbacks: { label: (ctx) => `${ctx.raw} produk` } }
                },
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Jumlah Produk' } },
                    x: { title: { display: true, text: 'Cluster' } }
                }
            }
        });

        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: ['Kurang Laris (C1)', 'Cukup Laris (C2)', 'Paling Laris (C3)'],
                datasets: [{
                    data: [cluster1, cluster2, cluster3],
                    backgroundColor: ['#FFB3BA', '#FFDFBA', '#BAFFC9'],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${ctx.raw} produk (${((ctx.raw/total)*100).toFixed(1)}%)` } }
                }
            }
        });
    });
</script>
@endpush
@endsection