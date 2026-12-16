@extends('layouts.app')

@section('title', 'Record Payment')
@section('breadcrumb', 'Finance / Payments / Add')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Add Payment Entry ({{ $nextCode }})</h6><a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ route('payments.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Project *</label>
          <select name="project_id" id="prjSelect" class="form-select" required>
            @foreach($projects as $p)
              @php $f = $p->financials(); @endphp
              <option value="{{ $p->id }}" data-total="{{ $f['total_amount'] }}" data-paid="{{ $f['confirmed_payments'] }}" data-rem="{{ $f['remaining_balance'] }}">
                {{ $p->name }} ({{ $p->client?->company }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Project Financial Summary</label>
          <div class="form-control bg-light small" id="finSummary">Select project...</div>
        </div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Payment Amount (INR) *</label><input type="number" name="amount" class="form-control" min="1" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Payment Date *</label><input type="date" name="payment_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Payment Mode</label><select name="mode" class="form-select"><option>Bank Transfer</option><option>UPI</option><option>Cheque</option><option>Cash</option><option>Other</option></select></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Transaction Reference</label><input type="text" name="reference" class="form-control" placeholder="UTR / Cheque No"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Notes</label><input type="text" name="notes" class="form-control"></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save Payment</button></div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function fmt(n) { return '₹' + Number(n || 0).toLocaleString('en-IN'); }
  function updateFin() {
    const opt = document.getElementById('prjSelect').selectedOptions[0];
    if (opt) {
      document.getElementById('finSummary').innerHTML = `Total: <strong>${fmt(opt.dataset.total)}</strong> | Paid: <strong class="text-success">${fmt(opt.dataset.paid)}</strong> | Remaining: <strong class="text-warning">${fmt(opt.dataset.rem)}</strong>`;
    }
  }
  document.getElementById('prjSelect').addEventListener('change', updateFin);
  updateFin();
</script>
@endpush
