@extends('layouts.app')
@section('title','Dashboard Admin')

@section('content')
@php
  use Illuminate\Support\Facades\DB;

  // === Angka ringkas ===
  $perusahaan_total = DB::table('perusahaan')->count();

  try {
    $perusahaan_bulan_ini = DB::table('perusahaan')
      ->whereMonth('created_at', now()->month)
      ->whereYear('created_at', now()->year)
      ->count();
  } catch (\Throwable $e) { $perusahaan_bulan_ini = 0; }

  // === Data Grafik Perusahaan/Kecamatan (bar vertikal) ===
  $perKec = DB::table('perusahaan')
    ->select(['kecamatan', DB::raw('COUNT(*) as total')])
    ->groupBy('kecamatan')->orderBy('kecamatan')->get();

  $chartKecamatanLabels = $perKec->pluck('kecamatan')->map(fn($v)=>$v ?? '(Kosong)');
  $chartKecamatanData   = $perKec->pluck('total');

  // === Data Grafik Komposisi Sektor (donut) ===
  $perSektor = DB::table('perusahaan')
    ->select(['sektor_usaha', DB::raw('COUNT(*) as total')])
    ->groupBy('sektor_usaha')->orderBy('sektor_usaha')->get();

  $chartSektorLabels = $perSektor->pluck('sektor_usaha')->map(fn($v)=>$v ?? '(Kosong)');
  $chartSektorData   = $perSektor->pluck('total');
  $totalSektor       = (int) $perSektor->sum('total');
@endphp

<style>
  .dashboard-fit{--header-h:60px;--vpad:12px;min-height:calc(100vh - var(--header-h));padding-block:var(--vpad)}
  .grid-2{display:grid;gap:12px}
  @media (min-width:1200px){.grid-2{grid-template-columns:2fr 1.3fr}}

  .card-soft{border:0;border-radius:20px;box-shadow:0 10px 26px rgba(16,24,40,.06);overflow:hidden;background:#fff}
  .card-head{padding:10px 14px;border-bottom:1px solid #f0f2f7;background:#fff}
  .card-title{font-weight:700;font-size:1rem;display:flex;align-items:center;gap:.5rem;color:#0f172a}
  .card-body{padding:12px}
  .card-head.flex-between{display:flex;align-items:center;justify-content:space-between}

  .total-box{padding:6px 10px;border-radius:8px;background:#f0fdf4;border:1px solid #bbf7d0;font-size:.85rem}
  .total-box .label{font-size:.8rem;color:#6b7280}
  .total-box .value{font-weight:600;font-size:1rem;color:#166534}

  .chart-wrap{position:relative;height:48vh;min-height:320px}
  @media (min-width:1200px){.chart-wrap{height:46vh}}

  .empty{height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:.95rem;
         background:linear-gradient(180deg,#ffffff 0%,#fbfcff 100%);border:1px dashed #e5e7eb;border-radius:14px}
</style>

<div class="container-fluid dashboard-fit">
  <div class="grid-2">
    <!-- KIRI: Perusahaan/Kecamatan -->
    <div class="card-soft">
      <div class="card-head flex-between">
        <div class="card-title"><i class="bi bi-bar-chart"></i> Perusahaan / Kecamatan</div>
        <div class="total-box text-end">
          <div class="label">Total Perusahaan</div>
          <div class="value">
            <i class="bi bi-buildings"></i> {{ $perusahaan_total }}
            <small class="text-success">(+{{ $perusahaan_bulan_ini }})</small>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="chart-wrap">
          <canvas id="chartKecamatan"></canvas>
        </div>
      </div>
    </div>

    <!-- KANAN: Komposisi Sektor -->
    <div class="card-soft">
      <div class="card-head">
        <div class="card-title"><i class="bi bi-pie-chart"></i> Komposisi Sektor</div>
      </div>
      <div class="card-body">
        <div class="chart-wrap">
          @if($totalSektor === 0)
            <div class="empty">Belum ada data sektor.</div>
          @else
            <canvas id="chartSektor"></canvas>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  const fmt = new Intl.NumberFormat('id-ID');

  // === BAR VERTIKAL: solid bar chart ===
  (function(){
    const el = document.getElementById('chartKecamatan'); if(!el) return;
    new Chart(el.getContext('2d'), {
      type:'bar',
      data:{
        labels:@json($chartKecamatanLabels),
        datasets:[{
          label:'Perusahaan',
          data:@json($chartKecamatanData),
          borderWidth:1,
          borderColor:'rgba(53,99,233,1)',   // solid border
          backgroundColor:'rgba(53,99,233,0.85)', // solid isi
          borderRadius:6,
          maxBarThickness:40,
          categoryPercentage:.72, barPercentage:.9
        }]
      },
      options:{
        responsive:true, maintainAspectRatio:false,
        animation:{duration:600,easing:'easeOutQuart'},
        plugins:{
          legend:{display:false},
          tooltip:{
            backgroundColor:'rgba(17,17,17,.9)',
            titleFont:{size:12,weight:'600'},bodyFont:{size:12},
            padding:10,cornerRadius:10,displayColors:false,
            callbacks:{label:(ctx)=>` ${fmt.format(ctx.parsed.y)} perusahaan`}
          }
        },
        scales:{
          x:{grid:{display:false},ticks:{font:{size:11}}},
          y:{beginAtZero:true,ticks:{font:{size:11},precision:0,callback:(v)=>fmt.format(v)},
             grid:{color:'rgba(0,0,0,.05)'}}
        }
      }
    });
  })();

  // === DONUT: Komposisi Sektor ===
  (function(){
    @if($totalSektor === 0) return; @endif
    const el = document.getElementById('chartSektor'); if(!el) return;
    const labels = @json($chartSektorLabels), values = @json($chartSektorData);
    const base=['rgba(53,99,233,.85)','rgba(28,176,109,.85)','rgba(242,153,74,.85)','rgba(235,87,87,.85)',
                'rgba(111,66,193,.85)','rgba(13,148,136,.85)','rgba(99,102,241,.85)','rgba(34,197,94,.85)',
                'rgba(250,204,21,.85)','rgba(59,130,246,.85)'];
    const bg = labels.map((v,i)=>base[i%base.length]);
    const bd = labels.map((v,i)=>base[i%base.length].replace('.85','1'));

    new Chart(el.getContext('2d'), {
      type:'doughnut',
      data:{labels,datasets:[{data:values,backgroundColor:bg,borderColor:bd,borderWidth:1,hoverOffset:4}]},
      options:{
        responsive:true, maintainAspectRatio:false, cutout:'62%',
        plugins:{
          legend:{position:'bottom',labels:{boxWidth:10,font:{size:11}}},
          tooltip:{
            backgroundColor:'rgba(17,17,17,.9)',
            titleFont:{size:12,weight:'600'},bodyFont:{size:12},
            padding:10,cornerRadius:10,
            callbacks:{
              label:(ctx)=>{
                const v=ctx.parsed;
                const s=values.reduce((a,b)=>a+b,0)||1;
                const p=v/s*100;
                return ` ${fmt.format(v)} perusahaan (${p.toFixed(1)}%)`;
              }
            }
          }
        }
      }
    });
  })();
</script>
@endpush
