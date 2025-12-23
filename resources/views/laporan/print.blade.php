{{-- resources/views/laporan/print.blade.php — Sinkron dengan PDF --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>{{ $reportTitle ?? ($title ?? 'Laporan') }} — Cetak</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    /* ---- Ukuran & font ---- */
    @page { size: A4 portrait; margin: 14mm; }
    html,body{ padding:0; margin:0; }
    body{
      font-family:"DejaVu Sans", Arial, Helvetica, sans-serif;
      font-size:10px; line-height:1.38; color:#111;
      background:#fff;
    }
    .page{ width:210mm; margin:0 auto; }

    /* === KOP TANPA KOTAK (sama seperti PDF) === */
    .kop-wrap{ margin:2px 0 6px; }
    .kop{ width:100%; border-collapse:collapse; }
    .kop td{ padding:0; border:none; vertical-align:middle; }
    .kop .left{ width:70px; }
    .kop .left img{ width:68px; display:block; }
    .kop .center{ text-align:center; padding:0 6px; }
    .kop .title1{ margin:0 0 2px; font-size:13.5px; letter-spacing:.2px; font-weight:700; }
    .kop .title2{ margin:0 0 2px; font-size:12.5px; font-weight:700; }
    .kop .addr{ font-size:9.2px; color:#444; }
    .divider{ height:1.2px; background:#111; margin:6px 0 8px; }

    /* Judul laporan */
    .report-title{ font-size:13.5px; font-weight:700; text-align:center; margin:4px 0 2px; }
    .report-sub{ font-size:9.6px; text-align:center; color:#555; margin:0 0 6px; }

    /* Palet pdf */
    :root{
      --brand:#1f5f50;
      --line:#e9f4ef;
      --zebra:#f7fbf8;
      --border:#d7e8df;
    }

    /* Label kelompok */
    .badge-group{
      background: var(--line);
      border-left:4px solid var(--brand);
      padding:5px 8px; font-weight:700; margin:8px 0 6px;
    }

    /* ---- Tabel data (identik dengan PDF) ---- */
    table{ width:100%; border-collapse:collapse; table-layout:fixed; }
    thead{ display:table-header-group; }
    tfoot{ display:table-row-group; }
    tr{ page-break-inside:avoid; }

    th,td{
      border:1px solid var(--border);
      padding:5px 6px;
      vertical-align:top;
      word-wrap:break-word; overflow-wrap:anywhere;
    }

    thead th{
      background:var(--brand);
      color:#fff; border-color:var(--brand);
      font-size:9.8px; letter-spacing:.2px;
    }

    tbody tr:nth-child(even) td{ background:var(--zebra); }

    .text-center{ text-align:center; }
    .text-right{ text-align:right; }

    /* Lebar kolom (match PDF) */
    .col-kel{ width:10%; }
    .col-nama{ width:20%; }
    .col-alamat{ width:24%; }
    .col-sektor{ width:14%; }
    .col-status{ width:10%; }
    .col-total{ width:8%; }
    .col-wni-l,.col-wni-p,.col-wna-l,.col-wna-p{ width:3.5%; }

    /* Toolbar layar (disembunyikan saat print) */
    .toolbar{
      display:flex; justify-content:space-between; align-items:center;
      gap:8px; margin:10px 0 6px;
    }
    .btn{
      display:inline-block; padding:6px 10px; border:1px solid #ccc; border-radius:8px;
      background:#f8f8f8; text-decoration:none; color:#222; font-size:12px;
    }
    @media print{
      .toolbar{ display:none!important; }
    }
  </style>
</head>
<body>
  <div class="page">

    {{-- Toolbar layar saja --}}
    <div class="toolbar">
      <a href="{{ route('laporan') }}" class="btn">← Kembali</a>
      <div style="font-weight:700">{{ $reportTitle ?? ($title ?? 'Laporan') }}</div>
      {{-- tombol cetak pakai openPrint(), bukan window.print() langsung --}}
      <button class="btn" id="btnPrint">🖨 Cetak</button>
    </div>

    {{-- KOP (logo dari assets web) --}}
    <div class="kop-wrap">
      <table class="kop">
        <tr>
          <td class="left">
            @php $logo = public_path('images/logo11.jpg'); @endphp
            @if(is_file($logo))
              <img src="{{ asset('images/logo11.jpg') }}" alt="Logo">
            @endif
          </td>
          <td class="center">
            <div class="title1">PEMERINTAH KOTA PADANG</div>
            <div class="title2">DINAS TENAGA KERJA DAN PERINDUSTRIAN</div>
            <div class="addr">Jl. Rasuna Said No. 73, Ujung Gurun, Padang — Telp. (0751) 7054037 — Email: disnakerin@padang.go.id</div>
          </td>
          <td class="left"></td>
        </tr>
      </table>
      <div class="divider"></div>
    </div>

    {{-- Judul --}}
    <div class="report-title">{{ $reportTitle ?? ($title ?? 'Laporan') }}</div>
    <div class="report-sub">Rincian per kelompok berikut data perusahaan lengkap</div>

    {{-- Kelompok + tabel (struktur sama persis dengan PDF) --}}
    @isset($groups)
      @foreach($groups as $groupName => $rows)
        <div class="badge-group">
          {{ $groupName }} — <span style="font-weight:400">{{ is_countable($rows) ? count($rows) : ($rows->count() ?? 0) }} perusahaan</span>
        </div>

        <table>
          <thead>
            <tr>
              <th class="col-kel">Kelurahan</th>
              <th class="col-nama">Nama Perusahaan</th>
              <th class="col-alamat">Alamat</th>
              <th class="col-sektor">Sektor Usaha</th>
              <th class="col-status">Status</th>
              <th class="col-total text-right">Total TK</th>
              <th class="col-wni-l text-center">WNI ♂</th>
              <th class="col-wni-p text-center">WNI ♀</th>
              <th class="col-wna-l text-center">WNA ♂</th>
              <th class="col-wna-p text-center">WNA ♀</th>
            </tr>
          </thead>
          <tbody>
            @foreach($rows as $r)
              <tr>
                <td>{{ $r->kelurahan ?? '-' }}</td>
                <td>{{ $r->nama ?? $r->nama_perusahaan ?? '-' }}</td>
                <td>{{ $r->alamat ?? '-' }}</td>
                <td>{{ $r->sektor_usaha ?? '-' }}</td>
                <td>{{ $r->status_perusahaan ?? $r->status ?? '-' }}</td>
                <td class="text-right">{{ $r->total_workers ?? $r->total_tk ?? 0 }}</td>
                <td class="text-center">{{ $r->wni_pria ?? $r->wni_lk ?? 0 }}</td>
                <td class="text-center">{{ $r->wni_wanita ?? $r->wni_pr ?? 0 }}</td>
                <td class="text-center">{{ $r->wna_pria ?? $r->wna_lk ?? 0 }}</td>
                <td class="text-center">{{ $r->wna_wanita ?? $r->wna_pr ?? 0 }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endforeach
    @endisset
  </div>

  {{-- TIDAK ADA script autoprint lama di sini. Semuanya di-handle block di bawah --}}
  <script>
(() => {
  const BACK_URL = @json(route('laporan'));
  let bounced = false;      // supaya goBack() hanya sekali
  let printedOnce = false;  // menandai dialog print pernah dibuka

  function goBack(forceClose = false) {
    if (bounced) return;
    bounced = true;

    // Jika halaman dibuka via window.open (tab baru), boleh tutup tab
    if (forceClose && window.opener && !window.opener.closed) {
      window.close();
      return;
    }

    const ref = document.referrer || '';
    if (history.length > 1 && ref.includes('/laporan')) {
      history.back();              // pertahankan filter/param pada halaman laporan
    } else {
      location.replace(BACK_URL);  // fallback hard redirect
    }
  }

  function openPrint() {
    printedOnce = true;
    setTimeout(() => window.print(), 50);
    // fallback terakhir kalau semua event gagal: tetap balik max 60 detik
    setTimeout(() => { if (!bounced) goBack(false); }, 60000);
  }

  // expose kalau mau dipanggil dari luar
  window.__openPrint = openPrint;

  // Wire tombol cetak
  document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('btnPrint');
    if (btn) btn.addEventListener('click', (e) => { e.preventDefault(); openPrint(); });
  });

  // 1) Setelah dialog print ditutup (baik print maupun cancel) → balik
  window.addEventListener('afterprint', () => setTimeout(() => goBack(false), 120));
  // NOTE: Jika halaman print kamu dibuka di TAB BARU dan ingin menutup tab:
  // ganti baris di atas jadi:  setTimeout(() => goBack(true), 120)

  // 2) Tandai kalau dialog print pernah dibuka
  window.addEventListener('beforeprint', () => { printedOnce = true; });

  // 3) matchMedia fallback
  try {
    const mq = window.matchMedia('print');
    const onChange = (e) => { if (!e.matches && printedOnce) setTimeout(() => goBack(false), 120); };
    if (mq.addEventListener) mq.addEventListener('change', onChange);
    else if (mq.addListener) mq.addListener(onChange);
  } catch (_) {}

  // 4) visibility/focus fallback (sering berhasil di Edge)
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden && printedOnce) setTimeout(() => goBack(false), 120);
  });
  window.addEventListener('focus', () => {
    if (printedOnce) setTimeout(() => goBack(false), 120);
  });

  // 5) Auto-buka print jika $autoPrint true
  @if(!empty($autoPrint))
    window.addEventListener('load', openPrint);
  @endif
})();
  </script>
</body>
</html>
