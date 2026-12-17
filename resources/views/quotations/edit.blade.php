@extends('layouts.app')

@section('title', 'Edit Quotation')
@section('breadcrumb', 'CRM / Quotations / Edit')

@section('content')
  @php
    $currentStatus = old('status', $quotation->status ?? 'Draft');
    $stageColors = [
      'Draft' => '#64748B',
      'Sent' => '#06B6D4',
      'Approved' => '#16A34A',
      'Rejected' => '#DC2626',
    ];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Quotations">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Edit Quotation: {{ $quotation->project_name }}</h4>
          <span class="badge bg-soft-primary text-primary fw-semibold">{{ $quotation->quotation_number }}</span>
        </div>
        <div class="small text-muted">Update client details, modules, GST, or proposal status.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('quotations.preview', $quotation) }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="printer" class="me-1"></i>Preview / PDF
      </a>
      <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="qtnForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>Update Quotation
      </button>
    </div>
  </div>

  <form method="POST" action="{{ route('quotations.update', $quotation) }}" id="qtnForm" novalidate>
    @csrf
    @method('PUT')
    <input type="hidden" name="quotation_number" value="{{ $quotation->quotation_number }}">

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
      <!-- Left Workspace -->
      <div class="col-lg-8">
        <!-- Card 1: Client & Proposal Details -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="file-text" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Client &amp; Proposal Setup</h6>
            </div>
            <span class="small text-muted">Updated {{ $quotation->updated_at?->diffForHumans() }}</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Client <span class="text-danger">*</span></label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-quick-add-client" style="font-size:0.74rem;">+ Add Client</button>
                </div>
                <select name="client_id" id="qtnClientSelect" class="form-select" required>
                  <option value="">-- Select Client --</option>
                  @foreach($clients as $c)
                    <option value="{{ $c->id }}" {{ old('client_id', $quotation->client_id) == $c->id ? 'selected' : '' }}>
                      {{ $c->company }} ({{ $c->contact_person }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project Name <span class="text-danger">*</span></label>
                <input type="text" name="project_name" id="projectName" class="form-control" value="{{ old('project_name', $quotation->project_name) }}" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Quotation Date <span class="text-danger">*</span></label>
                <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $quotation->quotation_date) }}" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Expiry Date <span class="text-danger">*</span></label>
                <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $quotation->expiry_date) }}" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Pricing Type</label>
                <select name="pricing_type" class="form-select">
                  <option {{ old('pricing_type', $quotation->pricing_type) === 'Fixed Package Pricing' ? 'selected' : '' }}>Fixed Package Pricing</option>
                  <option {{ old('pricing_type', $quotation->pricing_type) === 'Custom Module Pricing' ? 'selected' : '' }}>Custom Module Pricing</option>
                </select>
              </div>
              <div class="col-md-3">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Industry Type</label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-manage-industry" style="font-size:0.74rem;">+ Manage</button>
                </div>
                <select name="industry_type" id="qtnIndustrySelect" class="form-select">
                  <option value="">-- Select --</option>
                  @foreach($industries as $ind)
                    <option value="{{ $ind }}" {{ old('industry_type', $quotation->industry_type) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2: Line Items & Terms -->
        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="list-checks" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Modules, Features &amp; Line Items</h6>
            </div>
          </div>

          <!-- Top Entry Form -->
          <div class="erp-card-body border-bottom bg-light">
            <div class="row g-2 align-items-end">
              <div class="col-md-5">
                <label class="form-label mb-1">Module / Service Description <span class="text-danger">*</span></label>
                <input type="text" id="newItemName" class="form-control form-control-sm" placeholder="e.g. Custom Software Module">
              </div>
              <div class="col-md-2">
                <label class="form-label mb-1">Qty</label>
                <input type="number" id="newItemQty" class="form-control form-control-sm" value="1" min="1">
              </div>
              <div class="col-md-3">
                <label class="form-label mb-1">Unit Price (₹)</label>
                <input type="number" id="newItemPrice" class="form-control form-control-sm" value="0" min="0" placeholder="0">
              </div>
              <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                  <i data-lucide="plus" class="me-1"></i>Add
                </button>
              </div>
            </div>
            <div id="itemEntryError" class="text-danger small mt-1 d-none">Please enter module/service description.</div>
          </div>

          <!-- Added Items Table -->
          <div class="table-responsive">
            <table class="table table-erp mb-0">
              <thead>
                <tr>
                  <th style="width:48px;">#</th>
                  <th>Module / Service Description</th>
                  <th style="width:80px;">Qty</th>
                  <th style="width:140px;">Unit Price</th>
                  <th style="width:140px;">Line Total</th>
                  <th class="text-end" style="width:100px;">Action</th>
                </tr>
              </thead>
              <tbody id="itemsBody"></tbody>
            </table>
          </div>

          <!-- Terms Section -->
          <div class="erp-card-body border-top bg-light">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Payment Terms</label>
                <input type="text" name="payment_terms" class="form-control form-control-sm" value="{{ old('payment_terms', $quotation->payment_terms) }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">Terms &amp; Conditions</label>
                <textarea name="terms" class="form-control form-control-sm" rows="2">{{ old('terms', $quotation->terms) }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sticky Summary Panel -->
      <div class="col-lg-4">
        <div class="erp-card overflow-hidden position-sticky" style="top:76px;">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:26px;height:26px;border-radius:6px;">
                <i data-lucide="receipt" style="width:13px;height:13px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Proposal Summary</h6>
            </div>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $quotation->quotation_number }}</span>
          </div>
          <div class="erp-card-body">
            <!-- Status Pills -->
            <div class="mb-3 pb-3 border-bottom">
              <label class="form-label mb-2">Proposal Status</label>
              <input type="hidden" name="status" id="qtnStatusInput" value="{{ $currentStatus }}">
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

            <!-- Project & Client -->
            <div class="mb-3">
              <div class="fw-bold text-dark text-truncate" style="font-size:0.95rem;" id="sumProject">{{ $quotation->project_name }}</div>
              <div class="small text-muted text-truncate" id="sumClient">{{ $quotation->client?->company }}</div>
            </div>

            <!-- Compact 3-Column Meta Strip -->
            <div class="row g-2 mb-3 pb-3 border-bottom text-center">
              <div class="col-4">
                <div class="p-2 rounded-2 bg-light border h-100">
                  <div class="text-muted" style="font-size:0.68rem;">Industry</div>
                  <div class="fw-semibold text-dark text-truncate" style="font-size:0.75rem;" id="sumIndustry">{{ $quotation->industry_type ?: '—' }}</div>
                </div>
              </div>
              <div class="col-4">
                <div class="p-2 rounded-2 bg-light border h-100">
                  <div class="text-muted" style="font-size:0.68rem;">Items</div>
                  <div class="fw-semibold text-dark text-truncate" style="font-size:0.75rem;" id="sumItemsCount">{{ count($quotation->items ?? []) }} item(s)</div>
                </div>
              </div>
              <div class="col-4">
                <div class="p-2 rounded-2 bg-light border h-100">
                  <div class="text-muted" style="font-size:0.68rem;">Valid Until</div>
                  <div class="fw-semibold text-dark text-truncate" style="font-size:0.75rem;" id="sumExpiry">{{ $quotation->expiry_date }}</div>
                </div>
              </div>
            </div>

            <!-- Pricing Breakdown -->
            <div class="d-flex flex-column gap-2 mb-3 pb-3 border-bottom small">
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Subtotal</span>
                <span class="fw-semibold text-dark" style="font-variant-numeric:tabular-nums;" id="lblSubtotal">₹0</span>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Discount</span>
                <div class="input-group input-group-sm" style="width:122px;">
                  <span class="input-group-text bg-light text-muted">₹</span>
                  <input type="number" name="discount" id="discount" class="form-control text-end" value="{{ old('discount', $quotation->discount ?? 0) }}" min="0">
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" name="gst_enabled" value="1" id="gstEnabled" {{ old('gst_enabled', $quotation->gst_enabled) ? 'checked' : '' }}>
                  <label class="form-check-label text-muted fw-medium" for="gstEnabled">GST</label>
                </div>
                <div class="input-group input-group-sm" style="width:92px;">
                  <input type="number" name="gst_percent" id="gstPercent" class="form-control text-end" value="{{ old('gst_percent', $quotation->gst_percent ?? 18) }}" min="0" max="28">
                  <span class="input-group-text bg-light text-muted">%</span>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">GST Amount</span>
                <span class="fw-semibold text-dark" style="font-variant-numeric:tabular-nums;" id="lblGst">₹0</span>
              </div>
            </div>

            <!-- Grand Total Highlight -->
            <div class="p-3 rounded-3 d-flex justify-content-between align-items-center mb-3" style="background:#EFF6FF;border:1px solid #BFDBFE;">
              <div>
                <div class="fw-semibold text-dark" style="font-size:0.85rem;">Grand Total</div>
                <div class="text-muted" style="font-size:0.7rem;">Final proposal amount</div>
              </div>
              <span class="fs-4 fw-bold text-primary" style="font-variant-numeric:tabular-nums;letter-spacing:-0.02em;" id="lblGrandTotal">₹0</span>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary">
                <i data-lucide="check" class="me-1"></i>Update Quotation
              </button>
              <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-light border">
                <i data-lucide="eye" class="me-1"></i>View Details
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>

  @include('quotations.partials.proposal-scripts', ['quotation' => $quotation, 'selectedPackage' => null])
@endsection
