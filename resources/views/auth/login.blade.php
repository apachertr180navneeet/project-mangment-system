<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | GSG WebSoft CRM &amp; Project ERP</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      background: #FFFFFF;
    }
    .login-full {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 60% 40%;
    }
    .login-hero {
      background:
        radial-gradient(circle at 85% 15%, rgba(59, 130, 246, 0.32) 0%, transparent 45%),
        radial-gradient(circle at 15% 85%, rgba(14, 165, 233, 0.22) 0%, transparent 45%),
        linear-gradient(145deg, #0B1120 0%, #1E293B 45%, #1E3A8A 100%);
      color: #FFFFFF;
      padding: 3rem 4rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .login-hero-grid {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
      background-size: 26px 26px;
      pointer-events: none;
    }
    .preview-glass {
      background: rgba(15, 23, 42, 0.55);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 16px;
      padding: 1.25rem;
      backdrop-filter: blur(12px);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
      max-width: 580px;
    }
    .preview-mini-tile {
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      padding: 0.75rem 0.9rem;
    }
    .feature-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 999px;
      padding: 0.38rem 0.85rem;
      font-size: 0.78rem;
      color: #E2E8F0;
    }
    .login-form-area {
      background: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 2.75rem;
      box-shadow: -12px 0 40px rgba(15, 23, 42, 0.08);
      z-index: 2;
    }
    .login-form-box {
      width: 100%;
      max-width: 400px;
    }
    .login-form-box .form-control {
      height: 46px;
      font-size: 0.92rem;
      background: #F8FAFC;
    }
    .login-form-box .form-control:focus {
      background: #FFFFFF;
    }
    .login-form-box .input-group-text {
      border-color: var(--erp-border);
      background: #F8FAFC;
      padding: 0 0.9rem;
    }
    .btn-login-submit {
      height: 46px;
      font-size: 0.95rem;
      border-radius: 10px;
      background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
      border: none;
      box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-login-submit:hover {
      transform: translateY(-1px);
      box-shadow: 0 12px 24px rgba(37, 99, 235, 0.38);
    }
    @media (max-width: 991.98px) {
      .login-full { grid-template-columns: 1fr; }
      .login-hero { padding: 2rem 1.5rem; }
      .preview-glass { display: none; }
      .login-form-area { padding: 2.25rem 1.5rem; box-shadow: none; }
    }
  </style>
</head>
<body>
  <div class="login-full">
    <!-- Left 60% Hero Showcase -->
    <div class="login-hero">
      <div class="login-hero-grid"></div>

      <div class="d-flex align-items-center justify-content-between position-relative">
        <div class="d-flex align-items-center gap-3">
          <div class="erp-brand-logo" style="width:46px;height:46px;font-size:1.25rem;">G</div>
          <div>
            <div class="fw-bold fs-4 lh-1">GSG WebSoft</div>
            <div class="small text-white-50 mt-1">CRM &amp; Project Management ERP</div>
          </div>
        </div>
        <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 px-3 py-2">
          <i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i>System Online
        </span>
      </div>

      <div class="my-auto py-3 position-relative">
        <h1 class="display-6 fw-bold mb-2" style="letter-spacing:-0.02em;line-height:1.18;">
          Run Your Entire IT Business<br>From One Smart Workspace.
        </h1>
        <p class="text-white-50 mb-4" style="max-width:540px;font-size:0.94rem;">
          Capture leads, send GST-ready quotations &amp; invoices, track Kanban tasks, and update clients on WhatsApp in one click.
        </p>

        <!-- Live UI Preview Card -->
        <div class="preview-glass mb-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center gap-2">
              <span class="rounded-circle bg-danger d-inline-block" style="width:9px;height:9px;"></span>
              <span class="rounded-circle bg-warning d-inline-block" style="width:9px;height:9px;"></span>
              <span class="rounded-circle bg-success d-inline-block" style="width:9px;height:9px;"></span>
              <span class="small text-white-50 ms-2">Executive Command Center</span>
            </div>
            <span class="badge bg-primary bg-opacity-75">INR (₹)</span>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-4">
              <div class="preview-mini-tile">
                <div class="text-white-50" style="font-size:0.7rem;">Active Projects</div>
                <div class="fw-bold fs-5 text-white">10</div>
                <div class="text-info" style="font-size:0.7rem;">On Track</div>
              </div>
            </div>
            <div class="col-4">
              <div class="preview-mini-tile">
                <div class="text-white-50" style="font-size:0.7rem;">Collections</div>
                <div class="fw-bold fs-5 text-success">₹20.6L</div>
                <div class="text-white-50" style="font-size:0.7rem;">Confirmed</div>
              </div>
            </div>
            <div class="col-4">
              <div class="preview-mini-tile">
                <div class="text-white-50" style="font-size:0.7rem;">Lead Pipeline</div>
                <div class="fw-bold fs-5 text-warning">15+</div>
                <div class="text-white-50" style="font-size:0.7rem;">Follow-ups</div>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-center justify-content-between small text-white-50">
            <span>School ERP Software &bull; Bright Future School</span>
            <span class="text-info fw-semibold">68% Complete</span>
          </div>
          <div class="progress mt-1" style="height:6px;background:rgba(255,255,255,0.1);">
            <div class="progress-bar bg-info" style="width:68%"></div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <span class="feature-pill"><i class="bi bi-person-lines-fill text-info"></i>Lead CRM</span>
          <span class="feature-pill"><i class="bi bi-file-earmark-text text-info"></i>GST Quotations</span>
          <span class="feature-pill"><i class="bi bi-kanban text-info"></i>Kanban &amp; Timer</span>
          <span class="feature-pill"><i class="bi bi-whatsapp text-success"></i>WhatsApp Alerts</span>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center small text-white-50 border-top border-white border-opacity-10 pt-3 position-relative">
        <span>&copy; 2026 GSG WebSoft Solutions</span>
        <span>Noida, India</span>
      </div>
    </div>

    <!-- Right 40% Sign-In Pane -->
    <div class="login-form-area">
      <div class="login-form-box">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-soft-primary small fw-semibold mb-3">
          <i class="bi bi-shield-lock-fill"></i> Owner Workspace
        </div>
        <h2 class="fw-bold mb-1" style="letter-spacing:-0.02em;">Sign in</h2>
        <p class="text-muted small mb-4">Enter your credentials to open your dashboard.</p>

        @if($errors->any())
          <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
              <input type="email" name="email" class="form-control" value="{{ old('email', 'navneet@gsgwebsoft.com') }}" required autofocus>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
              <input type="password" name="password" id="passwordInput" class="form-control" value="demo1234" required>
              <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePwd" style="border-color:var(--erp-border);background:#F8FAFC;">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" checked>
              <label class="form-check-label small text-muted" for="rememberMe">Keep me signed in</label>
            </div>
            <span class="small fw-semibold text-primary">Navneet</span>
          </div>

          <button type="submit" class="btn btn-primary btn-login-submit w-100 fw-semibold">
            Sign In to Dashboard <i class="bi bi-arrow-right ms-2"></i>
          </button>
        </form>

        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
          <span><i class="bi bi-database-check text-success me-1"></i>MySQL Connected</span>
          <span>GSG WebSoft ERP</span>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('togglePwd').addEventListener('click', function () {
      const inp = document.getElementById('passwordInput');
      const isPwd = inp.type === 'password';
      inp.type = isPwd ? 'text' : 'password';
      this.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  </script>
</body>
</html>
