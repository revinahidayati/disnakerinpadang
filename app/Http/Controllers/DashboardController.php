<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $base = url('');
        $res  = Http::get("{$base}/api/data");

        $json = $res->json();
        $rows = is_array($json) ? ($json[0]['data'] ?? []) : ($json['data'] ?? []);

        $totalPerusahaan = count($rows);

        // Agregasi per kecamatan untuk bar chart vertikal
        $perKecamatan = [];
        foreach ($rows as $r) {
            $k = $r['kecamatan'] ?? 'Tidak diketahui';
            $perKecamatan[$k] = ($perKecamatan[$k] ?? 0) + 1;
        }
        ksort($perKecamatan);

        // Komposisi sektor (pie / bar)
        $perSektor = [];
        foreach ($rows as $r) {
            $s = $r['sektor_usaha'] ?? 'Tidak diketahui';
            $perSektor[$s] = ($perSektor[$s] ?? 0) + 1;
        }
        ksort($perSektor);

        // (opsional) perusahaan bulan ini jika kolom created_at ada
        $bulanIni = 0;
        $now = now();
        foreach ($rows as $r) {
            if (!empty($r['created_at'])) {
                $t = \Illuminate\Support\Carbon::parse($r['created_at']);
                if ($t->isSameMonth($now)) $bulanIni++;
            }
        }

        return view('dashboard', compact(
            'totalPerusahaan',
            'perKecamatan',
            'perSektor',
            'bulanIni'
        ));
    }
}
