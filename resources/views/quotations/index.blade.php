@extends('layouts.app')

@section('title', 'Quotations')
@section('breadcrumb', 'CRM / Quotations')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Quotations</h4>
      <div class="small text-muted">Create fixed-package or custom module proposals with optional GST.</div>
    </div>
    <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Create Quotation</a>
  </div>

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
        <button class="btn btn-sm btn-light border" type="submit">Apply</button>
      </form>
      <span class="small text-muted">{{ $quotations->total() }} quotation(s)</span>
    </div>

    @if($quotations->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead><tr><th>Quotation #</th><th>Date</th><th>Client</th><th>Project Name</th><th>Pricing Type</th><th>Grand Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            @foreach($quotations as $q)
              <tr>
                <td><a href="{{ route('quotations.show', $q) }}" class="fw-semibold">{{ $q->quotation_number }}</a></td>
                <td class="text-muted">{{ $q->quotation_date }}</td>
                <td>{{ $q->client?->company }}</td>
                <td>{{ $q->project_name }}</td>
                <td class="small text-muted">{{ $q->pricing_type }}</td>
                <td class="fw-semibold">{{ ErpHelper::inr($q->calculateTotals()['grand_total']) }}</td>
                <td>{!! ErpHelper::badge($q->status) !!}</td>
                <td class="text-end">
                  <div class="dropdown">
                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i data-lucide="more-horizontal"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('quotations.preview', $q) }}"><i data-lucide="printer"></i>Preview / PDF</a></li>
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('quotations.show', $q) }}"><i data-lucide="eye"></i>Details</a></li>
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('quotations.edit', $q) }}"><i data-lucide="pencil"></i>Edit</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <form method="POST" action="{{ route('quotations.destroy', $q) }}" onsubmit="return confirm('Delete quotation?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2"><i data-lucide="trash-2"></i>Delete</button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top">{{ $quotations->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="file-text"></i></div>
        <div class="fw-semibold text-dark mb-1">No quotations created yet</div>
        <div class="small text-muted mb-3">Generate a GST-ready quotation for your client in seconds.</div>
        <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Create Quotation</a>
      </div>
    @endif
  </div>
@endsection
