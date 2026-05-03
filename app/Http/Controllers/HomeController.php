<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Proses;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Data untuk dashboard
        $totalBarang = Barang::count();
        $totalStokAwal = Barang::sum('stok_awal');
        $totalStokKeluar = Barang::sum('stok_keluar');

        // Jika sudah pernah clustering, tampilkan jumlah per cluster
        $cluster1 = Proses::where('cluster', 1)->count();
        $cluster2 = Proses::where('cluster', 2)->count();
        $cluster3 = Proses::where('cluster', 3)->count();

        // Data untuk grafik sederhana (opsional)
        $clusterData = [
            'cluster1' => $cluster1,
            'cluster2' => $cluster2,
            'cluster3' => $cluster3,
        ];

        return view('home', compact('totalBarang', 'totalStokAwal', 'totalStokKeluar', 'clusterData'));
    }
}