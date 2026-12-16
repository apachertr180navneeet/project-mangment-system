<header class="erp-topbar no-print">
  <div class="erp-topbar-left">
    <button class="erp-icon-btn" id="erpSidebarToggle" type="button" title="Toggle Sidebar">
      <i data-lucide="panel-left"></i>
    </button>
    <div class="d-flex align-items-center gap-2 small">
      <a href="{{ route('dashboard') }}" class="text-muted fw-medium d-none sm:inline">GSG WebSoft</a>
      <span class="text-muted d-none d-sm-inline">/</span>
      <span class="erp-page-title">@yield('breadcrumb', 'Dashboard')</span>
    </div>
  </div>

  <form action="{{ route('search') }}" method="GET" class="erp-topbar-search d-none d-md-block">
    <span class="search-icon"><i data-lucide="search"></i></span>
    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" id="erpGlobalSearch" placeholder="Search leads, clients, projects... (Ctrl+K)">
  </form>

  <div class="erp-topbar-right">
    <!-- Quick Create (+) -->
    <div class="dropdown">
      <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" data-bs-toggle="dropdown" title="Quick Create">
        <i data-lucide="plus"></i><span class="d-none d-sm-inline">Create</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end" style="width:200px;">
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('leads.create') }}"><i data-lucide="user-plus"></i>New Lead</a></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('clients.create') }}"><i data-lucide="building-2"></i>New Client</a></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('quotations.create') }}"><i data-lucide="file-plus"></i>New Quotation</a></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('projects.create') }}"><i data-lucide="folder-plus"></i>New Project</a></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('tasks.create') }}"><i data-lucide="check-square"></i>New Task</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('payments.create') }}"><i data-lucide="indian-rupee"></i>Record Payment</a></li>
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('invoices.create') }}"><i data-lucide="receipt"></i>Create Invoice</a></li>
      </ul>
    </div>

    <!-- Notifications -->
    <div class="dropdown">
      <button class="erp-icon-btn" data-bs-toggle="dropdown" title="Reminders &amp; Alerts">
        <i data-lucide="bell"></i>
      </button>
      <div class="dropdown-menu dropdown-menu-end p-0" style="width:280px;">
        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-semibold small">Notifications</span>
          <a href="{{ route('reminders.index') }}" class="small">Reminders</a>
        </div>
        <div class="p-3 text-center small text-muted">
          No unread notifications.
        </div>
      </div>
    </div>

    <!-- Help -->
    <button class="erp-icon-btn d-none d-sm-inline-flex" data-bs-toggle="modal" data-bs-target="#erpHelpModal" title="Keyboard Shortcuts &amp; Help">
      <i data-lucide="help-circle"></i>
    </button>

    <!-- Profile Dropdown -->
    <div class="dropdown">
      <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 px-2 py-1" data-bs-toggle="dropdown">
        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:0.72rem;font-weight:700;">
          {{ substr(auth()->user()->name ?? 'N', 0, 1) }}
        </span>
        <span class="d-none d-md-inline small fw-medium">{{ auth()->user()->name ?? 'Navneet' }}</span>
        <i data-lucide="chevron-down" style="width:14px;height:14px;"></i>
      </button>
      <div class="dropdown-menu dropdown-menu-end p-2" style="width:210px;">
        <div class="px-2 py-1 border-bottom mb-1">
          <div class="fw-semibold small">{{ auth()->user()->name ?? 'Navneet' }}</div>
          <div class="text-muted" style="font-size:0.72rem;">Owner &bull; {{ auth()->user()->email ?? 'navneet@gsgwebsoft.com' }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
            <i data-lucide="log-out"></i>Sign Out
          </button>
        </form>
      </div>
    </div>
  </div>
</header>

<!-- Help Modal -->
<div class="modal fade" id="erpHelpModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title fw-semibold small">Workspace Shortcuts</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body small">
        <div class="d-flex justify-content-between py-1"><span>Global Search</span><kbd class="bg-light text-dark border">Ctrl + K</kbd></div>
        <div class="d-flex justify-content-between py-1"><span>Print Quote / Invoice</span><kbd class="bg-light text-dark border">Ctrl + P</kbd></div>
      </div>
    </div>
  </div>
</div>
