@extends('layouts.app')

@section('title', 'Company Settings')
@section('breadcrumb', 'Configuration / Company Settings')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Company Settings</h4>
      <div class="small text-muted">Manage your business address, GSTIN, logo, and signatory details used in Quotations &amp; Invoices.</div>
    </div>
    <button type="submit" form="companySettingsForm" class="btn btn-sm btn-primary px-3">
      <i data-lucide="check" class="me-1"></i>Save Settings
    </button>
  </div>

  <form id="companySettingsForm" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" novalidate>
    @csrf

    <div class="row g-3 align-items-start">
      <!-- Left Form -->
      <div class="col-lg-8">
        <div class="erp-card mb-3 overflow-hidden">
          <div class="erp-card-header-soft">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-primary" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="building-2" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Business Profile &amp; Address</h6>
            </div>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" id="sCompanyName" class="form-control" value="{{ old('company_name', $setting->company_name) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Tagline</label>
                <input type="text" name="tagline" id="sTagline" class="form-control" placeholder="e.g. Enterprise Software • Web & Mobile Engineering" value="{{ old('tagline', $setting->tagline) }}">
              </div>
              <div class="col-12">
                <label class="form-label">Registered Office Address</label>
                <textarea name="address" id="sAddress" class="form-control" rows="2" placeholder="Enter your full office address, city, state, PIN code...">{{ old('address', $setting->address) }}</textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">GSTIN</label>
                <input type="text" name="gstin" id="sGstin" class="form-control font-monospace" placeholder="e.g. 24AABCG4521K1Z8" value="{{ old('gstin', $setting->gstin) }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">Authorized Signatory Name</label>
                <input type="text" name="signatory_name" id="sSignatory" class="form-control" placeholder="e.g. Navneet Gehlot" value="{{ old('signatory_name', $setting->signatory_name) }}">
              </div>
            </div>
          </div>
        </div>

        <div class="erp-card overflow-hidden">
          <div class="erp-card-header-soft">
            <div class="d-flex align-items-center gap-2">
              <span class="kpi-icon bg-soft-info" style="width:28px;height:28px;border-radius:7px;">
                <i data-lucide="globe" style="width:14px;height:14px;"></i>
              </span>
              <h6 class="erp-card-title mb-0">Contact &amp; Logo</h6>
            </div>
          </div>
          <div class="erp-card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="sEmail" class="form-control" placeholder="navneet@gsgwebsoft.com" value="{{ old('email', $setting->email) }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">Phone / WhatsApp</label>
                <input type="text" name="phone" id="sPhone" class="form-control" placeholder="+91 98..." value="{{ old('phone', $setting->phone) }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">Website</label>
                <input type="text" name="website" id="sWebsite" class="form-control" placeholder="www.gsgwebsoft.com" value="{{ old('website', $setting->website) }}">
              </div>
              <div class="col-12">
                <label class="form-label">Company Logo <span class="text-muted fw-normal">(Optional PNG/JPG/SVG, max 2MB)</span></label>
                <input type="file" name="logo" id="sLogo" class="form-control" accept="image/*">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Live Branding Preview -->
      <div class="col-lg-4">
        <div class="erp-card overflow-hidden position-sticky" style="top:76px;">
          <div class="erp-card-header-soft">
            <h6 class="erp-card-title mb-0">Document Header Preview</h6>
          </div>
          <div class="erp-card-body">
            <div class="p-3 rounded-3 border bg-light mb-3">
              <div class="d-flex align-items-start gap-3">
                <div id="previewLogoWrap" style="flex-shrink:0;">
                  @if($setting->logo_path)
                    <img src="{{ asset($setting->logo_path) }}" alt="Logo" style="width:44px;height:44px;object-fit:contain;border-radius:10px;background:#fff;border:1px solid #E2E8F0;padding:3px;">
                  @else
                    <svg width="44" height="44" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="48" height="48" rx="12" fill="#0F172A"/>
                      <path d="M24 11C16.8203 11 11 16.8203 11 24C11 31.1797 16.8203 37 24 37C30.088 37 35.197 32.815 36.609 27.167H24V22.25H37C37 15.98 31.22 11 24 11Z" fill="#2563EB"/>
                      <circle cx="24" cy="24" r="4" fill="#FFFFFF"/>
                    </svg>
                  @endif
                </div>
                <div class="min-w-0">
                  <div class="fw-bold text-dark text-truncate" id="pvCompany">{{ $setting->company_name }}</div>
                  <div class="text-primary small text-truncate" id="pvTagline">{{ $setting->tagline ?: '—' }}</div>
                  <div class="text-muted mt-1" style="font-size:0.74rem;line-height:1.4;" id="pvAddress">{{ $setting->address ?: 'Add your office address' }}</div>
                  <div class="text-muted mt-1" style="font-size:0.72rem;" id="pvMeta">
                    @if($setting->gstin) GSTIN: {{ $setting->gstin }} &bull; @endif{{ $setting->email }}
                  </div>
                </div>
              </div>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary">
                <i data-lucide="check" class="me-1"></i>Save Company Settings
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
$(function () {
  $('#companySettingsForm').validate({
    rules: {
      company_name: { required: true, minlength: 2 },
      email: { email: true }
    }
  });

  function updatePreview() {
    $('#pvCompany').text($('#sCompanyName').val().trim() || 'Company Name');
    $('#pvTagline').text($('#sTagline').val().trim() || 'Tagline');
    $('#pvAddress').text($('#sAddress').val().trim() || 'Add your office address');
    const parts = [];
    if ($('#sGstin').val().trim()) parts.push('GSTIN: ' + $('#sGstin').val().trim());
    if ($('#sEmail').val().trim()) parts.push($('#sEmail').val().trim());
    if ($('#sWebsite').val().trim()) parts.push($('#sWebsite').val().trim());
    $('#pvMeta').text(parts.join(' • ') || '—');
  }
  $('#sCompanyName, #sTagline, #sAddress, #sGstin, #sEmail, #sWebsite').on('input', updatePreview);

  document.getElementById('sLogo').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    document.getElementById('previewLogoWrap').innerHTML = `<img src="${url}" alt="Logo" style="width:44px;height:44px;object-fit:contain;border-radius:10px;background:#fff;border:1px solid #E2E8F0;padding:3px;">`;
  });

  document.getElementById('companySettingsForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;
    const res = await fetch(this.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: new FormData(this)
    });
    const data = await res.json();
    if (res.ok) {
      Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, showConfirmButton: false, timer: 2000, timerProgressBar: true });
    } else {
      Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Unable to save settings.' });
    }
  });
});
</script>
@endpush
