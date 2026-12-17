@extends('layouts.app')

@section('title', 'Quotation Details')
@section('breadcrumb', 'CRM / Quotations / ' . $quotation->quotation_number)

@section('content')
  @php
    use App\Support\ErpHelper;
    $t = $quotation->calculateTotals();
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Quotations">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $quotation->project_name }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace">{{ $quotation->quotation_number }}</span>
          {!! ErpHelper::badge($quotation->status) !!}
        </div>
        <div class="small text-muted">
          Client: <strong>{{ $quotation->client?->company ?: '—' }}</strong>
          @if($quotation->industry_type)
            &bull; Industry: <strong>{{ $quotation->industry_type }}</strong>
          @endif
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('quotations.preview', $quotation) }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="printer" class="me-1"></i>Preview / PDF
      </a>
      <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-sm btn-outline-primary">
        <i data-lucide="pencil" class="me-1"></i>Edit
      </a>
      @if($quotation->client)
        <a href="{{ ErpHelper::whatsappUrl($quotation->client->whatsapp ?: $quotation->client->mobile, 'Hello ' . $quotation->client->name . ', sharing quotation ' . $quotation->quotation_number . ' for ' . $quotation->project_name . ' (Total: ' . ErpHelper::inr($t['grand_total']) . ').') }}"
           target="_blank"
           class="btn btn-sm btn-success">
          <i data-lucide="message-circle" class="me-1"></i>WhatsApp
        </a>
      @endif
      <form method="POST" action="{{ route('quotations.convert', $quotation) }}">
        @csrf
        <button type="submit" class="btn btn-sm btn-primary">
          <i data-lucide="folder-plus" class="me-1"></i>Convert to Project
        </button>
      </form>
    </div>
  </div>

  <!-- Summary KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Grand Total</div><div class="kpi-value text-primary">{{ ErpHelper::inr($t['grand_total']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Quotation Date</div><div class="kpi-value" style="font-size:1.15rem;">{{ $quotation->quotation_date }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="calendar"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Valid Until</div><div class="kpi-value" style="font-size:1.15rem;">{{ $quotation->expiry_date }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Pricing Model</div><div class="kpi-value" style="font-size:0.95rem;">{{ $quotation->pricing_type }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="layers"></i></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 align-items-start">
    <!-- Left Column -->
    <div class="col-lg-8">
      <!-- Quotation Breakdown -->
      <div class="erp-card mb-3 overflow-hidden">
        <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
              <i data-lucide="list-checks" style="width:14px;height:14px;"></i>
            </span>
            <h6 class="erp-card-title mb-0">Quotation Breakdown</h6>
          </div>
          <span class="small text-muted">{{ count($quotation->items ?? []) }} item(s)</span>
        </div>

        <div class="table-responsive">
          <table class="table table-erp mb-0">
            <thead>
              <tr>
                <th style="width:48px;">#</th>
                <th>Module / Service Description</th>
                <th style="width:80px;">Qty</th>
                <th style="width:140px;">Unit Price</th>
                <th class="text-end" style="width:140px;">Line Total</th>
              </tr>
            </thead>
            <tbody>
              @foreach($quotation->items ?? [] as $idx => $i)
                <tr>
                  <td class="text-muted">{{ $idx + 1 }}</td>
                  <td class="fw-medium text-dark">{{ $i['name'] }}</td>
                  <td>{{ $i['qty'] }}</td>
                  <td>{{ ErpHelper::inr($i['unit_price']) }}</td>
                  <td class="text-end fw-semibold text-dark">{{ ErpHelper::inr($i['qty'] * $i['unit_price']) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Totals Footer -->
        <div class="erp-card-body border-top bg-light">
          <div class="row justify-content-end">
            <div class="col-md-6">
              <div class="d-flex justify-content-between small py-1">
                <span class="text-muted">Subtotal</span>
                <span class="fw-semibold text-dark">{{ ErpHelper::inr($t['subtotal']) }}</span>
              </div>
              <div class="d-flex justify-content-between small py-1">
                <span class="text-muted">Discount</span>
                <span class="fw-semibold text-dark">- {{ ErpHelper::inr($t['discount']) }}</span>
              </div>
              <div class="d-flex justify-content-between small py-1 border-bottom mb-2">
                <span class="text-muted">GST ({{ $quotation->gst_enabled ? $quotation->gst_percent . '%' : 'Off' }})</span>
                <span class="fw-semibold text-dark">{{ ErpHelper::inr($t['gst_amount']) }}</span>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark">Grand Total</span>
                <span class="fs-5 fw-bold text-primary">{{ ErpHelper::inr($t['grand_total']) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Payment & Terms -->
      <div class="erp-card overflow-hidden">
        <div class="erp-card-header-soft">
          <h6 class="erp-card-title mb-0">Payment &amp; Terms</h6>
        </div>
        <div class="erp-card-body">
          <div class="mb-3">
            <div class="small fw-semibold text-muted mb-1">Payment Terms</div>
            <div class="small text-dark">{{ $quotation->payment_terms ?: '—' }}</div>
          </div>
          <div>
            <div class="small fw-semibold text-muted mb-1">Terms &amp; Conditions</div>
            <div class="small text-dark" style="white-space:pre-line;">{{ $quotation->terms ?: '—' }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
      <!-- Status & Actions -->
      <div class="erp-card mb-3 overflow-hidden">
        <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
          <h6 class="erp-card-title mb-0">Proposal Actions</h6>
          {!! ErpHelper::badge($quotation->status) !!}
        </div>
        <div class="erp-card-body">
          <div class="small text-muted mb-2">Update Proposal Status</div>
          <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach(['Sent' => 'outline-info', 'Approved' => 'outline-success', 'Rejected' => 'outline-danger'] as $st => $clr)
              <form method="POST" action="{{ route('quotations.status', $quotation) }}">
                @csrf
                <input type="hidden" name="status" value="{{ $st }}">
                <button type="submit" class="btn btn-sm btn-{{ $clr }} {{ $quotation->status === $st ? 'active' : '' }}">Mark {{ $st }}</button>
              </form>
            @endforeach
          </div>
          <form method="POST" action="{{ route('quotations.revise', $quotation) }}">
            @csrf
            <div class="input-group input-group-sm">
              <input type="text" name="note" class="form-control" placeholder="Revision note (optional)...">
              <button type="submit" class="btn btn-light border">
                <i data-lucide="git-branch" class="me-1"></i>Record
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Client Card -->
      @if($quotation->client)
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Client Details</h6>
            <a href="{{ route('clients.show', $quotation->client) }}" class="small text-primary text-decoration-none">Open Profile</a>
          </div>
          <div class="erp-card-body small">
            <div class="fw-semibold text-dark">{{ $quotation->client->company }}</div>
            <div class="text-muted mb-2">{{ $quotation->client->contact_person }}</div>
            <div class="d-flex justify-content-between py-1 border-top">
              <span class="text-muted">Mobile</span>
              <span class="text-dark">{{ $quotation->client->mobile }}</span>
            </div>
            <div class="d-flex justify-content-between py-1">
              <span class="text-muted">Email</span>
              <span class="text-dark">{{ $quotation->client->email ?: '—' }}</span>
            </div>
            <div class="d-flex justify-content-between py-1">
              <span class="text-muted">GSTIN</span>
              <span class="text-dark font-monospace">{{ $quotation->client->gstin ?: 'Unregistered' }}</span>
            </div>
          </div>
        </div>
      @endif

      <!-- Revision History -->
      <div class="erp-card overflow-hidden">
        <div class="erp-card-header-soft">
          <h6 class="erp-card-title mb-0">Revision History</h6>
        </div>
        <div class="erp-card-body">
          <div class="erp-timeline">
            @forelse(array_reverse($quotation->revisions ?? []) as $r)
              <div class="erp-timeline-item">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="badge bg-soft-primary text-primary fw-semibold">{{ $r['version'] ?? 'v1.0' }}</span>
                  <span class="text-muted" style="font-size:0.72rem;">{{ $r['date'] ?? '-' }}</span>
                </div>
                <div class="small fw-medium text-dark">{{ $r['note'] ?? 'Updated' }}</div>
                @if(!empty($r['changes']))
                  <ul class="mb-0 mt-1 ps-3 text-muted" style="font-size:0.74rem;">
                    @foreach($r['changes'] as $chg)
                      <li>{{ $chg }}</li>
                    @endforeach
                  </ul>
                @endif
              </div>
            @empty
              <div class="small text-muted">No revisions recorded yet.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
