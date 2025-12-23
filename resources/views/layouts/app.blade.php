<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="{{ asset('images/logo1_v2.ico') }}">
  <title>@yield('title', 'DISNAKERIN Padang')</title>

  {{-- Google Fonts (sesuai dashboard) --}}
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

  {{-- CSS (1x saja) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

  @stack('styles')

  <style>
    body{
      font-family:'Open Sans',sans-serif;
      background:#1b4332;
      color:#fff;
      margin:0;
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }

    /* NAVBAR — persis gaya dashboard */
    .navbar{
      background-color:#2d6a4f;
      box-shadow:0 2px 8px rgba(0,0,0,.2);
      transition:background-color .3s ease;
    }
    .navbar:hover{ background-color:#37966f; }
    .navbar .navbar-brand{
      font-family:'Playfair Display',serif;
      font-size:28px;
      color:#fff!important;
      letter-spacing:1px;
    }
    .navbar .nav-link{
      color:#fff!important;
      font-weight:600;
      transition:color .2s ease;
    }
    .navbar .nav-link:hover,.navbar .nav-link:focus{
      color:#d8f3dc!important;
      text-shadow:0 0 5px #d8f3dc;
    }

    /* area konten: offset untuk fixed-top navbar */
    .page-wrap{ padding-top:100px; }

    /* warna konten halaman (seperti halaman lain) */
    main section, .card, .table { color:#081c15; }
  </style>
</head>
<body>

  {{-- NAVBAR (copy gaya & struktur dari dashboard) --}}
  <nav class="navbar navbar-expand-lg shadow fixed-top">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">
        <i class="bi bi-building"></i> DISNAKERIN
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-house-door-fill"></i> Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('perusahaan.index') }}"><i class="bi bi-database"></i> Data</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('laporan') }}"><i class="bi bi-file-earmark-text"></i> Laporan</a>
          </li>

          {{-- Dropdown Admin (sesuai dashboard: ada Ganti Password & Logout) --}}
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarAdmin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-gear"></i> Admin
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarAdmin">
              <li>
                <a class="dropdown-item" href="{{ route('ganti-password') }}">
                  <i class="bi bi-key"></i> Ganti Password
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                  @csrf
                  <button type="submit" class="dropdown-item">
                    <i class="bi bi-box-arrow-right"></i> Logout
                  </button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- FLASH fallback kalau JS mati --}}
  <div class="container mt-3">
    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0">@foreach($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
  </div>

  {{-- PAGE CONTENT --}}
  <main class="page-wrap">
    @yield('content')
  </main>

  <footer class="border-top py-3 mt-4">
    <div class="container text-muted small">© {{ date('Y') }} DISNAKERIN Padang</div>
  </footer>

  {{-- JS (1x saja, urut) --}}
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script><script>AOS.init();</script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  {{-- SweetAlert flash dari controller --}}
  @if(session('success'))
    <script>Swal.fire({icon:'success', title:'Berhasil', text:@json(session('success'))});</script>
  @endif
  @if(session('error'))
    <script>Swal.fire({icon:'error', title:'Gagal', text:@json(session('error'))});</script>
  @endif

  @stack('scripts')
</body>
</html>
