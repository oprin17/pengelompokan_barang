<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BarangImport;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::orderBy('kode')->paginate(10);
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|unique:barang,kode',
            'nama' => 'required|string',
            'stok_awal' => 'required|integer',
            'stok_keluar' => 'required|integer',
            'sisa_stok' => 'required|integer',
            'tingkat_penjualan' => 'required|numeric',
        ]);

        Barang::create($request->all());
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit($kode)
    {
        $barang = Barang::findOrFail($kode);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $kode)
    {
        $request->validate([
            'nama' => 'required|string',
            'stok_awal' => 'required|integer',
            'stok_keluar' => 'required|integer',
            'sisa_stok' => 'required|integer',
            'tingkat_penjualan' => 'required|numeric',
        ]);

        $barang = Barang::findOrFail($kode);
        $barang->update($request->only(['nama','stok_awal','stok_keluar','sisa_stok','tingkat_penjualan']));
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diupdate.');
    }

    public function destroy($kode)
    {
        $barang = Barang::findOrFail($kode);
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Data barang dihapus.');
    }

    // Import data barang dari file Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new BarangImport, $request->file('file'));

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diimport.');
    }
}