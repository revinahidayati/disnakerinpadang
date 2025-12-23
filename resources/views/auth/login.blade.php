<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Sistem</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('images/logo1_v2.ico') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

  <style>
    :root{
      --text:#1f2937; --sub:#6b7280; --border:#e5e7eb;
      /* hijau sesuai dashboard */
      --primary:#36795D; 
      --primary-700:#2d654d;
      --danger-bg:#ffe5e5; --danger:#a40000; --danger-border:#f3b3b3;
    }
    *{box-sizing:border-box}
    html,body{height:100%}

    body{
      margin:0;
      font-family:system-ui,-apple-system,"Segoe UI",Roboto,Ubuntu,Arial,sans-serif;
      color:var(--text);
      background:url('{{ asset('logo10.jpg') }}') no-repeat center center fixed;
      background-size:cover;
      position:relative;
    }
    /* overlay tipis supaya kontras */
    body::before{
      content:""; position:fixed; inset:0; pointer-events:none;
      background:linear-gradient(to bottom, rgba(0,0,0,.18), rgba(0,0,0,.12));
    }

    /* ===== Layout cluster ===== */
    .stack{
      min-height:100dvh;
      display:flex; flex-direction:column; align-items:center; justify-content:center;
      gap:12px; padding:16px;
    }

    .title{
      margin:0; text-align:center;
      font-weight:800; font-size:30px; letter-spacing:.3px;
      color:#fff; text-shadow:0 3px 10px rgba(0,0,0,.45);
      animation: fadeIn .6s ease-out both;
    }

    .card{
      width:100%; max-width:380px;
      background:rgba(255,255,255,.94);
      border:1px solid var(--border); border-radius:18px;
      box-shadow:0 16px 42px rgba(0,0,0,.22);
      backdrop-filter:saturate(140%) blur(2px);
      -webkit-backdrop-filter:saturate(140%) blur(2px);
      padding:20px 18px 16px;
      animation: riseIn .6s cubic-bezier(.21,.82,.25,1) .06s both;
    }

    .logo{ width:100px; height:120px; object-fit:contain; display:block; margin:2px auto 8px; }

    .alert{
      padding:8px 10px; border-radius:10px; margin:6px 0 10px; font-size:13px;
      background:var(--danger-bg); border:1px solid var(--danger-border); color:var(--danger);
    }

    .row{ position:relative; margin:8px 0; }
    .input{
      width:100%; height:44px; padding:0 44px; font-size:15px;
      border:1px solid #cfd6e2; border-radius:10px; background:#fff; transition:.2s;
    }
    .input:focus{ outline:none; border-color:#7aa7ff; box-shadow:0 0 0 3px rgba(66,133,244,.18); }
    .ico{ position:absolute; top:50%; left:12px; transform:translateY(-50%); color:#8a93a6; font-size:15px; }

    /* toggle show/hide password */
    .toggle-pass{
      position:absolute; right:10px; top:50%; transform:translateY(-50%);
      border:0; background:transparent; color:#7b8398; cursor:pointer; font-size:15px;
    }

    /* ===== Captcha: badge kiri + input dengan reload di dalam ===== */
    .captcha{ display:flex; align-items:center; gap:8px; width:100%; }
    .cap-badge{
      flex:0 0 auto; min-width:110px; height:44px;
      display:flex; align-items:center; justify-content:center;
      padding:0 12px; background:#fff; border:1px solid #dfe3ea; border-radius:10px;
      font-weight:700; font-size:16px; color:#1f2a44; white-space:nowrap; user-select:none;
    }
    .cap-wrap{ position:relative; flex:1 1 auto; }
    .cap-input{
      width:100%; height:44px; padding:0 44px 0 12px;
      font-size:15px; border:1px solid #cfd6e2; border-radius:10px; background:#fff;
    }
    .cap-input:focus{ outline:none; border-color:#7aa7ff; box-shadow:0 0 0 3px rgba(66,133,244,.18); }
    .cap-reload{
      position:absolute; right:10px; top:50%; transform:translateY(-50%);
      width:24px; height:24px; display:flex; align-items:center; justify-content:center;
      color:#4b5563; text-decoration:none; border:0; background:transparent; cursor:pointer;
      transition:transform .25s ease, color .2s;
    }
    .cap-reload:hover{ color:var(--primary); transform:translateY(-50%) rotate(-180deg); }

    .help{ margin-top:6px; font-size:12px; color:#6b7280; }

    /* Tombol hijau + animasi hover/klik */
    .btn{
      width:100%; height:46px; margin-top:10px;
      border:none; border-radius:10px; background:var(--primary); color:#fff; font-size:16px; cursor:pointer;
      box-shadow:0 8px 18px rgba(54,121,93,.28);
      animation: fadeIn .6s ease-out .12s both;
      transition: background .25s ease, transform .1s ease, box-shadow .1s ease;
    }
    .btn:hover{ background:var(--primary-700); }
    .btn:active{ transform:scale(.97); box-shadow:0 4px 10px rgba(54,121,93,.4); }

    .footer{
      margin:0; text-align:center; color:#fff; text-shadow:0 3px 10px rgba(0,0,0,.45);
      font-size:13px; line-height:1.15; animation: fadeIn .7s ease-out .15s both;
    }

    /* Keyframes */
    @keyframes fadeIn { from {opacity:0} to {opacity:1} }
    @keyframes riseIn { from {opacity:0; transform:translateY(10px)} to {opacity:1; transform:translateY(0)} }

    @media (prefers-reduced-motion: reduce){
      .title,.card,.btn,.footer{ animation:none!important }
    }
  </style>
</head>
<body>

  <div class="stack">
    <h1 class="title">DISNAKERIN PADANG</h1>

    <div class="card">
      <img class="logo" src="{{ asset('logo11.jpg') }}" alt="Logo">

      {{-- Pesan dari server --}}
      @if (session('error'))
        <div class="alert">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert">
          <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="/login">
        @csrf

        <div class="row">
          <i class="fa-solid fa-user ico" aria-hidden="true"></i>
          <input class="input" type="text" name="username" placeholder="Username" value="{{ old('username') }}" autocomplete="username" required autofocus>
        </div>

        <div class="row">
          <i class="fa-solid fa-lock ico" aria-hidden="true"></i>
          <input id="password" class="input" type="password" name="password" placeholder="Password" autocomplete="current-password" required>
          <button type="button" class="toggle-pass" id="toggle-pass" aria-label="Tampilkan password">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>

        <!-- CAPTCHA: reload di dalam kolom Hasil -->
        <div class="row" style="margin-top:6px;">
          <div class="captcha" role="group" aria-label="Captcha penjumlahan">
            <span class="cap-badge" aria-hidden="true">{{ session('captcha_a') }} + {{ session('captcha_b') }} = ?</span>
            <div class="cap-wrap">
              <input class="cap-input" type="text" name="captcha" placeholder="Hasil" inputmode="numeric" pattern="[0-9]*" autocomplete="off" required>
              <a class="cap-reload" href="/login" title="Muat ulang captcha" aria-label="Muat ulang captcha">
                <i class="fa-solid fa-rotate-right"></i>
              </a>
            </div>
          </div>
          <div class="help">Masukkan hasil penjumlahan untuk melanjutkan.</div>
          @error('captcha')
  <div class="err" style="color:#a40000;margin-top:6px;">{{ $message }}</div>
@enderror

        </div>

        <button class="btn" type="submit">Login</button>
      </form>
    </div>

    <p class="footer">
      Pemerintah Kota Padang<br>
      Dinas Tenaga Kerja dan Perindustrian
    </p>
  </div>

  <script>
    // Toggle show/hide password
    (function(){
      const btn = document.getElementById('toggle-pass');
      const input = document.getElementById('password');
      btn.addEventListener('click', () => {
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        btn.innerHTML = hidden ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
        btn.setAttribute('aria-label', hidden ? 'Sembunyikan password' : 'Tampilkan password');
        input.focus();
      });
    })();
  </script>

</body>
</html>
