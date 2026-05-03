@extends('layouts.app')

@section('title', 'K-Means Clustering - Waroeng Jersey')

@section('content')
<div class="card-modern">
    <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <i class="fas fa-chart-line me-2 fa-lg"></i> 
            <strong>Pengelompokan Stok dengan K-Means</strong>
        </div>
        <div>
            <!-- Tombol Proses Clustering dengan loading -->
            <a id="btn-proses" href="{{ route('proses.clustering') }}" class="btn btn-success btn-sm rounded-pill shadow-sm">
                <i class="fas fa-play me-1"></i> Proses Clustering
            </a>
            <!-- Tombol Reset Centroid -->
            <form action="{{ route('reset.centroid') }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm rounded-pill shadow-sm ms-2" onclick="return confirm('Yakin ingin mereset semua centroid dan hasil clustering?')">
                    <i class="fas fa-trash-alt me-1"></i> Reset Centroid
                </button>
            </form>
        </div>
    </div>
    <div class="p-4">
        @if($centroids->count())
            <div class="alert alert-info rounded-4 mb-4">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Centroid yang dipilih saat ini:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($centroids as $c)
                        <li><strong>{{ $c->kode_barang }}</strong> (SA: {{ number_format($c->sa, 6) }}, SK: {{ number_format($c->sk, 6) }}, ST: {{ number_format($c->st, 6) }}, TP: {{ number_format($c->tp, 6) }})</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pilih.centroid') }}" class="row g-4">
            @csrf
            <div class="row">
                @for($i = 1; $i <= 3; $i++)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3"><i class="fas fa-dot-circle text-primary me-2"></i>Centroid {{ $i }}</h6>
                                <select name="kode_barang[]" class="form-select rounded-pill" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $b)
                                        <option value="{{ $b->kode }}">{{ $b->kode }} - {{ $b->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                    <i class="fas fa-save me-2"></i> Simpan Centroid
                </button>
            </div>
        </form>

        @if($centroids->count())
            <hr class="my-4">
            <div class="mt-4">
                <h6 class="fw-bold"><i class="fas fa-chart-simple me-2"></i>Centroid Tersimpan</h6>
                <div class="table-responsive">
                    <table class="table-custom table">
                        <thead>
                            <tr><th>Centroid</th><th>Kode</th><th>SA (norm)</th><th>SK (norm)</th><th>ST (norm)</th><th>TP (norm)</th></tr>
                        </thead>
                        <tbody>
                            @foreach($centroids as $idx => $c)
                                <tr>
                                    <td><span class="badge bg-primary rounded-pill px-3 py-2">Centroid {{ $idx+1 }}</span></td>
                                    <td>{{ $c->kode_barang }}</td>
                                    <td>{{ number_format($c->sa, 6) }}</td>
                                    <td>{{ number_format($c->sk, 6) }}</td>
                                    <td>{{ number_format($c->st, 6) }}</td>
                                    <td>{{ number_format($c->tp, 6) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnProses = document.getElementById('btn-proses');
        if (btnProses) {
            btnProses.addEventListener('click', function(e) {
                btnProses.classList.add('disabled');
                btnProses.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
            });
        }
    });
</script>
@endpush

@endsection