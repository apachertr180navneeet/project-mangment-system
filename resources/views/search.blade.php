@extends('layouts.app')

@section('title', 'Global Search')
@section('breadcrumb', 'Search')

@section('content')
  <div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-0">Search Results for "{{ $q }}"</h6>
  </div>
  <div class="row g-3">
    <div class="col-md-6">
      <div class="erp-card p-3 h-100">
        <h6 class="fw-bold mb-2">Leads ({{ $leads->count() }})</h6>
        @forelse($leads as $l)
          <div class="border-bottom py-2"><a href="{{ route('leads.show', $l) }}" class="fw-semibold">{{ $l->lead_code }} — {{ $l->company }}</a> <span class="small text-muted">({{ $l->client_name }})</span></div>
        @empty
          <div class="small text-muted">No matching leads.</div>
        @endforelse
      </div>
    </div>
    <div class="col-md-6">
      <div class="erp-card p-3 h-100">
        <h6 class="fw-bold mb-2">Clients ({{ $clients->count() }})</h6>
        @forelse($clients as $c)
          <div class="border-bottom py-2"><a href="{{ route('clients.show', $c) }}" class="fw-semibold">{{ $c->code }} — {{ $c->company }}</a></div>
        @empty
          <div class="small text-muted">No matching clients.</div>
        @endforelse
      </div>
    </div>
    <div class="col-md-6">
      <div class="erp-card p-3 h-100">
        <h6 class="fw-bold mb-2">Projects ({{ $projects->count() }})</h6>
        @forelse($projects as $p)
          <div class="border-bottom py-2"><a href="{{ route('projects.show', $p) }}" class="fw-semibold">{{ $p->code }} — {{ $p->name }}</a></div>
        @empty
          <div class="small text-muted">No matching projects.</div>
        @endforelse
      </div>
    </div>
    <div class="col-md-6">
      <div class="erp-card p-3 h-100">
        <h6 class="fw-bold mb-2">Quotations ({{ $quotations->count() }})</h6>
        @forelse($quotations as $qt)
          <div class="border-bottom py-2"><a href="{{ route('quotations.show', $qt) }}" class="fw-semibold">{{ $qt->quotation_number }} — {{ $qt->project_name }}</a></div>
        @empty
          <div class="small text-muted">No matching quotations.</div>
        @endforelse
      </div>
    </div>
  </div>
@endsection
