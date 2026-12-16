@extends('layouts.app')

@section('title', 'Task Details & Timer')
@section('breadcrumb', 'Project Management / Tasks / ' . $task->code)

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div><h5 class="fw-bold mb-0">{{ $task->code }}: {{ $task->title }}</h5><div class="small text-muted">{{ $task->project?->name }} &bull; Deadline: {{ $task->deadline }}</div></div>
    <div class="d-flex gap-2 align-items-center">
      <span class="badge bg-light text-dark border fs-6" id="timerDisplay">00:00:00</span>
      <button class="btn btn-sm btn-success" id="timerBtn" type="button" onclick="toggleTimer()"><i class="bi bi-play-fill me-1"></i>Start Timer</button>
      <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
      <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light border">Back</a>
    </div>
  </div>

  <form method="POST" action="{{ route('tasks.logTime', $task) }}" id="timerForm" class="d-none">
    @csrf <input type="hidden" name="hours" id="timerHoursInput">
  </form>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="erp-card mb-3 p-3">
        <h6 class="fw-bold">Description</h6>
        <p class="small text-muted mb-2">{{ $task->description ?: '-' }}</p>
        <div class="small">Estimated: <strong>{{ $task->est_hours }}h</strong> &bull; Actual: <strong>{{ $task->actual_hours }}h</strong> &bull; Status: {!! ErpHelper::badge($task->status) !!}</div>
      </div>

      <div class="erp-card p-3">
        <h6 class="fw-bold mb-2">Subtasks</h6>
        <div class="mb-3">
          @forelse($task->subtasks ?? [] as $idx => $s)
            <form method="POST" action="{{ route('tasks.subtasks.toggle', [$task, $idx]) }}" class="form-check mb-1">
              @csrf
              <input class="form-check-input" type="checkbox" {{ !empty($s['done']) ? 'checked' : '' }} onchange="this.form.submit()">
              <label class="form-check-label small {{ !empty($s['done']) ? 'text-decoration-line-through text-muted' : '' }}">{{ $s['title'] }}</label>
            </form>
          @empty
            <p class="small text-muted">No subtasks yet.</p>
          @endforelse
        </div>
        <form method="POST" action="{{ route('tasks.subtasks.add', $task) }}" class="input-group input-group-sm">
          @csrf
          <input type="text" name="title" class="form-control" placeholder="Add subtask..." required>
          <button class="btn btn-outline-primary" type="submit">Add</button>
        </form>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="erp-card p-3">
        <h6 class="fw-bold mb-2">Comments &amp; Work Log</h6>
        <div class="mb-3">
          @forelse($task->comments ?? [] as $c)
            <div class="p-2 bg-light rounded small mb-2">{{ $c }}</div>
          @empty
            <p class="small text-muted">No comments yet.</p>
          @endforelse
        </div>
        <form method="POST" action="{{ route('tasks.comments.add', $task) }}" class="input-group input-group-sm">
          @csrf
          <input type="text" name="comment" class="form-control" placeholder="Add comment or work note..." required>
          <button class="btn btn-primary" type="submit">Post</button>
        </form>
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
      btn.innerHTML = '<i class="bi bi-stop-fill me-1"></i>Stop & Log';
      btn.classList.replace('btn-success', 'btn-danger');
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
