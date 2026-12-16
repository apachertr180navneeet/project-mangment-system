<div class="erp-sidebar-backdrop" id="erpSidebarBackdrop"></div>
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
