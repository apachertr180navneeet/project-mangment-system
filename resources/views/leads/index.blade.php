@extends('layouts.app')

@section('title', 'Leads')
@section('breadcrumb', 'CRM / Leads')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Leads</h4>
      <div class="small text-muted">Track inquiries, budgets, and scheduled follow-ups.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.followups') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="calendar-check" class="me-1"></i>Follow-ups</a>
      <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Lead</a>
    </div>
  </div>

  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('leads.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search client, company, ID...">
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
        <button class="btn btn-sm btn-light border" type="submit">Apply</button>
      </form>
      <span class="small text-muted">{{ $leads->total() }} lead(s)</span>
    </div>

    @if($leads->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead>
            <tr><th>Lead ID</th><th>Date</th><th>Client &amp; Company</th><th>Category &amp; Source</th><th>Budget</th><th>Follow-up</th><th>Status</th><th class="text-end">Actions</th></tr>
          </thead>
          <tbody>
            @foreach($leads as $l)
              <tr>
                <td><a href="{{ route('leads.show', $l) }}" class="fw-semibold">{{ $l->lead_code }}</a></td>
                <td class="text-muted">{{ $l->lead_date }}</td>
                <td><div class="fw-medium">{{ $l->company }}</div><div class="small text-muted">{{ $l->client_name }} &bull; {{ $l->mobile }}</div></td>
                <td>{{ $l->category }}<div class="small text-muted">{{ $l->source }}</div></td>
                <td class="fw-semibold">{{ ErpHelper::inr($l->budget) }}</td>
                <td class="text-muted">{{ $l->follow_up_date }}</td>
                <td>{!! ErpHelper::badge($l->status) !!}</td>
                <td class="text-end">
                  <div class="dropdown">
                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i data-lucide="more-horizontal"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('leads.show', $l) }}"><i data-lucide="eye"></i>View Details</a></li>
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('leads.edit', $l) }}"><i data-lucide="pencil"></i>Edit Lead</a></li>
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ ErpHelper::whatsappUrl($l->whatsapp ?: $l->mobile, 'Hello ' . $l->client_name . ', following up regarding ' . $l->category) }}" target="_blank"><i data-lucide="message-circle" class="text-success"></i>WhatsApp</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <form method="POST" action="{{ route('leads.destroy', $l) }}" onsubmit="return confirm('Delete this lead?')">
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
      <div class="p-3 border-top">{{ $leads->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="user-plus"></i></div>
        <div class="fw-semibold text-dark mb-1">No leads yet</div>
        <div class="small text-muted mb-3">Start building your CRM pipeline by adding your first client inquiry.</div>
        <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Lead</a>
      </div>
    @endif
  </div>
@endsection
