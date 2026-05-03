@extends('layouts.app')

@section('title', 'Data Barang - Waroeng Jersey')

@section('content')
<div class="card-modern">
    <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <i class="fas fa-boxes me-2 fa-lg"></i> 
            <strong>Manajemen Data Barang</strong>
        </div>
        <div>
            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm rounded-pill shadow-sm">
                <i class="fas fa-plus-circle"></i> Tambah Barang
            </a>
        </div>
    </div>
    <div class="p-4">
        <!-- Form Import Excel -->
        <div class="import-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-file-excel fa-2x text-success"></i>
                        <div>
                            <h6 class="mb-0 fw-semibold">Import Data Barang</h6>
                            <p class="text-muted small mb-0">Upload file Excel (format .xlsx, .xls, .csv) dengan kolom: kode, nama, stok_awal, stok_keluar, sisa_stok, tingkat_penjualan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3 mt-md-0">
                    <form action="{{ route('barang.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                        @csrf
                        <input type="file" name="file" class="form-control form-control-sm rounded-pill" accept=".xlsx, .xls, .csv" required>
                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill">
                            <i class="fas fa-upload"></i> Import
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Data Barang -->
        <div class="table-responsive">
            <table class="table-custom table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Stok Awal</th>
                        <th>Stok Keluar</th>
                        <th>Sisa Stok</th>
                        <th>Tingkat Penjualan (%)</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ number_format($item->stok_awal, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->stok_keluar, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->sisa_stok, 0, ',', '.') }}</td>
                        <td>{{ $item->tingkat_penjualan }}%</td>
                        <td class="text-center">
                            <a href="{{ route('barang.edit', $item->kode) }}" class="btn btn-sm btn-action btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('barang.destroy', $item->kode) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-action btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus barang {{ $item->nama }}?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-database fa-2x mb-2 d-block"></i> Belum ada data barang. Silakan tambah atau import.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            {{ $barang->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection