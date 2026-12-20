@extends('layouts.app')

@section('title', $invoice ? 'Edit Invoice' : 'Create Invoice')
@section('breadcrumb', 'Finance / Invoices / ' . ($invoice ? 'Edit' : 'Create'))

@section('content')
  @php
    $currentStatus = old('payment_status', $invoice?->payment_status ?? 'Unpaid');
    $stageColors = [
      'Unpaid' => '#DC2626',
      'Partially Paid' => '#F59E0B',
      'Paid' => '#16A34A',
    ];
    $defaultItems = $invoice?->items ?? [['name' => 'Software Development Milestone', 'qty' => 1, 'unit_price' => 100000]];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Invoices">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $invoice ? 'Edit Invoice: ' . $invoice->invoice_number : 'Create Tax Invoice' }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace fw-semibold">{{ $nextNumber }}</span>
        </div>
        <div class="small text-muted">Configure billing details, line items, and optional 18% GST.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="invoiceForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>{{ $invoice ? 'Update Invoice' : 'Generate Invoice' }}
      </button>
    </div>
  </div>

  <form id="invoiceForm" method="POST" action="{{ $invoice ? route('invoices.update', $invoice) : route('invoices.store') }}" novalidate>
    @csrf
    @if($invoice) @method('PUT') @endif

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
        <!-- Billing Details -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="receipt" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Billing &amp; Client Details</h6>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Client <span class="text-danger">*</span></label>
                <select name="client_id" id="invClient" class="form-select" required>
                  <option value="">-- Select Client --</option>
                  @foreach($clients as $c)
                    <option value="{{ $c->id }}" {{ old('client_id', $invoice?->client_id) == $c->id ? 'selected' : '' }}>{{ $c->company }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project <span class="text-danger">*</span></label>
                <select name="project_id" id="invProject" class="form-select" required>
                  <option value="">-- Select Project --</option>
                  @foreach($projects as $p)
                    <option value="{{ $p->id }}" data-client-id="{{ $p->client_id }}" {{ old('project_id', $invoice?->project_id) == $p->id ? 'selected' : '' }}>{{ $p->code }} — {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', $invoice?->invoice_date ?? now()->toDateString()) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Due Date <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $invoice?->due_date ?? now()->addDays(15)->toDateString()) }}" required>
              </div>
            </div>
          </div>
        </div>

        <!-- Line Items -->
        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="list-checks" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Invoice Line Items</h6>
            </div>
            <span class="small text-muted">Step 2 of 2</span>
          </div>

          <div class="erp-card-body border-bottom bg-light">
            <div class="row g-2 align-items-end">
              <div class="col-md-5">
                <label class="form-label mb-1">Description <span class="text-danger">*</span></label>
                <input type="text" id="newItemName" class="form-control form-control-sm" placeholder="e.g. Phase 1 Delivery Milestone">
              </div>
              <div class="col-md-2">
                <label class="form-label mb-1">Qty</label>
                <input type="number" id="newItemQty" class="form-control form-control-sm" value="1" min="1">
              </div>
              <div class="col-md-3">
                <label class="form-label mb-1">Unit Price (₹)</label>
                <input type="number" id="newItemPrice" class="form-control form-control-sm" value="0" min="0">
              </div>
              <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                  <i data-lucide="plus" class="me-1"></i>Add
                </button>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-erp mb-0">
              <thead>
                <tr>
                  <th style="width:48px;">#</th>
                  <th>Description</th>
                  <th style="width:80px;">Qty</th>
                  <th style="width:140px;">Unit Price</th>
                  <th style="width:140px;">Total</th>
                  <th class="text-end" style="width:90px;">Action</th>
                </tr>
              </thead>
              <tbody id="itemsBody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Right Sticky Summary -->
      <div class="col-lg-4">
        <div class="erp-card overflow-hidden position-sticky" style="top:76px;">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Invoice Summary</h6>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $nextNumber }}</span>
          </div>
          <div class="erp-card-body">
            <div class="mb-3 pb-3 border-bottom">
              <label class="form-label mb-2">Payment Status</label>
              <input type="hidden" name="payment_status" id="invStatus" value="{{ $currentStatus }}">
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

            <div class="d-flex flex-column gap-2 mb-3 pb-3 border-bottom small">
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Subtotal</span>
                <span class="fw-semibold text-dark" id="lblSubtotal">₹0</span>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Discount</span>
                <div class="input-group input-group-sm" style="width:120px;">
                  <span class="input-group-text bg-light text-muted">₹</span>
                  <input type="number" name="discount" id="discount" class="form-control text-end" value="{{ old('discount', $invoice?->discount ?? 0) }}" min="0">
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" name="gst_enabled" value="1" id="gstEnabled" {{ old('gst_enabled', $invoice?->gst_enabled ?? true) ? 'checked' : '' }}>
                  <label class="form-check-label text-muted fw-medium" for="gstEnabled">GST</label>
                </div>
                <div class="input-group input-group-sm" style="width:90px;">
                  <input type="number" name="gst_percent" id="gstPercent" class="form-control text-end" value="{{ old('gst_percent', $invoice?->gst_percent ?? 18) }}" min="0" max="28">
                  <span class="input-group-text bg-light text-muted">%</span>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">GST Amount</span>
                <span class="fw-semibold text-dark" id="lblGst">₹0</span>
              </div>
            </div>

            <div class="p-3 rounded-3 d-flex justify-content-between align-items-center mb-3" style="background:#EFF6FF;border:1px solid #BFDBFE;">
              <span class="fw-semibold text-dark">Grand Total</span>
              <span class="fs-4 fw-bold text-primary" id="lblGrandTotal">₹0</span>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary">
                <i data-lucide="check" class="me-1"></i>{{ $invoice ? 'Update Invoice' : 'Generate Invoice' }}
              </button>
              <a href="{{ route('invoices.index') }}" class="btn btn-light border">Cancel</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
