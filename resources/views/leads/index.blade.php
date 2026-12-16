@extends('layouts.app')

@section('title', 'Lead Management')
@section('breadcrumb', 'CRM & Sales / Leads')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('leads.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search client, company, ID...">
        <select name="status" class="form-select form-select-sm" style="width:155px;" onchange="this.form.submit()">
          <option value="">All Statuses</option>
          @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <select name="source" class="form-select form-select-sm" style="width:145px;" onchange="this.form.submit()">
          <option value="">All Sources</option>
          @foreach(['Website','Referral','Google Ads','Instagram','LinkedIn','Cold Call','WhatsApp','IndiaMART'] as $src)
            <option value="{{ $src }}" {{ request('source') === $src ? 'selected' : '' }}>{{ $src }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <div class="d-flex gap-2">
        <a href="{{ route('leads.followups') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-check me-1"></i>Follow-ups</a>
        <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Lead</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-erp">
        <thead>
          <tr><th>Lead ID</th><th>Date</th><th>Client &amp; Company</th><th>Category &amp; Source</th><th>Budget</th><th>Follow-up</th><th>Status</th><th class="text-end">Actions</th></tr>
        </thead>
        <tbody>
          @forelse($leads as $l)
            <tr>
              <td><a href="{{ route('leads.show', $l) }}" class="fw-semibold">{{ $l->lead_code }}</a></td>
              <td>{{ $l->lead_date }}</td>
              <td><div class="fw-semibold">{{ $l->company }}</div><div class="small text-muted">{{ $l->client_name }} &bull; {{ $l->mobile }}</div></td>
              <td>{{ $l->category }}<div class="small text-muted">{{ $l->source }}</div></td>
              <td class="fw-semibold">{{ ErpHelper::inr($l->budget) }}</td>
              <td>{{ $l->follow_up_date }}</td>
              <td>{!! ErpHelper::badge($l->status) !!}</td>
              <td class="text-end">
                <div class="dropdown">
                  <button class="btn btn-sm btn-light border dropdown-toggle" data-bs-toggle="dropdown">Actions</button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('leads.show', $l) }}"><i class="bi bi-eye me-2"></i>View Details</a></li>
                    <li><a class="dropdown-item" href="{{ route('leads.edit', $l) }}"><i class="bi bi-pencil me-2"></i>Edit Lead</a></li>
                    <li><a class="dropdown-item" href="{{ ErpHelper::whatsappUrl($l->whatsapp ?: $l->mobile, 'Hello ' . $l->client_name . ', following up regarding ' . $l->category) }}" target="_blank"><i class="bi bi-whatsapp text-success me-2"></i>WhatsApp</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                      <form method="POST" action="{{ route('leads.destroy', $l) }}" onsubmit="return confirm('Delete this lead?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                      </form>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No leads found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $leads->links() }}</div>
  </div>
@endsection
