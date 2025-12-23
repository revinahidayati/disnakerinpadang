<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ApiController extends Controller
{
    /** Deteksi kolom primary key untuk tabel perusahaan */
    private function pk(): ?string
    {
        static $pk = null;
        if ($pk !== null) return $pk;

        // 1) Coba baca dari MySQL PRIMARY
        try {
            $keys = DB::select("SHOW KEYS FROM `perusahaan` WHERE Key_name = 'PRIMARY'");
            if (!empty($keys) && !empty($keys[0]->Column_name)) {
                return $pk = $keys[0]->Column_name;
            }
        } catch (\Throwable $e) {}

        // 2) Fallback urutan umum
        if (Schema::hasColumn('perusahaan', 'id_perusahaan')) return $pk = 'id_perusahaan';
        if (Schema::hasColumn('perusahaan', 'id'))            return $pk = 'id';

        // 3) Tidak ada PK yang dikenali
        return $pk = null;
    }

    /** =============== LIST ===============  GET /api/data  &  GET /api/perusahaan */
    public function index()
    {
        $pk = $this->pk();

        $q = DB::table('perusahaan');
        if ($pk && Schema::hasColumn('perusahaan', $pk)) {
            $q->orderByDesc($pk);
        }

        $rows = $q->get();

        // Ubah ke array dan sematkan alias 'id' agar front-end tetap pakai $p['id']
        $data = [];
        foreach ($rows as $r) {
            $a = (array) $r;
            if ($pk && isset($a[$pk])) {
                $a['id'] = $a[$pk];
            }
            $data[] = $a;
        }

        return response()->json([
            'message' => 'OK',
            'data'    => $data,
        ]);
    }

    /** =============== SHOW ===============  GET /api/perusahaan/{key} */
    public function show($key)
    {
        $pk  = $this->pk() ?: 'id';
        $row = DB::table('perusahaan')->where($pk, $key)->first();
        if (!$row) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        $a = (array) $row;
        if ($pk && isset($a[$pk])) $a['id'] = $a[$pk];

        return response()->json(['message' => 'OK', 'data' => $a]);
    }

   /** =============== STORE ===============  POST /api/perusahaan  (legacy: POST /api/store) */
public function store(Request $request)
{
    // Validasi semua kolom
    $validated = $request->validate([
        'nama'              => ['required','string','max:500'],
        'alamat'            => ['required','string'],
        'kecamatan'         => ['required','string','max:100'],
        'kelurahan'         => ['required','string','max:100'],
        'sektor_usaha'      => ['required','string','max:150'],
        'status_perusahaan' => ['required','string','max:100'],

        // gender
        'wni_pria'   => ['required','integer','min:0'],
        'wni_wanita' => ['required','integer','min:0'],
        'wna_pria'   => ['required','integer','min:0'],
        'wna_wanita' => ['required','integer','min:0'],

        // pendidikan WNI
        'wni_sd' => ['sometimes','integer','min:0'],
        'wni_smp'=> ['sometimes','integer','min:0'],
        'wni_smu'=> ['sometimes','integer','min:0'],
        'wni_d3' => ['sometimes','integer','min:0'],
        'wni_s1' => ['sometimes','integer','min:0'],
        'wni_s2' => ['sometimes','integer','min:0'],
        'wni_s3' => ['sometimes','integer','min:0'],

        // pendidikan WNA
        'wna_sd' => ['sometimes','integer','min:0'],
        'wna_smp'=> ['sometimes','integer','min:0'],
        'wna_smu'=> ['sometimes','integer','min:0'],
        'wna_d3' => ['sometimes','integer','min:0'],
        'wna_s1' => ['sometimes','integer','min:0'],
        'wna_s2' => ['sometimes','integer','min:0'],
        'wna_s3' => ['sometimes','integer','min:0'],
    ]);

    // pastikan key pendidikan ada → default 0
    $eduKeys = ['wni_sd','wni_smp','wni_smu','wni_d3','wni_s1','wni_s2','wni_s3',
                'wna_sd','wna_smp','wna_smu','wna_d3','wna_s1','wna_s2','wna_s3'];
    foreach ($eduKeys as $k) {
        $validated[$k] = (int)($validated[$k] ?? 0);
    }

    // Hitung total dari gender
    $validated['total_workers'] =
        (int)$validated['wni_pria'] + (int)$validated['wni_wanita'] +
        (int)$validated['wna_pria'] + (int)$validated['wna_wanita'];

    // Cek keseimbangan pendidikan vs gender/total
    $sumWniEdu = $validated['wni_sd'] + $validated['wni_smp'] + $validated['wni_smu'] +
                 $validated['wni_d3'] + $validated['wni_s1'] + $validated['wni_s2'] + $validated['wni_s3'];
    $sumWnaEdu = $validated['wna_sd'] + $validated['wna_smp'] + $validated['wna_smu'] +
                 $validated['wna_d3'] + $validated['wna_s1'] + $validated['wna_s2'] + $validated['wna_s3'];
    $sumEdu = $sumWniEdu + $sumWnaEdu;

    $sumWniGender = (int)$validated['wni_pria'] + (int)$validated['wni_wanita'];
    $sumWnaGender = (int)$validated['wna_pria'] + (int)$validated['wna_wanita'];

    if ($sumWniEdu !== $sumWniGender || $sumWnaEdu !== $sumWnaGender || $sumEdu !== $validated['total_workers']) {
        return response()->json([
            'message' => 'Total pendidikan tidak seimbang',
            'detail'  => [
                'tenaga_kerja' => $validated['total_workers'],
                'pendidikan_total' => $sumEdu,
                'wni_gender' => $sumWniGender, 'wni_pendidikan' => $sumWniEdu,
                'wna_gender' => $sumWnaGender, 'wna_pendidikan' => $sumWnaEdu,
            ],
        ], 422);
    }

    // Simpan
    $newId = DB::table('perusahaan')->insertGetId($validated);

    $pk  = $this->pk() ?: 'id_perusahaan';
    $row = DB::table('perusahaan')->where($pk, $newId)->first();

    $a = (array)$row;
    if ($pk && isset($a[$pk])) $a['id'] = $a[$pk];

    return response()->json(['message' => 'Created', 'data' => $a], 201);
}

/** =============== UPDATE ===============  PUT /api/perusahaan/{key} */
public function update(Request $request, $key)
{
    $pk  = $this->pk() ?: 'id';
    $row = DB::table('perusahaan')->where($pk, $key)->first();
    if (!$row) return response()->json(['message' => 'Data tidak ditemukan'], 404);

    $validated = $request->validate([
        'nama'              => ['sometimes','string','max:500'],
        'alamat'            => ['sometimes','string'],
        'kecamatan'         => ['sometimes','string','max:100'],
        'kelurahan'         => ['sometimes','string','max:100'],
        'sektor_usaha'      => ['sometimes','string','max:150'],
        'status_perusahaan' => ['sometimes','string','max:100'],

        'wni_pria'   => ['sometimes','integer','min:0'],
        'wni_wanita' => ['sometimes','integer','min:0'],
        'wna_pria'   => ['sometimes','integer','min:0'],
        'wna_wanita' => ['sometimes','integer','min:0'],

        'wni_sd' => ['sometimes','integer','min:0'],
        'wni_smp'=> ['sometimes','integer','min:0'],
        'wni_smu'=> ['sometimes','integer','min:0'],
        'wni_d3' => ['sometimes','integer','min:0'],
        'wni_s1' => ['sometimes','integer','min:0'],
        'wni_s2' => ['sometimes','integer','min:0'],
        'wni_s3' => ['sometimes','integer','min:0'],

        'wna_sd' => ['sometimes','integer','min:0'],
        'wna_smp'=> ['sometimes','integer','min:0'],
        'wna_smu'=> ['sometimes','integer','min:0'],
        'wna_d3' => ['sometimes','integer','min:0'],
        'wna_s1' => ['sometimes','integer','min:0'],
        'wna_s2' => ['sometimes','integer','min:0'],
        'wna_s3' => ['sometimes','integer','min:0'],
    ]);

    // Default 0 utk key pendidikan yang tidak terkirim
    $eduKeys = ['wni_sd','wni_smp','wni_smu','wni_d3','wni_s1','wni_s2','wni_s3',
                'wna_sd','wna_smp','wna_smu','wna_d3','wna_s1','wna_s2','wna_s3'];
    foreach ($eduKeys as $k) {
        if (array_key_exists($k, $validated)) {
            $validated[$k] = (int)$validated[$k];
        }
    }

    // Jika ada perubahan gender → hitung ulang total
    if (array_intersect(array_keys($validated), ['wni_pria','wni_wanita','wna_pria','wna_wanita'])) {
        $wni_pria   = (int)($validated['wni_pria']   ?? $row->wni_pria);
        $wni_wanita = (int)($validated['wni_wanita'] ?? $row->wni_wanita);
        $wna_pria   = (int)($validated['wna_pria']   ?? $row->wna_pria);
        $wna_wanita = (int)($validated['wna_wanita'] ?? $row->wna_wanita);
        $validated['total_workers'] = $wni_pria + $wni_wanita + $wna_pria + $wna_wanita;
    }

    // Cek keseimbangan (pakai nilai terbaru yang ada + existing row untuk yang tidak dikirim)
    $get = function($k) use ($validated, $row) { return (int)($validated[$k] ?? $row->$k ?? 0); };
    $sumWniEdu = $get('wni_sd') + $get('wni_smp') + $get('wni_smu') + $get('wni_d3') + $get('wni_s1') + $get('wni_s2') + $get('wni_s3');
    $sumWnaEdu = $get('wna_sd') + $get('wna_smp') + $get('wna_smu') + $get('wna_d3') + $get('wna_s1') + $get('wna_s2') + $get('wna_s3');

    $sumWniGender = $get('wni_pria') + $get('wni_wanita');
    $sumWnaGender = $get('wna_pria') + $get('wna_wanita');
    $totalWorkers = (int)($validated['total_workers'] ?? $row->total_workers);

    if ($sumWniEdu !== $sumWniGender || $sumWnaEdu !== $sumWnaGender || ($sumWniEdu + $sumWnaEdu) !== $totalWorkers) {
        return response()->json([
            'message' => 'Total pendidikan tidak seimbang',
            'detail'  => [
                'tenaga_kerja' => $totalWorkers,
                'pendidikan_total' => $sumWniEdu + $sumWnaEdu,
                'wni_gender' => $sumWniGender, 'wni_pendidikan' => $sumWniEdu,
                'wna_gender' => $sumWnaGender, 'wna_pendidikan' => $sumWnaEdu,
            ],
        ], 422);
    }

    DB::table('perusahaan')->where($pk, $key)->update($validated);
    $newRow = DB::table('perusahaan')->where($pk, $key)->first();

    $a = (array)$newRow;
    if ($pk && isset($a[$pk])) $a['id'] = $a[$pk];

    return response()->json(['message' => 'Updated', 'data' => $a]);
}

    /** =============== DELETE ===============  DELETE /api/perusahaan/{key} */
    public function destroy($key)
    {
        $pk  = $this->pk() ?: 'id';
        $row = DB::table('perusahaan')->where($pk, $key)->first();
        if (!$row) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        DB::table('perusahaan')->where($pk, $key)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
