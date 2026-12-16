@extends('layouts.app')

@section('title', 'Clients')
@section('breadcrumb', 'CRM / Clients')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Clients</h4>
      <div class="small text-muted">Manage client profiles, GSTIN details, status, and linked projects.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="users" class="me-1"></i>Leads
      </a>
      <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Add Client
      </a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Clients</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="building-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Active Clients</div><div class="kpi-value text-success" id="statActive">{{ $stats['active'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Inactive Clients</div><div class="kpi-value text-muted" id="statInactive">{{ $stats['inactive'] }}</div></div>
          <div class="kpi-icon bg-light text-muted"><i data-lucide="pause-circle"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">GST Registered</div><div class="kpi-value text-info" id="statGst">{{ $stats['gst'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="file-check-2"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:250px;" placeholder="Search code, company, contact, GSTIN...">
        <select id="filterStatus" class="form-select form-select-sm" style="width:145px;">
          <option value="">All Status</option>
          <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
          <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="clientsTableWrap">
      @include('clients.partials.table', ['clients' => $clients])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('clients.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  async function reloadClients(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('clients.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('clientsTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statActive').textContent = data.stats.active;
      document.getElementById('statInactive').textContent = data.stats.inactive;
      document.getElementById('statGst').textContent = data.stats.gst;
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('clientsTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-client');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Client?',
        text: `Remove ${delBtn.dataset.name}?`,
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
      await reloadClients(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadClients(pageLink.href);
    }
  });

  document.getElementById('clientsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.client-status-select');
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
    await reloadClients(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadClients(), 250);
  });
  document.getElementById('filterStatus').addEventListener('change', () => reloadClients());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterStatus').value = '';
    reloadClients();
  });
})();
</script>
@endpush
