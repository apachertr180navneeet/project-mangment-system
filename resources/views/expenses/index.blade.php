@extends('layouts.app')

@section('title', 'Expense Management')
@section('breadcrumb', 'Finance / Expenses')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">All Expenses</h6><a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Expense</a></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>ID</th><th>Date</th><th>Category</th><th>Project</th><th>Description</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
          @foreach($expenses as $e)
            <tr>
              <td class="fw-semibold">{{ $e->code }}</td><td>{{ $e->expense_date }}</td><td>{{ $e->category }}</td>
              <td>{{ $e->project?->name ?? 'Office Overhead' }}</td><td>{{ $e->description }}</td>
              <td class="fw-bold text-danger">{{ ErpHelper::inr($e->amount) }}</td>
              <td>{!! ErpHelper::badge($e->status) !!}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $expenses->links() }}</div>
  </div>
@endsection
