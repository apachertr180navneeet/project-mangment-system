@extends('layouts.app')

@section('title', 'Finance & Payments')
@section('breadcrumb', 'Finance / Payments')

@section('content')
  @php use App\Support\ErpHelper; @endphp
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
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <div class="d-flex gap-2">
        <a href="{{ route('payments.outstanding') }}" class="btn btn-sm btn-outline-warning">Outstanding</a>
        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Payment</a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Payment ID</th><th>Date</th><th>Client &amp; Project</th><th>Mode &amp; Ref</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
          @foreach($payments as $p)
            <tr>
              <td class="fw-semibold">{{ $p->code }}</td>
              <td>{{ $p->payment_date }}</td>
              <td><div>{{ $p->client?->company }}</div><div class="small text-muted">{{ $p->project?->name }}</div></td>
              <td><div>{{ $p->mode }}</div><div class="small text-muted">{{ $p->reference }}</div></td>
              <td class="fw-bold text-success">{{ ErpHelper::inr($p->amount) }}</td>
              <td>{!! ErpHelper::badge($p->status) !!}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $payments->links() }}</div>
  </div>
@endsection
