@extends('layouts.app')

@section('title', 'Expenses')
@section('breadcrumb', 'Finance / Expenses')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Expenses</h4>
      <div class="small text-muted">Track cloud hosting, APIs, software licenses, and project costs.</div>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Expense</a>
  </div>

  <div class="erp-card">
    @if($expenses->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead><tr><th>ID</th><th>Date</th><th>Category</th><th>Project</th><th>Description</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($expenses as $e)
              <tr>
                <td class="fw-semibold">{{ $e->code }}</td><td class="text-muted">{{ $e->expense_date }}</td><td>{{ $e->category }}</td>
                <td>{{ $e->project?->name ?? 'Office Overhead' }}</td><td>{{ $e->description }}</td>
                <td class="fw-semibold text-danger">{{ ErpHelper::inr($e->amount) }}</td>
                <td>{!! ErpHelper::badge($e->status) !!}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top">{{ $expenses->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="wallet"></i></div>
        <div class="fw-semibold text-dark mb-1">No expenses logged</div>
        <div class="small text-muted mb-3">Record project or operational expenses to track net profitability.</div>
        <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Expense</a>
      </div>
    @endif
  </div>
@endsection
