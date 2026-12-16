@extends('layouts.app')

@section('title', 'Lead Details')
@section('breadcrumb', 'CRM & Sales / Leads / ' . $lead->lead_code)

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h5 class="fw-bold mb-0">{{ $lead->company }} <span class="text-muted fw-normal">({{ $lead->lead_code }})</span></h5>
      <div class="small text-muted">Lead Date: {{ $lead->lead_date }} &bull; Source: {{ $lead->source }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ ErpHelper::whatsappUrl($lead->whatsapp ?: $lead->mobile, 'Hello ' . $lead->client_name . ', regarding ' . ($lead->category ?: 'your inquiry') . ' from GSG WebSoft Solutions.') }}" target="_blank" class="btn btn-sm btn-success"><i data-lucide="message-circle" class="me-1"></i>WhatsApp</a>
      <a href="{{ route('leads.followups') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="calendar-check" class="me-1"></i>Follow-ups</a>
      <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-outline-primary"><i data-lucide="pencil" class="me-1"></i>Edit</a>
      @if($lead->status !== 'Converted')
        <form method="POST" action="{{ route('leads.convert', $lead) }}">
          @csrf
          <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-arrow-repeat me-1"></i>Convert to Client &amp; Project</button>
        </form>
      @endif
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light border">Back</a>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-5">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Client &amp; Requirement</h6>{!! ErpHelper::badge($lead->status) !!}</div>
        <div class="erp-card-body">
          <table class="table table-sm table-borderless mb-0">
            <tr><th class="text-muted" width="40%">Client Name</th><td>{{ $lead->client_name }}</td></tr>
            <tr><th class="text-muted">Mobile</th><td>{{ $lead->mobile }}</td></tr>
            <tr><th class="text-muted">Email</th><td>{{ $lead->email ?: '-' }}</td></tr>
            <tr><th class="text-muted">Category</th><td>{{ $lead->category ?: '-' }}</td></tr>
            <tr><th class="text-muted">Industry Type</th><td>{{ $lead->industry_type ?: '-' }}</td></tr>
            <tr><th class="text-muted">Source</th><td>{{ $lead->source ?: '-' }}</td></tr>
          </table>
          <hr>
          <div class="small fw-semibold mb-1">Description</div>
          <p class="small text-muted mb-2">{{ $lead->description ?: '-' }}</p>
          <div class="small fw-semibold mb-1">Notes</div>
          <p class="small text-muted mb-0">{{ $lead->notes ?: '-' }}</p>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="erp-card mb-3">
        <div class="erp-card-header">
          <h6 class="erp-card-title">Activity Timeline</h6>
          <a href="{{ route('leads.followups') }}" class="btn btn-sm btn-light border">Manage Follow-ups</a>
        </div>
        <div class="erp-card-body">
          <div class="erp-timeline">
            @forelse($lead->followups as $fu)
              <div class="erp-timeline-item">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="fw-semibold small">
                    {{ $fu->interaction_type }}
                    @if($fu->outcome)
                      <span class="badge bg-light text-dark border ms-1">{{ $fu->outcome }}</span>
                    @endif
                  </div>
                  <span class="small text-muted">{{ $fu->conversation_date }}</span>
                </div>
                <div class="small text-muted mt-1">{{ $fu->summary ?: '—' }}</div>
                @if($fu->next_follow_up_date)
                  <div class="text-muted mt-1" style="font-size:0.74rem;">Next Follow-up: <strong>{{ $fu->next_follow_up_date }}</strong></div>
                @endif
              </div>
            @empty
              <div class="erp-timeline-item">
                <div class="fw-semibold small">Lead Created via {{ $lead->source ?: 'Direct' }}</div>
                <div class="small text-muted">{{ $lead->lead_date }}</div>
              </div>
              <div class="erp-timeline-item">
                <div class="fw-semibold small">Current Pipeline Stage &amp; Follow-up</div>
                <div class="small text-muted">
                  Status: {{ $lead->status }}
                  &bull; Next Follow-up: <strong>{{ $lead->follow_up_date ?: 'Not scheduled' }}</strong>
                  &bull; <a href="{{ route('leads.followups') }}">Log First Conversation</a>
                </div>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      <div class="erp-card">
        <div class="erp-card-header"><h6 class="erp-card-title">Linked Quotations</h6><a href="{{ route('quotations.create') }}" class="btn btn-sm btn-outline-primary">Create Quotation</a></div>
        <div class="table-responsive">
          <table class="table table-erp">
            <thead><tr><th>Quotation #</th><th>Project</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              @forelse($quotations as $q)
                <tr>
                  <td><a href="{{ route('quotations.show', $q) }}">{{ $q->quotation_number }}</a></td>
                  <td>{{ $q->project_name }}</td>
                  <td>{{ ErpHelper::inr($q->calculateTotals()['grand_total']) }}</td>
                  <td>{!! ErpHelper::badge($q->status) !!}</td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center text-muted py-3">No quotations linked yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection
