@extends('layouts.app')

@section('title', 'Project Modules')
@section('breadcrumb', 'Delivery / Project Modules')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Project Modules</h4>
      <div class="small text-muted">Milestone-wise modules auto-generated from converted quotations or added manually.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('milestones.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="flag" class="me-1"></i>Milestones
      </a>
      <a href="{{ route('modules.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Add Module
      </a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Modules</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="layers"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Active / Testing</div><div class="kpi-value text-info" id="statProgress">{{ $stats['in_progress'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="activity"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Completed</div><div class="kpi-value text-success" id="statCompleted">{{ $stats['completed'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Module Budget</div><div class="kpi-value text-primary" id="statBudget">{{ ErpHelper::inr($stats['budget']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header flex-wrap gap-2">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:190px;" placeholder="Search module, code...">
        <select id="filterProject" class="form-select form-select-sm" style="width:185px;">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <select id="filterMilestone" class="form-select form-select-sm" style="width:185px;">
          <option value="">All Milestones</option>
          @foreach($milestones as $ms)
            <option value="{{ $ms->id }}" {{ request('milestone_id') == $ms->id ? 'selected' : '' }}>{{ $ms->code }} — {{ $ms->title }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:135px;">
          <option value="">All Status</option>
          @foreach(['Planning','In Progress','Testing','Client Review','Completed'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div class="d-flex align-items-center gap-2 ms-auto">
        <div id="tableLoader" class="small text-primary d-none">
          <span class="spinner-border spinner-border-sm me-1"></span>Updating...
        </div>
        <div class="btn-group btn-group-sm" role="group" id="moduleViewToggle">
          <button type="button" class="btn {{ $viewMode === 'grouped' ? 'btn-primary' : 'btn-outline-secondary' }}" data-view="grouped" title="Milestone View">
            <i data-lucide="layers" class="me-1"></i>Milestones
          </button>
          <button type="button" class="btn {{ $viewMode === 'list' ? 'btn-primary' : 'btn-outline-secondary' }}" data-view="list" title="Table View">
            <i data-lucide="list" class="me-1"></i>List
          </button>
        </div>
      </div>
    </div>

    <div id="modulesTableWrap">
      @if($viewMode === 'list')
        @include('modules.partials.table', ['modules' => $modules])
      @else
        @include('modules.partials.grouped', ['groupedModules' => $groupedModules])
      @endif
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('modules.index') }}";
  let activeView = "{{ $viewMode }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadModules(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('modules.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const pid = document.getElementById('filterProject').value;
    const mid = document.getElementById('filterMilestone').value;
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (pid) targetUrl.searchParams.set('project_id', pid); else targetUrl.searchParams.delete('project_id');
    if (mid) targetUrl.searchParams.set('milestone_id', mid); else targetUrl.searchParams.delete('milestone_id');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    targetUrl.searchParams.set('view', activeView);
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('modulesTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statProgress').textContent = data.stats.in_progress;
      document.getElementById('statCompleted').textContent = data.stats.completed;
      document.getElementById('statBudget').textContent = formatInr(data.stats.budget);
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('modulesTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-module');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Module?',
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
      await reloadModules(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadModules(pageLink.href);
    }
  });

  document.getElementById('modulesTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.module-status-select');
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
    await reloadModules(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadModules(), 250);
  });
  ['filterProject', 'filterMilestone', 'filterStatus'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => reloadModules());
  });
  document.getElementById('moduleViewToggle').addEventListener('click', function (e) {
    const btn = e.target.closest('[data-view]');
    if (!btn) return;
    activeView = btn.dataset.view;
    this.querySelectorAll('[data-view]').forEach((b) => {
      b.classList.toggle('btn-primary', b === btn);
      b.classList.toggle('btn-outline-secondary', b !== btn);
    });
    reloadModules();
  });

  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterProject').value = '';
    document.getElementById('filterMilestone').value = '';
    document.getElementById('filterStatus').value = '';
    reloadModules();
  });
})();
</script>
@endpush
