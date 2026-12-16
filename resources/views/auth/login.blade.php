<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In | GSG WebSoft ERP</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <style>
    html, body { height: 100%; margin: 0; background: #FFFFFF; }
    .login-split { min-height: 100vh; display: grid; grid-template-columns: 55% 45%; }
    .login-left {
      background-color: #111827;
      color: #F9FAFB;
      padding: 3rem 4rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-right: 1px solid #1F2937;
    }
    .login-right {
      background-color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 2.5rem;
    }
    .login-box { width: 100%; max-width: 380px; }
    .login-metric {
      background: #1F2937;
      border: 1px solid #374151;
      border-radius: 10px;
      padding: 1rem 1.15rem;
    }
    @media (max-width: 991.98px) {
      .login-split { grid-template-columns: 1fr; }
      .login-left { padding: 2rem 1.5rem; }
      .login-metrics-row { display: none !important; }
    }
  </style>
</head>
<body>
  <div class="login-split">
    <div class="login-left">
      <div class="d-flex align-items-center gap-3">
        <div class="erp-brand-logo" style="width:36px;height:36px;font-size:1rem;">G</div>
        <div>
          <div class="fw-semibold fs-6 text-white lh-1">GSG WebSoft</div>
          <div class="small text-secondary mt-1" style="color:#9CA3AF !important;">CRM &amp; Project ERP</div>
        </div>
      </div>

      <div class="my-auto py-4" style="max-width:520px;">
        <h1 class="h2 fw-bold text-white mb-3" style="letter-spacing:-0.025em;line-height:1.25;">
          Streamlined CRM &amp; Project Delivery for Modern IT Teams.
        </h1>
        <p class="small mb-4" style="color:#9CA3AF;font-size:0.9rem;">
          Manage leads, send GST-compliant quotations and invoices, track project milestones, and communicate with clients from one unified workspace.
        </p>

        <div class="row g-3 login-metrics-row">
          <div class="col-4">
            <div class="login-metric">
              <div class="small" style="color:#9CA3AF;">CRM</div>
              <div class="fw-semibold text-white mt-1">Lead Pipeline</div>
            </div>
          </div>
          <div class="col-4">
            <div class="login-metric">
              <div class="small" style="color:#9CA3AF;">Delivery</div>
              <div class="fw-semibold text-white mt-1">Kanban &amp; Tasks</div>
            </div>
          </div>
          <div class="col-4">
            <div class="login-metric">
              <div class="small" style="color:#9CA3AF;">Billing</div>
              <div class="fw-semibold text-white mt-1">GST &amp; INR</div>
            </div>
          </div>
        </div>
      </div>

      <div class="small" style="color:#6B7280;">&copy; 2026 GSG WebSoft Solutions</div>
    </div>

    <div class="login-right">
      <div class="login-box">
        <h4 class="fw-bold mb-1" style="letter-spacing:-0.02em;">Sign in to your workspace</h4>
        <p class="text-muted small mb-4">Enter your credentials to access the dashboard.</p>

        @if($errors->any())
          <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', 'navneet@gsgwebsoft.com') }}" required autofocus>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="passwordInput" class="form-control" value="demo1234" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePwd" style="border-color:var(--saas-border);">
                <i data-lucide="eye"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" checked>
              <label class="form-check-label small text-muted" for="rememberMe">Remember me</label>
            </div>
            <span class="small text-muted">Owner</span>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            Sign in
          </button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    if (window.lucide) lucide.createIcons();
    document.getElementById('togglePwd').addEventListener('click', function () {
      const inp = document.getElementById('passwordInput');
      inp.type = inp.type === 'password' ? 'text' : 'password';
    });
    $(function () {
      $('form').validate({
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function (el) { $(el).addClass('is-invalid'); },
        unhighlight: function (el) { $(el).removeClass('is-invalid'); },
        errorPlacement: function (error, el) {
          if (el.parent('.input-group').length) error.insertAfter(el.parent());
          else error.insertAfter(el);
        }
      });
    });
  </script>
</body>
</html>
