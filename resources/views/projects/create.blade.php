@extends('layouts.app')

@section('title', 'Create Project')
@section('breadcrumb', 'Delivery / Projects / Create')

@section('content')
  @php
    $currentStatus = old('status', 'Planning');
    $currentProgress = old('progress', 0);
    $stageColors = [
      'New' => '#64748B',
      'Planning' => '#3B82F6',
      'In Progress' => '#06B6D4',
      'Testing' => '#F59E0B',
      'Client Review' => '#8B5CF6',
      'On Hold' => '#94A3B8',
      'Completed' => '#16A34A',
      'Delivered' => '#15803D',
      'Cancelled' => '#DC2626',
    ];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('projects.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Projects">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Create New Project</h4>
          <span class="badge bg-soft-primary text-primary font-monospace fw-semibold">{{ $nextCode }}</span>
        </div>
        <div class="small text-muted">Set up client assignment, contract value, and delivery schedule.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('projects.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="projectForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="plus" class="me-1"></i>Create Project
      </button>
    </div>
  </div>

  <form id="projectForm" method="POST" action="{{ route('projects.store') }}" novalidate>
    @csrf
    <input type="hidden" name="code" value="{{ $nextCode }}">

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
        <!-- Step 1: Project & Client -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="folder-plus" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Project &amp; Client Setup</h6>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Project Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="pName" class="form-control" placeholder="e.g. Enterprise CRM & Billing Portal" value="{{ old('name') }}" required>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Client <span class="text-danger">*</span></label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-quick-add-client" style="font-size:0.74rem;">+ Add Client</button>
                </div>
                <select name="client_id" id="pClient" class="form-select" required>
                  <option value="">-- Select Client --</option>
                  @foreach($clients as $c)
                    <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>
                      {{ $c->company }} ({{ $c->contact_person }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Contract Value (INR) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted fw-semibold">₹</span>
                  <input type="number" name="amount" id="pAmount" class="form-control" value="{{ old('amount', 150000) }}" min="0" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Priority</label>
                <select name="priority" id="pPriority" class="form-select">
                  @foreach(['Low','Medium','High','Critical'] as $pri)
                    <option value="{{ $pri }}" {{ old('priority', 'High') === $pri ? 'selected' : '' }}>{{ $pri }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Project Scope &amp; Brief</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Outline deliverables, tech stack, and key objectives...">{{ old('description') }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 2: Schedule Dates -->
        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="calendar-range" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Delivery Schedule</h6>
            </div>
            <span class="small text-muted">Step 2 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">Received Date</label>
                <input type="date" name="received_date" class="form-control" value="{{ old('received_date', now()->toDateString()) }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Approval Date</label>
                <input type="date" name="approval_date" class="form-control" value="{{ old('approval_date', now()->toDateString()) }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" id="pStart" class="form-control" value="{{ old('start_date', now()->toDateString()) }}">
              </div>
              <div class="col-md-3">
                <label class="form-label">Expected Delivery <span class="text-danger">*</span></label>
                <input type="date" name="expected_delivery" id="pDelivery" class="form-control" value="{{ old('expected_delivery', now()->addDays(45)->toDateString()) }}" required>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar -->
      <div class="col-lg-4">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Project Preview</h6>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $nextCode }}</span>
          </div>
          <div class="erp-card-body">
            <div class="fw-bold text-dark text-truncate" style="font-size:0.95rem;" id="sumName">Untitled Project</div>
            <div class="small text-muted text-truncate mb-3" id="sumClient">Select a client</div>

            <div class="p-2 rounded-3 mb-3 d-flex justify-content-between align-items-center" style="background:#EFF6FF;border:1px solid #BFDBFE;">
              <span class="small fw-medium text-dark">Contract Value</span>
              <span class="fw-bold text-primary" id="sumAmount">₹1,50,000</span>
            </div>

            <div class="d-flex flex-column gap-2 small">
              <div class="d-flex justify-content-between">
                <span class="text-muted">Priority</span>
                <span class="fw-medium text-dark" id="sumPriority">High</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Start Date</span>
                <span class="fw-medium text-dark" id="sumStart">—</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Expected Delivery</span>
                <span class="fw-medium text-primary" id="sumDelivery">—</span>
              </div>
            </div>
          </div>
        </div>

        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Initial Stage &amp; Progress</h6>
            <span class="fw-bold text-primary small" id="lblProgress">{{ $currentProgress }}%</span>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="status" id="pStatus" value="{{ $currentStatus }}">
            <div class="stage-pill-grid mb-3">
              @foreach(array_slice($stageColors, 0, 6, true) as $st => $dotColor)
                <button type="button"
                        class="stage-pill {{ $currentStatus === $st ? 'active' : '' }}"
                        data-stage="{{ $st }}">
                  <span class="stage-dot" style="background:{{ $dotColor }};"></span>
                  <span>{{ $st }}</span>
                </button>
              @endforeach
            </div>
            <div class="d-flex align-items-center gap-2">
              <input type="range" class="form-range flex-grow-1" id="pProgressRange" min="0" max="100" value="{{ $currentProgress }}">
              <input type="number" name="progress" id="pProgress" class="form-control form-control-sm text-center" style="width:68px;" min="0" max="100" value="{{ $currentProgress }}">
            </div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i data-lucide="plus" class="me-1"></i>Create Project
            </button>
            <a href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </form>

  @include('projects.partials.form-scripts')
@endsection
