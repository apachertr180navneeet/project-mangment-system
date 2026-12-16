@extends('layouts.app')

@section('title', 'Quotation Details')
@section('breadcrumb', 'CRM & Sales / Quotations / ' . $quotation->quotation_number)

@section('content')
  @php use App\Support\ErpHelper; $t = $quotation->calculateTotals(); @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div><h5 class="fw-bold mb-0">{{ $quotation->quotation_number }} — {{ $quotation->project_name }}</h5><div class="small text-muted">Client: {{ $quotation->client?->company }}</div></div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('quotations.preview', $quotation) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer me-1"></i>Preview / PDF</a>
      @foreach(['Sent' => 'info', 'Approved' => 'success', 'Rejected' => 'danger'] as $st => $clr)
        <form method="POST" action="{{ route('quotations.status', $quotation) }}">
          @csrf <input type="hidden" name="status" value="{{ $st }}">
          <button type="submit" class="btn btn-sm btn-outline-{{ $clr }}">Mark {{ $st }}</button>
        </form>
      @endforeach
      <form method="POST" action="{{ route('quotations.revise', $quotation) }}">@csrf<button type="submit" class="btn btn-sm btn-outline-secondary">Revise</button></form>
      <form method="POST" action="{{ route('quotations.convert', $quotation) }}">@csrf<button type="submit" class="btn btn-sm btn-primary">Convert to Project</button></form>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="erp-card">
        <div class="erp-card-header"><h6 class="erp-card-title">Quotation Breakdown</h6>{!! ErpHelper::badge($quotation->status) !!}</div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
            <tbody>
              @foreach($quotation->items ?? [] as $i)
                <tr><td>{{ $i['name'] }}</td><td>{{ $i['qty'] }}</td><td>{{ ErpHelper::inr($i['unit_price']) }}</td><td>{{ ErpHelper::inr($i['qty'] * $i['unit_price']) }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="p-3 border-top text-end">
          <div class="small">Subtotal: {{ ErpHelper::inr($t['subtotal']) }} | Discount: {{ ErpHelper::inr($t['discount']) }} | GST: {{ ErpHelper::inr($t['gst_amount']) }}</div>
          <div class="fs-5 fw-bold text-primary">Grand Total: {{ ErpHelper::inr($t['grand_total']) }}</div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="erp-card">
        <div class="erp-card-header"><h6 class="erp-card-title">Revision History</h6></div>
        <div class="erp-card-body">
          <div class="erp-timeline">
            @foreach($quotation->revisions ?? [] as $r)
              <div class="erp-timeline-item">
                <div class="fw-semibold small">{{ $r['version'] }} ({{ $r['date'] }})</div>
                <div class="small text-muted">{{ $r['note'] }}</div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
