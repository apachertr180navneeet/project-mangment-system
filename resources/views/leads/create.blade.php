@extends('layouts.app')

@section('title', 'Add New Lead')
@section('breadcrumb', 'CRM / Leads / New')

@section('content')
  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Leads">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Add New Lead</h4>
          <span class="badge bg-soft-primary text-primary fw-semibold">{{ $nextCode }}</span>
        </div>
        <div class="small text-muted">Register a new incoming inquiry into your CRM pipeline.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="leadPageForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="plus" class="me-1"></i>Create Lead
      </button>
    </div>
  </div>

  <form id="leadPageForm" method="POST" action="{{ route('leads.store') }}" novalidate>
    @csrf
    <input type="hidden" name="lead_code" value="{{ $nextCode }}">
    <input type="hidden" name="status" id="fStatus" value="New">

    @if($errors->any())
      <div class="alert alert-danger small py-2 mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row g-3">
      <!-- Left Main Column -->
      <div class="col-lg-8">
        <!-- Step 1: Client & Contact -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="user-plus" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Client &amp; Contact Details</h6>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Client Name <span class="text-danger">*</span></label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-quick-add-client" style="font-size:0.74rem;">+ Add Client</button>
                </div>
                <select name="client_name" id="fClientName" class="form-select" required>
                  <option value="">-- Select Client --</option>
                  @foreach($clients as $c)
                    <option value="{{ $c->name }}"
                            data-company="{{ $c->company }}"
                            data-mobile="{{ $c->mobile }}"
                            data-whatsapp="{{ $c->whatsapp }}"
                            data-email="{{ $c->email }}"
                            {{ old('client_name') === $c->name ? 'selected' : '' }}>
                      {{ $c->name }}@if($c->company) ({{ $c->company }})@endif
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company" id="fCompany" class="form-control" placeholder="e.g. ABC Technologies" value="{{ old('company') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i data-lucide="phone" style="width:14px;height:14px;"></i></span>
                  <input type="text" name="mobile" id="fMobile" class="form-control" placeholder="10-digit mobile number" value="{{ old('mobile') }}" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">WhatsApp Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-success"><i data-lucide="message-circle" style="width:14px;height:14px;"></i></span>
                  <input type="text" name="whatsapp" id="fWhatsapp" class="form-control" placeholder="e.g. 919810011223 (optional)" value="{{ old('whatsapp') }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i data-lucide="mail" style="width:14px;height:14px;"></i></span>
                  <input type="email" name="email" class="form-control" placeholder="client@company.com" value="{{ old('email') }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Lead Date <span class="text-danger">*</span></label>
                <input type="date" name="lead_date" class="form-control" value="{{ old('lead_date', now()->toDateString()) }}" required>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 2: Classification & Notes -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="briefcase" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Classification &amp; Requirements</h6>
            </div>
            <span class="small text-muted">Step 2 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Lead Source</label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-manage-master" data-type="source" style="font-size:0.74rem;">+ Manage</button>
                </div>
                <select name="source" id="leadSourceSelect" class="form-select">
                  <option value="">-- Select Source --</option>
                  @foreach($sources as $s)
                    <option value="{{ $s }}" {{ old('source') === $s ? 'selected' : '' }}>{{ $s }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Project Category</label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-manage-master" data-type="category" style="font-size:0.74rem;">+ Manage</button>
                </div>
                <select name="category" id="leadCategorySelect" class="form-select">
                  <option value="">-- Select Category --</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Industry Type</label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-manage-master" data-type="industry" style="font-size:0.74rem;">+ Manage</button>
                </div>
                <select name="industry_type" id="leadIndustrySelect" class="form-select">
                  <option value="">-- Select Industry --</option>
                  @foreach($industries as $ind)
                    <option value="{{ $ind }}" {{ old('industry_type') === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Project Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Brief project scope, features, and client deliverables...">{{ old('description') }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label">Internal Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Initial call notes or next steps...">{{ old('notes') }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar Column -->
      <div class="col-lg-4">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Live Lead Preview</h6>
            <span class="badge bg-soft-info text-info">New</span>
          </div>
          <div class="erp-card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="lead-preview-avatar" id="sumAvatar">LD</div>
              <div class="min-w-0">
                <div class="fw-semibold text-dark text-truncate" id="sumCompany">Company Name</div>
                <div class="small text-muted text-truncate" id="sumClient">Client contact</div>
              </div>
            </div>
            <div class="d-flex flex-column gap-2 small pt-2 border-top">
              <div class="d-flex justify-content-between">
                <span class="text-muted">Lead Code</span>
                <span class="fw-semibold text-dark">{{ $nextCode }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Category</span>
                <span class="fw-medium text-dark text-end" id="sumCategory">—</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Industry</span>
                <span class="fw-medium text-dark text-end" id="sumIndustry">—</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Source</span>
                <span class="fw-medium text-dark text-end" id="sumSource">—</span>
              </div>
            </div>
          </div>
        </div>

        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <h6 class="erp-card-title mb-0">Initial Pipeline Stage</h6>
          </div>
          <div class="erp-card-body">
            <div class="stage-pill w-100 active" style="cursor:default;">
              <span class="stage-dot" style="background:#3B82F6;"></span>
              <span>New Lead</span>
            </div>
            <div class="small text-muted mt-2">New inquiries always enter the pipeline at the <strong>New</strong> stage.</div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body">
            <div class="d-flex align-items-start gap-2">
              <span class="kpi-icon bg-soft-success" style="width:28px;height:28px;border-radius:7px;flex-shrink:0;">
                <i data-lucide="message-circle" style="width:14px;height:14px;"></i>
              </span>
              <div class="small text-muted">
                <div class="fw-semibold text-dark mb-1">WhatsApp Auto-Format</div>
                Leave WhatsApp blank to auto-format <code>91</code> + your 10-digit mobile number.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-2 pb-3">
      <a href="{{ route('leads.index') }}" class="btn btn-light border px-3">Cancel</a>
      <button type="submit" class="btn btn-primary px-4">
        <i data-lucide="plus" class="me-1"></i>Create Lead
      </button>
    </div>
  </form>

  @include('leads.partials.quick-master-modal')
@endsection
