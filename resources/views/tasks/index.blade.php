@extends('layouts.app')

@section('title', 'Tasks & Subtasks')
@section('breadcrumb', 'Delivery / Tasks & Subtasks')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Tasks &amp; Subtasks</h4>
      <div class="small text-muted">Organize project deliverables across Kanban board and List views with live time tracking.</div>
    </div>
    <div class="d-flex gap-2">
      <div class="btn-group btn-group-sm" role="group">
        <button class="btn btn-primary" id="btnKanban" type="button"><i data-lucide="columns-3" class="me-1"></i>Board</button>
        <button class="btn btn-outline-secondary" id="btnList" type="button"><i data-lucide="list" class="me-1"></i>List</button>
      </div>
      <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Task</a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Tasks</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="check-square"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">To Do</div><div class="kpi-value text-muted" id="statTodo">{{ $stats['todo'] }}</div></div>
          <div class="kpi-icon bg-light text-muted"><i data-lucide="circle-dashed"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">In Progress / Review</div><div class="kpi-value text-info" id="statActive">{{ $stats['active'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="activity"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Completed</div><div class="kpi-value text-success" id="statDone">{{ $stats['done'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter Bar -->
  <div class="erp-card mb-3">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:210px;" placeholder="Search task title or code...">
        <select id="filterProject" class="form-select form-select-sm" style="width:200px;">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <select id="filterPriority" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Priorities</option>
          @foreach(['Critical','High','Medium','Low'] as $pri)
            <option value="{{ $pri }}" {{ request('priority') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>
  </div>

  <!-- Board & List Containers -->
  <div id="tasksWorkspace">
    <div id="kanbanView">
      @include('tasks.partials.board', ['tasks' => $tasks])
    </div>
    <div id="listView" class="erp-card overflow-hidden d-none">
      @include('tasks.partials.list', ['tasks' => $tasks])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  async function reloadTasks() {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const url = new URL("{{ route('tasks.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const pid = document.getElementById('filterProject').value;
    const pri = document.getElementById('filterPriority').value;
    if (q) url.searchParams.set('q', q);
    if (pid) url.searchParams.set('project_id', pid);
    if (pri) url.searchParams.set('priority', pri);

    const res = await fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('kanbanView').innerHTML = data.boardHtml;
    document.getElementById('listView').innerHTML = data.listHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statTodo').textContent = data.stats.todo;
      document.getElementById('statActive').textContent = data.stats.active;
      document.getElementById('statDone').textContent = data.stats.done;
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('tasksWorkspace').addEventListener('change', async function (e) {
    const sel = e.target.closest('.task-move-select');
    if (!sel) return;

    const res = await fetch(sel.dataset.url, {
      method: 'POST',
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
    await reloadTasks();
  });

  document.getElementById('tasksWorkspace').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-task');
    if (!delBtn) return;

    const result = await Swal.fire({
      title: 'Delete Task?',
      text: `Remove "${delBtn.dataset.name}"?`,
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
    await reloadTasks();
  });

  document.getElementById('btnKanban').addEventListener('click', function () {
    this.classList.replace('btn-outline-secondary', 'btn-primary');
    document.getElementById('btnList').classList.replace('btn-primary', 'btn-outline-secondary');
    document.getElementById('kanbanView').classList.remove('d-none');
    document.getElementById('listView').classList.add('d-none');
  });

  document.getElementById('btnList').addEventListener('click', function () {
    this.classList.replace('btn-outline-secondary', 'btn-primary');
    document.getElementById('btnKanban').classList.replace('btn-primary', 'btn-outline-secondary');
    document.getElementById('listView').classList.remove('d-none');
    document.getElementById('kanbanView').classList.add('d-none');
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(reloadTasks, 250);
  });
  document.getElementById('filterProject').addEventListener('change', reloadTasks);
  document.getElementById('filterPriority').addEventListener('change', reloadTasks);
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterProject').value = '';
    document.getElementById('filterPriority').value = '';
    reloadTasks();
  });
})();
</script>
@endpush
