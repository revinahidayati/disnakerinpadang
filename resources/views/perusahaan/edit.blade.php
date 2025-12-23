{{-- resources/views/perusahaan/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Data Perusahaan')

@section('content')
<div class="container py-4" data-aos="fade-up" data-aos-duration="1000">
  @php
    // $perusahaan datang dari controller dalam bentuk ARRAY (hasil API)
    $p   = is_array($perusahaan ?? null) ? $perusahaan : [];
    $pid = $p['id'] ?? $p['id_perusahaan'] ?? null;
  @endphp

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header text-white rounded-top-4" style="background-color:#2d6a4f;">
      <h4 class="mb-0"><i class="bi bi-pencil-square me-1"></i> Edit Data Perusahaan</h4>
    </div>

    <div class="card-body" style="background-color:#f6fff8; color:#081c15;">
      @if ($errors->any())
        <div class="alert alert-danger">
          <strong>Periksa kembali inputan:</strong>
          <ul class="mb-0">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if (!$pid)
        <div class="alert alert-danger">ID perusahaan tidak ditemukan.</div>
      @endif

      <form id="form-edit" action="{{ $pid ? route('perusahaan.update', $pid) : '#' }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <center><h5 class="fw-bold text-darker">Identitas Perusahaan</h5></center><br>

        {{-- Nama --}}
        <div class="form-group row mb-3">
          <label class="col-sm-2 col-form-label">Nama Perusahaan</label>
          <div class="col-sm-5">
            <input type="text" name="nama" class="form-control"
                   value="{{ old('nama', $p['nama'] ?? '') }}" required>
          </div>
        </div>

        {{-- Alamat --}}
        <div class="form-group row mb-3">
          <label class="col-sm-2 col-form-label">Alamat</label>
          <div class="col-sm-5">
            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $p['alamat'] ?? '') }}</textarea>
          </div>
        </div>

        {{-- Kecamatan --}}
        <div class="form-group row mb-3">
          <label class="col-sm-2 col-form-label">Kecamatan</label>
          <div class="col-sm-5">
            <select name="kecamatan" id="kecamatan" class="form-select" required>
              <option value="">-- Pilih Kecamatan --</option>
              @foreach(($kecamatanList ?? []) as $kec => $kel)
                <option value="{{ $kec }}" @selected(old('kecamatan', $p['kecamatan'] ?? '')===$kec)>{{ $kec }}</option>
              @endforeach
            </select>
          </div>
        </div>

        {{-- Kelurahan --}}
        <div class="form-group row mb-3">
          <label class="col-sm-2 col-form-label">Kelurahan</label>
          <div class="col-sm-5">
            <select name="kelurahan" id="kelurahan" class="form-select" required>
              <option value="">-- Pilih Kelurahan --</option>
            </select>
          </div>
        </div>

        {{-- Sektor --}}
        <div class="form-group row mb-3">
          <label class="col-sm-2 col-form-label">Sektor Usaha</label>
          <div class="col-sm-5">
            <select name="sektor_usaha" class="form-select" required>
              <option value="">-- Pilih Sektor Usaha --</option>
              @foreach(($sektorList ?? []) as $s)
                <option value="{{ $s }}" @selected(old('sektor_usaha', $p['sektor_usaha'] ?? '')===$s)>{{ $s }}</option>
              @endforeach
            </select>
          </div>
        </div>

        {{-- Status --}}
        <div class="form-group row mb-4">
          <label class="col-sm-2 col-form-label">Status Perusahaan</label>
          <div class="col-sm-5">
            <select name="status_perusahaan" class="form-select" required>
              <option value="">-- Pilih Status --</option>
              @foreach(($statusList ?? []) as $s)
                <option value="{{ $s }}" @selected(old('status_perusahaan', $p['status_perusahaan'] ?? '')===$s)>{{ $s }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <hr>

        {{-- TENAGA KERJA --}}
        <center><h5 class="fw-bold text-darker mt-4">Tenaga Kerja</h5></center><br>

        <div class="form-group row mb-2">
          <label class="col-sm-2 col-form-label">Jumlah Tenaga Kerja</label>
          <div class="col-sm-4">
            <input type="number" id="total_workers" name="total_workers" class="form-control"
                   value="{{ old('total_workers', (int)($p['total_workers'] ?? 0)) }}" readonly>
          </div>
        </div>

        <div class="row mb-2 align-items-center">
          <div class="col-md-2">WNI</div>
          <div class="col-md-2">
            <label class="col-form-label" for="wni_pria">Pria</label>
            <input type="number" id="wni_pria" name="wni_pria" class="form-control"
                   value="{{ old('wni_pria', (int)($p['wni_pria'] ?? 0)) }}" min="0">
          </div>
          <div class="col-md-2">
            <label class="col-form-label" for="wni_wanita">Wanita</label>
            <input type="number" id="wni_wanita" name="wni_wanita" class="form-control"
                   value="{{ old('wni_wanita', (int)($p['wni_wanita'] ?? 0)) }}" min="0">
          </div>
        </div>

        <div class="row mb-2 align-items-center">
          <div class="col-md-2">WNA</div>
          <div class="col-md-2">
            <label class="col-form-label" for="wna_pria">Pria</label>
            <input type="number" id="wna_pria" name="wna_pria" class="form-control"
                   value="{{ old('wna_pria', (int)($p['wna_pria'] ?? 0)) }}" min="0">
          </div>
          <div class="col-md-2">
            <label class="col-form-label" for="wna_wanita">Wanita</label>
            <input type="number" id="wna_wanita" name="wna_wanita" class="form-control"
                   value="{{ old('wna_wanita', (int)($p['wna_wanita'] ?? 0)) }}" min="0">
          </div>
        </div>

        <hr>

        {{-- PENDIDIKAN --}}
        <center><h5 class="fw-bold text-darker">Pendidikan Tenaga Kerja</h5></center><br>
        <div class="table-responsive">
          <table class="table table-bordered table-sm text-center align-middle">
            <thead class="table-light">
              <tr>
                <th rowspan="2" class="align-middle">Kewarganegaraan</th>
                <th colspan="7">Jenjang Pendidikan</th>
              </tr>
              <tr>
                <th>SD</th><th>SMP</th><th>SMA</th><th>D3</th><th>S1</th><th>S2</th><th>S3</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>WNI</td>
                @foreach(['sd','smp','smu','d3','s1','s2','s3'] as $lvl)
                  <td>
                    <input type="number" name="wni_{{ $lvl }}" class="form-control form-control-sm edu-wni"
                           value="{{ old('wni_'.$lvl, (int)($p['wni_'.$lvl] ?? 0)) }}" min="0">
                  </td>
                @endforeach
              </tr>
              <tr>
                <td>WNA</td>
                @foreach(['sd','smp','smu','d3','s1','s2','s3'] as $lvl)
                  <td>
                    <input type="number" name="wna_{{ $lvl }}" class="form-control form-control-sm edu-wna"
                           value="{{ old('wna_'.$lvl, (int)($p['wna_'.$lvl] ?? 0)) }}" min="0">
                  </td>
                @endforeach
              </tr>
            </tbody>
          </table>
        </div>

        {{-- Ringkasan --}}
        <div id="summary" class="mt-2 small">
          <span class="badge rounded-pill bg-primary"  id="b-total">Tenaga kerja: 0</span>
          <span class="badge rounded-pill bg-secondary" id="b-wni">Pendidikan WNI: 0</span>
          <span class="badge rounded-pill bg-secondary" id="b-wna">Pendidikan WNA: 0</span>
          <span class="badge rounded-pill bg-danger"    id="b-pdd">Total Pendidikan: 0</span>
          <span id="balanceMsg" class="ms-2 text-danger fw-semibold"></span>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success mt-3 px-5" {{ $pid ? '' : 'disabled' }}>Simpan Perubahan</button>
          <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary mt-3 px-4">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Kelurahan dinamis
  const MAP = @json($kecamatanList ?? []);
  const kec = document.getElementById('kecamatan');
  const kel = document.getElementById('kelurahan');

  function fillKel(kecamatan, selected = @json(old('kelurahan', $p['kelurahan'] ?? null))) {
    kel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    if (!kecamatan || !MAP[kecamatan]) return;
    MAP[kecamatan].forEach(k => {
      const v = (k && typeof k === 'object') ? (k.value ?? k.nama ?? Object.values(k)[0]) : k;
      const o = document.createElement('option');
      o.value = v; o.textContent = v;
      if (selected && selected === v) o.selected = true;
      kel.appendChild(o);
    });
  }
  fillKel(@json(old('kecamatan', $p['kecamatan'] ?? null)));
  kec.addEventListener('change', e => fillKel(e.target.value, null));

  // Ringkasan & validasi seimbang (sama seperti halaman tambah)
  const totalWorkers = document.getElementById('total_workers');
  const wniPria   = document.getElementById('wni_pria');
  const wniWanita = document.getElementById('wni_wanita');
  const wnaPria   = document.getElementById('wna_pria');
  const wnaWanita = document.getElementById('wna_wanita');
  const eduWni = [...document.querySelectorAll('.edu-wni')];
  const eduWna = [...document.querySelectorAll('.edu-wna')];

  const bTotal = document.getElementById('b-total');
  const bWni   = document.getElementById('b-wni');
  const bWna   = document.getElementById('b-wna');
  const bPdd   = document.getElementById('b-pdd');
  const balanceMsg = document.getElementById('balanceMsg');

  const I = v => { v = parseInt(v,10); return isNaN(v) ? 0 : v; };
  const sum = arr => arr.reduce((s,el) => s + I(el.value), 0);

  function hitungTK(){
    const t = I(wniPria.value)+I(wniWanita.value)+I(wnaPria.value)+I(wnaWanita.value);
    totalWorkers.value = t;
    bTotal.textContent = `Tenaga kerja: ${t}`;
    bTotal.className   = 'badge rounded-pill ' + (t>0 ? 'bg-primary' : 'bg-danger');
    return t;
  }
  function updateSummary(){
    const t = hitungTK();
    const sw = sum(eduWni), sf = sum(eduWna), sp = sw+sf;
    bWni.textContent = `Pendidikan WNI: ${sw}`;
    bWna.textContent = `Pendidikan WNA: ${sf}`;
    bPdd.textContent = `Total Pendidikan: ${sp}`;
    bPdd.className   = 'badge rounded-pill ' + (sp===t ? 'bg-success' : 'bg-danger');
    if (sp!==t){
      balanceMsg.classList.remove('text-success'); balanceMsg.classList.add('text-danger');
      balanceMsg.textContent = `Tidak seimbang: Total Pendidikan ${sp} ≠ Tenaga Kerja ${t}. Selisih ${Math.abs(sp-t)}`;
    }else{
      balanceMsg.classList.remove('text-danger'); balanceMsg.classList.add('text-success');
      balanceMsg.textContent = '✔️ Seimbang.';
    }
  }
  [wniPria, wniWanita, wnaPria, wnaWanita, ...eduWni, ...eduWna].forEach(el => el.addEventListener('input', updateSummary));
  updateSummary();

  // Cegah submit jika tidak seimbang
  document.getElementById('form-edit').addEventListener('submit', function(e){
    const t  = I(totalWorkers.value);
    const sp = sum(eduWni) + sum(eduWna);
    if (sp !== t){
      e.preventDefault();
      Swal.fire({
        icon: 'error',
        title: 'Data belum seimbang',
        html: `Total pendidikan <b>${sp}</b> tidak sama dengan jumlah tenaga kerja <b>${t}</b>.`,
        confirmButtonText: 'Perbaiki'
      });
    }
  });
</script>
@endsection
