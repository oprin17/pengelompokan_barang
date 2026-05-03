<?php

namespace App\Http\Controllers;

use App\Models\Proses;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function cetak()
    {
        $proses = Proses::orderBy('cluster')->orderBy('kode_barang')->get();
        $data = [
            'cluster1' => $proses->where('cluster', 1),
            'cluster2' => $proses->where('cluster', 2),
            'cluster3' => $proses->where('cluster', 3),
        ];
        $pdf = Pdf::loadView('laporan.pdf', $data);
        return $pdf->download('hasil-clustering-stok.pdf');
    }
}