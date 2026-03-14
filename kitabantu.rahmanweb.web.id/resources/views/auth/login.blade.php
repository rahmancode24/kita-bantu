<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - KitaBantu</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body{
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(0,153,92,.20), transparent 60%),
                  radial-gradient(900px 500px at 90% 20%, rgba(0,120,71,.20), transparent 55%),
                  #f8fafc;
    }
    .auth-wrap{
      min-height: 100vh;
      display:flex;
      align-items:center;
      padding: 32px 0;
    }
    .auth-card{
      border:0;
      border-radius: 18px;
      overflow:hidden;
      box-shadow: 0 18px 60px rgba(15, 23, 42, .12);
    }
    .auth-side{
      background: linear-gradient(135deg, #00995c, #007847);
      color: #fff;
      padding: 42px;
      height: 100%;
      position: relative;
    }
    .auth-side::after{
      content:"";
      position:absolute;
      inset:0;
      background: radial-gradient(700px 400px at 10% 10%, rgba(255,255,255,.25), transparent 60%);
      pointer-events:none;
    }
    .brand{
      display:flex;
      align-items:center;
      gap:10px;
      font-weight:700;
      letter-spacing:.2px;
    }
    .brand img{
      height:38px;
      width:auto;
      border-radius:10px;
      background:#fff;
      padding:4px;
    }
    .auth-form{
      padding: 42px;
      background:#fff;
    }
    .form-control{
      border-radius: 12px;
      padding: 12px 14px;
    }
    .input-group-text{
      border-radius: 12px;
    }
    .btn-primary-ktb{
      background:#00995c;
      border:0;
      border-radius: 12px;
      padding: 12px 14px;
      font-weight:600;
    }
    .btn-primary-ktb:hover{
      background:#007f4b;
    }
    .muted-link{
      color:#0f766e;
      text-decoration:none;
      font-weight:600;
    }
    .muted-link:hover{ text-decoration:underline; }
    .badge-soft{
      background: rgba(255,255,255,.18);
      border: 1px solid rgba(255,255,255,.25);
      border-radius: 999px;
      padding: 8px 12px;
      display:inline-flex;
      gap:8px;
      align-items:center;
      font-size:.9rem;
    }
    @media (max-width: 991px){
      .auth-side{ padding: 28px; }
      .auth-form{ padding: 28px; }
    }
  </style>
</head>

<body>
<div class="auth-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-xl-9">
        <div class="card auth-card">
          <div class="row g-0">
            {{-- LEFT (INFO) --}}
            <div class="col-lg-5 d-none d-lg-block">
              <div class="auth-side">
                <div class="brand mb-4">
                  {{-- ganti path logo kalau kamu sudah taruh di public/assets --}}
                  <img src="{{ asset('assets/logo.jpg') }}" alt="KitaBantu">
                  <div>
                    <div style="font-size:1.15rem;">KitaBantu</div>
                    <div style="opacity:.9; font-weight:500;">Platform donasi sederhana</div>
                  </div>
                </div>

                <h3 class="fw-bold mb-3">Selamat datang kembali 👋</h3>
                <p class="mb-4" style="opacity:.92;">
                  Login untuk melihat bantuan, donasi, dan aktivitas akun kamu.
                </p>

                <div class="d-grid gap-2">
                  <div class="badge-soft"><i class="bi bi-shield-check"></i> Aman & transparan</div>
                  <div class="badge-soft"><i class="bi bi-lightning-charge"></i> Cepat & mudah</div>
                  <div class="badge-soft"><i class="bi bi-people"></i> Untuk tugas & demo sistem</div>
                </div>

                <div class="mt-5" style="opacity:.9;">
                  <small>© {{ date('Y') }} KitaBantu</small>
                </div>
              </div>
            </div>

            {{-- RIGHT (FORM) --}}
            <div class="col-lg-7">
              <div class="auth-form">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div>
                    <h4 class="fw-bold mb-1">Login</h4>
                    <div class="text-muted">Masuk untuk lanjut</div>
                  </div>
                  <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Home
                  </a>
                </div>

                @if (session('status'))
                  <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                  <div class="alert alert-danger">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-3">
                  @csrf

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      <input type="email"
                             name="email"
                             class="form-control"
                             value="{{ old('email') }}"
                             required
                             autofocus
                             placeholder="contoh@email.com">
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-lock"></i></span>
                      <input type="password"
                             name="password"
                             class="form-control"
                             required
                             placeholder="••••••••">
                      <button type="button" class="btn btn-outline-secondary" id="togglePass">
                        <i class="bi bi-eye"></i>
                      </button>
                    </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remember" id="remember">
                      <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    @if (Route::has('password.request'))
                      <a class="muted-link" href="{{ route('password.request') }}">Lupa password?</a>
                    @endif
                  </div>

                  <button type="submit" class="btn btn-primary-ktb w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                  </button>
                </form>

                <div class="text-center mt-4">
                  <span class="text-muted">Belum punya akun?</span>
                  <a class="muted-link ms-1" href="{{ route('register') }}">Register</a>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-3 text-muted">
          <small>Tip: gunakan tampilan ini untuk presentasi tugas/dosen biar terlihat rapi.</small>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const btn = document.getElementById('togglePass');
  if (btn){
    btn.addEventListener('click', () => {
      const input = btn.parentElement.querySelector('input[type="password"], input[type="text"]');
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
      }
    });
  }
</script>
</body>
</html>
