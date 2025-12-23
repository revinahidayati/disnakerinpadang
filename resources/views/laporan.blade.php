@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="container py-4" data-aos="fade-up" data-aos-duration="700">
  <div class="card shadow-lg border-0 rounded-4 overflow-hidden">

    {{-- HEADER --}}
    <div class="card-header text-white rounded-top-4" style="background:linear-gradient(90deg,#2d6a4f,#1b4332)">
      <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h4 class="mb-0 d-flex align-items-center gap-2">
          <i class="bi bi-file-earmark-text"></i> <span>Laporan</span>
        </h4>

        {{-- Hanya toggle view (tanpa search) --}}
        <div class="btn-group" role="group" aria-label="View switch">
          <button id="btnTable" class="btn btn-light btn-sm fw-semibold"><i class="bi bi-table me-1"></i> Tabel</button>
          <button id="btnCards" class="btn btn-outline-light btn-sm"><i class="bi bi-grid-3x3-gap me-1"></i> Kartu</button>
        </div>
      </div>
    </div>

    {{-- BODY --}}
    <div class="card-body" style="background:#f6fff8">

      @php
        $laporan = $laporan ?? [
          ['label'=>'Perusahaan Per Kecamatan',      'slug'=>'per-kecamatan',            'desc'=>'Rekap jumlah & detail perusahaan dikelompokkan per kecamatan.'],
          ['label'=>'Perusahaan Per Kelurahan',      'slug'=>'per-kelurahan',            'desc'=>'Detail perusahaan menurut kelurahan di Kota Padang.'],
          ['label'=>'Perusahaan Per Sektor Usaha',   'slug'=>'per-sektor-usaha',         'desc'=>'Komposisi perusahaan berdasarkan sektor usaha.'],
          ['label'=>'Perusahaan Per Status',         'slug'=>'per-status-perusahaan',    'desc'=>'Ringkasan perusahaan aktif / non-aktif atau status lain.'],
          ['label'=>'Distribusi Tenaga Kerja',       'slug'=>'distribusi-tenaga-kerja',  'desc'=>'Persebaran tenaga kerja WNI/WNA per wilayah.'],
        ];
      @endphp

      {{-- ======= TABEL VIEW ======= --}}
      <div id="viewTable">
        <div class="table-responsive">
          <table class="table align-middle table-hover table-borderless" id="laporanTable">
            <thead class="sticky-top">
              <tr class="text-white" style="background:#2d6a4f">
                <th class="text-center" style="width:70px">No</th>
                <th>Laporan</th>
                <th class="d-none d-md-table-cell">Deskripsi</th>
                <th class="text-center" style="width:220px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($laporan as $i => $item)
                <tr>
                  <td class="text-center fw-semibold">{{ $i+1 }}</td>
                  <td class="fw-semibold">{{ $item['label'] }}</td>
                  <td class="text-muted d-none d-md-table-cell">{{ $item['desc'] ?? '—' }}</td>
                  <td class="text-center">
                    <div class="d-inline-flex gap-1">
                      {{-- PREVIEW --}}
                      <a class="btn btn-outline-success btn-sm rounded-pill px-3"
                         data-bs-toggle="tooltip" data-bs-title="Preview"
                         href="{{ route('laporan.preview', $item['slug']) }}?detail=1">
                        <i class="bi bi-eye me-1"></i> Preview
                      </a>
                      {{-- DOWNLOAD --}}
                      <a class="btn btn-outline-primary btn-sm rounded-pill px-3"
                         data-bs-toggle="tooltip" data-bs-title="Download PDF"
                         href="{{ route('laporan.download', $item['slug']) }}">
                        <i class="bi bi-download me-1"></i> PDF
                      </a>
                      {{-- PRINT --}}
                      <a class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                         data-bs-toggle="tooltip" data-bs-title="Print"
                         target="_blank"
                         href="{{ route('laporan.print', $item['slug']) }}">
                        <i class="bi bi-printer me-1"></i> Print
                      </a>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- ======= CARDS VIEW ======= --}}
      <div id="viewCards" class="d-none">
        <div class="row g-3">
          @foreach ($laporan as $item)
            <div class="col-12 col-md-6 col-lg-4">
              <div class="card h-100 border-0 shadow-sm hover-lift rounded-4">
                <div class="card-body d-flex flex-column gap-3">
                  <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:#e6f4ea;color:#1b4332">
                      <i class="bi bi-bar-chart fs-5"></i>
                    </div>
                    <div>
                      <div class="fw-bold">{{ $item['label'] }}</div>
                      <small class="text-muted">{{ $item['desc'] ?? '—' }}</small>
                    </div>
                  </div>
                  <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('laporan.preview', $item['slug']) }}?detail=1"
                       class="btn btn-success btn-sm flex-fill"
                       data-bs-toggle="tooltip" data-bs-title="Preview">
                      <i class="bi bi-eye me-1"></i> Preview
                    </a>
                    <a href="{{ route('laporan.download', $item['slug']) }}"
                       class="btn btn-outline-primary btn-sm flex-fill"
                       data-bs-toggle="tooltip" data-bs-title="Download PDF">
                      <i class="bi bi-download me-1"></i> PDF
                    </a>
                    <a href="{{ route('laporan.print', $item['slug']) }}"
                       target="_blank"
                       class="btn btn-outline-secondary btn-sm flex-fill"
                       data-bs-toggle="tooltip" data-bs-title="Print">
                      <i class="bi bi-printer me-1"></i> Print
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <small class="text-muted d-block mt-3">
        Ikon: 👁 Preview &nbsp;&nbsp; ⬇️ Download &nbsp;&nbsp; 🖨️ Print
      </small>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  /* Hover micro interaction */
  .hover-lift { transition: transform .15s ease, box-shadow .15s ease; }
  .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.08) !important; }

  /* Zebra */
  #laporanTable tbody tr:nth-child(even) { background: #eef9f2; }
  #laporanTable thead th { border-bottom: none; }
  #laporanTable tbody td { border-top: 0; }

  /* Sticky table header has shadow */
  #laporanTable thead.sticky-top { box-shadow: 0 3px 0 rgba(0,0,0,.03); }
