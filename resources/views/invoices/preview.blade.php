@extends('layouts.app')

@section('title', 'Invoice Preview - ' . $invoice->invoice_number)
@section('breadcrumb', 'Finance / Invoices / Preview')

@section('content')
  @php
    use App\Models\CompanySetting;
    use App\Support\ErpHelper;
    $company = CompanySetting::current();
    $t = $invoice->calculateTotals();
    $cl = $invoice->client;
    $waUrl = ErpHelper::whatsappUrl(
      $cl?->whatsapp ?: $cl?->mobile,
      "Dear {$cl?->contact_person}, sharing tax invoice {$invoice->invoice_number} for {$invoice->project?->name} (Total: " . ErpHelper::inr($t['grand_total']) . ")."
    );
  @endphp

  <div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap gap-2">
    <div class="d-flex gap-2">
      <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="arrow-left" class="me-1"></i>Back to Invoices
      </a>
      <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-light border">
        <i data-lucide="pencil" class="me-1"></i>Edit
      </a>
    </div>
    <div class="d-flex gap-2">
      @if($cl)
        <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-success">
          <i data-lucide="message-circle" class="me-1"></i>Share on WhatsApp
        </a>
      @endif
      <button type="button" onclick="window.print()" class="btn btn-sm btn-primary px-3">
        <i data-lucide="printer" class="me-1"></i>Print / Download PDF
      </button>
    </div>
  </div>

  <div class="print-sheet overflow-hidden p-0" style="print-color-adjust:exact;-webkit-print-color-adjust:exact;">
    <div style="height:5px;background:#2563EB;"></div>
    <div class="p-4 p-md-5">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-4 mb-4 border-bottom">
        <div class="d-flex align-items-start gap-3">
          <div style="flex-shrink:0;">
            @if($company->logo_path)
              <img src="{{ asset($company->logo_path) }}" alt="{{ $company->company_name }}" style="width:52px;height:52px;object-fit:contain;border-radius:10px;border:1px solid #E2E8F0;padding:3px;background:#FFFFFF;">
            @else
              <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="48" height="48" rx="12" fill="#0F172A"/>
                <path d="M24 11C16.8203 11 11 16.8203 11 24C11 31.1797 16.8203 37 24 37C30.088 37 35.197 32.815 36.609 27.167H24V22.25H37C37 15.98 31.22 11 24 11Z" fill="#2563EB"/>
                <circle cx="24" cy="24" r="4" fill="#FFFFFF"/>
              </svg>
            @endif
          </div>
          <div>
            <div class="fw-bold text-dark" style="font-size:1.25rem;letter-spacing:-0.02em;">{{ $company->company_name }}</div>
            @if($company->tagline)
              <div class="small fw-medium text-primary mb-1">{{ $company->tagline }}</div>
            @endif
            <div class="text-muted" style="font-size:0.76rem;line-height:1.45;">
              @if($company->address) {{ $company->address }}<br> @endif
              @php
                $metaItems = array_filter([
                  $company->gstin ? 'GSTIN: <span class="fw-semibold text-dark">' . e($company->gstin) . '</span>' : null,
                  $company->phone ? e($company->phone) : null,
                  $company->email ? e($company->email) : null,
                ]);
              @endphp
              {!! implode(' &bull; ', $metaItems) !!}
            </div>
          </div>
        </div>

        <div class="text-md-end">
          <div class="text-uppercase fw-bold text-dark" style="font-size:1.45rem;letter-spacing:0.06em;">TAX INVOICE</div>
          <div class="mt-1 mb-2">
            <span class="badge bg-soft-primary text-primary font-monospace px-2 py-1" style="font-size:0.82rem;">{{ $invoice->invoice_number }}</span>
          </div>
          <div class="small text-muted">
            Invoice Date: <strong class="text-dark">{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</strong><br>
            Due Date: <strong class="text-dark">{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</strong>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100">
            <div class="text-uppercase fw-bold text-muted mb-2" style="font-size:0.68rem;letter-spacing:0.06em;">Bill To</div>
            <div class="fw-bold text-dark mb-1">{{ $cl?->company ?: '—' }}</div>
            @if($cl?->contact_person)<div class="small text-dark">Attn: {{ $cl->contact_person }}</div>@endif
            @if($cl?->address)<div class="small text-muted mt-1">{{ $cl->address }}</div>@endif
            @if($cl?->gstin)<div class="small text-dark mt-1">GSTIN: <span class="font-monospace fw-semibold">{{ $cl->gstin }}</span></div>@endif
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100">
            <div class="text-uppercase fw-bold text-muted mb-2" style="font-size:0.68rem;letter-spacing:0.06em;">Project &amp; Status</div>
            <div class="fw-bold text-dark mb-1">{{ $invoice->project?->name ?: '—' }}</div>
            <div class="small text-muted">Payment Status: <strong class="text-dark">{{ $invoice->payment_status }}</strong></div>
          </div>
        </div>
      </div>

      <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle mb-0">
          <thead>
            <tr>
              <th class="py-2 px-3" style="width:48px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">#</th>
              <th class="py-2 px-3" style="background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Description</th>
              <th class="py-2 px-3 text-center" style="width:80px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Qty</th>
              <th class="py-2 px-3 text-end" style="width:140px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Unit Price</th>
              <th class="py-2 px-3 text-end" style="width:150px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Amount</th>
            </tr>
          </thead>
          <tbody>
            @foreach($invoice->items ?? [] as $idx => $it)
              <tr>
                <td class="px-3 text-muted">{{ $idx + 1 }}</td>
                <td class="px-3 fw-medium text-dark">{{ $it['name'] }}</td>
                <td class="px-3 text-center">{{ $it['qty'] }}</td>
                <td class="px-3 text-end">{{ ErpHelper::inr($it['unit_price']) }}</td>
                <td class="px-3 text-end fw-semibold text-dark">{{ ErpHelper::inr($it['qty'] * $it['unit_price']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="row justify-content-end mb-4">
        <div class="col-md-5">
          <div class="border rounded-3 p-3 bg-light">
            <div class="d-flex justify-content-between small py-1">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold text-dark">{{ ErpHelper::inr($t['subtotal']) }}</span>
            </div>
            <div class="d-flex justify-content-between small py-1">
              <span class="text-muted">Discount</span>
              <span class="fw-semibold text-dark">- {{ ErpHelper::inr($t['discount']) }}</span>
            </div>
            <div class="d-flex justify-content-between small py-1 border-bottom mb-2">
              <span class="text-muted">GST ({{ $invoice->gst_enabled ? $invoice->gst_percent . '%' : '0%' }})</span>
              <span class="fw-semibold text-dark">{{ ErpHelper::inr($t['gst_amount']) }}</span>
            </div>
            <div class="p-2 rounded-2 d-flex justify-content-between align-items-center" style="background:#EFF6FF;border:1px solid #BFDBFE;">
              <span class="fw-bold text-dark small">Grand Total</span>
              <span class="fs-5 fw-bold text-primary">{{ ErpHelper::inr($t['grand_total']) }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center text-muted pt-3 border-top" style="font-size:0.72rem;">
        Authorized Tax Invoice from <strong>{{ $company->company_name }}</strong> &bull; {{ $company->signatory_name ?: 'Authorized Signatory' }}
      </div>
    </div>
  </div>
@endsection
