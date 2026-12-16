@extends('layouts.app')

@section('title', $task ? 'Edit Task' : 'Add Task')
@section('breadcrumb', 'Project Management / Tasks / ' . ($task ? 'Edit' : 'Add'))

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">{{ $task ? 'Edit Task: ' . $task->code : 'Add New Task' }}</h6><a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ $task ? route('tasks.update', $task) : route('tasks.store') }}" class="row g-3">
        @csrf @if($task) @method('PUT') @endif
        <div class="col-md-3"><label class="form-label small fw-semibold">Task ID</label><input type="text" name="code" class="form-control" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-5"><label class="form-label small fw-semibold">Task Title *</label><input type="text" name="title" class="form-control" value="{{ old('title', $task?->title) }}" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Project *</label><select name="project_id" class="form-select">@foreach($projects as $p)<option value="{{ $p->id }}" {{ old('project_id', $task?->project_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Module</label><select name="project_module_id" class="form-select"><option value="">-- Optional --</option>@foreach($modules as $m)<option value="{{ $m->id }}" {{ old('project_module_id', $task?->project_module_id) == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $task?->start_date ?? now()->toDateString()) }}"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Deadline</label><input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task?->deadline ?? now()->addDays(7)->toDateString()) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Est. Hours</label><input type="number" step="0.5" name="est_hours" class="form-control" value="{{ old('est_hours', $task?->est_hours ?? 12) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Actual Hours</label><input type="number" step="0.5" name="actual_hours" class="form-control" value="{{ old('actual_hours', $task?->actual_hours ?? 0) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select">@foreach(['Low','Medium','High','Critical'] as $pri)<option {{ old('priority', $task?->priority ?? 'High') === $pri ? 'selected' : '' }}>{{ $pri }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Status</label><select name="status" class="form-select">@foreach(['To Do','In Progress','Review','Done'] as $st)<option {{ old('status', $task?->status ?? 'To Do') === $st ? 'selected' : '' }}>{{ $st }}</option>@endforeach</select></div>
        <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $task?->description) }}</textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save Task</button></div>
      </form>
    </div>
  </div>
@endsection
