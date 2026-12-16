@php use App\Support\ErpHelper; @endphp

@if($quotations->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>Quotation #</th>
          <th>Client &amp; Project</th>
          <th>Pricing Type</th>
          <th>Grand Total</th>
          <th>Expiry</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($quotations as $q)
          <tr>
            <td>
              <a href="{{ route('quotations.show', $q) }}" class="fw-semibold">{{ $q->quotation_number }}</a>
              <div class="small text-muted">{{ $q->quotation_date }}</div>
            </td>
            <td>
              <div class="fw-medium text-dark">{{ $q->project_name }}</div>
              <div class="small text-muted">{{ $q->client?->company ?: '—' }}</div>
            </td>
            <td>
              <span class="badge bg-light text-dark border">{{ $q->pricing_type }}</span>
            </td>
            <td class="fw-semibold text-primary">{{ ErpHelper::inr($q->calculateTotals()['grand_total']) }}</td>
            <td class="small text-muted">{{ $q->expiry_date }}</td>
            <td>
              <select class="form-select form-select-sm qtn-status-select"
                      data-url="{{ route('quotations.status', $q) }}"
                      style="width:128px;">
                @foreach(['Draft','Sent','Approved','Rejected'] as $st)
                  <option value="{{ $st }}" {{ $q->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('quotations.preview', $q) }}" class="btn btn-sm btn-light border" title="Preview / PDF">
                  <i data-lucide="printer"></i>
                </a>
                <a href="{{ route('quotations.show', $q) }}" class="btn btn-sm btn-light border" title="View">
                  <i data-lucide="eye"></i>
                </a>
                <a href="{{ route('quotations.edit', $q) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-qtn"
                        data-url="{{ route('quotations.destroy', $q) }}"
                        data-name="{{ $q->quotation_number }}"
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
    <span class="small text-muted">Showing {{ $quotations->firstItem() }}–{{ $quotations->lastItem() }} of {{ $quotations->total() }}</span>
    {{ $quotations->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="file-text"></i></div>
    <div class="fw-semibold text-dark mb-1">No quotations found</div>
    <div class="small text-muted mb-3">Generate a GST-ready proposal for your client in seconds.</div>
    <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Create Quotation
    </a>
  </div>
@endif
