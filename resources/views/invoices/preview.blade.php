@extends('layouts.app')

@section('title', 'Invoice Preview')
@section('breadcrumb', 'Finance / Invoices / ' . $invoice->invoice_number)

@section('content')
  @php use App\Models\CompanySetting; use App\Support\ErpHelper; $company = CompanySetting::current(); $t = $invoice->calculateTotals(); $cl = $invoice->client; @endphp
  <div class="d-flex justify-content-between mb-3 no-print">
    <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
    <button onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-printer me-1"></i>Print / Download PDF</button>
  </div>
  <div class="print-sheet">
    <div class="d-flex justify-content-between border-bottom pb-3 mb-4">
      <div><h4 class="fw-bold text-primary mb-1">{{ $company->company_name }}</h4>@if($company->address)<div class="small text-muted">{{ $company->address }}</div>@endif @if($company->gstin)<div class="small text-muted">GSTIN: {{ $company->gstin }}</div>@endif</div>
      <div class="text-end"><h4 class="fw-bold mb-1">TAX INVOICE</h4><div class="small fw-bold">{{ $invoice->invoice_number }}</div><div class="small text-muted">Date: {{ $invoice->invoice_date }} | Due: {{ $invoice->due_date }}</div></div>
    </div>
    <div class="mb-4"><div class="small text-muted fw-bold">BILL TO</div><div class="fw-bold">{{ $cl?->company }}</div><div class="small">{{ $cl?->address }}</div>@if($cl?->gstin)<div class="small">GSTIN: {{ $cl->gstin }}</div>@endif</div>
    <table class="table table-bordered">
      <thead class="table-light"><tr><th>#</th><th>Description</th><th class="text-center">Qty</th><th class="text-end">Amount</th></tr></thead>
      <tbody>
        @foreach($invoice->items ?? [] as $idx => $it)
          <tr><td>{{ $idx + 1 }}</td><td>{{ $it['name'] }}</td><td class="text-center">{{ $it['qty'] }}</td><td class="text-end">{{ ErpHelper::inr($it['qty'] * $it['unit_price']) }}</td></tr>
        @endforeach
      </tbody>
    </table>
    <div class="row justify-content-end"><div class="col-md-5"><table class="table table-sm table-borderless">
      <tr><td>Subtotal</td><td class="text-end">{{ ErpHelper::inr($t['subtotal']) }}</td></tr>
      <tr><td>GST ({{ $invoice->gst_enabled ? $invoice->gst_percent . '%' : '0%' }})</td><td class="text-end">{{ ErpHelper::inr($t['gst_amount']) }}</td></tr>
      <tr class="border-top fw-bold fs-5 text-primary"><td>Grand Total</td><td class="text-end">{{ ErpHelper::inr($t['grand_total']) }}</td></tr>
    </table></div></div>
  </div>
@endsection
