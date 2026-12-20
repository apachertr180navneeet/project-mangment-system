@php use App\Support\ErpHelper; @endphp

@if($invoices->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Invoice #</th>
          <th>Client &amp; Project</th>
          <th>Due Date</th>
          <th>Grand Total</th>
          <th>Payment Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($invoices as $i)
          <tr>
            <td>
              <a href="{{ route('invoices.preview', $i) }}" class="fw-semibold font-monospace">{{ $i->invoice_number }}</a>
              <div class="small text-muted">{{ $i->invoice_date }}</div>
            </td>
            <td>
              <div class="fw-medium text-dark">{{ $i->client?->company ?: '—' }}</div>
              <div class="small text-muted">{{ $i->project?->name ?: '—' }}</div>
            </td>
            <td class="small text-muted">{{ $i->due_date }}</td>
            <td class="fw-semibold text-primary">{{ ErpHelper::inr($i->calculateTotals()['grand_total']) }}</td>
            <td>
              <select class="form-select form-select-sm invoice-status-select"
                      data-url="{{ route('invoices.status', $i) }}"
                      style="width:142px;">
                @foreach(['Unpaid','Partially Paid','Paid'] as $st)
                  <option value="{{ $st }}" {{ $i->payment_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('invoices.preview', $i) }}" class="btn btn-sm btn-light border" title="Preview / PDF">
                  <i data-lucide="printer"></i>
                </a>
                <a href="{{ route('invoices.edit', $i) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-invoice"
                        data-url="{{ route('invoices.destroy', $i) }}"
                        data-name="{{ $i->invoice_number }}"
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
    <span class="small text-muted">Showing {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} of {{ $invoices->total() }}</span>
    {{ $invoices->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="receipt"></i></div>
    <div class="fw-semibold text-dark mb-1">No invoices found</div>
    <div class="small text-muted mb-3">Create a GST-ready tax invoice for your client project.</div>
    <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Create Invoice
    </a>
  </div>
@endif
