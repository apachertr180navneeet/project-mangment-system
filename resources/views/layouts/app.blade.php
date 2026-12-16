<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') | GSG WebSoft ERP</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>
  <div class="erp-sidebar-backdrop" id="erpSidebarBackdrop"></div>
  <div class="erp-wrapper">
    <aside class="erp-sidebar" id="erpSidebar">
      <a href="{{ route('dashboard') }}" class="erp-sidebar-brand">
        <div class="erp-brand-logo">G</div>
        <div class="erp-brand-text">
          <div class="erp-brand-title">GSG WebSoft</div>
          <div class="erp-brand-sub">CRM &amp; Project ERP</div>
        </div>
      </a>
      <nav class="erp-sidebar-nav">
        <div class="erp-nav-section">DASHBOARD</div>
        <a href="{{ route('dashboard') }}" class="erp-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>

        <div class="erp-nav-section">CRM &amp; SALES</div>
        <a href="{{ route('leads.index') }}" class="erp-nav-link {{ request()->routeIs('leads.*') && !request()->routeIs('leads.followups') ? 'active' : '' }}">
          <i class="bi bi-person-lines-fill"></i><span>Leads</span>
        </a>
        <a href="{{ route('leads.followups') }}" class="erp-nav-link {{ request()->routeIs('leads.followups') ? 'active' : '' }}">
          <i class="bi bi-calendar-check"></i><span>Lead Follow-ups</span>
        </a>
        <a href="{{ route('clients.index') }}" class="erp-nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
          <i class="bi bi-buildings"></i><span>Clients</span>
        </a>
        <a href="{{ route('quotations.index') }}" class="erp-nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}">
          <i class="bi bi-file-earmark-text"></i><span>Quotations</span>
        </a>
        <a href="{{ route('packages.index') }}" class="erp-nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}">
          <i class="bi bi-box-seam"></i><span>Packages</span>
        </a>

        <div class="erp-nav-section">PROJECT MANAGEMENT</div>
        <a href="{{ route('projects.index') }}" class="erp-nav-link {{ request()->routeIs('projects.*') && !request()->routeIs('projects.timeline') ? 'active' : '' }}">
          <i class="bi bi-kanban"></i><span>Projects</span>
        </a>
        <a href="{{ route('modules.index') }}" class="erp-nav-link {{ request()->routeIs('modules.*') ? 'active' : '' }}">
          <i class="bi bi-layers"></i><span>Project Modules</span>
        </a>
        <a href="{{ route('tasks.index') }}" class="erp-nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
          <i class="bi bi-check2-square"></i><span>Tasks</span>
        </a>
        <a href="{{ route('milestones.index') }}" class="erp-nav-link {{ request()->routeIs('milestones.*') ? 'active' : '' }}">
          <i class="bi bi-flag"></i><span>Milestones</span>
        </a>
        <a href="{{ route('projects.timeline') }}" class="erp-nav-link {{ request()->routeIs('projects.timeline') ? 'active' : '' }}">
          <i class="bi bi-clock-history"></i><span>Project Timeline</span>
        </a>

        <div class="erp-nav-section">FINANCE</div>
        <a href="{{ route('payments.index') }}" class="erp-nav-link {{ request()->routeIs('payments.index', 'payments.create') ? 'active' : '' }}">
          <i class="bi bi-currency-rupee"></i><span>Payments</span>
        </a>
        <a href="{{ route('payments.outstanding') }}" class="erp-nav-link {{ request()->routeIs('payments.outstanding') ? 'active' : '' }}">
          <i class="bi bi-exclamation-circle"></i><span>Outstanding Payments</span>
        </a>
        <a href="{{ route('invoices.index') }}" class="erp-nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
          <i class="bi bi-receipt"></i><span>Invoices</span>
        </a>
        <a href="{{ route('expenses.index') }}" class="erp-nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
          <i class="bi bi-wallet2"></i><span>Expenses</span>
        </a>

        <div class="erp-nav-section">COMMUNICATION</div>
        <a href="{{ route('whatsapp.index') }}" class="erp-nav-link {{ request()->routeIs('whatsapp.index', 'whatsapp.log') ? 'active' : '' }}">
          <i class="bi bi-whatsapp"></i><span>WhatsApp Messages</span>
        </a>
        <a href="{{ route('whatsapp.templates') }}" class="erp-nav-link {{ request()->routeIs('whatsapp.templates') ? 'active' : '' }}">
          <i class="bi bi-chat-square-text"></i><span>Message Templates</span>
        </a>
        <a href="{{ route('reminders.index') }}" class="erp-nav-link {{ request()->routeIs('reminders.*') ? 'active' : '' }}">
          <i class="bi bi-alarm"></i><span>Reminders</span>
        </a>

        <div class="erp-nav-section">REPORTS</div>
        <a href="{{ route('reports.business') }}" class="erp-nav-link {{ request()->routeIs('reports.business') ? 'active' : '' }}">
          <i class="bi bi-graph-up-arrow"></i><span>Business Reports</span>
        </a>
        <a href="{{ route('reports.projects') }}" class="erp-nav-link {{ request()->routeIs('reports.projects') ? 'active' : '' }}">
          <i class="bi bi-bar-chart-line"></i><span>Project Reports</span>
        </a>
        <a href="{{ route('reports.financial') }}" class="erp-nav-link {{ request()->routeIs('reports.financial') ? 'active' : '' }}">
          <i class="bi bi-pie-chart"></i><span>Financial Reports</span>
        </a>
      </nav>
    </aside>

    <div class="erp-main">
      <header class="erp-topbar no-print">
        <div class="erp-topbar-left">
          <button class="btn btn-sm btn-outline-secondary" id="erpSidebarToggle" type="button"><i class="bi bi-list fs-5"></i></button>
          <h1 class="erp-page-title">@yield('title', 'Dashboard')</h1>
        </div>

        <form action="{{ route('search') }}" method="GET" class="erp-topbar-search">
          <i class="bi bi-search"></i>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" id="erpGlobalSearch" placeholder="Search leads, clients, projects... (Ctrl+K)">
        </form>

        <div class="erp-topbar-right">
          <div class="dropdown d-none d-md-block">
            <button class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-plus-lg me-1"></i>Quick Add</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('leads.create') }}"><i class="bi bi-person-plus me-2 text-primary"></i>New Lead</a></li>
              <li><a class="dropdown-item" href="{{ route('clients.create') }}"><i class="bi bi-building-add me-2 text-info"></i>New Client</a></li>
              <li><a class="dropdown-item" href="{{ route('quotations.create') }}"><i class="bi bi-file-earmark-plus me-2 text-primary"></i>New Quotation</a></li>
              <li><a class="dropdown-item" href="{{ route('projects.create') }}"><i class="bi bi-kanban me-2 text-success"></i>New Project</a></li>
              <li><a class="dropdown-item" href="{{ route('payments.create') }}"><i class="bi bi-currency-rupee me-2 text-success"></i>Record Payment</a></li>
              <li><a class="dropdown-item" href="{{ route('invoices.create') }}"><i class="bi bi-receipt me-2 text-warning"></i>Create Invoice</a></li>
            </ul>
          </div>

          <span class="erp-role-badge d-none d-lg-inline-block"><i class="bi bi-shield-check me-1"></i>Owner</span>

          <div class="dropdown">
            <button class="btn btn-sm btn-light border d-flex align-items-center gap-2" data-bs-toggle="dropdown">
              <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:0.75rem;font-weight:700;">
                {{ substr(auth()->user()->name ?? 'N', 0, 1) }}
              </span>
              <span class="d-none d-sm-inline small fw-semibold">{{ auth()->user()->name ?? 'Navneet' }}</span>
              <i class="bi bi-chevron-down small"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-sm p-2" style="width:220px;">
              <div class="px-2 py-1 border-bottom mb-2">
                <div class="fw-bold small">{{ auth()->user()->name ?? 'Navneet' }}</div>
                <div class="text-muted" style="font-size:0.72rem;">{{ auth()->user()->email ?? 'navneet@gsgwebsoft.com' }}</div>
              </div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item rounded small text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <div class="erp-breadcrumb-bar no-print">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">@yield('breadcrumb', 'Dashboard')</li>
          </ol>
        </nav>
        <div class="small text-muted"><i class="bi bi-calendar3 me-1"></i>FY 2026-27 &bull; INR (₹)</div>
      </div>

      <main class="erp-content">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show small py-2 no-print" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show small py-2 no-print" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @yield('content')
      </main>

      <footer class="erp-footer no-print">
        <span>&copy; 2026 <strong>GSG WebSoft Solutions</strong> &bull; Enterprise CRM &amp; Project Management ERP</span>
        <span>Laravel 13 &bull; MySQL Connected</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('erpSidebarToggle');
    const backdrop = document.getElementById('erpSidebarBackdrop');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        if (window.innerWidth < 992) document.body.classList.toggle('sidebar-mobile-open');
        else document.body.classList.toggle('sidebar-collapsed');
      });
    }
    if (backdrop) {
      backdrop.addEventListener('click', () => document.body.classList.remove('sidebar-mobile-open'));
    }
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        document.getElementById('erpGlobalSearch')?.focus();
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
