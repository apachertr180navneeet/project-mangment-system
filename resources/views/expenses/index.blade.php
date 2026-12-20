@extends('layouts.app')

@section('title', 'Expenses')
@section('breadcrumb', 'Finance / Expenses')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Expenses</h4>
      <div class="small text-muted">Track cloud hosting, third-party APIs, software licenses, and project overheads.</div>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Add Expense
    </a>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Expenses</div><div class="kpi-value text-danger" id="statTotal">{{ ErpHelper::inr($stats['total_amount']) }}</div></div>
          <div class="kpi-icon bg-soft-danger"><i data-lucide="wallet"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Approved</div><div class="kpi-value text-success" id="statApproved">{{ ErpHelper::inr($stats['approved_amount']) }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Pending Approval</div><div class="kpi-value text-warning" id="statPending">{{ ErpHelper::inr($stats['pending_amount']) }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Expense Entries</div><div class="kpi-value" id="statCount">{{ $stats['count'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="receipt"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" class="form-control form-control-sm" style="width:210px;" placeholder="Search code, description, project...">
        <select id="filterCategory" class="form-select form-select-sm" style="width:185px;">
          <option value="">All Categories</option>
          @foreach(['Cloud Hosting & Domain','Third-Party APIs','Software Licenses','Travel & Onsite','Office & Operations'] as $cat)
            <option value="{{ $cat }}">{{ $cat }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:135px;">
          <option value="">All Status</option>
          <option value="Approved">Approved</option>
          <option value="Pending">Pending</option>
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="expensesTableWrap">
      @include('expenses.partials.table', ['expenses' => $expenses])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  let currentUrl = "{{ route('expenses.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadExpenses(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('expenses.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const cat = document.getElementById('filterCategory').value;
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (cat) targetUrl.searchParams.set('category', cat); else targetUrl.searchParams.delete('category');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('expensesTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = formatInr(data.stats.total_amount);
      document.getElementById('statApproved').textContent = formatInr(data.stats.approved_amount);
      document.getElementById('statPending').textContent = formatInr(data.stats.pending_amount);
      document.getElementById('statCount').textContent = data.stats.count;
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  document.getElementById('expensesTableWrap').addEventListener('click', async function (e) {
    const delBtn = e.target.closest('.btn-delete-expense');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Expense?',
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
      await reloadExpenses(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) {
      e.preventDefault();
      await reloadExpenses(pageLink.href);
    }
  });

  document.getElementById('expensesTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.expense-status-select');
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
    await reloadExpenses(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadExpenses(), 250);
  });
  document.getElementById('filterCategory').addEventListener('change', () => reloadExpenses());
  document.getElementById('filterStatus').addEventListener('change', () => reloadExpenses());
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterCategory').value = '';
    document.getElementById('filterStatus').value = '';
    reloadExpenses();
  });
})();
</script>
@endpush
