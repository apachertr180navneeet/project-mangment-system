@extends('layouts.app')

@section('title', 'Executive Business Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Hero Welcome Banner -->
  <div class="erp-hero-banner d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 mb-2">GSG WebSoft Solutions &bull; Command Center</span>
      <h4 class="fw-bold mb-1">Welcome back, {{ auth()->user()->name ?? 'Navneet' }}</h4>
      <div class="small text-white-50">Manage your leads, clients, quotations, projects, and INR collections from one place.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('leads.create') }}" class="btn btn-sm btn-light fw-semibold"><i class="bi bi-plus-lg me-1"></i>New Lead</a>
      <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-file-earmark-plus me-1"></i>New Quotation</a>
      <a href="{{ route('projects.create') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-kanban me-1"></i>New Project</a>
      <a href="{{ route('payments.create') }}" class="btn btn-sm btn-success"><i class="bi bi-currency-rupee me-1"></i>Record Payment</a>
    </div>
  </div>

  <!-- 11 KPI Cards -->
  <div class="row g-3 mb-4">
    @php
      $kpis = [
        ['Total Leads', $stats['total_leads'], $stats['converted_leads'] . ' converted', 'bi-person-lines-fill', 'primary', route('leads.index')],
        ['New Leads', $stats['new_leads'], 'Awaiting first touch', 'bi-stars', 'info', route('leads.index')],
        ['Converted Leads', $stats['converted_leads'], round(($stats['converted_leads'] / max(1, $stats['total_leads'])) * 100) . '% conversion', 'bi-check-circle', 'success', route('leads.index')],
        ['Active Projects', $stats['active_projects'], $stats['delayed_projects'] . ' delayed', 'bi-kanban', 'primary', route('projects.index')],
        ['Completed Projects', $stats['completed_projects'], 'Delivered', 'bi-trophy', 'success', route('projects.index')],
        ['Total Quotation Value', ErpHelper::inr($stats['total_quotation_value']), 'All quotations', 'bi-file-earmark-text', 'info', route('quotations.index')],
        ['Total Project Value', ErpHelper::inr($stats['total_project_value']), 'Approved projects', 'bi-briefcase', 'primary', route('projects.index')],
        ['Payment Received', ErpHelper::inr($stats['payment_received']), 'Confirmed INR', 'bi-currency-rupee', 'success', route('payments.index')],
        ['Payment Pending', ErpHelper::inr($stats['payment_pending']), 'Outstanding balance', 'bi-hourglass-split', 'warning', route('payments.outstanding')],
        ['Pending Tasks', $stats['pending_tasks'], 'Open tasks', 'bi-list-task', 'warning', route('tasks.index')],
        ['Delayed Projects', $stats['delayed_projects'], 'Past expected delivery', 'bi-exclamation-triangle', 'danger', route('projects.index')],
      ];
    @endphp
    @foreach($kpis as $k)
      <div class="col-6 col-md-4 col-xl-3">
        <a href="{{ $k[5] }}" class="kpi-card d-block text-decoration-none">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
              <div class="kpi-label">{{ $k[0] }}</div>
              <div class="kpi-value">{{ $k[1] }}</div>
              <div class="kpi-meta">{{ $k[2] }}</div>
            </div>
            <div class="kpi-icon bg-soft-{{ $k[4] }}"><i class="bi {{ $k[3] }}"></i></div>
          </div>
        </a>
      </div>
    @endforeach
  </div>

  <!-- Charts Row 1 -->
  <div class="row g-3 mb-4">
    <div class="col-lg-5">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Monthly Revenue (INR)</h6><a href="{{ route('reports.financial') }}" class="small">Full Report</a></div>
        <div class="erp-card-body"><canvas id="chartMonthlyRevenue" height="185"></canvas></div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Lead Conversion Funnel</h6><a href="{{ route('reports.business') }}" class="small">CRM Report</a></div>
        <div class="erp-card-body"><canvas id="chartLeadConversion" height="185"></canvas></div>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Payment Collection</h6><a href="{{ route('payments.index') }}" class="small">Details</a></div>
        <div class="erp-card-body"><canvas id="chartPaymentCollection" height="185"></canvas></div>
      </div>
    </div>
  </div>

  <!-- Charts Row 2 -->
  <div class="row g-3 mb-4">
    <div class="col-lg-6">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Project Status Distribution</h6><a href="{{ route('projects.index') }}" class="small">All Projects</a></div>
        <div class="erp-card-body"><canvas id="chartProjectStatus" height="160"></canvas></div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Task Status Overview</h6><a href="{{ route('tasks.index') }}" class="small">Task Board</a></div>
        <div class="erp-card-body"><canvas id="chartTaskStatus" height="160"></canvas></div>
      </div>
    </div>
  </div>

  <!-- Tables Row 1 -->
  <div class="row g-3 mb-4">
    <div class="col-lg-6">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Recent Leads</h6><a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border">View All</a></div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>ID</th><th>Client</th><th>Budget</th><th>Status</th></tr></thead>
            <tbody>
              @foreach($leads->take(5) as $l)
                <tr>
                  <td><a href="{{ route('leads.show', $l) }}" class="fw-semibold">{{ $l->lead_code }}</a></td>
                  <td>{{ $l->company }}<div class="small text-muted">{{ $l->client_name }}</div></td>
                  <td>{{ ErpHelper::inr($l->budget) }}</td>
                  <td>{!! ErpHelper::badge($l->status) !!}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Recent Projects</h6><a href="{{ route('projects.index') }}" class="btn btn-sm btn-light border">View All</a></div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>Project</th><th>Progress</th><th>Status</th></tr></thead>
            <tbody>
              @foreach($projects->take(5) as $p)
                <tr>
                  <td><a href="{{ route('projects.show', $p) }}" class="fw-semibold">{{ $p->name }}</a><div class="small text-muted">{{ $p->client?->company }}</div></td>
                  <td>
                    <div class="progress" style="height:6px;width:85px;"><div class="progress-bar bg-primary" style="width:{{ $p->progress }}%"></div></div>
                    <span class="small">{{ $p->progress }}%</span>
                  </td>
                  <td>{!! ErpHelper::badge($p->status) !!}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Tables Row 2 -->
  <div class="row g-3">
    <div class="col-lg-4">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Upcoming Follow-ups</h6><a href="{{ route('leads.followups') }}" class="small">View All</a></div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>Company</th><th>Follow-up</th><th>Status</th></tr></thead>
            <tbody>
              @foreach($upcomingFollowups as $l)
                <tr><td><a href="{{ route('leads.show', $l) }}">{{ $l->company }}</a></td><td>{{ $l->follow_up_date }}</td><td>{!! ErpHelper::badge($l->status) !!}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Upcoming Payments</h6><a href="{{ route('payments.outstanding') }}" class="small">Outstanding</a></div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>Project</th><th>Pending</th><th>Target</th></tr></thead>
            <tbody>
              @foreach($upcomingPayments as $up)
                <tr><td><a href="{{ route('projects.show', $up['project']) }}">{{ $up['project']->name }}</a></td><td class="fw-semibold text-warning">{{ ErpHelper::inr($up['balance']) }}</td><td>{{ $up['project']->expected_delivery }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Pending Tasks</h6><a href="{{ route('tasks.index') }}" class="small">Task Board</a></div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>Task</th><th>Deadline</th><th>Priority</th></tr></thead>
            <tbody>
              @foreach($pendingTasksList as $t)
                <tr><td><a href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a></td><td>{{ $t->deadline }}</td><td>{!! ErpHelper::badge($t->priority) !!}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  new Chart(document.getElementById('chartMonthlyRevenue'), {
    type: 'bar',
    data: {
      labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{ label: 'Revenue (INR)', data: [280000, 340000, 410000, 499000, 675260, 794850], backgroundColor: '#2563EB', borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });

  new Chart(document.getElementById('chartLeadConversion'), {
    type: 'doughnut',
    data: {
      labels: {!! json_encode($leadFunnel->keys()->values()) !!},
      datasets: [{ data: {!! json_encode($leadFunnel->values()) !!}, backgroundColor: ['#0284C7', '#2563EB', '#F59E0B', '#6366F1', '#16A34A', '#DC2626'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
  });

  new Chart(document.getElementById('chartPaymentCollection'), {
    type: 'pie',
    data: {
      labels: ['Received (INR)', 'Pending (INR)'],
      datasets: [{ data: [{{ $stats['payment_received'] }}, {{ $stats['payment_pending'] }}], backgroundColor: ['#16A34A', '#F59E0B'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
  });

  new Chart(document.getElementById('chartProjectStatus'), {
    type: 'bar',
    data: {
      labels: {!! json_encode($projectDist->keys()->values()) !!},
      datasets: [{ label: 'Projects', data: {!! json_encode($projectDist->values()) !!}, backgroundColor: '#0284C7', borderRadius: 5 }]
    },
    options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
  });

  new Chart(document.getElementById('chartTaskStatus'), {
    type: 'bar',
    data: {
      labels: {!! json_encode($taskDist->keys()->values()) !!},
      datasets: [{ label: 'Tasks', data: {!! json_encode($taskDist->values()) !!}, backgroundColor: ['#94A3B8', '#2563EB', '#F59E0B', '#16A34A'], borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });
</script>
@endpush
