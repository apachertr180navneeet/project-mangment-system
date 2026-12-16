@extends('layouts.app')

@section('title', $client ? 'Edit Client' : 'Add Client')
@section('breadcrumb', 'CRM & Sales / Clients / ' . ($client ? 'Edit' : 'Add'))

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">{{ $client ? 'Edit Client: ' . $client->company : 'Add New Client' }}</h6><a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
    <div class="erp-card-body">
      <form method="POST" action="{{ $client ? route('clients.update', $client) : route('clients.store') }}" class="row g-3">
        @csrf
        @if($client) @method('PUT') @endif
        <div class="col-md-3"><label class="form-label small fw-semibold">Client Code</label><input type="text" name="code" class="form-control" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Client Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $client?->name) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Company Name *</label><input type="text" name="company" class="form-control" value="{{ old('company', $client?->company) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Contact Person *</label><input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $client?->contact_person) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" class="form-control" value="{{ old('mobile', $client?->mobile) }}" required></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">WhatsApp</label><input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $client?->whatsapp) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $client?->email) }}"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">GSTIN (Optional)</label><input type="text" name="gstin" class="form-control" value="{{ old('gstin', $client?->gstin) }}"></div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Client Type</label>
          <select name="type" class="form-select">
            @foreach(['Enterprise','Manufacturing','Education','Retail & E-Commerce','Healthcare','Logistics','Real Estate','NGO / Enterprise'] as $t)
              <option {{ old('type', $client?->type) === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Status</label>
          <select name="status" class="form-select">
            <option {{ old('status', $client?->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option {{ old('status', $client?->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Address</label><input type="text" name="address" class="form-control" value="{{ old('address', $client?->address) }}"></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save Client</button></div>
      </form>
    </div>
  </div>
@endsection
