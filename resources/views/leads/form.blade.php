@extends('layouts.app')

@section('title', $lead ? 'Edit Lead' : 'Add Lead')
@section('breadcrumb', 'CRM & Sales / Leads / ' . ($lead ? 'Edit' : 'Add'))

@section('content')
  <div class="erp-card">
    <div class="erp-card-header">
      <h6 class="erp-card-title">{{ $lead ? 'Edit Lead: ' . $lead->lead_code : 'Add New Lead' }}</h6>
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
    </div>
    <div class="erp-card-body">
      <form method="POST" action="{{ $lead ? route('leads.update', $lead) : route('leads.store') }}" class="row g-3">
        @csrf
        @if($lead) @method('PUT') @endif
        <div class="col-md-3"><label class="form-label small fw-semibold">Lead ID</label><input type="text" name="lead_code" class="form-control" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Lead Date *</label><input type="date" name="lead_date" class="form-control" value="{{ old('lead_date', $lead?->lead_date ?? now()->toDateString()) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Client Name *</label><input type="text" name="client_name" class="form-control" value="{{ old('client_name', $lead?->client_name) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Company Name *</label><input type="text" name="company" class="form-control" value="{{ old('company', $lead?->company) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Mobile Number *</label><input type="text" name="mobile" class="form-control" value="{{ old('mobile', $lead?->mobile) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">WhatsApp Number</label><input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $lead?->whatsapp) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $lead?->email) }}"></div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Lead Source</label>
          <select name="source" class="form-select">
            @foreach(['Website','Referral','Google Ads','Instagram','LinkedIn','Cold Call','WhatsApp','IndiaMART'] as $s)
              <option {{ old('source', $lead?->source) === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Project Category</label>
          <select name="category" class="form-select">
            @foreach(['Company Website Development','School ERP Software','Inventory Management System','Mobile Application','CRM Development','Custom Software'] as $cat)
              <option {{ old('category', $lead?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Estimated Budget (INR) *</label><input type="number" name="budget" class="form-control" value="{{ old('budget', $lead?->budget ?? 100000) }}" required></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Follow-up Date</label><input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date', $lead?->follow_up_date ?? now()->addDays(2)->toDateString()) }}"></div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Lead Status</label>
          <select name="status" class="form-select">
            @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
              <option {{ old('status', $lead?->status ?? 'New') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Project Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $lead?->description) }}</textarea></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $lead?->notes) }}</textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Lead</button></div>
      </form>
    </div>
  </div>
@endsection
