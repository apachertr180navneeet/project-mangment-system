@extends('layouts.app')

@section('title', 'Leads')
@section('breadcrumb', 'CRM / Leads')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Leads</h4>
      <div class="small text-muted">Manage inquiries, update statuses inline, and convert leads with zero page reloads.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.followups') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="calendar-check" class="me-1"></i>Follow-ups
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddLead">
        <i data-lucide="plus" class="me-1"></i>Add Lead
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Leads</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="users"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">New Inquiries</div><div class="kpi-value text-info" id="statNew">{{ $stats['new'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="sparkles"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">In Follow-up</div><div class="kpi-value text-warning" id="statFollowup">{{ $stats['followup'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Converted</div><div class="kpi-value text-success" id="statConverted">{{ $stats['converted'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search client, company, ID...">
        <select id="filterStatus" class="form-select form-select-sm" style="width:155px;">
          <option value="">All Statuses</option>
          @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
            <option value="{{ $st }}">{{ $st }}</option>
          @endforeach
        </select>
        <select id="filterSource" class="form-select form-select-sm" style="width:145px;">
          <option value="">All Sources</option>
          @foreach($sources as $src)
            <option value="{{ $src }}">{{ $src }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="leadsTableWrap">
      @include('leads.partials.table', ['leads' => $leads])
    </div>
  </div>

  <!-- Add / Edit Lead Modal (AJAX) -->
  <div class="modal fade" id="leadModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;"><i data-lucide="user-plus"></i></span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="leadModalTitle">Add New Lead</h6>
              <div class="text-muted" style="font-size:0.74rem;">Fill in client contact and requirement details.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="leadModalForm">
          <div class="modal-body">
            <div id="leadFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="mLeadId">

            <div class="modal-section-title">Client &amp; Contact</div>
            <div class="row g-3 mb-4">
              <div class="col-md-4"><label class="form-label">Lead Date <span class="text-danger">*</span></label><input type="date" id="mLeadDate" name="lead_date" class="form-control" required></div>
              <div class="col-md-4"><label class="form-label">Client Name <span class="text-danger">*</span></label><input type="text" id="mClientName" name="client_name" class="form-control" placeholder="e.g. Amitabh Mehta" required></div>
              <div class="col-md-4"><label class="form-label">Company Name <span class="text-danger">*</span></label><input type="text" id="mCompany" name="company" class="form-control" placeholder="e.g. ABC Technologies" required></div>
              <div class="col-md-4"><label class="form-label">Mobile <span class="text-danger">*</span></label><input type="text" id="mMobile" name="mobile" class="form-control" placeholder="10-digit mobile" required></div>
              <div class="col-md-4"><label class="form-label">WhatsApp</label><input type="text" id="mWhatsapp" name="whatsapp" class="form-control" placeholder="e.g. 919810011223"></div>
              <div class="col-md-4"><label class="form-label">Email</label><input type="email" id="mEmail" name="email" class="form-control" placeholder="client@company.com"></div>
            </div>

            <div class="modal-section-title">Opportunity &amp; Follow-up</div>
            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Lead Source</label>
                  <a href="{{ route('masters.index', ['type' => 'source']) }}" class="small text-primary text-decoration-none" style="font-size:0.72rem;">+ Manage</a>
                </div>
                <select id="mSource" name="source" class="form-select">
                  <option value="">-- Select Source --</option>
                  @foreach($sources as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Project Category</label>
                  <a href="{{ route('masters.index', ['type' => 'category']) }}" class="small text-primary text-decoration-none" style="font-size:0.72rem;">+ Manage</a>
                </div>
                <select id="mCategory" name="category" class="form-select">
                  <option value="">-- Select Category --</option>
                  @foreach($categories as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-4"><label class="form-label">Estimated Budget (₹) <span class="text-danger">*</span></label><input type="number" id="mBudget" name="budget" class="form-control" value="100000" required></div>
              <div class="col-md-6"><label class="form-label">Follow-up Date</label><input type="date" id="mFollowUp" name="follow_up_date" class="form-control"></div>
              <div class="col-md-6">
                <label class="form-label">Lead Status</label>
                <select id="mStatus" name="status" class="form-select">
                  @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)<option>{{ $st }}</option>@endforeach
                </select>
              </div>
            </div>

            <div class="modal-section-title">Notes &amp; Scope</div>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">Project Description</label><textarea id="mDescription" name="description" class="form-control" rows="2" placeholder="Brief requirement summary..."></textarea></div>
              <div class="col-md-6"><label class="form-label">Internal Notes</label><textarea id="mNotes" name="notes" class="form-control" rows="2" placeholder="Follow-up notes..."></textarea></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4" id="btnSaveLead">
              <i data-lucide="check" class="me-1"></i>Save Lead
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const modalEl = document.getElementById('leadModal');
  const leadModal = new bootstrap.Modal(modalEl);
  let currentUrl = "{{ route('leads.index') }}";
  let searchTimer = null;

  function toast(msg, icon = 'success') {
    Swal.fire({ toast: true, position: 'top-end', icon, title: msg, showConfirmButton: false, timer: 2200, timerProgressBar: true });
  }

  async function reloadLeads(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('leads.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const st = document.getElementById('filterStatus').value;
    const src = document.getElementById('filterSource').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    if (src) targetUrl.searchParams.set('source', src); else targetUrl.searchParams.delete('source');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
    const data = await res.json();

    document.getElementById('leadsTableWrap').innerHTML = data.tableHtml;
    document.getElementById('statTotal').textContent = data.stats.total;
    document.getElementById('statNew').textContent = data.stats.new;
    document.getElementById('statFollowup').textContent = data.stats.followup;
    document.getElementById('statConverted').textContent = data.stats.converted;

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const leadValidator = $('#leadModalForm').validate({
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

  function openAddModal() {
    document.getElementById('leadModalTitle').textContent = 'Add New Lead';
    document.getElementById('leadFormError').classList.add('d-none');
    document.getElementById('leadModalForm').reset();
    leadValidator.resetForm();
    $('#leadModalForm .is-invalid, #leadModalForm .is-valid').removeClass('is-invalid is-valid');
    document.getElementById('mLeadId').value = '';
    document.getElementById('mLeadDate').value = new Date().toISOString().slice(0, 10);
    document.getElementById('mBudget').value = 100000;
    leadModal.show();
  }

  function openEditModal(lead) {
    document.getElementById('leadModalTitle').textContent = `Edit Lead: ${lead.lead_code}`;
    document.getElementById('leadFormError').classList.add('d-none');
    leadValidator.resetForm();
    $('#leadModalForm .is-invalid, #leadModalForm .is-valid').removeClass('is-invalid is-valid');
    document.getElementById('mLeadId').value = lead.id;
    document.getElementById('mLeadDate').value = lead.lead_date || '';
    document.getElementById('mClientName').value = lead.client_name || '';
    document.getElementById('mCompany').value = lead.company || '';
    document.getElementById('mMobile').value = lead.mobile || '';
    document.getElementById('mWhatsapp').value = lead.whatsapp || '';
    document.getElementById('mEmail').value = lead.email || '';
    document.getElementById('mSource').value = lead.source || '';
    document.getElementById('mCategory').value = lead.category || '';
    document.getElementById('mBudget').value = lead.budget || 0;
    document.getElementById('mFollowUp').value = lead.follow_up_date || '';
    document.getElementById('mStatus').value = lead.status || 'New';
    document.getElementById('mDescription').value = lead.description || '';
    document.getElementById('mNotes').value = lead.notes || '';
    leadModal.show();
  }

  document.getElementById('btnOpenAddLead').addEventListener('click', openAddModal);

  document.getElementById('leadModalForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$('#leadModalForm').valid()) {
      return;
    }
    const id = document.getElementById('mLeadId').value;
    const url = id ? `{{ url('leads') }}/${id}` : "{{ route('leads.store') }}";
    const formData = new FormData(this);
    if (id) formData.append('_method', 'PUT');

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: formData
    });
    const data = await res.json();

    if (!res.ok) {
      const errBox = document.getElementById('leadFormError');
      errBox.textContent = data.message || 'Validation failed. Please check your inputs.';
      errBox.classList.remove('d-none');
      return;
    }

    leadModal.hide();
    toast(data.message);
    await reloadLeads(currentUrl);
  });

  // Event delegation for table actions (Edit, Delete, Status Change, Pagination, Empty Add)
  document.getElementById('leadsTableWrap').addEventListener('click', async function (e) {
    const emptyBtn = e.target.closest('#emptyAddLeadBtn');
    if (emptyBtn) { openAddModal(); return; }

    const editBtn = e.target.closest('.btn-edit-lead');
    if (editBtn) {
      openEditModal(JSON.parse(editBtn.dataset.lead));
      return;
    }

    const delBtn = e.target.closest('.btn-delete-lead');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Lead?',
        text: `Remove ${delBtn.dataset.name}? This cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        confirmButtonText: 'Delete'
      });
      if (!result.isConfirmed) return;

      const res = await fetch(delBtn.dataset.url, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      await reloadLeads(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadLeads(pageLink.href);
    }
  });

  document.getElementById('leadsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.lead-status-select');
    if (!sel) return;

    const res = await fetch(sel.dataset.url, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ status: sel.value })
    });
    const data = await res.json();
    toast(data.message);
    await reloadLeads(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadLeads(), 250);
  });
  document.getElementById('filterStatus').addEventListener('change', () => reloadLeads());
  document.getElementById('filterSource').addEventListener('change', () => reloadLeads());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterSource').value = '';
    reloadLeads();
  });
})();
</script>
@endpush
