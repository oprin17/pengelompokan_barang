<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Centroid;
use App\Models\Proses;
use Illuminate\Http\Request;

class KMeansController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        $centroids = Centroid::all();
        return view('kmeans.index', compact('barang', 'centroids'));
    }

    // Menyimpan centroid awal (nilai normalisasi)
    public function pilihCentroid(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|array|size:3',
            'kode_barang.*' => 'exists:barang,kode',
        ]);

        Centroid::truncate();

        foreach ($request->kode_barang as $kode) {
            $barang = Barang::where('kode', $kode)->first();
            if ($barang) {
                Centroid::create([
                    'kode_barang' => $barang->kode,
                    'sa' => $barang->sa_norm,
                    'sk' => $barang->sk_norm,
                    'st' => $barang->st_norm,
                    'tp' => $barang->tp_norm,
                ]);
            }
        }

        return redirect()->route('kmeans.index')->with('success', 'Centroid awal berhasil dipilih!');
    }

    // Proses clustering K-Means
    public function prosesClustering()
    {
        // Ambil data barang dengan nilai normalisasi
        $data = Barang::select('kode', 'nama', 'sa_norm as sa', 'sk_norm as sk', 'st_norm as st', 'tp_norm as tp')
                       ->orderBy('kode')
                       ->get();

        $centroids = Centroid::orderBy('id')->get();

        if ($centroids->count() != 3) {
            return redirect()->route('kmeans.index')->withErrors('Harap pilih 3 centroid terlebih dahulu!');
        }

        // Siapkan array centroid
        $centroidValues = [];
        foreach ($centroids as $c) {
            $centroidValues[] = [
                (float) $c->sa,
                (float) $c->sk,
                (float) $c->st,
                (float) $c->tp,
            ];
        }

        // Siapkan array data
        $normalizedData = [];
        foreach ($data as $item) {
            $normalizedData[] = [
                'kode' => $item->kode,
                'nama' => $item->nama,
                'sa' => (float) $item->sa,
                'sk' => (float) $item->sk,
                'st' => (float) $item->st,
                'tp' => (float) $item->tp,
            ];
        }

        // Iterasi K-Means
        $maxIterasi = 10;
        $clusters = [];
        $iterasiDetail = [];

        for ($iterasi = 1; $iterasi <= $maxIterasi; $iterasi++) {
            $assignments = [];
            foreach ($normalizedData as $key => $item) {
                $distances = [];
                foreach ($centroidValues as $idx => $cent) {
                    $jarak = sqrt(
                        pow($item['sa'] - $cent[0], 2) +
                        pow($item['sk'] - $cent[1], 2) +
                        pow($item['st'] - $cent[2], 2) +
                        pow($item['tp'] - $cent[3], 2)
                    );
                    $distances[$idx] = $jarak;
                }
                $cluster = array_keys($distances, min($distances))[0];
                $assignments[$key] = [
                    'cluster' => $cluster,
                    'jarak' => $distances[$cluster],
                ];
            }

            $iterasiDetail[$iterasi] = $assignments;

            // Hitung centroid baru
            $newCentroids = [];
            for ($c = 0; $c < count($centroidValues); $c++) {
                $anggota = array_filter($assignments, function ($val) use ($c) {
                    return $val['cluster'] == $c;
                });
                if (count($anggota) > 0) {
                    $sum = [0,0,0,0];
                    foreach ($anggota as $key => $val) {
                        $sum[0] += $normalizedData[$key]['sa'];
                        $sum[1] += $normalizedData[$key]['sk'];
                        $sum[2] += $normalizedData[$key]['st'];
                        $sum[3] += $normalizedData[$key]['tp'];
                    }
                    $newCentroids[$c] = [
                        $sum[0] / count($anggota),
                        $sum[1] / count($anggota),
                        $sum[2] / count($anggota),
                        $sum[3] / count($anggota),
                    ];
                } else {
                    $newCentroids[$c] = $centroidValues[$c];
                }
            }

            // Cek konvergensi
            $perubahan = false;
            foreach ($assignments as $key => $val) {
                $oldCluster = $clusters[$key]['cluster'] ?? null;
                if ($oldCluster !== $val['cluster']) {
                    $perubahan = true;
                    break;
                }
            }
            $clusters = $assignments;
            $centroidValues = $newCentroids;

            if (!$perubahan) {
                break;
            }
        }

        // Simpan hasil akhir
        Proses::truncate();
        foreach ($assignments as $key => $val) {
            $barang = $data[$key];
            Proses::create([
                'kode_barang' => $barang->kode,
                'nama_barang' => $barang->nama,
                'distance' => $val['jarak'],
                'cluster' => $val['cluster'] + 1,
            ]);
        }

        // Simpan detail iterasi ke session
        session(['iterasi_detail' => $iterasiDetail]);

        return redirect()->route('kmeans.hasil');
    }

    // Menampilkan hasil clustering
    public function hasilClustering()
    {
        $proses = Proses::orderBy('cluster')->orderBy('kode_barang')->get();
        $cluster1 = $proses->where('cluster', 1);
        $cluster2 = $proses->where('cluster', 2);
        $cluster3 = $proses->where('cluster', 3);

        $iterasiDetail = session('iterasi_detail', []);

        // Hitung BCV, WCV, Rasio, dan Jumlah Iterasi
        $centroids = Centroid::orderBy('id')->get();
        $jumlahIterasi = count($iterasiDetail);

        if ($centroids->count() == 3 && $proses->count() > 0) {
            // Ambil nilai centroid akhir (dari tabel centroid)
            $c1 = [$centroids[0]->sa, $centroids[0]->sk, $centroids[0]->st, $centroids[0]->tp];
            $c2 = [$centroids[1]->sa, $centroids[1]->sk, $centroids[1]->st, $centroids[1]->tp];
            $c3 = [$centroids[2]->sa, $centroids[2]->sk, $centroids[2]->st, $centroids[2]->tp];

            // Hitung jarak antar centroid (BCV)
            $jarak12 = sqrt(pow($c1[0]-$c2[0],2) + pow($c1[1]-$c2[1],2) + pow($c1[2]-$c2[2],2) + pow($c1[3]-$c2[3],2));
            $jarak13 = sqrt(pow($c1[0]-$c3[0],2) + pow($c1[1]-$c3[1],2) + pow($c1[2]-$c3[2],2) + pow($c1[3]-$c3[3],2));
            $jarak23 = sqrt(pow($c2[0]-$c3[0],2) + pow($c2[1]-$c3[1],2) + pow($c2[2]-$c3[2],2) + pow($c2[3]-$c3[3],2));
            $bcv = $jarak12 + $jarak13 + $jarak23;

            // Hitung WCV (jumlah kuadrat distance dari semua data)
            $wcv = 0;
            foreach ($proses as $item) {
                $wcv += pow($item->distance, 2);
            }

            $rasio = ($wcv != 0) ? $bcv / $wcv : 0;
        } else {
            $bcv = $wcv = $rasio = '-';
        }

        return view('kmeans.hasil', compact('cluster1', 'cluster2', 'cluster3', 'iterasiDetail', 'bcv', 'wcv', 'rasio', 'jumlahIterasi'));
    }

    public function resetCentroid()
    {
        \App\Models\Centroid::truncate();
        \App\Models\Proses::truncate();
        session()->forget('iterasi_detail');

        return redirect()->route('kmeans.index')->with('success', 'Centroid dan hasil clustering telah direset. Silakan pilih centroid baru.');
    }
}