@extends('layouts.app')

@section('title', 'Invoice Management')
@section('breadcrumb', 'Finance / Invoices')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('invoices.index') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search invoice #...">
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Invoice</a>
    </div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Invoice #</th><th>Date</th><th>Due Date</th><th>Client &amp; Project</th><th>Grand Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @foreach($invoices as $i)
            <tr>
              <td><a href="{{ route('invoices.preview', $i) }}" class="fw-semibold">{{ $i->invoice_number }}</a></td>
              <td>{{ $i->invoice_date }}</td>
              <td>{{ $i->due_date }}</td>
              <td><div>{{ $i->client?->company }}</div><div class="small text-muted">{{ $i->project?->name }}</div></td>
              <td class="fw-bold">{{ ErpHelper::inr($i->calculateTotals()['grand_total']) }}</td>
              <td>{!! ErpHelper::badge($i->payment_status) !!}</td>
              <td class="text-end"><a href="{{ route('invoices.preview', $i) }}" class="btn btn-sm btn-light border"><i class="bi bi-printer"></i> Print / PDF</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $invoices->links() }}</div>
  </div>
@endsection
