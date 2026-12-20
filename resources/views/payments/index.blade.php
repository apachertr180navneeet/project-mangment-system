@extends('layouts.app')

@section('title', 'Payments')
@section('breadcrumb', 'Finance / Payments')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Payments</h4>
      <div class="small text-muted">Track confirmed INR receipts, pending installments, and remaining project balances.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('payments.outstanding') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="alert-circle" class="me-1"></i>Outstanding
      </a>
      <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Record Payment
      </a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Project Value</div><div class="kpi-value" id="statProjectVal">{{ ErpHelper::inr($stats['project_val']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="briefcase"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Confirmed Received</div><div class="kpi-value text-success" id="statReceived">{{ ErpHelper::inr($stats['received']) }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Pending Receipts</div><div class="kpi-value text-info" id="statPending">{{ ErpHelper::inr($stats['pending']) }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Outstanding Balance</div><div class="kpi-value text-warning" id="statOutstanding">{{ ErpHelper::inr($stats['outstanding']) }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search receipt ID, ref, client...">
        <select id="filterMode" class="form-select form-select-sm" style="width:145px;">
          <option value="">All Modes</option>
          @foreach(['Bank Transfer','UPI','Cheque','Cash','Other'] as $m)
            <option value="{{ $m }}" {{ request('mode') === $m ? 'selected' : '' }}>{{ $m }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:135px;">
          <option value="">All Status</option>
          @foreach(['Confirmed','Pending','Failed'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="paymentsTableWrap">
      @include('payments.partials.table', ['payments' => $payments])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('payments.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadPayments(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('payments.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const mode = document.getElementById('filterMode').value;
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (mode) targetUrl.searchParams.set('mode', mode); else targetUrl.searchParams.delete('mode');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('paymentsTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statProjectVal').textContent = formatInr(data.stats.project_val);
      document.getElementById('statReceived').textContent = formatInr(data.stats.received);
      document.getElementById('statPending').textContent = formatInr(data.stats.pending);
      document.getElementById('statOutstanding').textContent = formatInr(data.stats.outstanding);
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('paymentsTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-payment');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Payment?',
        text: `Remove receipt ${delBtn.dataset.name}?`,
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
      await reloadPayments(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadPayments(pageLink.href);
    }
  });

  document.getElementById('paymentsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.payment-status-select');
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
    await reloadPayments(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadPayments(), 250);
  });
  document.getElementById('filterMode').addEventListener('change', () => reloadPayments());
  document.getElementById('filterStatus').addEventListener('change', () => reloadPayments());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterMode').value = '';
    document.getElementById('filterStatus').value = '';
    reloadPayments();
  });
})();
</script>
@endpush
