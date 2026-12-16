@extends('layouts.app')

@section('title', 'Invoices')
@section('breadcrumb', 'Finance / Invoices')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Invoices</h4>
      <div class="small text-muted">Generate GST tax invoices and printable PDF statements.</div>
    </div>
    <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Create Invoice</a>
  </div>

  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('invoices.index') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search invoice #...">
        <button class="btn btn-sm btn-light border" type="submit">Apply</button>
      </form>
      <span class="small text-muted">{{ $invoices->total() }} invoice(s)</span>
    </div>

    @if($invoices->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead><tr><th>Invoice #</th><th>Date</th><th>Due Date</th><th>Client &amp; Project</th><th>Grand Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            @foreach($invoices as $i)
              <tr>
                <td><a href="{{ route('invoices.preview', $i) }}" class="fw-semibold">{{ $i->invoice_number }}</a></td>
                <td class="text-muted">{{ $i->invoice_date }}</td>
                <td class="text-muted">{{ $i->due_date }}</td>
                <td><div>{{ $i->client?->company }}</div><div class="small text-muted">{{ $i->project?->name }}</div></td>
                <td class="fw-semibold">{{ ErpHelper::inr($i->calculateTotals()['grand_total']) }}</td>
                <td>{!! ErpHelper::badge($i->payment_status) !!}</td>
                <td class="text-end"><a href="{{ route('invoices.preview', $i) }}" class="btn btn-sm btn-light border"><i data-lucide="printer" class="me-1"></i>Print / PDF</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top">{{ $invoices->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="receipt"></i></div>
        <div class="fw-semibold text-dark mb-1">No invoices yet</div>
        <div class="small text-muted mb-3">Create a printable GST invoice for your client project.</div>
        <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Create Invoice</a>
      </div>
    @endif
  </div>
@endsection
