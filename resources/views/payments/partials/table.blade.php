@php use App\Support\ErpHelper; @endphp

@if($payments->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Receipt ID</th>
          <th>Client &amp; Project</th>
          <th>Mode &amp; Reference</th>
          <th>Amount</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($payments as $p)
          <tr>
            <td>
              <span class="fw-semibold text-primary font-monospace">{{ $p->code }}</span>
              <div class="small text-muted">{{ $p->payment_date }}</div>
            </td>
            <td>
              <div class="fw-medium text-dark">{{ $p->client?->company ?: '—' }}</div>
              <div class="small text-muted">{{ $p->project?->name ?: '—' }}</div>
            </td>
            <td>
              <span class="badge bg-light text-dark border">{{ $p->mode }}</span>
              @if($p->reference)
                <div class="small text-muted font-monospace mt-1">{{ $p->reference }}</div>
              @endif
            </td>
            <td class="fw-semibold text-success">{{ ErpHelper::inr($p->amount) }}</td>
            <td>
              <select class="form-select form-select-sm payment-status-select"
                      data-url="{{ route('payments.status', $p) }}"
                      style="width:126px;">
                @foreach(['Confirmed','Pending','Failed'] as $st)
                  <option value="{{ $st }}" {{ $p->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('payments.edit', $p) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-payment"
                        data-url="{{ route('payments.destroy', $p) }}"
                        data-name="{{ $p->code }}"
                        title="Delete">
                  <i data-lucide="trash-2"></i>
                </button>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination">
    <span class="small text-muted">Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }}</span>
    {{ $payments->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="indian-rupee"></i></div>
    <div class="fw-semibold text-dark mb-1">No payments recorded</div>
    <div class="small text-muted mb-3">Record your first client installment or advance receipt.</div>
    <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Record Payment
    </a>
  </div>
@endif
