@extends('layouts.app')

@section('title', 'Edit Lead')
@section('breadcrumb', 'CRM / Leads / Edit')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Leads">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Edit Lead: {{ $lead->company }}</h4>
          <span class="badge bg-soft-primary text-primary fw-semibold">{{ $lead->lead_code }}</span>
        </div>
        <div class="small text-muted">Update contact information, classification, or advance pipeline stage.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="eye" class="me-1"></i>View Profile
      </a>
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="leadPageForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>Update Lead
      </button>
    </div>
  </div>

  <form id="leadPageForm" method="POST" action="{{ route('leads.update', $lead) }}" novalidate>
    @csrf
    @method('PUT')
    <input type="hidden" name="lead_code" value="{{ $lead->lead_code }}">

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
        <!-- Client & Contact -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="user" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Client &amp; Contact Information</h6>
            </div>
            <span class="small text-muted">Updated {{ $lead->updated_at?->diffForHumans() }}</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Client Name <span class="text-danger">*</span></label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-quick-add-client" style="font-size:0.74rem;">+ Add Client</button>
                </div>
                @php $selectedClient = old('client_name', $lead->client_name); @endphp
                <select name="client_name" id="fClientName" class="form-select" required>
                  <option value="">-- Select Client --</option>
                  @foreach($clients as $c)
                    <option value="{{ $c->name }}"
                            data-company="{{ $c->company }}"
                            data-mobile="{{ $c->mobile }}"
                            data-whatsapp="{{ $c->whatsapp }}"
                            data-email="{{ $c->email }}"
                            {{ $selectedClient === $c->name ? 'selected' : '' }}>
                      {{ $c->name }}@if($c->company) ({{ $c->company }})@endif
                    </option>
                  @endforeach
                  @if($selectedClient && !$clients->contains('name', $selectedClient))
                    <option value="{{ $selectedClient }}" selected>{{ $selectedClient }}</option>
                  @endif
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company" id="fCompany" class="form-control" value="{{ old('company', $lead->company) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i data-lucide="phone" style="width:14px;height:14px;"></i></span>
                  <input type="text" name="mobile" id="fMobile" class="form-control" value="{{ old('mobile', $lead->mobile) }}" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">WhatsApp Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-success"><i data-lucide="message-circle" style="width:14px;height:14px;"></i></span>
                  <input type="text" name="whatsapp" id="fWhatsapp" class="form-control" value="{{ old('whatsapp', $lead->whatsapp) }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i data-lucide="mail" style="width:14px;height:14px;"></i></span>
                  <input type="email" name="email" class="form-control" value="{{ old('email', $lead->email) }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Lead Date <span class="text-danger">*</span></label>
                <input type="date" name="lead_date" class="form-control" value="{{ old('lead_date', $lead->lead_date) }}" required>
              </div>
            </div>
          </div>
        </div>

        <!-- Classification & Notes -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="briefcase" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Classification &amp; Requirements</h6>
            </div>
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
                    <option value="{{ $s }}" {{ old('source', $lead->source) === $s ? 'selected' : '' }}>{{ $s }}</option>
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
                    <option value="{{ $cat }}" {{ old('category', $lead->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                    <option value="{{ $ind }}" {{ old('industry_type', $lead->industry_type) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Project Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Brief project scope, features, and client deliverables...">{{ old('description', $lead->description) }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label">Internal Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Call summary, decision timeline, or next steps...">{{ old('notes', $lead->notes) }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar Column -->
      <div class="col-lg-4">
        @php
          $currentStatus = old('status', $lead->status ?? 'New');
          $stageColors = [
            'New' => '#3B82F6',
            'Contacted' => '#06B6D4',
            'Follow-up' => '#F59E0B',
            'Quotation Sent' => '#8B5CF6',
            'Converted' => '#16A34A',
            'Lost' => '#DC2626',
          ];
        @endphp

        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Pipeline Stage</h6>
            <span class="badge bg-soft-primary text-primary">{{ $lead->lead_code }}</span>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="status" id="fStatus" value="{{ $currentStatus }}">
            <div class="stage-pill-grid">
              @foreach($stageColors as $st => $dotColor)
                <button type="button"
                        class="stage-pill {{ $currentStatus === $st ? 'active' : '' }}"
                        data-stage="{{ $st }}">
                  <span class="stage-dot" style="background:{{ $dotColor }};"></span>
                  <span>{{ $st }}</span>
                </button>
              @endforeach
            </div>
          </div>
        </div>

        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <h6 class="erp-card-title mb-0">Lead Summary</h6>
          </div>
          <div class="erp-card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="lead-preview-avatar" id="sumAvatar">LD</div>
              <div class="min-w-0">
                <div class="fw-semibold text-dark text-truncate" id="sumCompany">{{ $lead->company }}</div>
                <div class="small text-muted text-truncate" id="sumClient">{{ $lead->client_name }}</div>
              </div>
            </div>
            <div class="d-flex flex-column gap-2 small pt-2 border-top">
              <div class="d-flex justify-content-between">
                <span class="text-muted">Category</span>
                <span class="fw-medium text-dark text-end" id="sumCategory">{{ $lead->category ?: '—' }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Industry</span>
                <span class="fw-medium text-dark text-end" id="sumIndustry">{{ $lead->industry_type ?: '—' }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Source</span>
                <span class="fw-medium text-dark text-end" id="sumSource">{{ $lead->source ?: '—' }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <a href="{{ ErpHelper::whatsappUrl($lead->whatsapp ?: $lead->mobile, 'Hello ' . $lead->client_name . ', following up regarding ' . ($lead->category ?: 'your inquiry')) }}"
               target="_blank"
               class="btn btn-sm btn-outline-success">
              <i data-lucide="message-circle" class="me-1"></i>Message on WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-2 pb-3">
      <a href="{{ route('leads.index') }}" class="btn btn-light border px-3">Cancel</a>
      <button type="submit" class="btn btn-primary px-4">
        <i data-lucide="check" class="me-1"></i>Update Lead
      </button>
    </div>
  </form>

  @include('leads.partials.quick-master-modal')
@endsection
