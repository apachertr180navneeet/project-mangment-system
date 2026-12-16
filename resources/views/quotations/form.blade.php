@extends('layouts.app')

@section('title', $quotation ? 'Edit Quotation' : 'Create Quotation')
@section('breadcrumb', 'CRM / Quotations / ' . ($quotation ? 'Edit' : 'Create'))

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Quotations">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $quotation ? 'Edit Quotation: ' . $quotation->quotation_number : 'Create Quotation' }}</h4>
          <span class="badge bg-soft-primary text-primary fw-semibold">{{ $nextNumber }}</span>
        </div>
        <div class="small text-muted">Build a fixed-package or custom module proposal with automatic GST calculation.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="qtnForm" name="status" value="Draft" class="btn btn-sm btn-outline-secondary px-3">Save Draft</button>
      <button type="submit" form="qtnForm" name="status" value="Sent" class="btn btn-sm btn-primary px-3">
        <i data-lucide="send" class="me-1"></i>Save &amp; Mark Sent
      </button>
    </div>
  </div>

  <form method="POST" action="{{ $quotation ? route('quotations.update', $quotation) : route('quotations.store') }}" id="qtnForm" novalidate>
    @csrf
    @if($quotation) @method('PUT') @endif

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
        <!-- Proposal Details Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="file-text" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Proposal &amp; Client Details</h6>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Client <span class="text-danger">*</span></label>
                <select name="client_id" class="form-select" required>
                  <option value="">-- Select Client --</option>
                  @foreach($clients as $c)
                    <option value="{{ $c->id }}" {{ old('client_id', $quotation?->client_id) == $c->id ? 'selected' : '' }}>
                      {{ $c->company }} ({{ $c->contact_person }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project Name <span class="text-danger">*</span></label>
                <input type="text" name="project_name" id="projectName" class="form-control" placeholder="e.g. Custom CRM & ERP Portal" value="{{ old('project_name', $quotation?->project_name ?? $selectedPackage?->name) }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Quotation Date <span class="text-danger">*</span></label>
                <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $quotation?->quotation_date ?? now()->toDateString()) }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Expiry Date <span class="text-danger">*</span></label>
                <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $quotation?->expiry_date ?? now()->addDays(30)->toDateString()) }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Pricing Type</label>
                <select name="pricing_type" class="form-select">
                  <option {{ old('pricing_type', $quotation?->pricing_type) === 'Fixed Package Pricing' ? 'selected' : '' }}>Fixed Package Pricing</option>
                  <option {{ old('pricing_type', $quotation?->pricing_type) === 'Custom Module Pricing' ? 'selected' : '' }}>Custom Module Pricing</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Load Fixed Package <span class="text-muted fw-normal">(Optional)</span></label>
                <select name="package_id" id="packageSelect" class="form-select">
                  <option value="">-- Custom Line Items (No Package) --</option>
                  @foreach($packages as $p)
                    <option value="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->price }}" {{ ($quotation?->package_id ?? $selectedPackage?->id) == $p->id ? 'selected' : '' }}>
                      {{ $p->name }} (₹{{ number_format($p->price) }})
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Line Items Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="list-checks" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Modules, Features &amp; Line Items</h6>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
              <i data-lucide="plus" class="me-1"></i>Add Line Item
            </button>
          </div>
          <div class="table-responsive">
            <table class="table table-erp mb-0">
              <thead>
                <tr>
                  <th>Module / Service Description</th>
                  <th style="width:90px;">Qty</th>
                  <th style="width:155px;">Unit Price (₹)</th>
                  <th style="width:140px;">Line Total</th>
                  <th style="width:46px;"></th>
                </tr>
              </thead>
              <tbody id="itemsBody"></tbody>
            </table>
          </div>
        </div>

        <!-- Terms Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <h6 class="erp-card-title mb-0">Payment &amp; Terms</h6>
          </div>
          <div class="erp-card-body">
            <div class="mb-3">
              <label class="form-label">Payment Terms</label>
              <input type="text" name="payment_terms" class="form-control" value="{{ old('payment_terms', $quotation?->payment_terms ?? '40% Advance, 40% UAT Delivery, 20% Go-Live') }}">
            </div>
            <div>
              <label class="form-label">Terms &amp; Conditions</label>
              <textarea name="terms" class="form-control" rows="3">{{ old('terms', $quotation?->terms ?? "1. GST applicable as per Govt norms.\n2. Delivery timeline starts after advance receipt.") }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar Column -->
      <div class="col-lg-4">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Financial Summary</h6>
            <span class="badge bg-soft-primary text-primary">{{ $nextNumber }}</span>
          </div>
          <div class="erp-card-body">
            <div class="mb-3">
              <label class="form-label">Quotation Number</label>
              <input type="text" name="quotation_number" class="form-control bg-light fw-semibold" value="{{ $nextNumber }}" readonly>
            </div>

            <div class="d-flex justify-content-between align-items-center py-2 border-top small">
              <span class="text-muted">Subtotal</span>
              <strong class="text-dark" id="lblSubtotal">₹0</strong>
            </div>

            <div class="d-flex justify-content-between align-items-center py-2 small">
              <span class="text-muted">Discount (₹)</span>
              <input type="number" name="discount" id="discount" class="form-control form-control-sm text-end" style="width:130px;" value="{{ old('discount', $quotation?->discount ?? 0) }}" min="0">
            </div>

            <div class="d-flex justify-content-between align-items-center py-2 small">
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="gst_enabled" value="1" id="gstEnabled" {{ old('gst_enabled', $quotation?->gst_enabled ?? true) ? 'checked' : '' }}>
                <label class="form-check-label fw-medium" for="gstEnabled">Apply GST (%)</label>
              </div>
              <input type="number" name="gst_percent" id="gstPercent" class="form-control form-control-sm text-end" style="width:90px;" value="{{ old('gst_percent', $quotation?->gst_percent ?? 18) }}" min="0" max="28">
            </div>

            <div class="d-flex justify-content-between align-items-center py-2 small border-bottom mb-3">
              <span class="text-muted">GST Amount</span>
              <strong class="text-dark" id="lblGst">₹0</strong>
            </div>

            <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
              <span class="fw-semibold text-dark">Grand Total</span>
              <span class="fs-5 fw-bold text-primary" id="lblGrandTotal">₹0</span>
            </div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <button type="submit" name="status" value="Sent" class="btn btn-primary">
              <i data-lucide="send" class="me-1"></i>Save &amp; Mark Sent
            </button>
            <button type="submit" name="status" value="Draft" class="btn btn-light border">
              Save as Draft
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
@php
  $defaultItems = $quotation?->items
    ?? ($selectedPackage
      ? [['name' => $selectedPackage->name, 'qty' => 1, 'unit_price' => (float) $selectedPackage->price]]
      : [['name' => 'Custom Software Module', 'qty' => 1, 'unit_price' => 100000]]);
@endphp
<script>
  $('#qtnForm').validate({
    rules: {
      client_id: { required: true },
      project_name: { required: true, minlength: 2 },
      quotation_date: { required: true },
      expiry_date: { required: true }
    }
  });

  let items = @json($defaultItems);

  function fmt(n) { return '₹' + Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 }); }

  function renderItems() {
    document.getElementById('itemsBody').innerHTML = items.map((it, idx) => `
      <tr>
        <td><input type="text" name="item_name[]" class="form-control form-control-sm item-name" data-idx="${idx}" value="${String(it.name || '').replace(/"/g, '&quot;')}" required></td>
        <td><input type="number" name="item_qty[]" class="form-control form-control-sm item-qty" data-idx="${idx}" value="${it.qty || 1}" min="1"></td>
        <td><input type="number" name="item_price[]" class="form-control form-control-sm item-price" data-idx="${idx}" value="${it.unit_price || 0}" min="0"></td>
        <td class="fw-semibold text-dark">${fmt((it.qty || 1) * (it.unit_price || 0))}</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-light border text-danger" onclick="removeItem(${idx})" title="Remove"><i data-lucide="x"></i></button></td>
      </tr>
    `).join('');
    if (window.lucide) lucide.createIcons();
    document.querySelectorAll('.item-name').forEach(el => el.addEventListener('input', e => items[e.target.dataset.idx].name = e.target.value));
    document.querySelectorAll('.item-qty').forEach(el => el.addEventListener('input', e => { items[e.target.dataset.idx].qty = Number(e.target.value || 1); updateTotals(); }));
    document.querySelectorAll('.item-price').forEach(el => el.addEventListener('input', e => { items[e.target.dataset.idx].unit_price = Number(e.target.value || 0); updateTotals(); }));
    updateTotals();
  }

  window.removeItem = function (idx) { if (items.length > 1) { items.splice(idx, 1); renderItems(); } };

  function updateTotals() {
    const subtotal = items.reduce((s, it) => s + Number(it.qty || 1) * Number(it.unit_price || 0), 0);
    const discount = Number(document.getElementById('discount').value || 0);
    const taxable = Math.max(0, subtotal - discount);
    const gst = document.getElementById('gstEnabled').checked ? Math.round(taxable * (Number(document.getElementById('gstPercent').value || 0) / 100)) : 0;
    document.getElementById('lblSubtotal').textContent = fmt(subtotal);
    document.getElementById('lblGst').textContent = fmt(gst);
    document.getElementById('lblGrandTotal').textContent = fmt(taxable + gst);
  }

  document.getElementById('addItemBtn').addEventListener('click', () => { items.push({ name: 'Additional Feature / Module', qty: 1, unit_price: 25000 }); renderItems(); });
  document.getElementById('packageSelect').addEventListener('change', (e) => {
    const opt = e.target.selectedOptions[0];
    if (opt && opt.value) {
      document.getElementById('projectName').value = opt.dataset.name;
      items = [{ name: opt.dataset.name, qty: 1, unit_price: Number(opt.dataset.price || 0) }];
      renderItems();
    }
  });
  ['discount', 'gstEnabled', 'gstPercent'].forEach(id => {
    document.getElementById(id).addEventListener('input', updateTotals);
    document.getElementById(id).addEventListener('change', updateTotals);
  });
  renderItems();
</script>
@endpush
