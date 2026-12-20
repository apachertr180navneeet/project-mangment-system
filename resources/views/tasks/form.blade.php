@extends('layouts.app')

@section('title', $task ? 'Edit Task' : 'Add Task')
@section('breadcrumb', 'Delivery / Tasks / ' . ($task ? 'Edit' : 'Create'))

@section('content')
  @php
    $selectedProjectId = old('project_id', $task?->project_id ?? ($prefillProjectId ?? $projects->first()?->id));
    $currentStatus = old('status', $task?->status ?? 'To Do');
    $stageColors = [
      'To Do' => '#64748B',
      'In Progress' => '#3B82F6',
      'Review' => '#F59E0B',
      'Done' => '#16A34A',
    ];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Tasks">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $task ? 'Edit Task: ' . $task->title : 'Add New Task' }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace fw-semibold">{{ $nextCode }}</span>
        </div>
        <div class="small text-muted">Assign task to a project &amp; module, estimate effort hours, and set target deadline.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="taskForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>{{ $task ? 'Update Task' : 'Save Task' }}
      </button>
    </div>
  </div>

  <form id="taskForm" method="POST" action="{{ $task ? route('tasks.update', $task) : route('tasks.store') }}" novalidate>
    @csrf
    @if($task) @method('PUT') @endif
    <input type="hidden" name="code" value="{{ $nextCode }}">

    <div class="row g-3 align-items-start">
      <!-- Left Main Column -->
      <div class="col-lg-8">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="check-square" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Task &amp; Project Assignment</h6>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Task Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="tTitle" class="form-control" placeholder="e.g. Build REST API for Lead Sync" value="{{ old('title', $task?->title) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project <span class="text-danger">*</span></label>
                <select name="project_id" id="tProject" class="form-select" required>
                  <option value="">-- Select Project --</option>
                  @foreach($projects as $p)
                    <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>{{ $p->code }} — {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project Module</label>
                <select name="project_module_id" id="tModule" class="form-select">
                  <option value="">-- Optional --</option>
                  @foreach($modules as $m)
                    <option value="{{ $m->id }}" data-project-id="{{ $m->project_id }}" {{ old('project_module_id', $task?->project_module_id) == $m->id ? 'selected' : '' }}>
                      {{ $m->code }} — {{ $m->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Description &amp; Acceptance Criteria</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Outline deliverables, edge cases, or technical notes...">{{ old('description', $task?->description) }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="clock" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Schedule &amp; Effort Hours</h6>
            </div>
            <span class="small text-muted">Step 2 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $task?->start_date ?? now()->toDateString()) }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" id="tDeadline" class="form-control" value="{{ old('deadline', $task?->deadline ?? now()->addDays(7)->toDateString()) }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Est. Hours <span class="text-danger">*</span></label>
                <input type="number" step="0.5" name="est_hours" id="tEstHours" class="form-control" value="{{ old('est_hours', $task?->est_hours ?? 8) }}" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Actual Hours</label>
                <input type="number" step="0.5" name="actual_hours" id="tActHours" class="form-control" value="{{ old('actual_hours', $task?->actual_hours ?? 0) }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar Column -->
      <div class="col-lg-4">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Task Status</h6>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $nextCode }}</span>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="status" id="tStatus" value="{{ $currentStatus }}">
            <div class="stage-pill-grid mb-3">
              @foreach($stageColors as $st => $dotColor)
                <button type="button"
                        class="stage-pill {{ $currentStatus === $st ? 'active' : '' }}"
                        data-stage="{{ $st }}">
                  <span class="stage-dot" style="background:{{ $dotColor }};"></span>
                  <span>{{ $st }}</span>
                </button>
              @endforeach
            </div>

            <label class="form-label">Priority</label>
            <select name="priority" id="tPriority" class="form-select">
              @foreach(['Low','Medium','High','Critical'] as $pri)
                <option value="{{ $pri }}" {{ old('priority', $task?->priority ?? 'High') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i data-lucide="check" class="me-1"></i>{{ $task ? 'Update Task' : 'Save Task' }}
            </button>
            <a href="{{ route('tasks.index') }}" class="btn btn-light border">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
$(function () {
  $('#taskForm').validate({
    rules: {
      title: { required: true, minlength: 2 },
      project_id: { required: true },
      est_hours: { required: true, number: true, min: 0 }
    }
  });

  function filterModules() {
    const pid = document.getElementById('tProject').value;
    const modSelect = document.getElementById('tModule');
    let valid = false;
    Array.from(modSelect.options).forEach((opt) => {
      if (!opt.value) { opt.hidden = false; return; }
      const match = !pid || opt.dataset.projectId === pid;
      opt.hidden = !match;
      if (match && opt.selected) valid = true;
    });
    if (!valid) modSelect.value = '';
  }

  document.getElementById('tProject').addEventListener('change', filterModules);
  filterModules();

  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      document.getElementById('tStatus').value = pill.dataset.stage;
    });
  });
});
</script>
@endpush
