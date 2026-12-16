@extends('layouts.app')

@section('title', 'Quotations')
@section('breadcrumb', 'CRM / Quotations')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Quotations</h4>
      <div class="small text-muted">Create fixed-package or custom module proposals with optional GST and live status tracking.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('packages.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="package" class="me-1"></i>Packages
      </a>
      <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Create Quotation
      </a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Quotations</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="file-text"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Sent Proposals</div><div class="kpi-value text-info" id="statSent">{{ $stats['sent'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="send"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Approved</div><div class="kpi-value text-success" id="statApproved">{{ $stats['approved'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Quoted Value</div><div class="kpi-value text-primary" id="statValue">{{ ErpHelper::inr($stats['value']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:240px;" placeholder="Search quotation #, project, client...">
        <select id="filterStatus" class="form-select form-select-sm" style="width:150px;">
          <option value="">All Status</option>
          @foreach(['Draft','Sent','Approved','Rejected'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="qtnsTableWrap">
      @include('quotations.partials.table', ['quotations' => $quotations])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('quotations.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadQuotations(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('quotations.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('qtnsTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statSent').textContent = data.stats.sent;
      document.getElementById('statApproved').textContent = data.stats.approved;
      document.getElementById('statValue').textContent = formatInr(data.stats.value);
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('qtnsTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-qtn');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Quotation?',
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
      await reloadQuotations(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadQuotations(pageLink.href);
    }
  });

  document.getElementById('qtnsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.qtn-status-select');
    if (!sel) return;

    const res = await fetch(sel.dataset.url, {
      method: 'POST',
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
    await reloadQuotations(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadQuotations(), 250);
  });
  document.getElementById('filterStatus').addEventListener('change', () => reloadQuotations());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterStatus').value = '';
    reloadQuotations();
  });
})();
</script>
@endpush
