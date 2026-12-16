<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | GSG WebSoft CRM &amp; Project ERP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #0F172A 0%, #1E293B 55%, #1E3A8A 100%);
      padding: 1.25rem;
    }
    .login-shell {
      width: 100%;
      max-width: 880px;
      background: #FFFFFF;
      border-radius: 16px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
      overflow: hidden;
      display: grid;
      grid-template-columns: 1.05fr 1fr;
    }
    .login-aside {
      background: linear-gradient(160deg, #1E293B 0%, #1E3A8A 60%, #2563EB 100%);
      color: #FFFFFF;
      padding: 2.5rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .login-form-pane {
      padding: 2.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    @media (max-width: 767.98px) {
      .login-shell { grid-template-columns: 1fr; }
      .login-aside { padding: 1.75rem; }
      .login-form-pane { padding: 1.75rem; }
    }
  </style>
</head>
<body>
  <div class="login-shell">
    <div class="login-aside">
      <div>
        <div class="d-flex align-items-center gap-2 mb-4">
          <div class="erp-brand-logo" style="width:42px;height:42px;font-size:1.15rem;">G</div>
          <div>
            <div class="fw-bold fs-5 lh-1">GSG WebSoft</div>
            <div class="small text-white-50">CRM &amp; Project ERP</div>
          </div>
        </div>
        <h4 class="fw-bold mb-2">Manage Clients, Projects &amp; Payments Effortlessly.</h4>
        <p class="small text-white-50 mb-4">Built for solo founders &amp; IT agencies to track leads, send GST quotations, deliver milestones, and collect INR payments faster.</p>
        <div class="d-flex flex-column gap-2 small">
          <div><i class="bi bi-check-circle-fill text-info me-2"></i>Lead Pipeline &amp; Follow-up Calendar</div>
          <div><i class="bi bi-check-circle-fill text-info me-2"></i>GST Quotations, Invoices &amp; PDF Print</div>
          <div><i class="bi bi-check-circle-fill text-info me-2"></i>Project Modules, Kanban Tasks &amp; Timer</div>
          <div><i class="bi bi-check-circle-fill text-info me-2"></i>One-Click WhatsApp Client Updates</div>
        </div>
      </div>
      <div class="small text-white-50 pt-4">&copy; 2026 GSG WebSoft Solutions</div>
    </div>

    <div class="login-form-pane">
      <h5 class="fw-bold mb-1">Sign In</h5>
      <p class="small text-muted mb-4">Sign in to your GSG WebSoft workspace.</p>

      @if($errors->any())
        <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label small fw-semibold">Email Address</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email', 'navneet@gsgwebsoft.com') }}" required autofocus>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Password</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" class="form-control" value="demo1234" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
          <i class="bi bi-box-arrow-in-right me-1"></i>Sign In to Dashboard
        </button>
      </form>

      <div class="text-center mt-4 pt-3 border-top small text-muted">
        MySQL Database: <code>project_mangment_system</code>
      </div>
    </div>
  </div>
</body>
</html>
