<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiClient;
use Illuminate\Support\Facades\Http;

class PerusahaanController extends Controller
{
    public function __construct(private ApiClient $api) {}

    public function index(Request $req)
    {
        $apiTrace = []; // buat mode debug
        $perusahaan = null;

        try {
            // 1) coba /api/data lebih dulu
            $base = url('');
            $res1 = Http::timeout(15)->acceptJson()->get("{$base}/api/data");
            $apiTrace[] = [
                'endpoint' => "{$base}/api/data",
                'status'   => $res1->status(),
                'ok'       => $res1->ok(),
                'body'     => $req->boolean('debug') ? $res1->json() : '(hidden)',
            ];

            $json1 = $res1->ok() ? $res1->json() : null;
            if (is_array($json1)) {
                $perusahaan = array_is_list($json1)
                    ? ($json1[0]['data'] ?? null)
                    : ($json1['data'] ?? null);
            }

            // 2) fallback: ambil dari ApiClient (/api/perusahaan)
            if (empty($perusahaan) || !is_array($perusahaan)) {
                $perusahaan = $this->api->perusahaanList();
            }

            // 3) pastikan array
            if (!is_array($perusahaan)) $perusahaan = [];

            // debug?
            if ($req->boolean('debug')) {
                return view('perusahaan.index', compact('perusahaan', 'apiTrace'));
            }

            return view('perusahaan.index', compact('perusahaan'));
        } catch (\Throwable $e) {
            $apiError = $e->getMessage();
            return view('perusahaan.index', compact('apiError'))->with('perusahaan', []);
        }
    }

    /** Alias untuk route /perusahaan/{id}/detail */
    public function detail(int $id)
    {
        return $this->show($id);
    }

    /** Tampilkan detail 1 perusahaan (ambil dari API) */
    public function show(int $id)
    {
        $row = $this->api->perusahaanShow($id);
        if (!$row) {
            return redirect()->route('perusahaan.index')->with('error', 'Data tidak ditemukan');
        }
        $perusahaan = $row;

        // SESUAIKAN dengan lokasi file blade kamu:
        // return view('detail_perusahaan', compact('perusahaan'));
        return view('perusahaan.detail_perusahaan', compact('perusahaan'));
    }

    public function tambah()
    {
        $kecamatanList = config('wilayah.kecamatanList');
        $sektorList    = config('wilayah.sektorList');
        $statusList    = config('wilayah.statusList');
        return view('perusahaan.tambah', compact('kecamatanList','sektorList','statusList'));
    }

    public function store(Request $request)
    {
        $payload = $request->all();
        foreach (['wni_pria','wni_wanita','wna_pria','wna_wanita'] as $k) {
            $payload[$k] = (int)($payload[$k] ?? 0);
        }
        try {
            $this->api->perusahaanStore($payload);
            return redirect()->route('perusahaan.index')->with('success', 'Data berhasil disimpan via API');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        $perusahaan = $this->api->perusahaanShow($id);
        if (!$perusahaan) {
            return redirect()->route('perusahaan.index')->with('error', 'Data tidak ditemukan');
        }
        $kecamatanList = config('wilayah.kecamatanList');
        $sektorList    = config('wilayah.sektorList');
        $statusList    = config('wilayah.statusList');
        $kelurahanList = [];
        return view('perusahaan.edit', compact('perusahaan','kecamatanList','kelurahanList','sektorList','statusList'));
    }

    public function update(Request $request, int $id)
    {
        $payload = $request->all();
        foreach (['wni_pria','wni_wanita','wna_pria','wna_wanita'] as $k) {
            if (array_key_exists($k, $payload)) {
                $payload[$k] = (int)($payload[$k] ?? 0);
            }
        }
        try {
            $this->api->perusahaanUpdate($id, $payload);
            return redirect()->route('perusahaan.index')->with('success', 'Data berhasil diupdate via API');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->api->perusahaanDelete($id);
            return redirect()->route('perusahaan.index')->with('success', 'Data berhasil dihapus via API');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
