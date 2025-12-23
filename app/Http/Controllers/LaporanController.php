<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    protected array $labels = [
        'per-kecamatan'           => 'Perusahaan Per Kecamatan',
        'per-kelurahan'           => 'Perusahaan Per Kelurahan',
        'per-sektor-usaha'        => 'Perusahaan Per Sektor Usaha',
        'per-status-perusahaan'   => 'Perusahaan Per Status',
    ];

    private function titleFromSlug(string $slug): string
    {
        return $this->labels[$slug] ?? ucfirst(str_replace('-', ' ', $slug));
    }

    private function groupFieldFor(string $slug): string
    {
        return match ($slug) {
            'per-kecamatan'         => 'kecamatan',
            'per-kelurahan'         => 'kelurahan',
            'per-sektor-usaha'      => 'sektor_usaha',
            'per-status-perusahaan' => 'status_perusahaan',
            default                 => 'kecamatan',
        };
    }

    private function fetchAll(): array
{
    $base = rtrim(url(''), '/');

    // --- Attempt 1: /api/data ---
    $r1 = Http::acceptJson()->get("{$base}/api/data");
    $j1 = $r1->ok() ? $r1->json() : null;

    $list = null;
    if (is_array($j1)) {
        // array berindeks: [ { data: [...] } ]
        $isList = function_exists('array_is_list') ? array_is_list($j1) : isset($j1[0]);
        if ($isList) {
            $list = $j1[0]['data'] ?? null;
        } else {
            // object: { message: "...", data: [...] }
            $list = $j1['data'] ?? null;
        }
    }

    // --- Attempt 2: /api/perusahaan (kalau attempt 1 tidak valid) ---
    if (!is_array($list)) {
        $r2 = Http::acceptJson()->get("{$base}/api/perusahaan");
        if ($r2->ok()) {
            $j2 = $r2->json();
            if (is_array($j2)) {
                $isList2 = function_exists('array_is_list') ? array_is_list($j2) : isset($j2[0]);
                $list = $isList2 ? ($j2[0]['data'] ?? null) : ($j2['data'] ?? null);
            }
        }
    }

    return is_array($list) ? $list : [];
}

    private function groupRowsBy(array $rows, string $by): array
    {
        $groups = [];
        foreach ($rows as $r) {
            $key = trim((string)($r[$by] ?? '')) ?: 'Tidak diketahui';
            $groups[$key] ??= [];
            $groups[$key][] = $r;
        }
        ksort($groups);
        return $groups;
    }

    /** PREVIEW di layar */
    public function preview(string $slug)
    {
        $title  = $this->titleFromSlug($slug);
        $by     = $this->groupFieldFor($slug);

        $rows   = $this->fetchAll();
        $groups = $this->groupRowsBy($rows, $by);

        $headers = ['Nama', 'Alamat', 'Kecamatan', 'Kelurahan', 'Sektor', 'Status', 'Total TK'];
        $built   = [];

        foreach ($groups as $name => $items) {
            $tableRows = array_map(function ($r) {
                return [
                    $r['nama'] ?? '-',
                    $r['alamat'] ?? '-',
                    $r['kecamatan'] ?? '-',
                    $r['kelurahan'] ?? '-',
                    $r['sektor_usaha'] ?? '-',
                    $r['status_perusahaan'] ?? '-',
                    (string)($r['total_workers'] ?? 0),
                ];
            }, $items);

            $built[] = [
                'title' => $name . ' — ' . count($items) . ' perusahaan',
                'table' => [
                    'headers' => $headers,
                    'rows'    => $tableRows,
                ],
            ];
        }

        return view('laporan.preview', [
            'title'  => $title,
            'slug'   => $slug,
            'groups' => $built,
        ]);
    }

    /** PRINT view */
    public function print(string $slug)
    {
        return $this->preview($slug);
    }

    /** DOWNLOAD PDF */
    public function download(string $slug)
    {
        $title  = $this->titleFromSlug($slug);
        $by     = $this->groupFieldFor($slug);

        $rows   = $this->fetchAll();
        $groups = $this->groupRowsBy($rows, $by);

        $headers = ['Nama', 'Alamat', 'Kecamatan', 'Kelurahan', 'Sektor', 'Status', 'Total TK'];
        $built   = [];

        foreach ($groups as $name => $items) {
            $tableRows = array_map(function ($r) {
                return [
                    $r['nama'] ?? '-',
                    $r['alamat'] ?? '-',
                    $r['kecamatan'] ?? '-',
                    $r['kelurahan'] ?? '-',
                    $r['sektor_usaha'] ?? '-',
                    $r['status_perusahaan'] ?? '-',
                    (string)($r['total_workers'] ?? 0),
                ];
            }, $items);

            $built[] = [
                'title' => $name . ' — ' . count($items) . ' perusahaan',
                'table' => [
                    'headers' => $headers,
                    'rows'    => $tableRows,
                ],
            ];
        }

        $pdf = Pdf::loadView('laporan.pdf', [
            'title'  => $title,
            'groups' => $built,
        ])->setPaper('a4', 'portrait');

        return $pdf->download(strtoupper($title).'.pdf');
    }
}
