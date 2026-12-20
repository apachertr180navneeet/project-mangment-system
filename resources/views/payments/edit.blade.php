@extends('layouts.app')

@section('title', 'Edit Payment - ' . $payment->code)
@section('breadcrumb', 'Finance / Payments / Edit')

@section('content')
  @php
    $currentStatus = old('status', $payment->status ?? 'Confirmed');
    $stageColors = [
      'Confirmed' => '#16A34A',
      'Pending' => '#F59E0B',
      'Failed' => '#DC2626',
    ];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Payments">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Edit Payment: {{ $payment->code }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace fw-semibold">{{ $payment->code }}</span>
        </div>
        <div class="small text-muted">Update receipt amount, payment method, reference, or confirmation status.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="paymentForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>Update Payment
      </button>
    </div>
  </div>

  <form id="paymentForm" method="POST" action="{{ route('payments.update', $payment) }}" novalidate>
    @csrf
    @method('PUT')

    @if($errors->any())
      <div class="alert alert-danger small py-2 mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row g-3 align-items-start">
      <!-- Left Main Column -->
      <div class="col-lg-8">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="indian-rupee" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Receipt &amp; Project Details</h6>
            </div>
            <span class="small text-muted">Updated {{ $payment->updated_at?->diffForHumans() }}</span>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label">Project <span class="text-danger">*</span></label>
                <select name="project_id" id="prjSelect" class="form-select" required>
                  <option value="">-- Select Project --</option>
                  @foreach($projects as $p)
                    @php
                      $f = $p->financials();
                      $paidExcludingThis = ($payment->project_id == $p->id && $payment->status === 'Confirmed')
                        ? max(0, $f['confirmed_payments'] - (float) $payment->amount)
                        : $f['confirmed_payments'];
                    @endphp
                    <option value="{{ $p->id }}"
                            data-project="{{ $p->name }}"
                            data-client="{{ $p->client?->company }}"
                            data-total="{{ $f['total_amount'] }}"
                            data-paid="{{ $paidExcludingThis }}"
                            data-rem="{{ max(0, $f['total_amount'] - $paidExcludingThis) }}"
                            {{ old('project_id', $payment->project_id) == $p->id ? 'selected' : '' }}>
                      {{ $p->code }} — {{ $p->name }} ({{ $p->client?->company }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-1">Payment Amount (INR) <span class="text-danger">*</span></label>
                  <button type="button" class="btn btn-link p-0 small text-primary text-decoration-none" id="btnFillRemaining" style="font-size:0.74rem;">Fill Remaining</button>
                </div>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted fw-semibold">₹</span>
                  <input type="number" name="amount" id="pAmount" class="form-control" min="1" value="{{ old('amount', $payment->amount) }}" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', $payment->payment_date) }}" required>
              </div>
            </div>
          </div>
        </div>

        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="landmark" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Payment Method &amp; Notes</h6>
            </div>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                <select name="mode" class="form-select" required>
                  @foreach(['Bank Transfer','UPI','Cheque','Cash','Other'] as $m)
                    <option value="{{ $m }}" {{ old('mode', $payment->mode) === $m ? 'selected' : '' }}>{{ $m }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Transaction Reference</label>
                <input type="text" name="reference" class="form-control" value="{{ old('reference', $payment->reference) }}">
              </div>
              <div class="col-12">
                <label class="form-label">Internal Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $payment->notes) }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Sidebar -->
      <div class="col-lg-4">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Project Balance Preview</h6>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $payment->code }}</span>
          </div>
          <div class="erp-card-body">
            <div class="fw-bold text-dark text-truncate" style="font-size:0.95rem;" id="sumProject">—</div>
            <div class="small text-muted text-truncate mb-3" id="sumClient">—</div>

            <div class="d-flex flex-column gap-2 small pt-2 border-top mb-3">
              <div class="d-flex justify-content-between">
                <span class="text-muted">Contract Value</span>
                <span class="fw-semibold text-dark" id="sumTotal">₹0</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">Other Confirmed Paid</span>
                <span class="fw-semibold text-success" id="sumPaid">₹0</span>
              </div>
              <div class="d-flex justify-content-between">
                <span class="text-muted">This Receipt</span>
                <span class="fw-semibold text-primary" id="sumEntry">₹0</span>
              </div>
            </div>

            <div class="p-2 rounded-3 d-flex justify-content-between align-items-center" style="background:#EFF6FF;border:1px solid #BFDBFE;">
              <span class="small fw-medium text-dark">Projected Balance</span>
              <span class="fw-bold text-primary" id="sumRemaining">₹0</span>
            </div>
          </div>
        </div>

        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <h6 class="erp-card-title mb-0">Receipt Status</h6>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="status" id="pStatus" value="{{ $currentStatus }}">
            <div class="stage-pill-grid">
              @foreach($stageColors as $st => $dotColor)
                <button type="button"
                        class="stage-pill {{ $currentStatus === $st ? 'active' : '' }}"
                        data-stage="{{ $st }}">
                  <span class="stage-dot" style="background:{{ $dotColor }};"></span>
                  <span>{{ $st }}</span>
                </button>
              @endforeach
            </div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i data-lucide="check" class="me-1"></i>Update Payment
            </button>
            <a href="{{ route('payments.index') }}" class="btn btn-light border">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </form>

  @include('payments.partials.form-scripts')
@endsection
