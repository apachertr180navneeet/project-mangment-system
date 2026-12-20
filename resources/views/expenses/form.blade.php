@extends('layouts.app')

@section('title', $expense ? 'Edit Expense' : 'Record Expense')
@section('breadcrumb', 'Finance / Expenses / ' . ($expense ? 'Edit' : 'Add'))

@section('content')
  @php
    $currentStatus = old('status', $expense?->status ?? 'Approved');
    $stageColors = [
      'Approved' => '#16A34A',
      'Pending' => '#F59E0B',
    ];
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Expenses">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $expense ? 'Edit Expense: ' . $expense->code : 'Record Expense' }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace fw-semibold">{{ $nextCode }}</span>
        </div>
        <div class="small text-muted">Log hosting, API, license, or operational expenses against a project or overhead.</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-light border px-3">Cancel</a>
      <button type="submit" form="expenseForm" class="btn btn-sm btn-primary px-3">
        <i data-lucide="check" class="me-1"></i>{{ $expense ? 'Update Expense' : 'Save Expense' }}
      </button>
    </div>
  </div>

  <form id="expenseForm" method="POST" action="{{ $expense ? route('expenses.update', $expense) : route('expenses.store') }}" novalidate>
    @csrf
    @if($expense) @method('PUT') @endif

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
      <div class="col-lg-8">
        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-danger" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="wallet" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Expense Details</h6>
            </div>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Project <span class="text-muted fw-normal">(Optional)</span></label>
                <select name="project_id" id="eProject" class="form-select">
                  <option value="">Office Overhead</option>
                  @foreach($projects as $p)
                    <option value="{{ $p->id }}" {{ old('project_id', $expense?->project_id) == $p->id ? 'selected' : '' }}>{{ $p->code }} — {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Category <span class="text-danger">*</span></label>
                <select name="category" id="eCategory" class="form-select" required>
                  @foreach(['Cloud Hosting & Domain','Third-Party APIs','Software Licenses','Travel & Onsite','Office & Operations'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $expense?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Amount (INR) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted fw-semibold">₹</span>
                  <input type="number" name="amount" id="eAmount" class="form-control" min="0" value="{{ old('amount', $expense?->amount) }}" placeholder="e.g. 4500" required>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label">Expense Date <span class="text-danger">*</span></label>
                <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', $expense?->expense_date ?? now()->toDateString()) }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Payment Mode</label>
                <select name="mode" class="form-select">
                  @foreach(['Bank Transfer','UPI','Cash'] as $m)
                    <option value="{{ $m }}" {{ old('mode', $expense?->mode ?? 'Bank Transfer') === $m ? 'selected' : '' }}>{{ $m }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <input type="text" name="description" id="eDesc" class="form-control" placeholder="e.g. AWS EC2 + RDS monthly hosting bill" value="{{ old('description', $expense?->description) }}" required>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
            <h6 class="erp-card-title mb-0">Approval Status</h6>
            <span class="badge bg-soft-primary text-primary font-monospace">{{ $nextCode }}</span>
          </div>
          <div class="erp-card-body">
            <input type="hidden" name="status" id="eStatus" value="{{ $currentStatus }}">
            <div class="stage-pill-grid mb-3">
              @foreach($stageColors as $st => $dotColor)
                <button type="button"
                        class="stage-pill {{ $currentStatus === $st ? 'active' : '' }}"
                        data-stage="{{ $st }}">
                  <span class="stage-dot" style="background:{{ $dotColor }};"></span>
                  <span>{{ $st }}</span>
                </button>
              @endforeach
            </div>

            <div class="p-2 rounded-3 bg-light border d-flex justify-content-between align-items-center">
              <span class="small text-muted">Expense Amount</span>
              <span class="fw-bold text-danger" id="sumAmount">₹0</span>
            </div>
          </div>
        </div>

        <div class="erp-card">
          <div class="erp-card-body d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i data-lucide="check" class="me-1"></i>{{ $expense ? 'Update Expense' : 'Save Expense' }}
            </button>
            <a href="{{ route('expenses.index') }}" class="btn btn-light border">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
$(function () {
  $('#expenseForm').validate({
    rules: {
      category: { required: true },
      amount: { required: true, number: true, min: 0 },
      expense_date: { required: true },
      description: { required: true, minlength: 2 }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function updateAmount() {
    $('#sumAmount').text('₹' + Math.round(Number($('#eAmount').val() || 0)).toLocaleString('en-IN'));
  }
  $('#eAmount').on('input', updateAmount);
  updateAmount();

  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      document.getElementById('eStatus').value = pill.dataset.stage;
    });
  });
});
</script>
@endpush
