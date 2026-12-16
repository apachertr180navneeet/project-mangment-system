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
      <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Add Lead
      </a>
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
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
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

  // Event delegation for table actions (Delete, Status Change, Pagination)
  document.getElementById('leadsTableWrap').addEventListener('click', async function (e) {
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
