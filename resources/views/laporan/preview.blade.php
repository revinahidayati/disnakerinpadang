{{-- resources/views/laporan/preview.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Detail Laporan' }}</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    :root{
      --brand:#2d6a4f;
      --card:#f6fff8;
      --line:#e6f3ea;
      --text:#1f2937;
    }
    html,body{ background:#f8faf9; color:var(--text); }
    body{ font-family:system-ui,-apple-system,"Segoe UI",Roboto,Ubuntu,Arial,sans-serif; }
    .page{ max-width:1200px; margin:16px auto; padding:0 16px; }

    /* Header */
    .head{
      background:var(--brand); color:#fff; border-radius:14px;
      padding:14px 16px; margin-bottom:14px;
      display:flex; align-items:center; justify-content:space-between; gap:12px;
      box-shadow:0 8px 24px rgba(0,0,0,.08);
    }
    .title{ margin:0; font-weight:800; font-size:22px; letter-spacing:.2px; }
    .tools{ display:flex; gap:8px; }
    .tools .btn{ border-radius:10px; }

    /* Section/card */
    .section{
      background:#fff; border:1px solid var(--line); border-radius:14px;
      padding:14px; margin-bottom:14px; box-shadow:0 8px 24px rgba(0,0,0,.04);
    }
    .section-title{
      background:var(--card); border:1px solid var(--line); color:#143f2e;
      padding:10px 12px; border-radius:12px; font-weight:800; margin:0 0 10px;
      display:flex; align-items:center; gap:8px;
    }

    /* Chips/list */
    .chip{
      display:inline-block; margin:4px 6px 0 0; padding:6px 10px;
      background:#fff; border:1px solid var(--line); border-radius:12px;
    }
    .muted{ color:#6b7280 }

    /* Table look */
    .table.clean thead th{
      background:var(--brand); color:#fff; border-color:var(--brand);
      vertical-align:middle;
    }
    .table.clean td, .table.clean th{ border-color:#cfe7da; }
    .table.clean tbody tr:nth-child(even){ background:#fbfefc; }

    /* Print */
    @media print{
      .tools{ display:none !important; }
      .page{ padding:0; }
      .section{ break-inside: avoid; page-break-inside: avoid; }
      html,body{ background:#fff; }
    }
  </style>

  {{-- Jika dipanggil dari modal (?detail=1) sembunyikan tools via CSS juga --}}
  @if(request()->boolean('detail'))
    <style>.tools{display:none!important}</style>
  @endif
</head>
<body>
  <div class="page">
   
    <div class="head">
      <h1 class="title">{{ $title ?? 'Detail Laporan' }}</h1>

      {{-- Toolbar hanya saat BUKAN mode detail; tombol PRINT DIHAPUS agar tidak ganda --}}
      @unless(request()->boolean('detail'))
        <div class="tools">
          <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">
            ← Kembali
          </a>
          {{-- <button class="btn btn-light btn-sm" onclick="window.print()">
            <i class="bi bi-printer"></i> Print
          </button> --}}
        </div>
      @endunless
    </div>

    {{-- ==== KONTEN ==== --}}
    @php
      /**
       * $groups = [
       *   ['title'=>'Judul', 'items'=>['...','...']],
       *   ['title'=>'Judul', 'table'=>['headers'=>[...], 'rows'=>[[...], ...]]],
       *   ['title'=>'Judul', 'html'=>'<p>...</p>'],
       * ];
       */
      $groups = $groups ?? [];
    @endphp

    @forelse($groups as $g)
      <div class="section">
        <h5 class="section-title">{{ $g['title'] ?? 'Kelompok' }}</h5>

        {{-- HTML custom --}}
        @if(!empty($g['html']))
          {!! $g['html'] !!}

        {{-- TABLE --}}
        @elseif(!empty($g['table']) && is_array($g['table']))
          @php
            $headers = $g['table']['headers'] ?? [];
            $rows    = $g['table']['rows'] ?? [];
          @endphp
          @if(!empty($headers))
            <div class="table-responsive">
              <table class="table table-bordered align-middle clean">
                <thead>
                  <tr>
                    @foreach($headers as $h)
                      <th>{{ $h }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  @forelse($rows as $r)
                    <tr>
                      @foreach($r as $cell)
                        <td>{!! is_scalar($cell) ? e($cell) : $cell !!}</td>
                      @endforeach
                    </tr>
                  @empty
                    <tr><td colspan="{{ count($headers) }}"><span class="muted">Tidak ada data.</span></td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          @else
            <p class="muted mb-0">Tidak ada data untuk ditampilkan.</p>
          @endif

        {{-- LIST/CHIPS --}}
        @elseif(!empty($g['items']) && is_array($g['items']))
          @foreach($g['items'] as $it)
            <span class="chip">{{ $it }}</span>
          @endforeach

        {{-- Fallback --}}
        @else
          <p class="muted mb-0">Tidak ada data untuk ditampilkan.</p>
        @endif
      </div>
    @empty
      <div class="section">
        <p class="muted mb-0">Tidak ada data untuk ditampilkan.</p>
      </div>
    @endforelse

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
