<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'DISNAKERIN')</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet" />

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>

  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Open Sans', sans-serif;
      background-color: #1b4332;
      color: #ffffff;
    }

    .navbar {
      background-color: #2d6a4f;
    }

    .navbar .navbar-brand {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: #ffffff !important;
    }

    .navbar .nav-link {
      color: #ffffff !important;
      font-weight: 600;
    }

    .navbar .nav-link:hover {
      color: #d8f3dc !important;
    }

    section {
      background-color: #d8f3dc;
      color: #081c15;
    }

    h2 {
      color: #2d6a4f;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="bi bi-building"></i> DISNAKERIN</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/data"><i class="bi bi-database"></i> Data</a></li>
        <li class="nav-item"><a class="nav-link" href="/informasi"><i class="bi bi-info-circle"></i> Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="/laporan"><i class="bi bi-file-earmark-text"></i> Laporan</a></li>
        <!-- Dropdown Admin -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i> Admin
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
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

<!-- Konten -->
<div class="container" style="margin-top: 100px;">
  @yield('content')
</div>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
