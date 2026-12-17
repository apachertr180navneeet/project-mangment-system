@extends('layouts.app')

@section('title', 'Projects')
@section('breadcrumb', 'Delivery / Projects')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Projects</h4>
      <div class="small text-muted">Monitor delivery progress, deadlines, budgets, and live project status.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('projects.timeline') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="calendar" class="me-1"></i>Timeline
      </a>
      <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Add Project
      </a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Projects</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="folder-kanban"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Active Delivery</div><div class="kpi-value text-info" id="statActive">{{ $stats['active'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="activity"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Completed / Delivered</div><div class="kpi-value text-success" id="statCompleted">{{ $stats['completed'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Portfolio Value</div><div class="kpi-value text-primary" id="statValue">{{ ErpHelper::inr($stats['value']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search project, code, client...">
        <select id="filterStatus" class="form-select form-select-sm" style="width:155px;">
          <option value="">All Statuses</option>
          @foreach(['New','Planning','In Progress','Testing','Client Review','On Hold','Completed','Delivered','Cancelled'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <select id="filterPriority" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Priorities</option>
          @foreach(['Low','Medium','High','Urgent'] as $pr)
            <option value="{{ $pr }}" {{ request('priority') === $pr ? 'selected' : '' }}>{{ $pr }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="projectsTableWrap">
      @include('projects.partials.table', ['projects' => $projects])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('projects.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadProjects(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('projects.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const st = document.getElementById('filterStatus').value;
    const pr = document.getElementById('filterPriority').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    if (pr) targetUrl.searchParams.set('priority', pr); else targetUrl.searchParams.delete('priority');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('projectsTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statActive').textContent = data.stats.active;
      document.getElementById('statCompleted').textContent = data.stats.completed;
      document.getElementById('statValue').textContent = formatInr(data.stats.value);
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('projectsTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-project');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Project?',
        text: `Remove ${delBtn.dataset.name}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        confirmButtonText: 'Delete'
      });
      if (!result.isConfirmed) return;

      const res = await fetch(delBtn.dataset.url, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      await reloadProjects(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadProjects(pageLink.href);
    }
  });

  document.getElementById('projectsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.project-status-select');
    if (!sel) return;

    const res = await fetch(sel.dataset.url, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ status: sel.value })
    });
    const data = await res.json();
    toast(data.message);
    await reloadProjects(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadProjects(), 250);
  });
  document.getElementById('filterStatus').addEventListener('change', () => reloadProjects());
  document.getElementById('filterPriority').addEventListener('change', () => reloadProjects());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterPriority').value = '';
    reloadProjects();
  });
})();
</script>
@endpush
