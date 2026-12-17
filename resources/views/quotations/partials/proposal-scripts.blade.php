<!-- Quick Add Client Popup -->
<div class="modal fade" id="quickClientModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;">
            <i data-lucide="user-plus"></i>
          </span>
          <div>
            <h6 class="modal-title fw-semibold mb-0">Quick Add Client</h6>
            <div class="text-muted" style="font-size:0.74rem;">Add a client and auto-select them in this quotation.</div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="quickClientForm" novalidate>
        <div class="modal-body">
          <div id="qcError" class="alert alert-danger small py-2 d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Client Name <span class="text-danger">*</span></label>
              <input type="text" id="qcName" name="name" class="form-control" placeholder="e.g. Amitabh Mehta" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Company Name <span class="text-danger">*</span></label>
              <input type="text" id="qcCompany" name="company" class="form-control" placeholder="e.g. ABC Technologies" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
              <input type="text" id="qcMobile" name="mobile" class="form-control" placeholder="10-digit mobile" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">WhatsApp Number</label>
              <input type="text" id="qcWhatsapp" name="whatsapp" class="form-control" placeholder="Optional">
            </div>
            <div class="col-12">
              <label class="form-label">Email Address</label>
              <input type="email" id="qcEmail" name="email" class="form-control" placeholder="client@company.com">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4">
            <i data-lucide="check" class="me-1"></i>Save Client
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
@php
  $defaultItems = $quotation?->items
    ?? ($selectedPackage
      ? [['name' => $selectedPackage->name, 'qty' => 1, 'unit_price' => (float) $selectedPackage->price]]
      : [['name' => 'Custom Software Module', 'qty' => 1, 'unit_price' => 100000]]);
@endphp
<script>
$(function () {
  $('#qtnForm').validate({
    rules: {
      client_id: { required: true },
      project_name: { required: true, minlength: 2 },
      quotation_date: { required: true },
      expiry_date: { required: true }
    }
  });

  let items = @json($defaultItems);

  function fmt(n) {
    return '₹' + Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 });
  }

  function updateSummary() {
    const clientOpt = document.getElementById('qtnClientSelect').selectedOptions[0];
    document.getElementById('sumClient').textContent = (clientOpt && clientOpt.value) ? clientOpt.textContent.trim() : 'Select a client';
    document.getElementById('sumProject').textContent = document.getElementById('projectName').value.trim() || 'Untitled Project';
    document.getElementById('sumItemsCount').textContent = `${items.length} item(s)`;
    document.getElementById('sumExpiry').textContent = document.querySelector('input[name="expiry_date"]').value || '—';
  }

  function renderItems() {
    document.getElementById('itemsBody').innerHTML = items.map((it, idx) => `
      <tr>
        <td><input type="text" name="item_name[]" class="form-control form-control-sm item-name" data-idx="${idx}" value="${String(it.name || '').replace(/"/g, '&quot;')}" required></td>
        <td><input type="number" name="item_qty[]" class="form-control form-control-sm item-qty" data-idx="${idx}" value="${it.qty || 1}" min="1"></td>
        <td><input type="number" name="item_price[]" class="form-control form-control-sm item-price" data-idx="${idx}" value="${it.unit_price || 0}" min="0"></td>
        <td class="fw-semibold text-dark">${fmt((it.qty || 1) * (it.unit_price || 0))}</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-light border text-danger btn-remove-item" data-idx="${idx}" title="Remove"><i data-lucide="x"></i></button></td>
      </tr>
    `).join('');
    if (window.lucide) lucide.createIcons();
    updateTotals();
    updateSummary();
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

  document.getElementById('itemsBody').addEventListener('input', function (e) {
    const idx = e.target.dataset.idx;
    if (idx === undefined) return;
    if (e.target.classList.contains('item-name')) items[idx].name = e.target.value;
    if (e.target.classList.contains('item-qty')) {
      items[idx].qty = Number(e.target.value || 1);
      e.target.closest('tr').children[3].textContent = fmt(items[idx].qty * Number(items[idx].unit_price || 0));
      updateTotals();
    }
    if (e.target.classList.contains('item-price')) {
      items[idx].unit_price = Number(e.target.value || 0);
      e.target.closest('tr').children[3].textContent = fmt(Number(items[idx].qty || 1) * items[idx].unit_price);
      updateTotals();
    }
  });

  document.getElementById('itemsBody').addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-remove-item');
    if (btn && items.length > 1) {
      items.splice(Number(btn.dataset.idx), 1);
      renderItems();
    }
  });

  document.getElementById('addItemBtn').addEventListener('click', () => {
    items.push({ name: 'Additional Feature / Module', qty: 1, unit_price: 25000 });
    renderItems();
  });

  document.getElementById('packageSelect').addEventListener('change', (e) => {
    const opt = e.target.selectedOptions[0];
    if (opt && opt.value) {
      document.getElementById('projectName').value = opt.dataset.name;
      items = [{ name: opt.dataset.name, qty: 1, unit_price: Number(opt.dataset.price || 0) }];
      renderItems();
    }
  });

  ['discount', 'gstEnabled', 'gstPercent'].forEach((id) => {
    document.getElementById(id).addEventListener('input', updateTotals);
    document.getElementById(id).addEventListener('change', updateTotals);
  });

  $('#qtnClientSelect, #projectName, input[name="expiry_date"]').on('input change', updateSummary);

  // Stage pill selector (Edit page)
  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const statusInput = document.getElementById('qtnStatusInput');
      if (statusInput) statusInput.value = pill.dataset.stage;
    });
  });

  // Quick Add Client Popup
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const qcModal = new bootstrap.Modal(document.getElementById('quickClientModal'));
  const qcValidator = $('#quickClientForm').validate({
    rules: {
      name: { required: true, minlength: 2 },
      company: { required: true, minlength: 2 },
      mobile: { required: true, digits: true, minlength: 10, maxlength: 13 },
      whatsapp: { digits: true, minlength: 10, maxlength: 13 },
      email: { email: true }
    }
  });

  document.querySelectorAll('.btn-quick-add-client').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.getElementById('quickClientForm').reset();
      qcValidator.resetForm();
      $('#quickClientForm .is-invalid').removeClass('is-invalid');
      document.getElementById('qcError').classList.add('d-none');
      qcModal.show();
      setTimeout(() => document.getElementById('qcName').focus(), 200);
    });
  });

  document.getElementById('quickClientForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;
    const res = await fetch("{{ route('clients.store') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        name: document.getElementById('qcName').value.trim(),
        company: document.getElementById('qcCompany').value.trim(),
        mobile: document.getElementById('qcMobile').value.trim(),
        whatsapp: document.getElementById('qcWhatsapp').value.trim(),
        email: document.getElementById('qcEmail').value.trim()
      })
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('qcError');
      err.textContent = data.message || 'Unable to save client.';
      err.classList.remove('d-none');
      return;
    }
    const c = data.client;
    const selectEl = document.getElementById('qtnClientSelect');
    const opt = document.createElement('option');
    opt.value = c.id;
    opt.textContent = `${c.company} (${c.contact_person || c.name})`;
    opt.selected = true;
    selectEl.appendChild(opt);
    $(selectEl).trigger('change');
    qcModal.hide();
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, showConfirmButton: false, timer: 1800 });
  });

  renderItems();
});
</script>
@endpush
