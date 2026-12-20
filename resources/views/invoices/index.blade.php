@extends('layouts.app')

@section('title', 'Invoices')
@section('breadcrumb', 'Finance / Invoices')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Invoices</h4>
      <div class="small text-muted">Generate GST tax invoices, update payment status inline, and download printable PDFs.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="indian-rupee" class="me-1"></i>Payments
      </a>
      <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Create Invoice
      </a>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Invoices</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="receipt"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Paid Invoices</div><div class="kpi-value text-success" id="statPaid">{{ $stats['paid'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Unpaid / Partial</div><div class="kpi-value text-warning" id="statUnpaid">{{ $stats['unpaid'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Billed</div><div class="kpi-value text-primary" id="statBilled">{{ ErpHelper::inr($stats['billed']) }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search invoice #, client, project...">
        <select id="filterStatus" class="form-select form-select-sm" style="width:155px;">
          <option value="">All Status</option>
          @foreach(['Unpaid','Partially Paid','Paid'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="invoicesTableWrap">
      @include('invoices.partials.table', ['invoices' => $invoices])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('invoices.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadInvoices(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('invoices.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('invoicesTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statPaid').textContent = data.stats.paid;
      document.getElementById('statUnpaid').textContent = data.stats.unpaid;
      document.getElementById('statBilled').textContent = formatInr(data.stats.billed);
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('invoicesTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-invoice');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Invoice?',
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
      await reloadInvoices(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadInvoices(pageLink.href);
    }
  });

  document.getElementById('invoicesTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.invoice-status-select');
    if (!sel) return;
    const res = await fetch(sel.dataset.url, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ payment_status: sel.value })
    });
    const data = await res.json();
    toast(data.message);
    await reloadInvoices(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadInvoices(), 250);
  });
  document.getElementById('filterStatus').addEventListener('change', () => reloadInvoices());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterStatus').value = '';
    reloadInvoices();
  });
})();
</script>
@endpush
