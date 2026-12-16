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
