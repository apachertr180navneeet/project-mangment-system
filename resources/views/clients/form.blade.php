@extends('layouts.app')

@section('title', $client ? 'Edit Client' : 'Add Client')
@section('breadcrumb', 'CRM / Clients / ' . ($client ? 'Edit' : 'New'))

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $client ? 'Edit Client: ' . $client->company : 'Add New Client' }}</h4>
      <div class="small text-muted">Store company profile, contact details, and optional GSTIN.</div>
    </div>
    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="arrow-left" class="me-1"></i>Back</a>
  </div>

  <form method="POST" action="{{ $client ? route('clients.update', $client) : route('clients.store') }}">
    @csrf
    @if($client) @method('PUT') @endif

    <div class="erp-card mb-3">
      <div class="erp-card-header"><h6 class="erp-card-title">Company &amp; Contact Details</h6></div>
      <div class="erp-card-body row g-3">
        <div class="col-md-3"><label class="form-label">Client Code</label><input type="text" name="code" class="form-control bg-light" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-3"><label class="form-label">Client Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" placeholder="Full name" value="{{ old('name', $client?->name) }}" required></div>
        <div class="col-md-3"><label class="form-label">Company Name <span class="text-danger">*</span></label><input type="text" name="company" class="form-control" placeholder="Company Pvt Ltd" value="{{ old('company', $client?->company) }}" required></div>
        <div class="col-md-3"><label class="form-label">Contact Person <span class="text-danger">*</span></label><input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $client?->contact_person) }}" required></div>
        <div class="col-md-4"><label class="form-label">Mobile <span class="text-danger">*</span></label><input type="text" name="mobile" class="form-control" placeholder="10-digit mobile" value="{{ old('mobile', $client?->mobile) }}" required></div>
        <div class="col-md-4"><label class="form-label">WhatsApp</label><input type="text" name="whatsapp" class="form-control" placeholder="9198..." value="{{ old('whatsapp', $client?->whatsapp) }}"></div>
        <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" placeholder="billing@company.com" value="{{ old('email', $client?->email) }}"></div>
      </div>
    </div>

    <div class="erp-card mb-3">
      <div class="erp-card-header"><h6 class="erp-card-title">Tax &amp; Address</h6></div>
      <div class="erp-card-body row g-3">
        <div class="col-md-3"><label class="form-label">GSTIN (Optional)</label><input type="text" name="gstin" class="form-control" placeholder="e.g. 07AAACA1234B1Z5" value="{{ old('gstin', $client?->gstin) }}"></div>
        <div class="col-md-3">
          <label class="form-label">Client Type</label>
          <select name="type" class="form-select">
            @foreach(['Enterprise','Manufacturing','Education','Retail & E-Commerce','Healthcare','Logistics','Real Estate','NGO / Enterprise'] as $t)
              <option {{ old('type', $client?->type) === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option {{ old('status', $client?->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option {{ old('status', $client?->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>
        <div class="col-md-12"><label class="form-label">Registered Address</label><input type="text" name="address" class="form-control" placeholder="Street, City, State, PIN" value="{{ old('address', $client?->address) }}"></div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
      <a href="{{ route('clients.index') }}" class="btn btn-light border">Cancel</a>
      <button type="submit" class="btn btn-primary px-4"><i data-lucide="check" class="me-1"></i>Save Client</button>
    </div>
  </form>
@endsection
