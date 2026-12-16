@extends('layouts.app')

@section('title', 'Create Invoice')
@section('breadcrumb', 'Finance / Invoices / Create')

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Create Tax Invoice ({{ $nextNumber }})</h6><a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ route('invoices.store') }}" class="row g-3">
        @csrf
        <div class="col-md-3"><label class="form-label small fw-semibold">Invoice Date</label><input type="date" name="invoice_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ now()->addDays(15)->toDateString() }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Client</label><select name="client_id" class="form-select">@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->company }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Project</label><select name="project_id" class="form-select">@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
        <div class="col-md-5"><label class="form-label small fw-semibold">Line Item Description *</label><input type="text" name="item_name" class="form-control" value="Software Development Milestone" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Amount (INR) *</label><input type="number" name="item_price" class="form-control" value="100000" required></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Status</label><select name="payment_status" class="form-select"><option>Unpaid</option><option>Partially Paid</option><option>Paid</option></select></div>
        <div class="col-md-2 d-flex align-items-end"><div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="gst_enabled" value="1" checked><label class="form-check-label small fw-semibold">18% GST</label></div></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Generate Invoice</button></div>
      </form>
    </div>
  </div>
@endsection