$(function () {
  $('#invoiceForm').validate({
    rules: {
      client_id: { required: true },
      project_id: { required: true },
      invoice_date: { required: true },
      due_date: { required: true }
    }
  });

  let items = @json($defaultItems);

  function fmt(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  function renderItems() {
    const tbody = document.getElementById('itemsBody');
    tbody.innerHTML = items.map((it, idx) => {
      const total = Number(it.qty || 1) * Number(it.unit_price || 0);
      const safeName = $('<div>').text(it.name || '').html();
      const attrName = String(it.name || '').replace(/"/g, '&quot;');
      return `
        <tr>
          <td class="text-muted">${idx + 1}</td>
          <td class="fw-medium text-dark">
            ${safeName}
            <input type="hidden" name="item_name[]" value="${attrName}">
            <input type="hidden" name="item_qty[]" value="${it.qty || 1}">
            <input type="hidden" name="item_price[]" value="${it.unit_price || 0}">
          </td>
          <td>${it.qty || 1}</td>
          <td>${fmt(it.unit_price || 0)}</td>
          <td class="fw-semibold text-dark">${fmt(total)}</td>
          <td class="text-end">
            <button type="button" class="btn btn-sm btn-light border text-danger btn-remove-item" data-idx="${idx}" title="Remove">
              <i data-lucide="trash-2"></i>
            </button>
          </td>
        </tr>
      `;
    }).join('');
    if (window.lucide) lucide.createIcons();
    updateTotals();
  }

  function updateTotals() {
    const subtotal = items.reduce((s, it) => s + Number(it.qty || 1) * Number(it.unit_price || 0), 0);
    const discount = Number(document.getElementById('discount').value || 0);
    const taxable = Math.max(0, subtotal - discount);
    const gst = document.getElementById('gstEnabled').checked
      ? Math.round(taxable * (Number(document.getElementById('gstPercent').value || 0) / 100))
      : 0;
    document.getElementById('lblSubtotal').textContent = fmt(subtotal);
    document.getElementById('lblGst').textContent = fmt(gst);
    document.getElementById('lblGrandTotal').textContent = fmt(taxable + gst);
  }

  document.getElementById('addItemBtn').addEventListener('click', () => {
    const nameEl = document.getElementById('newItemName');
    const name = nameEl.value.trim();
    if (!name) { nameEl.focus(); return; }
    items.push({
      name,
      qty: Math.max(1, Number(document.getElementById('newItemQty').value || 1)),
      unit_price: Math.max(0, Number(document.getElementById('newItemPrice').value || 0))
    });
    nameEl.value = '';
    document.getElementById('newItemQty').value = 1;
    document.getElementById('newItemPrice').value = 0;
    renderItems();
  });

  document.getElementById('itemsBody').addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-remove-item');
    if (btn && items.length > 1) {
      items.splice(Number(btn.dataset.idx), 1);
      renderItems();
    }
  });

  ['discount', 'gstEnabled', 'gstPercent'].forEach((id) => {
    document.getElementById(id).addEventListener('input', updateTotals);
    document.getElementById(id).addEventListener('change', updateTotals);
  });

  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      document.getElementById('invStatus').value = pill.dataset.stage;
    });
  });

  renderItems();
});
</script>
@endpush