</style>
@endpush

@push('scripts')
<script>
(function(){
  // Enable tooltips
  const enableTooltips = () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
  };
  enableTooltips();

  // View switch (tanpa search)
  const viewTable = document.getElementById('viewTable');
  const viewCards = document.getElementById('viewCards');
  const btnTable  = document.getElementById('btnTable');
  const btnCards  = document.getElementById('btnCards');

  const setView = (mode) => {
    const isTable = mode === 'table';
    viewTable.classList.toggle('d-none', !isTable);
    viewCards.classList.toggle('d-none', isTable);
    btnTable.classList.toggle('btn-light', isTable);
    btnTable.classList.toggle('btn-outline-light', !isTable);
    btnCards.classList.toggle('btn-light', !isTable);
    btnCards.classList.toggle('btn-outline-light', isTable);
    enableTooltips();
    try { sessionStorage.setItem('laporan_view', mode); } catch(e) {}
  };

  btnTable?.addEventListener('click', () => setView('table'));
  btnCards?.addEventListener('click', () => setView('cards'));

  // Restore preferensi view
  let pref = 'table';
  try { pref = sessionStorage.getItem('laporan_view') || 'table'; } catch(e) {}
  setView(pref);

  // Shortcut: tekan "c" untuk Cards, "t" untuk Table
  window.addEventListener('keydown', (e) => {
    if (['INPUT','TEXTAREA'].includes((e.target.tagName||'').toUpperCase())) return;
    if (e.key === 'c') setView('cards');
    if (e.key === 't') setView('table');
  });
})();
</script>
@endpush
