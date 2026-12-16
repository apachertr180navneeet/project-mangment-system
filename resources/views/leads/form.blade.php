@extends('layouts.app')

@section('title', $lead ? 'Edit Lead' : 'New Lead')
@section('breadcrumb', 'CRM / Leads / ' . ($lead ? 'Edit' : 'New'))

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $lead ? 'Edit Lead: ' . $lead->lead_code : 'Add New Lead' }}</h4>
      <div class="small text-muted">Capture client contact details, budget, and project requirements.</div>
    </div>
    <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="arrow-left" class="me-1"></i>Back</a>
  </div>

  <form id="leadPageForm" method="POST" action="{{ $lead ? route('leads.update', $lead) : route('leads.store') }}" novalidate>
    @csrf
    @if($lead) @method('PUT') @endif

    @if($errors->any())
      <div class="alert alert-danger small py-2 mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="erp-card mb-3">
      <div class="erp-card-header"><h6 class="erp-card-title">Client &amp; Contact Information</h6></div>
      <div class="erp-card-body row g-3">
        <div class="col-md-3"><label class="form-label">Lead ID</label><input type="text" name="lead_code" class="form-control bg-light" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-3"><label class="form-label">Lead Date <span class="text-danger">*</span></label><input type="date" name="lead_date" class="form-control" value="{{ old('lead_date', $lead?->lead_date ?? now()->toDateString()) }}" required></div>
        <div class="col-md-3"><label class="form-label">Client Name <span class="text-danger">*</span></label><input type="text" name="client_name" class="form-control" placeholder="e.g. Amitabh Mehta" value="{{ old('client_name', $lead?->client_name) }}" required></div>
        <div class="col-md-3"><label class="form-label">Company Name <span class="text-danger">*</span></label><input type="text" name="company" class="form-control" placeholder="e.g. ABC Technologies" value="{{ old('company', $lead?->company) }}" required></div>
        <div class="col-md-4"><label class="form-label">Mobile Number <span class="text-danger">*</span></label><input type="text" name="mobile" class="form-control" placeholder="10-digit mobile" value="{{ old('mobile', $lead?->mobile) }}" required></div>
        <div class="col-md-4"><label class="form-label">WhatsApp Number</label><input type="text" name="whatsapp" class="form-control" placeholder="e.g. 919810011223" value="{{ old('whatsapp', $lead?->whatsapp) }}"></div>
        <div class="col-md-4"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" placeholder="client@company.com" value="{{ old('email', $lead?->email) }}"></div>
      </div>
    </div>

    <div class="erp-card mb-3">
      <div class="erp-card-header"><h6 class="erp-card-title">Opportunity &amp; Follow-up</h6></div>
      <div class="erp-card-body row g-3">
        <div class="col-md-3">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label mb-1">Lead Source</label>
            <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-manage-master" data-type="source" style="font-size:0.72rem;">+ Manage</button>
          </div>
          <select name="source" id="leadSourceSelect" class="form-select">
            <option value="">-- Select Source --</option>
            @foreach($sources as $s)
              <option value="{{ $s }}" {{ old('source', $lead?->source) === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label mb-1">Project Category</label>
            <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none btn-manage-master" data-type="category" style="font-size:0.72rem;">+ Manage</button>
          </div>
          <select name="category" id="leadCategorySelect" class="form-select">
            <option value="">-- Select Category --</option>
            @foreach($categories as $cat)
              <option value="{{ $cat }}" {{ old('category', $lead?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2"><label class="form-label">Budget (INR) <span class="text-danger">*</span></label><input type="number" name="budget" class="form-control" value="{{ old('budget', $lead?->budget ?? 100000) }}" required></div>
        <div class="col-md-2"><label class="form-label">Follow-up Date</label><input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date', $lead?->follow_up_date ?? now()->addDays(2)->toDateString()) }}"></div>
        <div class="col-md-2">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
              <option {{ old('status', $lead?->status ?? 'New') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Project Description</label><textarea name="description" class="form-control" rows="3" placeholder="Brief scope and deliverables...">{{ old('description', $lead?->description) }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Internal Notes</label><textarea name="notes" class="form-control" rows="3" placeholder="Call notes or next steps...">{{ old('notes', $lead?->notes) }}</textarea></div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-light border">Cancel</a>
      <button type="submit" class="btn btn-primary px-4"><i data-lucide="check" class="me-1"></i>{{ $lead ? 'Update Lead' : 'Save Lead' }}</button>
    </div>
  </form>

  <!-- Quick Manage Master Popup -->
  <div class="modal fade" id="quickMasterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;">
              <i data-lucide="layers"></i>
            </span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="qmTitle">Manage Master</h6>
              <div class="text-muted" style="font-size:0.74rem;">Add, toggle, or remove options without leaving this form.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="quickMasterAddForm" class="mb-3" novalidate>
            <label class="form-label" id="qmInputLabel">New Item <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="text" id="qmNameInput" name="name" class="form-control" placeholder="Enter name..." required>
              <button type="submit" class="btn btn-primary px-3">
                <i data-lucide="plus" class="me-1"></i>Add
              </button>
            </div>
            <div id="qmError" class="text-danger small mt-1 d-none"></div>
          </form>

          <div class="modal-section-title">Existing Items</div>
          <div id="qmListWrap" class="border rounded-3 overflow-hidden" style="max-height:260px;overflow-y:auto;">
            <div class="p-3 text-center small text-muted">Loading...</div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <a href="{{ route('masters.index') }}" id="qmFullPageLink" class="small text-muted text-decoration-none">Open full Masters page</a>
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Done</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
$(function () {
  $('#leadPageForm').validate({
    rules: {
      lead_date: { required: true },
      client_name: { required: true, minlength: 2 },
      company: { required: true, minlength: 2 },
      mobile: { required: true, digits: true, minlength: 10, maxlength: 13 },
      whatsapp: { digits: true, minlength: 10, maxlength: 13 },
      email: { email: true },
      budget: { required: true, number: true, min: 0 }
    },
    messages: {
      mobile: {
        required: 'Please enter mobile number',
        digits: 'Enter digits only',
        minlength: 'Enter at least 10 digits'
      }
    }
  });

  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const qmModal = new bootstrap.Modal(document.getElementById('quickMasterModal'));
  let activeType = 'category';

  const qmValidator = $('#quickMasterAddForm').validate({
    rules: { name: { required: true, minlength: 2 } },
    messages: { name: { required: 'Please enter a name', minlength: 'Enter at least 2 characters' } },
    errorPlacement: function (error, element) {
      error.insertAfter(element.closest('.input-group'));
    }
  });

  function syncLeadDropdown(type, options, selectValue = null) {
    const selectEl = document.getElementById(type === 'category' ? 'leadCategorySelect' : 'leadSourceSelect');
    const prev = selectValue !== null ? selectValue : selectEl.value;
    const placeholder = type === 'category' ? '-- Select Category --' : '-- Select Source --';
    selectEl.innerHTML = `<option value="">${placeholder}</option>`;
    (options || []).forEach((opt) => {
      const o = document.createElement('option');
      o.value = opt;
      o.textContent = opt;
      if (opt === prev) o.selected = true;
      selectEl.appendChild(o);
    });
  }

  function renderQuickList(items) {
    const wrap = document.getElementById('qmListWrap');
    if (!items || !items.length) {
      wrap.innerHTML = `<div class="p-4 text-center small text-muted">No items yet. Add one above.</div>`;
      return;
    }
    wrap.innerHTML = items.map((item) => `
      <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-white">
        <div class="d-flex align-items-center gap-2">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input qm-toggle" type="checkbox" role="switch" data-id="${item.id}" ${item.is_active ? 'checked' : ''}>
          </div>
          <span class="small fw-medium ${item.is_active ? 'text-dark' : 'text-muted text-decoration-line-through'}">${$('<div>').text(item.name).html()}</span>
        </div>
        <button type="button" class="btn btn-sm btn-light border text-danger qm-delete" data-id="${item.id}" title="Delete">
          <i data-lucide="trash-2"></i>
        </button>
      </div>
    `).join('');
    if (window.lucide) lucide.createIcons();
  }

  async function loadQuickMasters(selectValue = null) {
    const res = await fetch(`{{ route('masters.index') }}?type=${activeType}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();
    renderQuickList(data.items);
    syncLeadDropdown(activeType, data.activeOptions, selectValue);
  }

  document.querySelectorAll('.btn-manage-master').forEach((btn) => {
    btn.addEventListener('click', async () => {
      activeType = btn.dataset.type;
      const label = activeType === 'category' ? 'Project Category' : 'Lead Source';
      document.getElementById('qmTitle').textContent = `Manage ${label}s`;
      document.getElementById('qmInputLabel').innerHTML = `Add New ${label} <span class="text-danger">*</span>`;
      document.getElementById('qmNameInput').placeholder = activeType === 'category' ? 'e.g. SaaS Platform' : 'e.g. Google Ads';
      document.getElementById('qmFullPageLink').href = `{{ route('masters.index') }}?type=${activeType}`;
      document.getElementById('quickMasterAddForm').reset();
      qmValidator.resetForm();
      $('#quickMasterAddForm .is-invalid').removeClass('is-invalid');
      document.getElementById('qmError').classList.add('d-none');
      qmModal.show();
      await loadQuickMasters();
      setTimeout(() => document.getElementById('qmNameInput').focus(), 200);
    });
  });

  document.getElementById('quickMasterAddForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;
    const name = document.getElementById('qmNameInput').value.trim();
    const res = await fetch("{{ route('masters.store') }}", {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: JSON.stringify({ type: activeType, name, is_active: 1 })
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('qmError');
      err.textContent = data.message || 'Unable to add item.';
      err.classList.remove('d-none');
      return;
    }
    this.reset();
    qmValidator.resetForm();
    document.getElementById('qmError').classList.add('d-none');
    await loadQuickMasters(data.master?.name || name);
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, showConfirmButton: false, timer: 1800 });
  });

  document.getElementById('qmListWrap').addEventListener('change', async function (e) {
    const sw = e.target.closest('.qm-toggle');
    if (!sw) return;
    await fetch(`{{ url('masters') }}/${sw.dataset.id}`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ is_active: sw.checked })
    });
    await loadQuickMasters();
  });

  document.getElementById('qmListWrap').addEventListener('click', async function (e) {
    const del = e.target.closest('.qm-delete');
    if (!del) return;
    await fetch(`{{ url('masters') }}/${del.dataset.id}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    });
    await loadQuickMasters();
  });
});
</script>
@endpush
