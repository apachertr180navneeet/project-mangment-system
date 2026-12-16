@extends('layouts.app')

@section('title', $quotation ? 'Edit Quotation' : 'Create Quotation')
@section('breadcrumb', 'CRM & Sales / Quotations / ' . ($quotation ? 'Edit' : 'Create'))

@section('content')
  <div class="erp-card">
    <div class="erp-card-header">
      <h6 class="erp-card-title">{{ $quotation ? 'Edit Quotation: ' . $quotation->quotation_number : 'Create New Quotation' }}</h6>
      <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
    </div>
    <div class="erp-card-body">
      <form method="POST" action="{{ $quotation ? route('quotations.update', $quotation) : route('quotations.store') }}" class="row g-3" id="qtnForm">
        @csrf
        @if($quotation) @method('PUT') @endif
        <div class="col-md-3"><label class="form-label small fw-semibold">Quotation Number</label><input type="text" name="quotation_number" class="form-control" value="{{ $nextNumber }}" readonly></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Quotation Date</label><input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $quotation?->quotation_date ?? now()->toDateString()) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Expiry Date</label><input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $quotation?->expiry_date ?? now()->addDays(30)->toDateString()) }}" required></div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Client *</label>
          <select name="client_id" class="form-select" required>
            @foreach($clients as $c)
              <option value="{{ $c->id }}" {{ old('client_id', $quotation?->client_id) == $c->id ? 'selected' : '' }}>{{ $c->company }} ({{ $c->contact_person }})</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-4"><label class="form-label small fw-semibold">Project Name *</label><input type="text" name="project_name" id="projectName" class="form-control" value="{{ old('project_name', $quotation?->project_name ?? $selectedPackage?->name) }}" required></div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Pricing Type</label>
          <select name="pricing_type" class="form-select">
            <option {{ old('pricing_type', $quotation?->pricing_type) === 'Fixed Package Pricing' ? 'selected' : '' }}>Fixed Package Pricing</option>
            <option {{ old('pricing_type', $quotation?->pricing_type) === 'Custom Module Pricing' ? 'selected' : '' }}>Custom Module Pricing</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Load Fixed Package</label>
          <select name="package_id" id="packageSelect" class="form-select">
            <option value="">-- Select Package --</option>
            @foreach($packages as $p)
              <option value="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->price }}" {{ ($quotation?->package_id ?? $selectedPackage?->id) == $p->id ? 'selected' : '' }}>{{ $p->name }} (₹{{ number_format($p->price) }})</option>
            @endforeach
          </select>
        </div>

        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label small fw-bold mb-0">Modules / Features / Line Items</label>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn"><i class="bi bi-plus-lg me-1"></i>Add Item</button>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
              <thead class="table-light"><tr><th>Module / Service Description</th><th width="90">Qty</th><th width="160">Unit Price (₹)</th><th width="150">Line Total</th><th width="50"></th></tr></thead>
              <tbody id="itemsBody"></tbody>
            </table>
          </div>
        </div>

        <div class="col-md-7">
          <div class="mb-2"><label class="form-label small fw-semibold">Payment Terms</label><input type="text" name="payment_terms" class="form-control" value="{{ old('payment_terms', $quotation?->payment_terms ?? '40% Advance, 40% UAT Delivery, 20% Go-Live') }}"></div>
          <div><label class="form-label small fw-semibold">Terms &amp; Conditions</label><textarea name="terms" class="form-control" rows="3">{{ old('terms', $quotation?->terms ?? "1. GST applicable as per Govt norms.\n2. Delivery timeline starts after advance receipt.") }}</textarea></div>
        </div>

        <div class="col-md-5">
          <div class="p-3 bg-light rounded border">
            <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="lblSubtotal">₹0</strong></div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span>Discount (₹)</span>
              <input type="number" name="discount" id="discount" class="form-control form-control-sm text-end" style="width:130px;" value="{{ old('discount', $quotation?->discount ?? 0) }}" min="0">
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="gst_enabled" value="1" id="gstEnabled" {{ old('gst_enabled', $quotation?->gst_enabled ?? true) ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="gstEnabled">Apply GST (%)</label>
              </div>
              <input type="number" name="gst_percent" id="gstPercent" class="form-control form-control-sm text-end" style="width:90px;" value="{{ old('gst_percent', $quotation?->gst_percent ?? 18) }}" min="0" max="28">
            </div>
            <div class="d-flex justify-content-between mb-2"><span>GST Amount</span><strong id="lblGst">₹0</strong></div>
            <hr class="my-2">
            <div class="d-flex justify-content-between fs-5 fw-bold text-primary"><span>Grand Total</span><span id="lblGrandTotal">₹0</span></div>
          </div>
        </div>

        <div class="col-12 d-flex flex-wrap gap-2">
          <button type="submit" name="status" value="Draft" class="btn btn-outline-secondary">Save Draft</button>
          <button type="submit" name="status" value="Sent" class="btn btn-primary">Save &amp; Mark Sent</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  let items = @json($quotation?->items ?? ($selectedPackage ? [['name' => $selectedPackage->name, 'qty' => 1, 'unit_price' => (float)$selectedPackage->price]] : [['name' => 'Custom Software Module', 'qty' => 1, 'unit_price' => 100000]]));

  function fmt(n) { return '₹' + Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 }); }

  function renderItems() {
    document.getElementById('itemsBody').innerHTML = items.map((it, idx) => `
      <tr>
        <td><input type="text" name="item_name[]" class="form-control form-control-sm item-name" data-idx="${idx}" value="${String(it.name || '').replace(/"/g, '&quot;')}" required></td>
        <td><input type="number" name="item_qty[]" class="form-control form-control-sm item-qty" data-idx="${idx}" value="${it.qty || 1}" min="1"></td>
        <td><input type="number" name="item_price[]" class="form-control form-control-sm item-price" data-idx="${idx}" value="${it.unit_price || 0}" min="0"></td>
        <td class="fw-semibold">${fmt((it.qty || 1) * (it.unit_price || 0))}</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(${idx})"><i class="bi bi-x"></i></button></td>
      </tr>
    `).join('');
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
