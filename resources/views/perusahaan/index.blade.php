{{-- resources/views/perusahaan/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Perusahaan')

@push('styles')
    {{-- CDN (pakai kalau layout belum include) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/v/bs5/dt-2.0.8/datatables.min.css"/>
@endpush

@section('content')
<div class="container py-4" data-aos="fade-up" data-aos-duration="1000">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header text-white rounded-top-4" style="background-color:#2d6a4f;">
      <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-database"></i> Data Perusahaan</h4>
        <a href="{{ route('perusahaan.tambah') }}" class="btn btn-success">
          <i class="bi bi-plus-circle me-1"></i> Tambah Data
        </a>
      </div>
    </div>

    <div class="card-body" style="background-color:#f6fff8; color:#081c15;">
      @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
      @endif

      <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle text-dark"
               id="perusahaanTable" style="width:100%">
          <thead class="table-success">
            <tr>
              <th style="width:60px; text-align:center;">No</th>
              <th>Nama Perusahaan</th>
              <th>Alamat</th>
              <th>Kelurahan</th>
              <th>Kecamatan</th>
              <th class="text-center" style="width:180px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($perusahaan as $item)
              @php
                // Ambil primary key dari API (id_perusahaan dari DB) atau fallback id alias
                $rowId = $item['id_perusahaan'] ?? $item['id'] ?? null;
              @endphp
              <tr id="row-{{ $rowId }}">
                <td></td>
                <td>{{ $item['nama'] ?? '-' }}</td>
                <td>{{ $item['alamat'] ?? '-' }}</td>
                <td>{{ $item['kelurahan'] ?? '-' }}</td>
                <td>{{ $item['kecamatan'] ?? '-' }}</td>
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <a href="{{ route('perusahaan.detail', $rowId) }}"
                       class="btn btn-outline-info btn-sm" title="Detail">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('perusahaan.edit', $rowId) }}"
                       class="btn btn-outline-warning btn-sm" title="Edit">
                      <i class="bi bi-pencil-square"></i>
                    </a>

                    {{-- Hapus via API (fetch DELETE) --}}
                    <button type="button"
                            class="btn btn-outline-danger btn-sm"
                            title="Hapus"
                            onclick="confirmDeleteApi({{ $rowId }})">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4">Data belum ada.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  {{-- CDN (pakai kalau layout belum include) --}}
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/v/bs5/dt-2.0.8/datatables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    (function () {
      const $tbl = $('#perusahaanTable');

      if ($.fn.DataTable.isDataTable($tbl)) {
        $tbl.DataTable().destroy();
      }

      $tbl.DataTable({
        destroy: true,
        language: {
          lengthMenu: "Tampilkan _MENU_ data per halaman",
          zeroRecords: "Data tidak ditemukan",
          info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data tersedia",
          infoFiltered: "(difilter dari total _MAX_ data)",
          search: "Cari:",
          paginate: { first:"Awal", last:"Akhir", next:"Berikutnya", previous:"Sebelumnya" }
        },
        pageLength: 10,
        columnDefs: [
          { orderable:false, searchable:false, targets:0 }, // kolom No
          { orderable:false, targets:-1 }                  // kolom Aksi
        ],
        order: [[1,'asc']],
        drawCallback: function () {
          const api = this.api();
          const start = api.page.info().start;
          api.column(0, {page:'current'}).nodes().each(function (cell, i) {
            cell.innerHTML = start + i + 1; // nomor urut sesuai halaman
            cell.style.textAlign = 'center';
          });
        }
      });
    })();

    // HAPUS via API
    async function confirmDeleteApi(id) {
      const ok = await Swal.fire({
        title: 'Hapus data?',
        text: 'Tindakan ini tidak bisa dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then(r => r.isConfirmed);

      if (!ok) return;

      fetch(`{{ url('/api/perusahaan') }}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
      })
      .then(async res => {
        if (!res.ok) {
          let j; try { j = await res.json(); } catch(_) {}
          const msg = (j && (j.message || JSON.stringify(j))) || `Gagal (${res.status})`;
          throw new Error(msg);
        }
        return res.json().catch(() => ({}));
      })
      .then(() => {
        const dt = $('#perusahaanTable').DataTable();
        const rowEl = document.getElementById(`row-${id}`);
        if (dt && rowEl) {
          dt.row(rowEl).remove().draw(false);
        } else if (rowEl) {
          rowEl.remove();
        }
        Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
      })
      .catch(err => {
        Swal.fire('Gagal', err.message || 'Tidak bisa menghapus data.', 'error');
      });
    }
    window.confirmDeleteApi = confirmDeleteApi;
  </script>
@endpush
