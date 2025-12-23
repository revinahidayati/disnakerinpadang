{{-- resources/views/perusahaan/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
<div class="container py-4" data-aos="fade-up" data-aos-duration="1000">

    {{-- Detail Perusahaan --}}
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-header text-white rounded-top-4" style="background-color: #2d6a4f;">
            <h4 class="mb-0"><i class="bi bi-buildings me-2"></i>Detail Perusahaan</h4>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th width="30%">ID Perusahaan</th>
                    <td>{{ $perusahaan->id_perusahaan }}</td>
                </tr>
                <tr>
                    <th>Nama Perusahaan</th>
                    <td>{{ $perusahaan->nama }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $perusahaan->alamat }}</td>
                </tr>
                <tr>
                    <th>Kecamatan</th>
                    <td>{{ $perusahaan->kecamatan }}</td>
                </tr>
                <tr>
                    <th>Kelurahan</th>
                    <td>{{ $perusahaan->kelurahan }}</td>
                </tr>
                <tr><th>Sektor Usaha</th><td>{{ $perusahaan->sektor_usaha }}</td></tr>
                <tr>
                    <th>Status Perusahaan</th>
                    <td>{{ $perusahaan->status_perusahaan }}</td>
                </tr>
                <tr>
                    <th>Total Tenaga Kerja</th>
                    <td>{{ $perusahaan->total_workers }}</td>
                </tr>

            </table>
        </div>
    </div>

    {{-- Jumlah Tenaga Kerja --}}
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-header text-white rounded-top-4" style="background-color: #2d6a4f;">
            <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Jumlah Tenaga Kerja</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-success">
                    <tr>
                        <th rowspan="2">Kewarganegaraan</th>
                        <th colspan="2">Jenis Kelamin</th>
                    </tr>
                    <tr>
                        <th>Pria</th>
                        <th>Wanita</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>WNI</td>
                        <td>{{ $perusahaan->wni_pria }}</td>
                        <td>{{ $perusahaan->wni_wanita }}</td>
                    </tr>
                    <tr>
                        <td>WNA</td>
                        <td>{{ $perusahaan->wna_pria }}</td>
                        <td>{{ $perusahaan->wna_wanita }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pendidikan Tenaga Kerja --}}
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white rounded-top-4" style="background-color: #2d6a4f;">
            <h5 class="mb-0"><i class="bi bi-mortarboard-fill me-2"></i>Rincian Pendidikan Tenaga Kerja</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Tingkat Pendidikan</th>
                        <th>WNI</th>
                        <th>WNA</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>SD</td>
                        <td>{{ $perusahaan->wni_sd ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_sd ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td>SMP</td>
                        <td>{{ $perusahaan->wni_smp ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_smp ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td>SMU</td>
                        <td>{{ $perusahaan->wni_smu ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_smu ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td>D3</td>
                        <td>{{ $perusahaan->wni_d3 ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_d3 ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td>S1</td>
                        <td>{{ $perusahaan->wni_s1 ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_s1 ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td>S2</td>
                        <td>{{ $perusahaan->wni_s2 ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_s2 ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td>S3</td>
                        <td>{{ $perusahaan->wni_s3 ?? 0 }}</td>
                        <td>{{ $perusahaan->wna_s3 ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>
            <a href="{{ route('perusahaan.index') }}" class="btn btn-success">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>


        </div>
    </div>

</div>
@endsection
