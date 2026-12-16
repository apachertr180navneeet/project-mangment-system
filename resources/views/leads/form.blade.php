@extends('layouts.app')

@section('title', $lead ? 'Edit Lead' : 'New Lead')
@section('breadcrumb', 'CRM / Leads / ' . ($lead ? 'Edit' : 'New'))

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $lead ? 'Edit Lead: ' . $lead->lead_code : 'Add New Lead' }}</h4>
      <div class="small text-muted">Capture client contact details, budget, and project requirements.</div>
    </div>
    <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="arrow-left" class="me-1"></i>Back</a>
  </div>

  <form id="leadPageForm" method="POST" action="{{ $lead ? route('leads.update', $lead) : route('leads.store') }}" novalidate>
    @csrf
    @if($lead) @method('PUT') @endif

    @if($errors->any())
      <div class="alert alert-danger small py-2 mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="erp-card mb-3">
      <div class="erp-card-header"><h6 class="erp-card-title">Client &amp; Contact Information</h6></div>
      <div class="erp-card-body row g-3">
        <div class="col-md-3"><label class="form-label">Lead ID</label><input type="text" name="lead_code" class="form-control bg-light" value="{{ $nextCode }}" readonly></div>
        <div class="col-md-3"><label class="form-label">Lead Date <span class="text-danger">*</span></label><input type="date" name="lead_date" class="form-control" value="{{ old('lead_date', $lead?->lead_date ?? now()->toDateString()) }}" required></div>
        <div class="col-md-3"><label class="form-label">Client Name <span class="text-danger">*</span></label><input type="text" name="client_name" class="form-control" placeholder="e.g. Amitabh Mehta" value="{{ old('client_name', $lead?->client_name) }}" required></div>
        <div class="col-md-3"><label class="form-label">Company Name <span class="text-danger">*</span></label><input type="text" name="company" class="form-control" placeholder="e.g. ABC Technologies" value="{{ old('company', $lead?->company) }}" required></div>
        <div class="col-md-4"><label class="form-label">Mobile Number <span class="text-danger">*</span></label><input type="text" name="mobile" class="form-control" placeholder="10-digit mobile" value="{{ old('mobile', $lead?->mobile) }}" required></div>
        <div class="col-md-4"><label class="form-label">WhatsApp Number</label><input type="text" name="whatsapp" class="form-control" placeholder="e.g. 919810011223" value="{{ old('whatsapp', $lead?->whatsapp) }}"></div>
        <div class="col-md-4"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" placeholder="client@company.com" value="{{ old('email', $lead?->email) }}"></div>
      </div>
    </div>

    <div class="erp-card mb-3">
      <div class="erp-card-header"><h6 class="erp-card-title">Opportunity &amp; Follow-up</h6></div>
      <div class="erp-card-body row g-3">
        <div class="col-md-3">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label mb-1">Lead Source</label>
            <a href="{{ route('masters.index', ['type' => 'source']) }}" class="small text-primary text-decoration-none" style="font-size:0.72rem;">+ Manage</a>
          </div>
          <select name="source" class="form-select">
            <option value="">-- Select Source --</option>
            @foreach($sources as $s)
              <option value="{{ $s }}" {{ old('source', $lead?->source) === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label mb-1">Project Category</label>
            <a href="{{ route('masters.index', ['type' => 'category']) }}" class="small text-primary text-decoration-none" style="font-size:0.72rem;">+ Manage</a>
          </div>
          <select name="category" class="form-select">
            <option value="">-- Select Category --</option>
            @foreach($categories as $cat)
              <option value="{{ $cat }}" {{ old('category', $lead?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2"><label class="form-label">Budget (INR) <span class="text-danger">*</span></label><input type="number" name="budget" class="form-control" value="{{ old('budget', $lead?->budget ?? 100000) }}" required></div>
        <div class="col-md-2"><label class="form-label">Follow-up Date</label><input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date', $lead?->follow_up_date ?? now()->addDays(2)->toDateString()) }}"></div>
        <div class="col-md-2">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
              <option {{ old('status', $lead?->status ?? 'New') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Project Description</label><textarea name="description" class="form-control" rows="3" placeholder="Brief scope and deliverables...">{{ old('description', $lead?->description) }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Internal Notes</label><textarea name="notes" class="form-control" rows="3" placeholder="Call notes or next steps...">{{ old('notes', $lead?->notes) }}</textarea></div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-light border">Cancel</a>
      <button type="submit" class="btn btn-primary px-4"><i data-lucide="check" class="me-1"></i>{{ $lead ? 'Update Lead' : 'Save Lead' }}</button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
$(function () {
  $('#leadPageForm').validate({
    rules: {
      lead_date: { required: true },
      client_name: { required: true, minlength: 2 },
      company: { required: true, minlength: 2 },
      mobile: { required: true, digits: true, minlength: 10, maxlength: 13 },
      whatsapp: { digits: true, minlength: 10, maxlength: 13 },
      email: { email: true },
      budget: { required: true, number: true, min: 0 }
    },
    messages: {
      mobile: {
        required: 'Please enter mobile number',
        digits: 'Enter digits only',
        minlength: 'Enter at least 10 digits'
      }
    }
  });
});
</script>
@endpush
