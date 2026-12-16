@extends('layouts.app')

@section('title', $module ? 'Edit Module' : 'Add Module')
@section('breadcrumb', 'Project Management / Modules / ' . ($module ? 'Edit' : 'Add'))

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">{{ $module ? 'Edit Module: ' . $module->name : 'Add Project Module' }}</h6><a href="{{ route('modules.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ $module ? route('modules.update', $module) : route('modules.store') }}" class="row g-3">
        @csrf @if($module) @method('PUT') @endif
        <div class="col-md-6"><label class="form-label small fw-semibold">Module Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $module?->name) }}" required></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Project *</label><select name="project_id" class="form-select">@foreach($projects as $p)<option value="{{ $p->id }}" {{ old('project_id', $module?->project_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $module?->start_date ?? now()->toDateString()) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Deadline</label><input type="date" name="deadline" class="form-control" value="{{ old('deadline', $module?->deadline ?? now()->addDays(20)->toDateString()) }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select">@foreach(['Low','Medium','High','Critical'] as $pri)<option {{ old('priority', $module?->priority ?? 'Medium') === $pri ? 'selected' : '' }}>{{ $pri }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Progress %</label><input type="number" name="progress" class="form-control" min="0" max="100" value="{{ old('progress', $module?->progress ?? 0) }}"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Status</label><select name="status" class="form-select">@foreach(['Planning','In Progress','Testing','Client Review','Completed'] as $st)<option {{ old('status', $module?->status ?? 'Planning') === $st ? 'selected' : '' }}>{{ $st }}</option>@endforeach</select></div>
        <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $module?->description) }}</textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save Module</button></div>
      </form>
    </div>
  </div>
@endsection
