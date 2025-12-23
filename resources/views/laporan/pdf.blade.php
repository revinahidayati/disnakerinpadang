{{-- resources/views/laporan/pdf.blade.php — V3 Portrait Clean --}}
@php
  $title    = $title    ?? 'Laporan';
  $subtitle = $subtitle ?? 'Rincian per kelompok berikut data perusahaan lengkap';

  // palet soft
  $brand  = '#1f5f50';
  $line   = '#e9f4ef';
  $zebra  = '#f7fbf8';
  $border = '#d7e8df';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>{{ $title }}</title>
<style>
  /* Kertas & font */
  @page{ margin:10mm 8mm 12mm 8mm; }  /* portrait, rapat kiri–kanan */
  body{
    margin:0;
    font-family:"DejaVu Sans", Arial, Helvetica, sans-serif;
    font-size:10px; line-height:1.38; color:#111;
  }

  /* === KOP TANPA KOTAK === */
  .kop-wrap{ margin:2px 0 6px; }
  .kop{ width:100%; border-collapse:collapse; }
  .kop td{ padding:0; border:none; vertical-align:middle; }
  .kop .left{ width:70px; }
  .kop .left img{ width:68px; display:block; }
  .kop .center{ text-align:center; padding:0 6px; }
  .kop .title1{ margin:0 0 2px; font-size:13.5px; letter-spacing:.2px; font-weight:700; }
  .kop .title2{ margin:0 0 2px; font-size:12.5px; font-weight:700; }
  .kop .addr{ font-size:9.2px; color:#444; }
  .divider{ height:1.2px; background:#111; margin:6px 0 8px; } /* hanya garis bawah, tidak ada kotak */

  /* Judul laporan */
  .report-title{ font-size:13.5px; font-weight:700; text-align:center; margin:4px 0 2px; }
  .report-sub{ font-size:9.6px; text-align:center; color:#555; margin:0 0 6px; }

  /* Label kelompok (tidak berbentuk kotak penuh) */
  .badge-group{
    background: {{ $line }};
    border-left:4px solid {{ $brand }};
    padding:5px 8px; font-weight:700; margin:8px 0 6px;
  }

  /* Tabel data */
  table{ width:100%; border-collapse:collapse; table-layout:fixed; } /* fixed+% = anti kepotong */
  thead{ display:table-header-group; } /* header muncul di tiap halaman */
  th,td{
    border:1px solid {{ $border }};
    padding:5px 5px; vertical-align:top;
    word-wrap:break-word; white-space:normal; hyphens:auto;
  }
  th{
    background: {{ $brand }}; color:#fff; font-size:9.8px; font-weight:700;
    -webkit-print-color-adjust:exact; print-color-adjust:exact;
  }
  tr:nth-child(even) td{ background: {{ $zebra }}; }

  .text-center{ text-align:center; }
  .text-right{ text-align:right; }

  /* Lebar kolom (total 100% → muat A4 portrait) */
  .col-kel   { width:9%; }
  .col-nama  { width:18%; }
  .col-alamat{ width:21%; }
  .col-sektor{ width:16%; }
  .col-status{ width:16%; }
  .col-total { width:6%;  }
  .col-wni-l { width:4%;  } .col-wni-p { width:4%; }
  .col-wna-l { width:3%;  } .col-wna-p { width:3%; }
</style>
</head>
<body>

  {{-- resources/views/laporan/pdf.blade.php --}}
{{-- ...style kamu tetap... --}}

<div class="kop-wrap">
  <table class="kop" style="width:100%;border-collapse:collapse">
    <tr>
      <td class="left" style="width:70px;text-align:center;vertical-align:top">
        @if(!empty($logoDataUri))
          <img src="{{ $logoDataUri }}" alt="Logo" style="width:68px;height:auto;display:block;margin:0 auto;">
        @elseif (is_file(public_path('images/logo11.jpg')))
          <img src="{{ public_path('images/logo11.jpg') }}" alt="Logo" style="width:68px;height:auto;display:block;margin:0 auto;">
        @else
          {{-- biarkan kosong, jangan tampilkan teks "Logo" --}}
        @endif
      </td>
      <td class="center" style="text-align:center;vertical-align:middle;padding:0 6px">
        <div class="title1" style="font-weight:700;font-size:13.5px;letter-spacing:.2px;margin:0 0 2px;">PEMERINTAH KOTA PADANG</div>
        <div class="title2" style="font-weight:700;font-size:12.5px;margin:0 0 2px;">DINAS TENAGA KERJA DAN PERINDUSTRIAN</div>
        <div class="addr"   style="font-size:9.2px;color:#444;">Jl. Rasuna Said No. 73, Ujung Gurun, Padang — Telp. (0751) 7054037 — Email: disnakerin@padang.go.id</div>
      </td>
      <td style="width:70px"></td>
    </tr>
  </table>
  <div class="divider" style="height:1.2px;background:#111;margin:6px 0 8px"></div>
</div>


  {{-- Judul --}}
  <div class="report-title">{{ $title }}</div>
  @if($subtitle)<div class="report-sub">{{ $subtitle }}</div>@endif

  {{-- Kelompok + tabel --}}
  @isset($groups)
    @foreach($groups as $groupName => $rows)
      <div class="badge-group">{{ $groupName }} — <span style="font-weight:400">{{ count($rows) }} perusahaan</span></div>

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

  {{-- nomor halaman --}}
  <script type="text/php">
    if (isset($pdf)) {
      $font = $fontMetrics->get_font("DejaVu Sans","normal");
      $pdf->page_text(520, 810, "Halaman {PAGE_NUM} / {PAGE_COUNT}", $font, 9, [0,0,0]);
    }
  </script>
</body>
</html>
