@extends('layouts.app')
@section('content')
    <h2>Edit Barang</h2>
    <form action="{{ route('barang.update', $barang->kode) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" value="{{ $barang->kode }}" class="form-control" disabled>
        </div>
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="{{ $barang->nama }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Stok Awal</label>
            <input type="number" name="stok_awal" value="{{ $barang->stok_awal }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Stok Keluar</label>
            <input type="number" name="stok_keluar" value="{{ $barang->stok_keluar }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Sisa Stok</label>
            <input type="number" name="sisa_stok" value="{{ $barang->sisa_stok }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tingkat Penjualan (%)</label>
            <input type="number" step="0.01" name="tingkat_penjualan" value="{{ $barang->tingkat_penjualan }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection