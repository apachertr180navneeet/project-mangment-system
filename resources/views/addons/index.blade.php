@extends('layouts.app')

@section('title', 'Project Add-ons')
@section('breadcrumb', 'Delivery / Project Add-ons')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Project Add-ons &amp; Scope Extensions</h4>
      <div class="small text-muted">Add extra features with custom pricing, extend project deadlines, and auto-create Add-on modules.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('modules.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="layers" class="me-1"></i>Project Modules
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddAddon">
        <i data-lucide="plus" class="me-1"></i>Add Project Add-on
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Add-ons</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="sparkles"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Approved / Active</div><div class="kpi-value text-success" id="statApproved">{{ $stats['approved'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Add-on Pricing</div><div class="kpi-value text-primary" id="statRevenue">{{ ErpHelper::inr($stats['revenue']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Timeline Extended</div><div class="kpi-value text-info" id="statDays">+{{ $stats['extra_days'] }}d</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="calendar-plus"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" class="form-control form-control-sm" style="width:200px;" placeholder="Search add-on or code...">
        <select id="filterProject" class="form-select form-select-sm" style="width:200px;">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Status</option>
          @foreach(['Proposed','Approved','In Progress','Completed','Rejected'] as $st)
            <option value="{{ $st }}">{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="addonsTableWrap">
      @include('addons.partials.table', ['addons' => $addons])
    </div>
  </div>

  <!-- Add / Edit Add-on Modal -->
  <div class="modal fade" id="addonModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-warning" style="width:34px;height:34px;"><i data-lucide="sparkles"></i></span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="addonModalTitle">Add Project Add-on</h6>
              <div class="text-muted" style="font-size:0.74rem;">Updates project pricing, extends delivery timeline, and optionally creates an Add-on module.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="addonForm" novalidate>
          <div class="modal-body">
            <div id="addonFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="mAddonId">

            <div class="modal-section-title">Project &amp; Add-on Scope</div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Project <span class="text-danger">*</span></label>
                <select id="mProjectId" name="project_id" class="form-select" required>
                  <option value="">-- Select Project --</option>
                  @foreach($projects as $p)
                    <option value="{{ $p->id }}" data-delivery="{{ $p->expected_delivery }}" data-amount="{{ $p->amount }}">
                      {{ $p->code }} — {{ $p->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Milestone <span class="text-muted fw-normal">(Optional)</span></label>
                <select id="mMilestoneId" name="milestone_id" class="form-select">
                  <option value="">-- Unassigned --</option>
                  @foreach($milestones as $ms)
                    <option value="{{ $ms->id }}" data-project-id="{{ $ms->project_id }}">{{ $ms->code }} — {{ $ms->title }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Add-on Feature / Module Title <span class="text-danger">*</span></label>
                <input type="text" id="mTitle" name="title" class="form-control" placeholder="e.g. WhatsApp Automation & Payment Gateway Integration" required>
              </div>
            </div>

            <div class="modal-section-title">Pricing &amp; Timeline Extension</div>
            <div class="row g-3 mb-3">
              <div class="col-md-3">
                <label class="form-label">Add-on Price (₹) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted fw-semibold">₹</span>
                  <input type="number" id="mAmount" name="amount" class="form-control" value="25000" min="0" required>
                </div>
              </div>
              <div class="col-md-3">
                <label class="form-label">Extend Timeline (Days)</label>
                <input type="number" id="mExtraDays" name="extra_days" class="form-control" value="5" min="0" max="365">
              </div>
              <div class="col-md-3">
                <label class="form-label">Add-on Date <span class="text-danger">*</span></label>
                <input type="date" id="mAddonDate" name="addon_date" class="form-control" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Status</label>
                <select id="mStatus" name="status" class="form-select">
                  @foreach(['Approved','Proposed','In Progress','Completed','Rejected'] as $st)
                    <option value="{{ $st }}">{{ $st }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-12">
                <div class="p-2 px-3 rounded-2 bg-light border d-flex justify-content-between align-items-center flex-wrap gap-2 small">
                  <span class="text-muted">Projected Impact:</span>
                  <span class="fw-semibold text-dark" id="impactPreview">Select a project to preview new value &amp; delivery date</span>
                </div>
              </div>

              <div class="col-12">
                <label class="form-label">Description</label>
                <textarea id="mDescription" name="description" class="form-control" rows="2" placeholder="Describe additional scope..."></textarea>
              </div>

              <div class="col-12">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" role="switch" id="mAddToModules" name="add_to_modules" value="1" checked>
                  <label class="form-check-label small fw-medium" for="mAddToModules">
                    Add directly to <strong>Project Modules</strong> with an <span class="badge bg-soft-warning text-warning">Add-on</span> tag
                  </label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">
              <i data-lucide="check" class="me-1"></i>Save Add-on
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
  const addonModal = new bootstrap.Modal(document.getElementById('addonModal'));
  let currentUrl = "{{ route('addons.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2200, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  function filterMilestones() {
    const pid = document.getElementById('mProjectId').value;
    const msSelect = document.getElementById('mMilestoneId');
    let valid = false;
    Array.from(msSelect.options).forEach((opt) => {
      if (!opt.value) { opt.hidden = false; return; }
      const match = !pid || opt.dataset.projectId === pid;
      opt.hidden = !match;
      if (match && opt.selected) valid = true;
    });
    if (!valid) msSelect.value = '';
  }

  function updateImpactPreview() {
    const sel = document.getElementById('mProjectId').selectedOptions[0];
    const preview = document.getElementById('impactPreview');
    if (!sel || !sel.value) {
      preview.textContent = 'Select a project to preview new value & delivery date';
      return;
    }
    const baseAmt = Number(sel.dataset.amount || 0);
    const addAmt = Number(document.getElementById('mAmount').value || 0);
    const days = Number(document.getElementById('mExtraDays').value || 0);
    const baseDelivery = sel.dataset.delivery;
    let deliveryTxt = baseDelivery || '—';
    if (baseDelivery && days > 0) {
      const dt = new Date(baseDelivery);
      dt.setDate(dt.getDate() + days);
      deliveryTxt = `${baseDelivery} → ${dt.toISOString().slice(0, 10)} (+${days}d)`;
    }
    preview.innerHTML = `New Project Value: <strong class="text-primary">${formatInr(baseAmt + addAmt)}</strong> &bull; Delivery: <strong>${deliveryTxt}</strong>`;
  }

  document.getElementById('mProjectId').addEventListener('change', () => {
    filterMilestones();
    updateImpactPreview();
  });
  document.getElementById('mAmount').addEventListener('input', updateImpactPreview);
  document.getElementById('mExtraDays').addEventListener('input', updateImpactPreview);

  async function reloadAddons(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('addons.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const pid = document.getElementById('filterProject').value;
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (pid) targetUrl.searchParams.set('project_id', pid); else targetUrl.searchParams.delete('project_id');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('addonsTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statApproved').textContent = data.stats.approved;
      document.getElementById('statRevenue').textContent = formatInr(data.stats.revenue);
      document.getElementById('statDays').textContent = `+${data.stats.extra_days}d`;
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const validator = $('#addonForm').validate({
    rules: {
      project_id: { required: true },
      title: { required: true, minlength: 2 },
      amount: { required: true, number: true, min: 0 },
      extra_days: { required: true, digits: true, min: 0 },
      addon_date: { required: true }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function openAddModal() {
    document.getElementById('addonModalTitle').textContent = 'Add Project Add-on';
    document.getElementById('addonFormError').classList.add('d-none');
    document.getElementById('addonForm').reset();
    validator.resetForm();
    $('#addonForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mAddonId').value = '';
    const activePid = document.getElementById('filterProject').value;
    if (activePid) document.getElementById('mProjectId').value = activePid;
    document.getElementById('mAddonDate').value = new Date().toISOString().slice(0, 10);
    document.getElementById('mAddToModules').checked = true;
    filterMilestones();
    updateImpactPreview();
    addonModal.show();
  }

  function openEditModal(a) {
    document.getElementById('addonModalTitle').textContent = `Edit Add-on: ${a.code}`;
    document.getElementById('addonFormError').classList.add('d-none');
    validator.resetForm();
    $('#addonForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mAddonId').value = a.id;
    document.getElementById('mProjectId').value = a.project_id;
    filterMilestones();
    document.getElementById('mMilestoneId').value = a.milestone_id || '';
    document.getElementById('mTitle').value = a.title || '';
    document.getElementById('mAmount').value = a.amount || 0;
    document.getElementById('mExtraDays').value = a.extra_days || 0;
    document.getElementById('mAddonDate').value = a.addon_date || '';
    document.getElementById('mStatus').value = a.status || 'Approved';
    document.getElementById('mDescription').value = a.description || '';
    document.getElementById('mAddToModules').checked = !!a.add_to_modules;
    updateImpactPreview();
    addonModal.show();
  }

  document.getElementById('btnOpenAddAddon').addEventListener('click', openAddModal);

  document.getElementById('addonForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;

    const id = document.getElementById('mAddonId').value;
    const url = id ? `{{ url('addons') }}/${id}` : "{{ route('addons.store') }}";
    const formData = new FormData(this);
    if (id) formData.append('_method', 'PUT');

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: formData
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('addonFormError');
      err.textContent = data.message || 'Unable to save add-on.';
      err.classList.remove('d-none');
      return;
    }

    addonModal.hide();
    toast(data.message);
    await reloadAddons(currentUrl);
  });

  document.getElementById('addonsTableWrap').addEventListener('click', async function (e) {
    if (e.target.closest('#emptyAddAddonBtn')) { openAddModal(); return; }

    const editBtn = e.target.closest('.btn-edit-addon');
    if (editBtn) { openEditModal(JSON.parse(editBtn.dataset.addon)); return; }

    const delBtn = e.target.closest('.btn-delete-addon');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Add-on?',
        text: `Remove "${delBtn.dataset.name}"? Project pricing and timeline will be adjusted back.`,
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
      await reloadAddons(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) { e.preventDefault(); await reloadAddons(pageLink.href); }
  });

  document.getElementById('addonsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.addon-status-select');
    if (!sel) return;
    const res = await fetch(sel.dataset.url, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ status: sel.value })
    });
    const data = await res.json();
    toast(data.message);
    await reloadAddons(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadAddons(), 250);
  });
  ['filterProject', 'filterStatus'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => reloadAddons());
  });
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterProject').value = '';
    document.getElementById('filterStatus').value = '';
    reloadAddons();
  });
})();
</script>
@endpush
