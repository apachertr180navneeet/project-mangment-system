@extends('layouts.app')

@section('title', $module ? 'Edit Module' : 'Add Module')
@section('breadcrumb', 'Delivery / Project Modules / ' . ($module ? 'Edit' : 'Create'))

@section('content')
  @php
    $selectedProjectId = old('project_id', $module?->project_id ?? ($prefillProjectId ?? $projects->first()?->id));
    $selectedMilestoneId = old('milestone_id', $module?->milestone_id ?? ($prefillMilestoneId ?? null));
    $currentStatus = old('status', $module?->status ?? 'Planning');
    $currentProgress = old('progress', $module?->progress ?? 0);
    $stageColors = [
      'Planning' => '#64748B',
      'In Progress' => '#3B82F6',
      'Testing' => '#F59E0B',
      'Client Review' => '#8B5CF6',
      'Completed' => '#16A34A',
    ];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('modules.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Modules">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $module ? 'Edit Module: ' . $module->name : 'Add Project Module' }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace fw-semibold">{{ $nextCode }}</span>
        </div>
        <div class="small text-muted">Assign module to a project, link a milestone, and configure budget &amp; delivery schedule.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('modules.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="moduleForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>{{ $module ? 'Update Module' : 'Save Module' }}
      </button>
    </div>
  </div>

  <form id="moduleForm" method="POST" action="{{ $module ? route('modules.update', $module) : route('modules.store') }}" novalidate>
    @csrf
    @if($module) @method('PUT') @endif

    @if($errors->any())
      <div class="alert alert-danger small py-2 mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row g-3 align-items-start">
      <!-- Left Main Column -->
      <div class="col-lg-8">
        <!-- Card 1: Module & Project Assignment -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="layers" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Module &amp; Milestone Assignment</h6>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Module Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="mName" class="form-control" placeholder="e.g. Authentication & Role Management" value="{{ old('name', $module?->name) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project <span class="text-danger">*</span></label>
                <select name="project_id" id="mProject" class="form-select" required>
                  <option value="">-- Select Project --</option>
                  @foreach($projects as $p)
                    <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>
                      {{ $p->code }} — {{ $p->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Milestone</label>
                  <a href="{{ route('milestones.index') }}" class="small text-primary text-decoration-none" style="font-size:0.74rem;">Manage Milestones</a>
                </div>
                <select name="milestone_id" id="mMilestone" class="form-select">
                  <option value="">-- Unassigned --</option>
                  @foreach($milestones as $ms)
                    <option value="{{ $ms->id }}"
                            data-project-id="{{ $ms->project_id }}"
                            {{ $selectedMilestoneId == $ms->id ? 'selected' : '' }}>
                      {{ $ms->code }} — {{ $ms->title }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Module Scope &amp; Deliverables</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe features, API endpoints, or UI screens included in this module...">{{ old('description', $module?->description) }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2: Schedule, Budget & Priority -->
        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="calendar" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Schedule, Budget &amp; Priority</h6>
            </div>
            <span class="small text-muted">Step 2 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Module Budget (INR)</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted fw-semibold">₹</span>
                  <input type="number" name="budget" id="mBudget" class="form-control" min="0" value="{{ old('budget', $module?->budget ?? 0) }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Priority</label>
                <select name="priority" id="mPriority" class="form-select">
                  @foreach(['Low','Medium','High','Critical'] as $pri)
                    <option value="{{ $pri }}" {{ old('priority', $module?->priority ?? 'Medium') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" id="mStart" class="form-control" value="{{ old('start_date', $module?->start_date ?? now()->toDateString()) }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">Target Deadline</label>
                <input type="date" name="deadline" id="mDeadline" class="form-control" value="{{ old('deadline', $module?->deadline ?? now()->addDays(20)->toDateString()) }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar Column -->
      <div class="col-lg-4">
        <!-- Live Preview Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Module Preview</h6>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $nextCode }}</span>
          </div>
          <div class="erp-card-body">
            <div class="fw-bold text-dark text-truncate" style="font-size:0.95rem;" id="sumName">{{ $module?->name ?: 'Untitled Module' }}</div>
            <div class="small text-muted text-truncate mb-3" id="sumProject">—</div>

            <div class="p-2 rounded-3 bg-light border mb-3 d-flex justify-content-between align-items-center">
              <span class="small text-muted">Allocated Budget</span>
              <span class="fw-bold text-primary" id="sumBudget">₹0</span>
            </div>

            <div class="d-flex flex-column gap-2 small">
              <div class="d-flex justify-content-between">
                <span class="text-muted">Milestone</span>
                <span class="fw-medium text-dark text-end text-truncate" style="max-width:170px;" id="sumMilestone">Unassigned</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Priority</span>
                <span class="fw-medium text-dark" id="sumPriority">{{ old('priority', $module?->priority ?? 'Medium') }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Deadline</span>
                <span class="fw-medium text-dark" id="sumDeadline">—</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Status & Progress Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Delivery Stage</h6>
            <span class="fw-bold text-primary small" id="lblProgress">{{ $currentProgress }}%</span>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="status" id="mStatus" value="{{ $currentStatus }}">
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

            <label class="form-label d-flex justify-content-between">
              <span>Completion Progress</span>
              <span class="text-muted small">0–100%</span>
            </label>
            <div class="d-flex align-items-center gap-2">
              <input type="range" class="form-range flex-grow-1" id="mProgressRange" min="0" max="100" value="{{ $currentProgress }}">
              <input type="number" name="progress" id="mProgress" class="form-control form-control-sm text-center" style="width:68px;" min="0" max="100" value="{{ $currentProgress }}">
            </div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i data-lucide="check" class="me-1"></i>{{ $module ? 'Update Module' : 'Save Module' }}
            </button>
            <a href="{{ route('modules.index') }}" class="btn btn-light border">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
$(function () {
  $('#moduleForm').validate({
    rules: {
      name: { required: true, minlength: 2 },
      project_id: { required: true },
      progress: { required: true, number: true, min: 0, max: 100 }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function filterMilestonesByProject() {
    const pid = document.getElementById('mProject').value;
    const msSelect = document.getElementById('mMilestone');
    let currentStillValid = false;

    Array.from(msSelect.options).forEach((opt) => {
      if (!opt.value) {
        opt.hidden = false;
        return;
      }
      const match = !pid || opt.dataset.projectId === pid;
      opt.hidden = !match;
      if (match && opt.selected) currentStillValid = true;
    });

    if (!currentStillValid) {
      msSelect.value = '';
    }
  }

  function updateSummary() {
    const projOpt = document.getElementById('mProject').selectedOptions[0];
    const msOpt = document.getElementById('mMilestone').selectedOptions[0];
    $('#sumName').text($('#mName').val().trim() || 'Untitled Module');
    $('#sumProject').text(projOpt && projOpt.value ? projOpt.textContent.trim() : 'Select a project');
    $('#sumMilestone').text(msOpt && msOpt.value ? msOpt.textContent.trim() : 'Unassigned');
    $('#sumBudget').text('₹' + Number($('#mBudget').val() || 0).toLocaleString('en-IN'));
    $('#sumPriority').text($('#mPriority').val() || 'Medium');
    $('#sumDeadline').text($('#mDeadline').val() || '—');
  }

  document.getElementById('mProject').addEventListener('change', () => {
    filterMilestonesByProject();
    updateSummary();
  });

  $('#mName, #mMilestone, #mBudget, #mPriority, #mDeadline').on('input change', updateSummary);

  // Stage pill selector
  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const stage = pill.dataset.stage;
      document.getElementById('mStatus').value = stage;
      if (stage === 'Completed') {
        $('#mProgress, #mProgressRange').val(100);
        $('#lblProgress').text('100%');
      }
    });
  });

  // Sync range & number progress
  $('#mProgressRange').on('input', function () {
    $('#mProgress').val(this.value);
    $('#lblProgress').text(this.value + '%');
  });
  $('#mProgress').on('input', function () {
    const val = Math.max(0, Math.min(100, Number(this.value || 0)));
    $('#mProgressRange').val(val);
    $('#lblProgress').text(val + '%');
  });

  filterMilestonesByProject();
  updateSummary();
});
</script>
@endpush
