@extends('layouts.app')

@section('title', 'Quotation Preview')
@section('breadcrumb', 'CRM & Sales / Quotations / Preview')

@section('content')
  @php
    use App\Support\ErpHelper;
    $t = $quotation->calculateTotals();
    $client = $quotation->client;
    $waUrl = ErpHelper::whatsappUrl($client?->whatsapp ?: $client?->mobile, "Dear {$client?->contact_person}, we have shared quotation {$quotation->quotation_number} for {$quotation->project_name} (Total: " . ErpHelper::inr($t['grand_total']) . ").");
  @endphp
  <div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap gap-2">
    <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <div class="d-flex gap-2">
      <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-whatsapp me-1"></i>Share on WhatsApp</a>
      <button onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Print / Download PDF</button>
    </div>
  </div>

  <div class="print-sheet">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
      <div>
        <h4 class="fw-bold text-primary mb-1">GSG WebSoft Solutions</h4>
        <div class="small text-muted">Plot 42, Sector 62, Noida, Uttar Pradesh - 201309</div>
        <div class="small text-muted">GSTIN: 07AABCG4521K1Z8 &bull; navneet@gsgwebsoft.com</div>
      </div>
      <div class="text-end">
        <h4 class="fw-bold mb-1">QUOTATION</h4>
        <div class="small"><strong># {{ $quotation->quotation_number }}</strong></div>
        <div class="small text-muted">Date: {{ $quotation->quotation_date }} | Valid Till: {{ $quotation->expiry_date }}</div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-6">
        <div class="small text-uppercase text-muted fw-bold">Prepared For</div>
        <div class="fw-bold">{{ $client?->company }}</div>
        <div class="small">{{ $client?->contact_person }}</div>
        <div class="small text-muted">{{ $client?->address }}</div>
        @if($client?->gstin)<div class="small text-muted">GSTIN: {{ $client->gstin }}</div>@endif
      </div>
      <div class="col-6 text-end">
        <div class="small text-uppercase text-muted fw-bold">Project</div>
        <div class="fw-bold">{{ $quotation->project_name }}</div>
        <div class="small text-muted">{{ $quotation->pricing_type }}</div>
      </div>
    </div>

    <table class="table table-bordered">
      <thead class="table-light"><tr><th>#</th><th>Module / Deliverable</th><th class="text-center">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Total</th></tr></thead>
      <tbody>
        @foreach($quotation->items ?? [] as $idx => $it)
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td>{{ $it['name'] }}</td>
            <td class="text-center">{{ $it['qty'] }}</td>
            <td class="text-end">{{ ErpHelper::inr($it['unit_price']) }}</td>
            <td class="text-end">{{ ErpHelper::inr($it['qty'] * $it['unit_price']) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="row justify-content-end mb-4"><div class="col-md-5">
      <table class="table table-sm table-borderless">
        <tr><td>Subtotal</td><td class="text-end">{{ ErpHelper::inr($t['subtotal']) }}</td></tr>
        <tr><td>Discount</td><td class="text-end">- {{ ErpHelper::inr($t['discount']) }}</td></tr>
        <tr><td>GST ({{ $quotation->gst_enabled ? $quotation->gst_percent . '%' : 'Not Applicable' }})</td><td class="text-end">{{ ErpHelper::inr($t['gst_amount']) }}</td></tr>
        <tr class="border-top fw-bold fs-5 text-primary"><td>Grand Total</td><td class="text-end">{{ ErpHelper::inr($t['grand_total']) }}</td></tr>
      </table>
    </div></div>

    <div class="small"><strong>Payment Terms:</strong> {{ $quotation->payment_terms }}</div>
    <div class="small text-muted mt-2" style="white-space:pre-line;"><strong>Terms &amp; Conditions:</strong>
{{ $quotation->terms }}</div>
  </div>
@endsection
