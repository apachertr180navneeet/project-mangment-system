@extends('layouts.app')

@section('title', 'Task & Subtask Management')
@section('breadcrumb', 'Project Management / Tasks')

@section('content')
  @php use App\Support\ErpHelper; $cols = ['To Do', 'In Progress', 'Review', 'Done']; @endphp
  <div class="erp-card mb-3">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('tasks.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:200px;" placeholder="Search tasks...">
        <select name="project_id" class="form-select form-select-sm" style="width:200px;" onchange="this.form.submit()">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <select name="priority" class="form-select form-select-sm" style="width:130px;" onchange="this.form.submit()">
          <option value="">All Priority</option>
          @foreach(['Critical','High','Medium','Low'] as $pri)
            <option value="{{ $pri }}" {{ request('priority') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
          @endforeach
        </select>
      </form>
      <div class="d-flex gap-2">
        <div class="btn-group btn-group-sm">
          <button class="btn btn-outline-primary active" id="btnKanban" type="button"><i class="bi bi-kanban me-1"></i>Board</button>
          <button class="btn btn-outline-primary" id="btnList" type="button"><i class="bi bi-list-ul me-1"></i>List</button>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Task</a>
      </div>
    </div>
  </div>

  <div id="kanbanView" class="kanban-board">
    @foreach($cols as $col)
      @php $items = $tasks->where('status', $col); @endphp
      <div class="kanban-col">
        <div class="kanban-col-header"><span>{{ $col }}</span><span class="badge bg-white text-dark border">{{ $items->count() }}</span></div>
        @foreach($items as $t)
          <div class="kanban-card {{ $t->delayed && $t->status !== 'Done' ? 'delayed' : '' }}">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <a href="{{ route('tasks.show', $t) }}" class="small fw-bold">{{ $t->code }}</a>
              {!! ErpHelper::badge($t->priority) !!}
            </div>
            <div class="fw-semibold small mb-1">{{ $t->title }}</div>
            <div class="text-muted mb-2" style="font-size:0.72rem;">{{ $t->project?->name }}</div>
            <div class="d-flex flex-wrap gap-1 mb-2">
              @if($t->delayed && $t->status !== 'Done')<span class="badge bg-soft-danger" style="font-size:0.68rem;">Delayed</span>@endif
              @if($t->carry_forward)<span class="badge bg-soft-warning" style="font-size:0.68rem;">Carry-Forward</span>@endif
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">{{ $t->deadline }}</span>
              <form method="POST" action="{{ route('tasks.move', $t) }}">
                @csrf
                <select name="status" class="form-select form-select-sm py-0" style="width:auto;font-size:0.72rem;" onchange="this.form.submit()">
                  @foreach($cols as $c)<option {{ $c === $t->status ? 'selected' : '' }}>{{ $c }}</option>@endforeach
                </select>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endforeach
  </div>

  <div id="listView" class="erp-card d-none">
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>ID</th><th>Task &amp; Project</th><th>Deadline</th><th>Hours (Est/Act)</th><th>Priority</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @foreach($tasks as $t)
            <tr>
              <td><a href="{{ route('tasks.show', $t) }}" class="fw-semibold">{{ $t->code }}</a></td>
              <td><div class="fw-semibold">{{ $t->title }}</div><div class="small text-muted">{{ $t->project?->name }}</div></td>
              <td>{{ $t->deadline }}</td>
              <td>{{ $t->est_hours }}h / {{ $t->actual_hours }}h</td>
              <td>{!! ErpHelper::badge($t->priority) !!}</td>
              <td>{!! ErpHelper::badge($t->status) !!}</td>
              <td class="text-end">
                <a href="{{ route('tasks.show', $t) }}" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></a>
                <a href="{{ route('tasks.edit', $t) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('btnKanban').addEventListener('click', function () {
    this.classList.add('active'); document.getElementById('btnList').classList.remove('active');
    document.getElementById('kanbanView').classList.remove('d-none'); document.getElementById('listView').classList.add('d-none');
  });
  document.getElementById('btnList').addEventListener('click', function () {
    this.classList.add('active'); document.getElementById('btnKanban').classList.remove('active');
    document.getElementById('listView').classList.remove('d-none'); document.getElementById('kanbanView').classList.add('d-none');
  });
</script>
@endpush
