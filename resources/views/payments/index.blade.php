@extends('layouts.app')

@section('title', 'Payments')
@section('breadcrumb', 'Finance / Payments')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Payments</h4>
      <div class="small text-muted">Track confirmed INR receipts and remaining project balances.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('payments.outstanding') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="alert-circle" class="me-1"></i>Outstanding</a>
      <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Record Payment</a>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-6 col-md-4"><div class="kpi-card"><div class="kpi-label">Total Project Value</div><div class="kpi-value">{{ ErpHelper::inr($totalProjectVal) }}</div></div></div>
    <div class="col-6 col-md-4"><div class="kpi-card"><div class="kpi-label">Total Received</div><div class="kpi-value text-success">{{ ErpHelper::inr($totalReceived) }}</div></div></div>
    <div class="col-12 col-md-4"><div class="kpi-card"><div class="kpi-label">Outstanding Amount</div><div class="kpi-value text-warning">{{ ErpHelper::inr($outstanding) }}</div></div></div>
  </div>

  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('payments.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search payment ID, ref...">
        <select name="mode" class="form-select form-select-sm" style="width:150px;" onchange="this.form.submit()">
          <option value="">All Modes</option>
          @foreach(['Bank Transfer','UPI','Cheque','Cash','Other'] as $m)
            <option value="{{ $m }}" {{ request('mode') === $m ? 'selected' : '' }}>{{ $m }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm btn-light border" type="submit">Apply</button>
      </form>
      <span class="small text-muted">{{ $payments->total() }} payment(s)</span>
    </div>

    @if($payments->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead><tr><th>Payment ID</th><th>Date</th><th>Client &amp; Project</th><th>Mode &amp; Ref</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($payments as $p)
              <tr>
                <td class="fw-semibold">{{ $p->code }}</td>
                <td class="text-muted">{{ $p->payment_date }}</td>
                <td><div>{{ $p->client?->company }}</div><div class="small text-muted">{{ $p->project?->name }}</div></td>
                <td><div>{{ $p->mode }}</div><div class="small text-muted">{{ $p->reference }}</div></td>
                <td class="fw-semibold text-success">{{ ErpHelper::inr($p->amount) }}</td>
                <td>{!! ErpHelper::badge($p->status) !!}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top">{{ $payments->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="indian-rupee"></i></div>
        <div class="fw-semibold text-dark mb-1">No payments recorded</div>
        <div class="small text-muted mb-3">Record your first client installment or advance payment.</div>
        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Record Payment</a>
      </div>
    @endif
  </div>
@endsection
