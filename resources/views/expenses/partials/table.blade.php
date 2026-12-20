@php use App\Support\ErpHelper; @endphp

@if($expenses->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Code</th>
          <th>Description &amp; Project</th>
          <th>Category</th>
          <th>Mode</th>
          <th>Amount</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($expenses as $e)
          <tr>
            <td>
              <span class="fw-semibold text-primary font-monospace">{{ $e->code }}</span>
              <div class="small text-muted">{{ $e->expense_date }}</div>
            </td>
            <td>
              <div class="fw-medium text-dark">{{ $e->description }}</div>
              <div class="small text-muted">{{ $e->project?->name ?? 'Office Overhead' }}</div>
            </td>
            <td><span class="badge bg-light text-dark border">{{ $e->category }}</span></td>
            <td class="small text-muted">{{ $e->mode }}</td>
            <td class="fw-semibold text-danger">{{ ErpHelper::inr($e->amount) }}</td>
            <td>
              <select class="form-select form-select-sm expense-status-select"
                      data-url="{{ route('expenses.status', $e) }}"
                      style="width:122px;">
                <option value="Approved" {{ $e->status === 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Pending" {{ $e->status === 'Pending' ? 'selected' : '' }}>Pending</option>
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('expenses.edit', $e) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-expense"
                        data-url="{{ route('expenses.destroy', $e) }}"
                        data-name="{{ $e->code }}"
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
    <span class="small text-muted">Showing {{ $expenses->firstItem() }}–{{ $expenses->lastItem() }} of {{ $expenses->total() }}</span>
    {{ $expenses->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="wallet"></i></div>
    <div class="fw-semibold text-dark mb-1">No expenses logged</div>
    <div class="small text-muted mb-3">Record project or operational expenses to track net profitability.</div>
    <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Add Expense
    </a>
  </div>
@endif
