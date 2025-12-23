@extends('layouts.app')

@section('content')
<div class="container py-4" data-aos="fade-up" data-aos-duration="1000">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header text-white rounded-top-4" style="background-color: #2d6a4f;">
      <div class="d-flex justify-content-between align-items-center">
         <h4 class="mb-0">
          <i class="bi bi-plus-circle me-1"></i> Tambah Data Perusahaan
        </h4>
      </div>
    </div>
    <div class="card-body" style="background-color: #f6fff8; color: #081c15;">
      <form id="form-tambah" action="{{ route('perusahaan.store') }}" method="POST">
        @csrf
        
        <center><h5 class="fw-bold text-darker">Identitas Perusahaan</h5></center><br>

        {{-- Nama Perusahaan --}}
        <div class="form-group row mb-3">
            <label for="nama" class="col-sm-2 col-form-label">Nama Perusahaan</label>
            <div class="col-sm-5">
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Perusahaan" required>
            </div>
        </div>

        {{-- Alamat --}}
        <div class="form-group row mb-3">
            <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
            <div class="col-sm-5">
                <textarea name="alamat" id="alamat" class="form-control" rows="2" required></textarea>
            </div>
        </div>

        {{-- Kecamatan --}}
        <div class="form-group row mb-3">
            <label for="kecamatan" class="col-sm-2 col-form-label">Kecamatan</label>
            <div class="col-sm-5">
                <select name="kecamatan" id="kecamatan" class="form-select" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach ($kecamatanList as $kecamatan => $kelurahans)
                        <option value="{{ $kecamatan }}">{{ $kecamatan }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Kelurahan --}}
        <div class="form-group row mb-3">
            <label for="kelurahan" class="col-sm-2 col-form-label">Kelurahan</label>
            <div class="col-sm-5">
                <select name="kelurahan" id="kelurahan" class="form-select" required>
                    <option value="">-- Pilih Kelurahan --</option>
                </select>
            </div>
        </div>

        {{-- Sektor Usaha --}}
        <div class="form-group row mb-3">
            <label for="sektor_usaha" class="col-sm-2 col-form-label">Sektor Usaha</label>
            <div class="col-sm-5">
                <select name="sektor_usaha" id="sektor_usaha" class="form-select" required>
                    <option value="">-- Pilih Sektor Usaha --</option>
                    @foreach ($sektorList as $sektor)
                        <option value="{{ $sektor }}">{{ $sektor }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Status Perusahaan --}}
        <div class="form-group row mb-4">
            <label for="status_perusahaan" class="col-sm-2 col-form-label">Status Perusahaan</label>
            <div class="col-sm-5">
                <select name="status_perusahaan" id="status_perusahaan" class="form-select" required>
                    <option value="">-- Pilih Status --</option>
                    @foreach ($statusList as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr>

        <!-- TENAGA KERJA -->
        <center><h5 class="fw-bold text-darker mt-4">Tenaga Kerja</h5></center><br>

        <div class="form-group row mb-2">
            <label for="total_workers" class="col-sm-2 col-form-label">Jumlah Tenaga Kerja</label>
            <div class="col-sm-4">
                <input type="number" name="total_workers" id="total_workers" class="form-control" value="0" readonly>
            </div>
        </div>

        <!-- Baris data WNI -->
        <div class="row mb-2 align-items-center">
            <div class="col-md-2">WNI</div>
            <div class="col-md-2">
                <label class="col-form-label" for="wni_pria">Pria</label>
                <input type="number" name="wni_pria" id="wni_pria" class="form-control" value="0" min="0">
            </div>
            <div class="col-md-2">
                <label class="col-form-label" for="wni_wanita">Wanita</label>
                <input type="number" name="wni_wanita" id="wni_wanita" class="form-control" value="0" min="0">
            </div>
        </div>

        <!-- Baris data WNA -->
        <div class="row mb-2 align-items-center">
            <div class="col-md-2">WNA</div>
            <div class="col-md-2">
                <label class="col-form-label" for="wna_pria">Pria</label>
                <input type="number" name="wna_pria" id="wna_pria" class="form-control" value="0" min="0">
            </div>
            <div class="col-md-2">
                <label class="col-form-label" for="wna_wanita">Wanita</label>
                <input type="number" name="wna_wanita" id="wna_wanita" class="form-control" value="0" min="0">
            </div>
        </div>

        <hr>

        {{-- Pendidikan --}}
        <center><h5 class="fw-bold text-darker">Pendidikan Tenaga Kerja</h5></center><br>
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th rowspan="2" class="align-middle">Kewarganegaraan</th>
                        <th colspan="7">Jenjang Pendidikan</th>
                    </tr>
                    <tr>
                        <th>SD</th>
                        <th>SMP</th>
                        <th>SMA</th>
                        <th>D3</th>
                        <th>S1</th>
                        <th>S2</th>
                        <th>S3</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>WNI</td>
                        @foreach(['sd','smp','smu','d3','s1','s2','s3'] as $level)
                            <td><input type="number" name="wni_{{ $level }}" class="form-control form-control-sm edu-wni" value="0" min="0"></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>WNA</td>
                        @foreach(['sd','smp','smu','d3','s1','s2','s3'] as $level)
                            <td><input type="number" name="wna_{{ $level }}" class="form-control form-control-sm edu-wna" value="0" min="0"></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Ringkasan & status keseimbangan --}}
        <div id="summary" class="mt-2 small">
          <span class="badge rounded-pill bg-primary"  id="b-total">Tenaga kerja: 0</span>
          <span class="badge rounded-pill bg-secondary" id="b-wni">Pendidikan WNI: 0</span>
          <span class="badge rounded-pill bg-secondary" id="b-wna">Pendidikan WNA: 0</span>
          <span class="badge rounded-pill bg-danger"    id="b-pdd">Total Pendidikan: 0</span>
          <span id="balanceMsg" class="ms-2 text-danger fw-semibold"></span>
        </div>

        {{-- Tombol Simpan --}}
        <div class="text-center">
            <button type="submit" class="btn btn-primary mt-3 px-5">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Script Kecamatan -> Kelurahan + validasi keseimbangan --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // ====== Kelurahan by Kecamatan ======
  const kelurahanData   = @json($kecamatanList);
  const kecamatanSelect = document.getElementById('kecamatan');
  const kelurahanSelect = document.getElementById('kelurahan');

  function fillKelurahan(kec, selected = null){
    kelurahanSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    if (!kec || !kelurahanData[kec]) return;
    kelurahanData[kec].forEach(kel => {
      const v = (kel && typeof kel === 'object') ? (kel.value ?? kel.nama ?? Object.values(kel)[0]) : kel;
      const opt = document.createElement('option');
      opt.value = v; opt.textContent = v;
      if (selected && selected === v) opt.selected = true;
      kelurahanSelect.appendChild(opt);
    });
  }
  fillKelurahan(@json(old('kecamatan')), @json(old('kelurahan')));
  kecamatanSelect.addEventListener('change', e => fillKelurahan(e.target.value));

  // ====== Hitung total tenaga kerja & pendidikan ======
  const totalWorkers = document.getElementById('total_workers');
  const wniPria      = document.getElementById('wni_pria');
  const wniWanita    = document.getElementById('wni_wanita');
  const wnaPria      = document.getElementById('wna_pria');
  const wnaWanita    = document.getElementById('wna_wanita');
  const eduWniInputs = [...document.querySelectorAll('.edu-wni')];
  const eduWnaInputs = [...document.querySelectorAll('.edu-wna')];

  const bTotal = document.getElementById('b-total');
  const bWni   = document.getElementById('b-wni');
  const bWna   = document.getElementById('b-wna');
  const bPdd   = document.getElementById('b-pdd');
  const balanceMsg = document.getElementById('balanceMsg');

  const I = v => (v = parseInt(v,10), isNaN(v) ? 0 : v);

  function sum(nodes){ return nodes.reduce((s,el)=> s + I(el.value), 0); }

  function hitungTotalTK(){
    const total = I(wniPria.value)+I(wniWanita.value)+I(wnaPria.value)+I(wnaWanita.value);
    totalWorkers.value = total;
    bTotal.textContent = `Tenaga kerja: ${total}`;
    bTotal.className   = 'badge rounded-pill ' + (total>0 ? 'bg-primary' : 'bg-danger');
    return total;
  }

  function updateSummary(){
    const total = hitungTotalTK();
    const sWni  = sum(eduWniInputs);
    const sWna  = sum(eduWnaInputs);
    const sPdd  = sWni + sWna;

    bWni.textContent = `Pendidikan WNI: ${sWni}`;
    bWna.textContent = `Pendidikan WNA: ${sWna}`;
    bPdd.textContent = `Total Pendidikan: ${sPdd}`;
    bPdd.className   = 'badge rounded-pill ' + (sPdd===total ? 'bg-success' : 'bg-danger');

    if (sPdd !== total){
      const selisih = Math.abs(sPdd-total);
      balanceMsg.classList.remove('text-success');
      balanceMsg.classList.add('text-danger');
      balanceMsg.textContent = `Tidak seimbang: Total Pendidikan ${sPdd} ≠ Tenaga Kerja ${total}. Selisih ${selisih}`;
    } else {
      balanceMsg.classList.remove('text-danger');
      balanceMsg.classList.add('text-success');
      balanceMsg.textContent = '✔️ Seimbang.';
    }
  }

  [wniPria, wniWanita, wnaPria, wnaWanita].forEach(el => el.addEventListener('input', updateSummary));
  [...eduWniInputs, ...eduWnaInputs].forEach(el => el.addEventListener('input', updateSummary));
  updateSummary();

  // ====== Cegah submit kalau tidak seimbang ======
  document.getElementById('form-tambah').addEventListener('submit', function(e){
    const total = I(totalWorkers.value);
    const sPdd  = sum(eduWniInputs) + sum(eduWnaInputs);
    if (sPdd !== total){
      e.preventDefault();
      const selisih = Math.abs(sPdd-total);
      Swal.fire({
        icon: 'error',
        title: 'Data belum seimbang',
        html: `Total pendidikan <b>${sPdd}</b> tidak sama dengan jumlah tenaga kerja <b>${total}</b>.<br>Selisih <b>${selisih}</b>.`,
        confirmButtonText: 'Perbaiki'
      });
    }
  });
</script>

@if(session('success'))
  <script>
    Swal.fire({ icon:'success', title:'Berhasil!', text:"{{ session('success') }}", showConfirmButton:false, timer:2000 });
  </script>
@endif
@endsection
