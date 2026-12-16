@extends('layouts.app')

@section('title', $project ? 'Edit Project' : 'Add Project')
@section('breadcrumb', 'Project Management / Projects / ' . ($project ? 'Edit' : 'Add'))

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">{{ $project ? 'Edit Project: ' . $project->code : 'Add Project' }}</h6><a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ $project ? route('projects.update', $project) : route('projects.store') }}" class="row g-3">
        @csrf
        @if($project) @method('PUT') @endif
        <div class="col-md-3"><label class="form-label small fw-semibold">Project Code</label><input type="text" name="code" class="form-control" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-5"><label class="form-label small fw-semibold">Project Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $project?->name) }}" required></div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Client *</label>
          <select name="client_id" class="form-select" required>
            @foreach($clients as $c)
              <option value="{{ $c->id }}" {{ old('client_id', $project?->client_id) == $c->id ? 'selected' : '' }}>{{ $c->company }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Received Date</label><input type="date" name="received_date" class="form-control" value="{{ old('received_date', $project?->received_date ?? now()->toDateString()) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Approval Date</label><input type="date" name="approval_date" class="form-control" value="{{ old('approval_date', $project?->approval_date ?? now()->toDateString()) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project?->start_date ?? now()->toDateString()) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Expected Delivery *</label><input type="date" name="expected_delivery" class="form-control" value="{{ old('expected_delivery', $project?->expected_delivery ?? now()->addDays(45)->toDateString()) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Actual Delivery</label><input type="date" name="actual_delivery" class="form-control" value="{{ old('actual_delivery', $project?->actual_delivery) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Project Amount (INR) *</label><input type="number" name="amount" class="form-control" value="{{ old('amount', $project?->amount ?? 150000) }}" required></div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Priority</label>
          <select name="priority" class="form-select">
            @foreach(['Low','Medium','High','Critical'] as $pri)
              <option {{ old('priority', $project?->priority ?? 'High') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Status</label>
          <select name="status" class="form-select">
            @foreach(['New','Planning','In Progress','Testing','Client Review','On Hold','Completed','Delivered','Cancelled'] as $st)
              <option {{ old('status', $project?->status ?? 'Planning') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Progress (%)</label><input type="number" name="progress" class="form-control" min="0" max="100" value="{{ old('progress', $project?->progress ?? 0) }}"></div>
        <div class="col-md-9"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $project?->description) }}</textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save Project</button></div>
      </form>
    </div>
  </div>
@endsection
