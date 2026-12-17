@extends('layouts.app')

@section('title', 'Quotation Preview - ' . $quotation->quotation_number)
@section('breadcrumb', 'CRM / Quotations / Preview')

@section('content')
  @php
    use App\Models\CompanySetting;
    use App\Support\ErpHelper;
    $company = CompanySetting::current();
    $t = $quotation->calculateTotals();
    $client = $quotation->client;
    $waUrl = ErpHelper::whatsappUrl(
      $client?->whatsapp ?: $client?->mobile,
      "Dear {$client?->contact_person}, we have shared quotation {$quotation->quotation_number} for {$quotation->project_name} (Total: " . ErpHelper::inr($t['grand_total']) . ")."
    );
  @endphp

  <!-- Action Toolbar -->
  <div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap gap-2">
    <div class="d-flex gap-2">
      <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="arrow-left" class="me-1"></i>Back to Details
      </a>
      <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-sm btn-light border">
        <i data-lucide="pencil" class="me-1"></i>Edit
      </a>
      <a href="{{ route('settings.index') }}" class="btn btn-sm btn-light border">
        <i data-lucide="settings" class="me-1"></i>Company Settings
      </a>
    </div>
    <div class="d-flex gap-2">
      @if($client)
        <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-success">
          <i data-lucide="message-circle" class="me-1"></i>Share on WhatsApp
        </a>
      @endif
      <button type="button" onclick="window.print()" class="btn btn-sm btn-primary px-3">
        <i data-lucide="printer" class="me-1"></i>Print / Download PDF
      </button>
    </div>
  </div>

  <!-- Branded Print Sheet -->
  <div class="print-sheet overflow-hidden p-0" style="print-color-adjust:exact;-webkit-print-color-adjust:exact;">
    <!-- Top Brand Accent Bar -->
    <div style="height:5px;background:#2563EB;"></div>

    <div class="p-4 p-md-5">
      <!-- Branded Header -->
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-4 mb-4 border-bottom">
        <div class="d-flex align-items-start gap-3">
          <!-- Company Logo -->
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
              @if($company->address)
                {{ $company->address }}<br>
              @endif
              @php
                $metaItems = array_filter([
                  $company->gstin ? 'GSTIN: <span class="fw-semibold text-dark">' . e($company->gstin) . '</span>' : null,
                  $company->phone ? e($company->phone) : null,
                  $company->email ? e($company->email) : null,
                  $company->website ? e($company->website) : null,
                ]);
              @endphp
              {!! implode(' &bull; ', $metaItems) !!}
            </div>
          </div>
        </div>

        <div class="text-md-end">
          <div class="text-uppercase fw-bold text-dark" style="font-size:1.45rem;letter-spacing:0.06em;">QUOTATION</div>
          <div class="mt-1 mb-2">
            <span class="badge bg-soft-primary text-primary font-monospace px-2 py-1" style="font-size:0.82rem;">
              {{ $quotation->quotation_number }}
            </span>
          </div>
          <div class="small text-muted">
            Issue Date: <strong class="text-dark">{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}</strong><br>
            Valid Until: <strong class="text-dark">{{ \Carbon\Carbon::parse($quotation->expiry_date)->format('d M Y') }}</strong>
          </div>
        </div>
      </div>

      <!-- Prepared For & Proposal Scope -->
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100">
            <div class="text-uppercase fw-bold text-muted mb-2" style="font-size:0.68rem;letter-spacing:0.06em;">Prepared For</div>
            <div class="fw-bold text-dark mb-1">{{ $client?->company ?: '—' }}</div>
            @if($client?->contact_person)
              <div class="small text-dark">Attn: {{ $client->contact_person }}</div>
            @endif
            @if($client?->mobile || $client?->email)
              <div class="small text-muted">
                {{ $client->mobile }}@if($client->email) &bull; {{ $client->email }}@endif
              </div>
            @endif
            @if($client?->address)
              <div class="small text-muted mt-1">{{ $client->address }}</div>
            @endif
            @if($client?->gstin)
              <div class="small text-dark mt-1">GSTIN: <span class="font-monospace fw-semibold">{{ $client->gstin }}</span></div>
            @endif
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100">
            <div class="text-uppercase fw-bold text-muted mb-2" style="font-size:0.68rem;letter-spacing:0.06em;">Proposal Scope</div>
            <div class="fw-bold text-dark mb-1">{{ $quotation->project_name }}</div>
            <div class="small text-muted mb-1">Pricing Model: <span class="text-dark fw-medium">{{ $quotation->pricing_type }}</span></div>
            @if($quotation->industry_type)
              <div class="small text-muted mb-1">Industry Vertical: <span class="text-dark fw-medium">{{ $quotation->industry_type }}</span></div>
            @endif
            <div class="small text-muted">Status: <span class="text-dark fw-semibold">{{ $quotation->status }}</span></div>
          </div>
        </div>
      </div>

      <!-- Deliverables Table -->
      <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle mb-0">
          <thead>
            <tr style="background:#0F172A;color:#FFFFFF;">
              <th class="py-2 px-3" style="width:48px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">#</th>
              <th class="py-2 px-3" style="background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Module / Deliverable</th>
              <th class="py-2 px-3 text-center" style="width:80px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Qty</th>
              <th class="py-2 px-3 text-end" style="width:140px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Unit Price</th>
              <th class="py-2 px-3 text-end" style="width:150px;background:#0F172A;color:#FFFFFF;border-color:#0F172A;">Line Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($quotation->items ?? [] as $idx => $it)
              <tr>
                <td class="px-3 text-muted">{{ $idx + 1 }}</td>
                <td class="px-3 fw-medium text-dark">{{ $it['name'] }}</td>
                <td class="px-3 text-center">{{ $it['qty'] }}</td>
                <td class="px-3 text-end" style="font-variant-numeric:tabular-nums;">{{ ErpHelper::inr($it['unit_price']) }}</td>
                <td class="px-3 text-end fw-semibold text-dark" style="font-variant-numeric:tabular-nums;">{{ ErpHelper::inr($it['qty'] * $it['unit_price']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Terms & Financial Summary -->
      <div class="row g-4 align-items-start mb-5">
        <div class="col-md-7">
          @if($quotation->payment_terms)
            <div class="p-3 rounded-3 bg-light border mb-3">
              <div class="text-uppercase fw-bold text-muted mb-1" style="font-size:0.68rem;letter-spacing:0.06em;">Payment Schedule</div>
              <div class="small text-dark fw-medium">{{ $quotation->payment_terms }}</div>
            </div>
          @endif

          @if($quotation->terms)
            <div>
              <div class="text-uppercase fw-bold text-muted mb-1" style="font-size:0.68rem;letter-spacing:0.06em;">Terms &amp; Conditions</div>
              <div class="small text-muted" style="white-space:pre-line;line-height:1.55;">{{ $quotation->terms }}</div>
            </div>
          @endif
        </div>

        <div class="col-md-5">
          <div class="border rounded-3 p-3 bg-light">
            <div class="d-flex justify-content-between small py-1">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold text-dark" style="font-variant-numeric:tabular-nums;">{{ ErpHelper::inr($t['subtotal']) }}</span>
            </div>
            <div class="d-flex justify-content-between small py-1">
              <span class="text-muted">Discount</span>
              <span class="fw-semibold text-dark" style="font-variant-numeric:tabular-nums;">- {{ ErpHelper::inr($t['discount']) }}</span>
            </div>
            <div class="d-flex justify-content-between small py-1 border-bottom mb-2">
              <span class="text-muted">GST ({{ $quotation->gst_enabled ? $quotation->gst_percent . '%' : 'N/A' }})</span>
              <span class="fw-semibold text-dark" style="font-variant-numeric:tabular-nums;">{{ ErpHelper::inr($t['gst_amount']) }}</span>
            </div>
            <div class="p-2 rounded-2 d-flex justify-content-between align-items-center" style="background:#EFF6FF;border:1px solid #BFDBFE;">
              <span class="fw-bold text-dark small">Grand Total</span>
              <span class="fs-5 fw-bold text-primary" style="font-variant-numeric:tabular-nums;">{{ ErpHelper::inr($t['grand_total']) }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Signature Footer -->
      <div class="row pt-4 border-top align-items-end">
        <div class="col-6">
          <div class="small text-muted mb-4">Client Acceptance &amp; Signature</div>
          <div class="border-top pt-1 small text-muted" style="max-width:220px;">Authorized Signatory ({{ $client?->company ?: 'Client' }})</div>
        </div>
        <div class="col-6 text-end">
          <div class="small fw-semibold text-dark mb-4">For {{ $company->company_name }}</div>
          <div class="border-top pt-1 small text-muted ms-auto" style="max-width:220px;">{{ $company->signatory_name ?: 'Authorized Signatory' }}</div>
        </div>
      </div>

      <div class="text-center text-muted mt-4 pt-3 border-top" style="font-size:0.72rem;">
        This is a computer-generated commercial quotation from <strong>{{ $company->company_name }}</strong> &bull; Thank you for your business.
      </div>
    </div>
  </div>
@endsection
