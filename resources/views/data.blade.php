@extends('layouts.app')

@section('title', 'Data Perusahaan')

@section('content')
<div class="container py-4" data-aos="fade-up" data-aos-duration="1000">
  <div class="card shadow-lg border-0 rounded-4">
    <!-- HEADER -->
    <div class="card-header text-white rounded-top-4" style="background-color: #2d6a4f;">
      <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
          <i class="bi bi-database"></i> Data Perusahaan
        </h4>
        <a href="{{ route('perusahaan.tambah') }}" class="btn btn-success">
          <i class="bi bi-plus-circle me-1"></i> Tambah Data
        </a>
      </div>
    </div>

    <!-- BODY -->
    <div class="card-body" style="background-color: #f6fff8; color: #081c15;">
      <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle text-dark" id="perusahaanTable">
          <thead class="table-success">
            <tr>
              <th style="width: 60px; text-align: center;">No</th>
              <th>Nama Perusahaan</th>
              <th>Alamat</th>
              <th>Kelurahan</th>
              <th>Kecamatan</th>
              <th class="text-center" style="width: 100px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($perusahaan as $index => $item)
              <tr>
                <td></td> {{-- Nomor akan diisi otomatis oleh DataTables --}}
                <td>{{ $item->nama }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->kelurahan }}</td>
                <td>{{ $item->kecamatan }}</td>
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <!-- Detail -->
                    <a href="{{ route('perusahaan.detail', $item->id_perusahaan) }}" 
                      class="btn btn-outline-info btn-sm" 
                      title="Lihat Detail Perusahaan">
                      <i class="bi bi-search"></i>
                    </a>

                    <!-- Edit -->
                    <a href="{{ route('perusahaan.edit', $item->id_perusahaan) }}" 
                      class="btn btn-outline-warning btn-sm" 
                      title="Edit Data Perusahaan">
                      <i class="bi bi-pencil-square"></i>
                    </a>

                    <!-- Hapus -->
                    <button type="button" class="btn btn-outline-danger btn-sm"
                      onclick="confirmDelete({{ $item->id_perusahaan }})"
                      title="Hapus Data">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>

                  <form id="delete-form-{{ $item->id_perusahaan }}"
                    action="{{ route('perusahaan.destroy', $item->id_perusahaan) }}"
                    method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    {{-- jQuery & DataTables --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function () {
        // Pastikan DataTable hanya diinisialisasi sekali
        if (!$.fn.DataTable.isDataTable('#perusahaanTable')) {
            var t = $('#perusahaanTable').DataTable({
                language: {
                    lengthMenu: "Tampilkan MENU data per halaman",
                    zeroRecords: "Data tidak ditemukan",
                    info: "Menampilkan START sampai END dari TOTAL data",
                    infoEmpty: "Tidak ada data tersedia",
                    infoFiltered: "(difilter dari MAX total data)",
                    search: "Cari:",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    },
                },
                pageLength: 10,
                columnDefs: [
                    { orderable: false, targets: 0 }, // kolom No
                    { orderable: false, targets: -1 } // kolom Aksi
                ],
                order: [[1, 'asc']]
            });

            // Auto numbering sesuai halaman
            t.on('order.dt search.dt', function () {
                t.column(0, { search: 'applied', order: 'applied' })
                 .nodes()
                 .each(function (cell, i) {
                    cell.innerHTML = i + 1;
                 });
            }).draw();
        }
    });

    // Konfirmasi hapus
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
    </script>
@endpush