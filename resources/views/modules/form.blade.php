@extends('layouts.app')

@section('title', $module ? 'Edit Module' : 'Add Module')
@section('breadcrumb', 'Delivery / Project Modules / ' . ($module ? 'Edit' : 'Add'))

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('modules.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Modules">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $module ? 'Edit Module: ' . $module->name : 'Add Project Module' }}</h4>
        <div class="small text-muted">Assign module to a project, link a milestone, and track budget &amp; deadline.</div>
      </div>
    </div>
  </div>

  <div class="erp-card overflow-hidden">
    <div class="erp-card-header-soft">
      <h6 class="erp-card-title mb-0">Module Details</h6>
    </div>
    <div class="erp-card-body">
      <form id="moduleForm" method="POST" action="{{ $module ? route('modules.update', $module) : route('modules.store') }}" class="row g-3" novalidate>
        @csrf
        @if($module) @method('PUT') @endif

        <div class="col-md-4">
          <label class="form-label">Module Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $module?->name) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Project <span class="text-danger">*</span></label>
          <select name="project_id" class="form-select" required>
            @foreach($projects as $p)
              <option value="{{ $p->id }}" {{ old('project_id', $module?->project_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Milestone</label>
          <select name="milestone_id" class="form-select">
            <option value="">-- Unassigned --</option>
            @foreach($milestones as $ms)
              <option value="{{ $ms->id }}" {{ old('milestone_id', $module?->milestone_id) == $ms->id ? 'selected' : '' }}>
                {{ $ms->code }} — {{ $ms->title }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Budget (₹)</label>
          <input type="number" name="budget" class="form-control" min="0" value="{{ old('budget', $module?->budget ?? 0) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Start Date</label>
          <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $module?->start_date ?? now()->toDateString()) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Deadline</label>
          <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $module?->deadline ?? now()->addDays(20)->toDateString()) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Priority</label>
          <select name="priority" class="form-select">
            @foreach(['Low','Medium','High','Critical'] as $pri)
              <option {{ old('priority', $module?->priority ?? 'Medium') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Progress %</label>
          <input type="number" name="progress" class="form-control" min="0" max="100" value="{{ old('progress', $module?->progress ?? 0) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            @foreach(['Planning','In Progress','Testing','Client Review','Completed'] as $st)
              <option {{ old('status', $module?->status ?? 'Planning') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="2">{{ old('description', $module?->description) }}</textarea>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2">
          <a href="{{ route('modules.index') }}" class="btn btn-light border">Cancel</a>
          <button type="submit" class="btn btn-primary px-4">
            <i data-lucide="check" class="me-1"></i>{{ $module ? 'Update Module' : 'Save Module' }}
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
$(function () {
  $('#moduleForm').validate({
    rules: {
      name: { required: true, minlength: 2 },
      project_id: { required: true },
      progress: { required: true, number: true, min: 0, max: 100 }
    }
  });
});
</script>
@endpush
