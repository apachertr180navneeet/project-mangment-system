<div class="erp-sidebar-backdrop" id="erpSidebarBackdrop"></div>
<aside class="erp-sidebar" id="erpSidebar">
  <a href="{{ route('dashboard') }}" class="erp-sidebar-brand">
    <div class="erp-brand-logo">G</div>
    <div class="erp-brand-text">
      <div class="erp-brand-title">GSG WebSoft</div>
      <div class="erp-brand-sub">Workspace &bull; ERP</div>
    </div>
  </a>

  <nav class="erp-sidebar-nav">
    <a href="{{ route('dashboard') }}" class="erp-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
      <span class="erp-nav-link-inner"><i data-lucide="layout-dashboard"></i><span>Dashboard</span></span>
    </a>

    <!-- CRM & Sales Expandable Group -->
    @php $crmOpen = request()->routeIs('leads.*', 'clients.*', 'quotations.*', 'masters.*'); @endphp
    <div class="erp-nav-section">CRM &amp; Sales</div>
    <a class="erp-nav-link {{ $crmOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuCrm" role="button" aria-expanded="{{ $crmOpen ? 'true' : 'false' }}">
      <span class="erp-nav-link-inner"><i data-lucide="briefcase"></i><span>CRM &amp; Pipeline</span></span>
      <i data-lucide="chevron-down" class="erp-nav-chevron"></i>
    </a>
    <div class="collapse {{ $crmOpen ? 'show' : '' }} erp-submenu" id="menuCrm">
      <a href="{{ route('leads.index') }}" class="erp-nav-link {{ request()->routeIs('leads.*') && !request()->routeIs('leads.followups') ? 'active' : '' }}"><span>Leads</span></a>
      <a href="{{ route('leads.followups') }}" class="erp-nav-link {{ request()->routeIs('leads.followups') ? 'active' : '' }}"><span>Follow-ups</span></a>
      <a href="{{ route('clients.index') }}" class="erp-nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"><span>Clients</span></a>
      <a href="{{ route('quotations.index') }}" class="erp-nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}"><span>Quotations</span></a>
      <a href="{{ route('masters.index') }}" class="erp-nav-link {{ request()->routeIs('masters.*') ? 'active' : '' }}"><span>Masters</span></a>
    </div>

    <!-- Project Management Expandable Group -->
    @php $prjOpen = request()->routeIs('projects.*', 'modules.*', 'tasks.*', 'milestones.*', 'testing.*', 'feedback.*', 'addons.*'); @endphp
    <div class="erp-nav-section">Delivery</div>
    <a class="erp-nav-link {{ $prjOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuProjects" role="button" aria-expanded="{{ $prjOpen ? 'true' : 'false' }}">
      <span class="erp-nav-link-inner"><i data-lucide="folder-kanban"></i><span>Project Delivery</span></span>
      <i data-lucide="chevron-down" class="erp-nav-chevron"></i>
    </a>
    <div class="collapse {{ $prjOpen ? 'show' : '' }} erp-submenu" id="menuProjects">
      <a href="{{ route('projects.index') }}" class="erp-nav-link {{ request()->routeIs('projects.*') && !request()->routeIs('projects.timeline') ? 'active' : '' }}"><span>Projects</span></a>
      <a href="{{ route('modules.index') }}" class="erp-nav-link {{ request()->routeIs('modules.*') ? 'active' : '' }}"><span>Project Modules</span></a>
      <a href="{{ route('tasks.index') }}" class="erp-nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}"><span>Tasks &amp; Subtasks</span></a>
      <a href="{{ route('milestones.index') }}" class="erp-nav-link {{ request()->routeIs('milestones.*') ? 'active' : '' }}"><span>Milestones</span></a>
      <a href="{{ route('projects.timeline') }}" class="erp-nav-link {{ request()->routeIs('projects.timeline') ? 'active' : '' }}"><span>Timeline</span></a>
      <a href="{{ route('addons.index') }}" class="erp-nav-link {{ request()->routeIs('addons.*') ? 'active' : '' }}"><span>Project Add-ons</span></a>
      <a href="{{ route('testing.index') }}" class="erp-nav-link {{ request()->routeIs('testing.*') ? 'active' : '' }}"><span>QA &amp; Testing</span></a>
      <a href="{{ route('feedback.index') }}" class="erp-nav-link {{ request()->routeIs('feedback.*') ? 'active' : '' }}"><span>Client Feedback</span></a>
    </div>

    <!-- Finance Expandable Group -->
    @php $finOpen = request()->routeIs('payments.*', 'invoices.*', 'expenses.*'); @endphp
    <div class="erp-nav-section">Finance</div>
    <a class="erp-nav-link {{ $finOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuFinance" role="button" aria-expanded="{{ $finOpen ? 'true' : 'false' }}">
      <span class="erp-nav-link-inner"><i data-lucide="indian-rupee"></i><span>Billing &amp; Finance</span></span>
      <i data-lucide="chevron-down" class="erp-nav-chevron"></i>
    </a>
    <div class="collapse {{ $finOpen ? 'show' : '' }} erp-submenu" id="menuFinance">
      <a href="{{ route('payments.index') }}" class="erp-nav-link {{ request()->routeIs('payments.index', 'payments.create') ? 'active' : '' }}"><span>Payments</span></a>
      <a href="{{ route('payments.outstanding') }}" class="erp-nav-link {{ request()->routeIs('payments.outstanding') ? 'active' : '' }}"><span>Outstanding</span></a>
      <a href="{{ route('invoices.index') }}" class="erp-nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}"><span>Invoices</span></a>
      <a href="{{ route('expenses.index') }}" class="erp-nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"><span>Expenses</span></a>
    </div>

    <div class="erp-nav-section">Communication</div>
    <a href="{{ route('whatsapp.index') }}" class="erp-nav-link {{ request()->routeIs('whatsapp.index', 'whatsapp.log') ? 'active' : '' }}" title="WhatsApp Messages">
      <span class="erp-nav-link-inner"><i data-lucide="message-circle"></i><span>WhatsApp Messages</span></span>
    </a>
    <a href="{{ route('whatsapp.templates') }}" class="erp-nav-link {{ request()->routeIs('whatsapp.templates') ? 'active' : '' }}" title="Templates">
      <span class="erp-nav-link-inner"><i data-lucide="file-text"></i><span>Message Templates</span></span>
    </a>
    <a href="{{ route('reminders.index') }}" class="erp-nav-link {{ request()->routeIs('reminders.*') ? 'active' : '' }}" title="Reminders">
      <span class="erp-nav-link-inner"><i data-lucide="bell-ring"></i><span>Reminders</span></span>
    </a>

    <div class="erp-nav-section">Analytics</div>
    <a href="{{ route('reports.business') }}" class="erp-nav-link {{ request()->routeIs('reports.business') ? 'active' : '' }}" title="Business Reports">
      <span class="erp-nav-link-inner"><i data-lucide="trending-up"></i><span>Business Reports</span></span>
    </a>
    <a href="{{ route('reports.projects') }}" class="erp-nav-link {{ request()->routeIs('reports.projects') ? 'active' : '' }}" title="Project Reports">
      <span class="erp-nav-link-inner"><i data-lucide="bar-chart-3"></i><span>Project Reports</span></span>
    </a>
    <a href="{{ route('reports.financial') }}" class="erp-nav-link {{ request()->routeIs('reports.financial') ? 'active' : '' }}" title="Financial Reports">
      <span class="erp-nav-link-inner"><i data-lucide="pie-chart"></i><span>Financial Reports</span></span>
    </a>

    <div class="erp-nav-section">Configuration</div>
    <a href="{{ route('settings.index') }}" class="erp-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" title="Company Settings">
      <span class="erp-nav-link-inner"><i data-lucide="settings"></i><span>Company Settings</span></span>
    </a>
  </nav>
</aside>
