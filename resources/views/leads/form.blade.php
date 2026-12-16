@extends('layouts.app')

@section('title', $lead ? 'Edit Lead' : 'New Lead')
@section('breadcrumb', 'CRM / Leads / ' . ($lead ? 'Edit' : 'New'))

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Leads">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $lead ? 'Edit Lead: ' . $lead->lead_code : 'Add New Lead' }}</h4>
          <span class="badge bg-soft-primary text-primary fw-semibold">{{ $nextCode }}</span>
        </div>
        <div class="small text-muted">Capture client contact details, industry vertical, budget, and follow-up schedule.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="leadPageForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>{{ $lead ? 'Update Lead' : 'Save Lead' }}
      </button>
    </div>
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

    <div class="row g-3">
      <!-- Left Main Column -->
      <div class="col-lg-8">
        <!-- Client & Contact Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="user" style="width:14px;height:14px;"></i>
              </span>
              <div>
                <h6 class="erp-card-title mb-0">Client &amp; Contact Information</h6>
              </div>
            </div>
            <span class="small text-muted">Step 1 of 2</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Client Name <span class="text-danger">*</span></label>
                <input type="text" name="client_name" id="fClientName" class="form-control" placeholder="e.g. Amitabh Mehta" value="{{ old('client_name', $lead?->client_name) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company" id="fCompany" class="form-control" placeholder="e.g. ABC Technologies" value="{{ old('company', $lead?->company) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i data-lucide="phone" style="width:14px;height:14px;"></i></span>
                  <input type="text" name="mobile" id="fMobile" class="form-control" placeholder="10-digit mobile number" value="{{ old('mobile', $lead?->mobile) }}" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">WhatsApp Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-success"><i data-lucide="message-circle" style="width:14px;height:14px;"></i></span>
                  <input type="text" name="whatsapp" id="fWhatsapp" class="form-control" placeholder="e.g. 919810011223 (optional)" value="{{ old('whatsapp', $lead?->whatsapp) }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i data-lucide="mail" style="width:14px;height:14px;"></i></span>
                  <input type="email" name="email" class="form-control" placeholder="client@company.com" value="{{ old('email', $lead?->email) }}">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Lead Date <span class="text-danger">*</span></label>
                <input type="date" name="lead_date" class="form-control" value="{{ old('lead_date', $lead?->lead_date ?? now()->toDateString()) }}" required>
              </div>
            </div>
          </div>
        </div>

        <!-- Opportunity & Scope Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="briefcase" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Opportunity &amp; Requirements</h6>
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
                    <option value="{{ $s }}" {{ old('source', $lead?->source) === $s ? 'selected' : '' }}>{{ $s }}</option>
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
                    <option value="{{ $cat }}" {{ old('category', $lead?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                    <option value="{{ $ind }}" {{ old('industry_type', $lead?->industry_type) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Project Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Brief project scope, features, and client deliverables...">{{ old('description', $lead?->description) }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label">Internal Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Call summary, decision timeline, or next steps...">{{ old('notes', $lead?->notes) }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar Column -->
      <div class="col-lg-4">
        <!-- Live Preview Card -->
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <h6 class="erp-card-title mb-0">Live Lead Preview</h6>
          </div>
          <div class="erp-card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="lead-preview-avatar" id="sumAvatar">LD</div>
              <div class="min-w-0">
                <div class="fw-semibold text-dark text-truncate" id="sumCompany">{{ $lead?->company ?: 'Company Name' }}</div>
                <div class="small text-muted text-truncate" id="sumClient">{{ $lead?->client_name ?: 'Client contact' }}</div>
              </div>
            </div>

            <div class="d-flex flex-column gap-2 small">
              <div class="d-flex justify-content-between">
                <span class="text-muted">Category</span>
                <span class="fw-medium text-dark text-end" id="sumCategory">{{ $lead?->category ?: '—' }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Industry</span>
                <span class="fw-medium text-dark text-end" id="sumIndustry">{{ $lead?->industry_type ?: '—' }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Source</span>
                <span class="fw-medium text-dark text-end" id="sumSource">{{ $lead?->source ?: '—' }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Pipeline Stage Selector -->
        @php
          $currentStatus = $lead ? old('status', $lead->status ?? 'New') : 'New';
          $stageColors = $lead
            ? [
                'New' => '#3B82F6',
                'Contacted' => '#06B6D4',
                'Follow-up' => '#F59E0B',
                'Quotation Sent' => '#8B5CF6',
                'Converted' => '#16A34A',
                'Lost' => '#DC2626',
              ]
            : ['New' => '#3B82F6'];
        @endphp
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Pipeline Stage</h6>
            <span class="badge bg-soft-primary text-primary">{{ $nextCode }}</span>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="lead_code" value="{{ $nextCode }}">
            <input type="hidden" name="status" id="fStatus" value="{{ $currentStatus }}">
            <div class="{{ $lead ? 'stage-pill-grid' : '' }}">
              @foreach($stageColors as $st => $dotColor)
                <button type="button"
                        class="stage-pill w-100 {{ $currentStatus === $st ? 'active' : '' }}"
                        data-stage="{{ $st }}">
                  <span class="stage-dot" style="background:{{ $dotColor }};"></span>
                  <span>{{ $st }}</span>
                </button>
              @endforeach
            </div>
          </div>
        </div>

        <!-- Quick Tip Card -->
        <div class="erp-card">
          <div class="erp-card-body">
            <div class="d-flex align-items-start gap-2">
              <span class="kpi-icon bg-soft-success" style="width:28px;height:28px;border-radius:7px;flex-shrink:0;">
                <i data-lucide="message-circle" style="width:14px;height:14px;"></i>
              </span>
              <div class="small text-muted">
                <div class="fw-semibold text-dark mb-1">WhatsApp Quick-Link</div>
                Leave WhatsApp blank to auto-format <code>91</code> + your 10-digit mobile number for one-click messaging.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="d-flex justify-content-end gap-2 mt-2 pb-3">
      <a href="{{ route('leads.index') }}" class="btn btn-light border px-3">Cancel</a>
      <button type="submit" class="btn btn-primary px-4">
        <i data-lucide="check" class="me-1"></i>{{ $lead ? 'Update Lead' : 'Save Lead' }}
      </button>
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
      email: { email: true }
    },
    messages: {
      mobile: {
        required: 'Please enter mobile number',
        digits: 'Enter digits only',
        minlength: 'Enter at least 10 digits'
      }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function updateSummary() {
    const comp = $('#fCompany').val().trim();
    const client = $('#fClientName').val().trim();
    const label = comp || client || 'LD';
    const initials = label.split(/\s+/).slice(0, 2).map(w => w[0]?.toUpperCase() || '').join('') || 'LD';

    $('#sumAvatar').text(initials);
    $('#sumCompany').text(comp || 'Company Name');
    $('#sumClient').text(client || 'Client contact');
    $('#sumCategory').text($('#leadCategorySelect').val() || '—');
    $('#sumIndustry').text($('#leadIndustrySelect').val() || '—');
    $('#sumSource').text($('#leadSourceSelect').val() || '—');
  }
  $('#fCompany, #fClientName, #leadCategorySelect, #leadIndustrySelect, #leadSourceSelect').on('input change', updateSummary);
  updateSummary();

  // Pipeline stage pill switcher
  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      document.getElementById('fStatus').value = pill.dataset.stage;
    });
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
    const selectMap = {
      category: { id: 'leadCategorySelect', placeholder: '-- Select Category --' },
      source: { id: 'leadSourceSelect', placeholder: '-- Select Source --' },
      industry: { id: 'leadIndustrySelect', placeholder: '-- Select Industry --' }
    };
    const cfg = selectMap[type] || selectMap.category;
    const selectEl = document.getElementById(cfg.id);
    const prev = selectValue !== null ? selectValue : selectEl.value;
    selectEl.innerHTML = `<option value="">${cfg.placeholder}</option>`;
    (options || []).forEach((opt) => {
      const o = document.createElement('option');
      o.value = opt;
      o.textContent = opt;
      if (opt === prev) o.selected = true;
      selectEl.appendChild(o);
    });
    updateSummary();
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
      const meta = {
        category: { label: 'Project Category', placeholder: 'e.g. SaaS Platform' },
        source: { label: 'Lead Source', placeholder: 'e.g. Google Ads' },
        industry: { label: 'Industry Type', placeholder: 'e.g. Healthcare & Clinics' }
      }[activeType] || { label: 'Project Category', placeholder: 'e.g. SaaS Platform' };
      document.getElementById('qmTitle').textContent = `Manage ${meta.label}s`;
      document.getElementById('qmInputLabel').innerHTML = `Add New ${meta.label} <span class="text-danger">*</span>`;
      document.getElementById('qmNameInput').placeholder = meta.placeholder;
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
