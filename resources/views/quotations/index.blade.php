@extends('layouts.app')

@section('title', 'Quotation Management')
@section('breadcrumb', 'CRM & Sales / Quotations')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('quotations.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search quotation #, project...">
        <select name="status" class="form-select form-select-sm" style="width:150px;" onchange="this.form.submit()">
          <option value="">All Status</option>
          @foreach(['Draft','Sent','Approved','Rejected'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Quotation</a>
    </div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Quotation #</th><th>Date</th><th>Client</th><th>Project Name</th><th>Pricing Type</th><th>Grand Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse($quotations as $q)
            <tr>
              <td><a href="{{ route('quotations.show', $q) }}" class="fw-semibold">{{ $q->quotation_number }}</a></td>
              <td>{{ $q->quotation_date }}</td>
              <td>{{ $q->client?->company }}</td>
              <td>{{ $q->project_name }}</td>
              <td class="small">{{ $q->pricing_type }}</td>
              <td class="fw-bold">{{ ErpHelper::inr($q->calculateTotals()['grand_total']) }}</td>
              <td>{!! ErpHelper::badge($q->status) !!}</td>
              <td class="text-end">
                <a href="{{ route('quotations.preview', $q) }}" class="btn btn-sm btn-light border" title="Preview / PDF"><i class="bi bi-printer"></i></a>
                <a href="{{ route('quotations.show', $q) }}" class="btn btn-sm btn-light border" title="Details"><i class="bi bi-eye"></i></a>
                <a href="{{ route('quotations.edit', $q) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('quotations.destroy', $q) }}" class="d-inline" onsubmit="return confirm('Delete quotation?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No quotations found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $quotations->links() }}</div>
  </div>
@endsection
