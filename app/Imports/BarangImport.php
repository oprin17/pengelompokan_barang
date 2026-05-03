<?php

namespace App\Imports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BarangImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Barang([
            'kode' => $row['kode'],
            'nama' => $row['nama'],
            'stok_awal' => $row['stok_awal'],
            'stok_keluar' => $row['stok_keluar'],
            'sisa_stok' => $row['sisa_stok'],
            'tingkat_penjualan' => $row['tingkat_penjualan'],
        ]);
    }
}