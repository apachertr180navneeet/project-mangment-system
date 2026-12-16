@extends('layouts.app')

@section('title', 'Add Expense')
@section('breadcrumb', 'Finance / Expenses / Add')

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Record Expense</h6><a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ route('expenses.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><label class="form-label small fw-semibold">Project (Optional)</label><select name="project_id" class="form-select"><option value="">Office Overhead</option>@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Category</label><select name="category" class="form-select"><option>Cloud Hosting &amp; Domain</option><option>Third-Party APIs</option><option>Software Licenses</option><option>Travel &amp; Onsite</option><option>Office &amp; Operations</option></select></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Amount (INR) *</label><input type="number" name="amount" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Date</label><input type="date" name="expense_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Payment Mode</label><select name="mode" class="form-select"><option>Bank Transfer</option><option>UPI</option><option>Cash</option></select></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Approval Status</label><select name="status" class="form-select"><option>Approved</option><option>Pending</option></select></div>
        <div class="col-12"><label class="form-label small fw-semibold">Description *</label><input type="text" name="description" class="form-control" required></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save Expense</button></div>
      </form>
    </div>
  </div>
@endsection
