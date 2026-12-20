@extends('layouts.app')

@section('title', 'Task Details - ' . $task->code)
@section('breadcrumb', 'Delivery / Tasks / ' . $task->code)

@section('content')
  @php
    use App\Support\ErpHelper;
    $subs = $task->subtasks ?? [];
    $subDone = collect($subs)->where('done', true)->count();
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Tasks">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $task->title }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace">{{ $task->code }}</span>
          {!! ErpHelper::badge($task->priority) !!}
          {!! ErpHelper::badge($task->status) !!}
        </div>
        <div class="small text-muted">
          Project: <strong>{{ $task->project?->name ?: '—' }}</strong>
          @if($task->module) &bull; Module: <strong>{{ $task->module->name }}</strong> @endif
          &bull; Deadline: <strong class="text-dark">{{ $task->deadline ?: '—' }}</strong>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2 align-items-center">
      <span class="badge bg-light text-dark border font-monospace fs-6 px-3 py-2" id="timerDisplay">00:00:00</span>
      <button class="btn btn-sm btn-success px-3" id="timerBtn" type="button" onclick="toggleTimer()">
        <i data-lucide="play" class="me-1"></i>Start Timer
      </button>
      <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
        <i data-lucide="pencil" class="me-1"></i>Edit
      </a>
    </div>
  </div>

  <form method="POST" action="{{ route('tasks.logTime', $task) }}" id="timerForm" class="d-none">
    @csrf <input type="hidden" name="hours" id="timerHoursInput">
  </form>

  <!-- KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Estimated Hours</div><div class="kpi-value">{{ $task->est_hours }}h</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Logged Hours</div><div class="kpi-value text-info">{{ $task->actual_hours }}h</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="timer"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Subtasks Done</div><div class="kpi-value text-success">{{ $subDone }} / {{ count($subs) }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="list-checks"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Comments</div><div class="kpi-value text-dark">{{ count($task->comments ?? []) }}</div></div>
          <div class="kpi-icon bg-light text-muted"><i data-lucide="message-square"></i></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 align-items-start">
    <div class="col-lg-7">
      <div class="erp-card mb-3 overflow-hidden">
        <div class="erp-card-header-soft">
          <h6 class="erp-card-title mb-0">Description &amp; Scope</h6>
        </div>
        <div class="erp-card-body">
          <p class="small text-dark mb-0" style="line-height:1.6;">{{ $task->description ?: 'No description provided.' }}</p>
        </div>
      </div>

      <div class="erp-card overflow-hidden">
        <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
          <h6 class="erp-card-title mb-0">Subtasks Checklist</h6>
          <span class="small text-muted">{{ $subDone }}/{{ count($subs) }} completed</span>
        </div>
        <div class="erp-card-body">
          <div class="mb-3 d-flex flex-column gap-2">
            @forelse($subs as $idx => $s)
              <form method="POST" action="{{ route('tasks.subtasks.toggle', [$task, $idx]) }}" class="form-check p-2 rounded-2 bg-light border mb-0 ps-4">
                @csrf
                <input class="form-check-input ms-0 me-2" type="checkbox" {{ !empty($s['done']) ? 'checked' : '' }} onchange="this.form.submit()">
                <label class="form-check-label small fw-medium {{ !empty($s['done']) ? 'text-decoration-line-through text-muted' : 'text-dark' }}">
                  {{ $s['title'] }}
                </label>
              </form>
            @empty
              <div class="small text-muted">No subtasks added yet.</div>
            @endforelse
          </div>
          <form method="POST" action="{{ route('tasks.subtasks.add', $task) }}" class="input-group input-group-sm">
            @csrf
            <input type="text" name="title" class="form-control" placeholder="Add a subtask..." required>
            <button class="btn btn-primary px-3" type="submit"><i data-lucide="plus" class="me-1"></i>Add</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="erp-card overflow-hidden">
        <div class="erp-card-header-soft">
          <h6 class="erp-card-title mb-0">Comments &amp; Work Log</h6>
        </div>
        <div class="erp-card-body">
          <div class="mb-3 d-flex flex-column gap-2" style="max-height:300px;overflow-y:auto;">
            @forelse($task->comments ?? [] as $c)
              <div class="p-2 bg-light border rounded-2 small text-dark">{{ $c }}</div>
            @empty
              <div class="small text-muted">No comments posted yet.</div>
            @endforelse
          </div>
          <form method="POST" action="{{ route('tasks.comments.add', $task) }}" class="input-group input-group-sm">
            @csrf
            <input type="text" name="comment" class="form-control" placeholder="Add comment or work note..." required>
            <button class="btn btn-primary px-3" type="submit">Post</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  let timerInterval = null, seconds = 0;
  window.toggleTimer = function () {
    const btn = document.getElementById('timerBtn');
    if (timerInterval) {
      clearInterval(timerInterval);
      document.getElementById('timerHoursInput').value = Math.max(0.05, (seconds / 3600).toFixed(2));
      document.getElementById('timerForm').submit();
    } else {
      btn.innerHTML = '<i data-lucide="square" class="me-1"></i>Stop & Log';
      btn.classList.replace('btn-success', 'btn-danger');
      if (window.lucide) lucide.createIcons();
      timerInterval = setInterval(() => {
        seconds++;
        const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        document.getElementById('timerDisplay').textContent = `${h}:${m}:${s}`;
      }, 1000);
    }
  };
</script>
@endpush
