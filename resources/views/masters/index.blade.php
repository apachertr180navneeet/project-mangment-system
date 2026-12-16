@extends('layouts.app')

@section('title', 'Masters')
@section('breadcrumb', 'CRM / Masters')

@php
  $typeMeta = [
    'category' => ['single' => 'Project Category', 'short' => 'Category', 'plural' => 'Categories', 'icon' => 'folder-kanban', 'placeholder' => 'e.g. SaaS Web Application'],
    'source'   => ['single' => 'Lead Source', 'short' => 'Source', 'plural' => 'Sources', 'icon' => 'share-2', 'placeholder' => 'e.g. Google Ads'],
    'industry' => ['single' => 'Industry Type', 'short' => 'Industry Type', 'plural' => 'Industries', 'icon' => 'building-2', 'placeholder' => 'e.g. Healthcare & Clinics'],
  ][$type] ?? ['single' => 'Project Category', 'short' => 'Category', 'plural' => 'Categories', 'icon' => 'folder-kanban', 'placeholder' => 'e.g. SaaS Web Application'];
@endphp

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Master Data</h4>
      <div class="small text-muted">Configure dynamic dropdown options for Project Categories, Lead Sources, and Industry Types.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="arrow-left" class="me-1"></i>Leads
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddMaster">
        <i data-lucide="plus" class="me-1"></i>Add {{ $typeMeta['short'] }}
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Project Categories</div><div class="kpi-value" id="countCategories">{{ $counts['categories'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="folder-kanban"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Lead Sources</div><div class="kpi-value text-info" id="countSources">{{ $counts['sources'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="share-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Industry Types</div><div class="kpi-value text-warning" id="countIndustries">{{ $counts['industries'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="building-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Active ({{ $typeMeta['plural'] }})</div><div class="kpi-value text-success" id="countActive">{{ $counts['active'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Table Card -->
  <div class="erp-card">
    <div class="erp-card-header flex-wrap gap-2">
      <!-- Segmented Master Tabs -->
      <div class="btn-group btn-group-sm" role="group">
        <a href="{{ route('masters.index', ['type' => 'category']) }}"
           class="btn {{ $type === 'category' ? 'btn-primary' : 'btn-outline-secondary' }}">
          <i data-lucide="folder-kanban" class="me-1"></i>Project Categories
        </a>
        <a href="{{ route('masters.index', ['type' => 'source']) }}"
           class="btn {{ $type === 'source' ? 'btn-primary' : 'btn-outline-secondary' }}">
          <i data-lucide="share-2" class="me-1"></i>Lead Sources
        </a>
        <a href="{{ route('masters.index', ['type' => 'industry']) }}"
           class="btn {{ $type === 'industry' ? 'btn-primary' : 'btn-outline-secondary' }}">
          <i data-lucide="building-2" class="me-1"></i>Industry Types
        </a>
      </div>

      <!-- Search & Filter -->
      <div class="d-flex flex-wrap gap-2 align-items-center ms-auto">
        <input type="text" id="masterFilterQ" class="form-control form-control-sm" style="width:210px;" placeholder="Search {{ strtolower($typeMeta['short']) }}...">
        <select id="masterFilterStatus" class="form-select form-select-sm" style="width:130px;">
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <div id="masterLoader" class="small text-primary d-none">
          <span class="spinner-border spinner-border-sm me-1"></span>Updating...
        </div>
      </div>
    </div>

    <div id="masterTableWrap">
      @include('masters.partials.table', ['items' => $items, 'type' => $type])
    </div>
  </div>

  <!-- Add / Edit Master Modal -->
  <div class="modal fade" id="masterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;">
              <i data-lucide="{{ $typeMeta['icon'] }}"></i>
            </span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="masterModalTitle">Add {{ $typeMeta['single'] }}</h6>
              <div class="text-muted" style="font-size:0.74rem;">Active items appear immediately in Lead dropdowns.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="masterModalForm" novalidate>
          <div class="modal-body">
            <div id="masterFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="mMasterId">
            <input type="hidden" name="type" value="{{ $type }}">

            <div class="mb-3">
              <label class="form-label">{{ $typeMeta['single'] }} Name <span class="text-danger">*</span></label>
              <input type="text" id="mMasterName" name="name" class="form-control"
                     placeholder="{{ $typeMeta['placeholder'] }}" required>
            </div>

            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" role="switch" id="mMasterActive" checked>
              <label class="form-check-label small fw-medium" for="mMasterActive">Active (visible in dropdowns)</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">
              <i data-lucide="check" class="me-1"></i>Save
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
  const currentType = "{{ $type }}";
  const labelTitle = "{{ $typeMeta['single'] }}";
  const masterModal = new bootstrap.Modal(document.getElementById('masterModal'));
  let searchTimer = null;

  function toast(msg, icon = 'success') {
    Swal.fire({ toast: true, position: 'top-end', icon, title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  async function reloadMasters() {
    const loader = document.getElementById('masterLoader');
    loader.classList.remove('d-none');

    const url = new URL("{{ route('masters.index') }}", window.location.origin);
    url.searchParams.set('type', currentType);
    const q = document.getElementById('masterFilterQ').value.trim();
    const st = document.getElementById('masterFilterStatus').value;
    if (q) url.searchParams.set('q', q);
    if (st) url.searchParams.set('status', st);

    const res = await fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();
    document.getElementById('masterTableWrap').innerHTML = data.tableHtml;
    if (data.counts) {
      document.getElementById('countCategories').textContent = data.counts.categories;
      document.getElementById('countSources').textContent = data.counts.sources;
      document.getElementById('countIndustries').textContent = data.counts.industries;
      document.getElementById('countActive').textContent = data.counts.active;
    }
    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const validator = $('#masterModalForm').validate({
    rules: {
      name: { required: true, minlength: 2 }
    },
    messages: {
      name: { required: `Please enter ${labelTitle.toLowerCase()} name`, minlength: 'Enter at least 2 characters' }
    }
  });

  function openAddModal() {
    document.getElementById('masterModalTitle').textContent = `Add ${labelTitle}`;
    document.getElementById('masterFormError').classList.add('d-none');
    document.getElementById('masterModalForm').reset();
    validator.resetForm();
    $('#masterModalForm .is-invalid, #masterModalForm .is-valid').removeClass('is-invalid is-valid');
    document.getElementById('mMasterId').value = '';
    document.getElementById('mMasterActive').checked = true;
    masterModal.show();
    setTimeout(() => document.getElementById('mMasterName').focus(), 200);
  }

  function openEditModal(item) {
    document.getElementById('masterModalTitle').textContent = `Edit ${labelTitle}`;
    document.getElementById('masterFormError').classList.add('d-none');
    validator.resetForm();
    $('#masterModalForm .is-invalid, #masterModalForm .is-valid').removeClass('is-invalid is-valid');
    document.getElementById('mMasterId').value = item.id;
    document.getElementById('mMasterName').value = item.name || '';
    document.getElementById('mMasterActive').checked = !!item.is_active;
    masterModal.show();
    setTimeout(() => document.getElementById('mMasterName').focus(), 200);
  }

  document.getElementById('btnOpenAddMaster').addEventListener('click', openAddModal);

  document.getElementById('masterModalForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;

    const id = document.getElementById('mMasterId').value;
    const url = id ? `{{ url('masters') }}/${id}` : "{{ route('masters.store') }}";
    const payload = {
      type: currentType,
      name: document.getElementById('mMasterName').value.trim(),
      is_active: document.getElementById('mMasterActive').checked ? 1 : 0
    };

    const res = await fetch(url, {
      method: id ? 'PATCH' : 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    const data = await res.json();

    if (!res.ok) {
      const errBox = document.getElementById('masterFormError');
      errBox.textContent = data.message || 'Unable to save item.';
      errBox.classList.remove('d-none');
      return;
    }

    masterModal.hide();
    toast(data.message);
    await reloadMasters();
  });

  document.getElementById('masterTableWrap').addEventListener('change', async function (e) {
    const sw = e.target.closest('.btn-toggle-master');
    if (!sw) return;
    const res = await fetch(sw.dataset.url, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ is_active: sw.checked })
    });
    const data = await res.json();
    toast(data.message);
    await reloadMasters();
  });

  document.getElementById('masterTableWrap').addEventListener('click', async function (e) {
    if (e.target.closest('#emptyAddMasterBtn')) {
      openAddModal();
      return;
    }

    const editBtn = e.target.closest('.btn-edit-master');
    if (editBtn) {
      openEditModal(JSON.parse(editBtn.dataset.master));
      return;
    }

    const delBtn = e.target.closest('.btn-delete-master');
    if (delBtn) {
      const confirmRes = await Swal.fire({
        title: 'Delete Item?',
        text: `Remove "${delBtn.dataset.name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        confirmButtonText: 'Delete'
      });
      if (!confirmRes.isConfirmed) return;
      const res = await fetch(delBtn.dataset.url, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      await reloadMasters();
    }
  });

  document.getElementById('masterFilterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadMasters(), 250);
  });
  document.getElementById('masterFilterStatus').addEventListener('change', reloadMasters);
})();
</script>
@endpush
