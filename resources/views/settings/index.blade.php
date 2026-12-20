@extends('layouts.app')

@section('title', 'Company Settings — GSG Websoft')
@section('breadcrumb', 'Configuration / Company Settings')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Workspace &amp; Company Settings</h4>
        <p class="text-muted small mb-0">Configure your legal identity, GSTIN, office address, contact info, and brand logo for Quotations &amp; Invoices.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge bg-soft-primary text-primary px-3 py-2" id="profileScoreBadge">
            <i data-lucide="shield-check" style="width: 14px; height: 14px;" class="me-1"></i>
            <span id="profileScoreText">Profile Ready</span>
        </span>
        <button type="submit" form="companySettingsForm" id="headerSaveBtn" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 px-3">
            <i data-lucide="check" style="width: 15px; height: 15px;"></i>
            <span>Save Settings</span>
        </button>
    </div>
</div>

<form id="companySettingsForm" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" novalidate>
    @csrf
    <input type="hidden" name="remove_logo" id="removeLogoInput" value="0">

    <div class="row g-4 align-items-start">
        <!-- Left Configuration Column -->
        <div class="col-lg-8">
            <!-- Section 1: Legal & Business Identity -->
            <div class="erp-card mb-4">
                <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-primary text-primary" style="width: 32px; height: 32px;">
                            <i data-lucide="building-2" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Business Profile &amp; Tax Identity</h6>
                            <span class="text-muted" style="font-size: 11px;">Displayed on client proposals, invoices, and receipts</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" id="sCompanyName" class="form-control" value="{{ old('company_name', $setting->company_name) }}" placeholder="e.g. GSG WebSoft Solutions" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tagline / Specialty</label>
                            <input type="text" name="tagline" id="sTagline" class="form-control" value="{{ old('tagline', $setting->tagline) }}" placeholder="e.g. Enterprise Software • Web & Mobile Engineering">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">GSTIN Number</label>
                            <input type="text" name="gstin" id="sGstin" class="form-control font-monospace text-uppercase" value="{{ old('gstin', $setting->gstin) }}" placeholder="e.g. 24AABCG4521K1Z8">
                            <div class="form-text" style="font-size: 11px;">15-character Goods &amp; Services Tax Identification Number.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Authorized Signatory</label>
                            <input type="text" name="signatory_name" id="sSignatory" class="form-control" value="{{ old('signatory_name', $setting->signatory_name) }}" placeholder="e.g. Navneet Gehlot">
                            <div class="form-text" style="font-size: 11px;">Printed above the signature block on formal PDFs.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Registered Office Address</label>
                            <textarea name="address" id="sAddress" class="form-control" rows="2" placeholder="Street, Area, City, State, PIN code...">{{ old('address', $setting->address) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Contact & Digital Presence -->
            <div class="erp-card mb-4">
                <div class="erp-card-header-soft">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-info text-info" style="width: 32px; height: 32px;">
                            <i data-lucide="globe" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Contact &amp; Digital Presence</h6>
                            <span class="text-muted" style="font-size: 11px;">Used for client communication and footer metadata</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Official Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i data-lucide="mail" style="width: 14px; height: 14px;"></i></span>
                                <input type="email" name="email" id="sEmail" class="form-control" value="{{ old('email', $setting->email) }}" placeholder="navneet@gsgwebsoft.com">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Phone / WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i data-lucide="phone" style="width: 14px; height: 14px;"></i></span>
                                <input type="text" name="phone" id="sPhone" class="form-control" value="{{ old('phone', $setting->phone) }}" placeholder="+91 98765 43210">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Website</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i data-lucide="link-2" style="width: 14px; height: 14px;"></i></span>
                                <input type="text" name="website" id="sWebsite" class="form-control" value="{{ old('website', $setting->website) }}" placeholder="www.gsgwebsoft.com">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Brand Logo -->
            <div class="erp-card">
                <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-success text-success" style="width: 32px; height: 32px;">
                            <i data-lucide="image" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Brand Logo</h6>
                            <span class="text-muted" style="font-size: 11px;">PNG, JPG, WEBP, or SVG up to 2MB</span>
                        </div>
                    </div>
                    <button type="button" id="removeLogoBtn" class="btn btn-sm btn-light border text-danger {{ $setting->logo_path ? '' : 'd-none' }}">
                        <i data-lucide="trash-2" style="width: 13px; height: 13px;" class="me-1"></i>Remove Logo
                    </button>
                </div>
                <div class="p-4">
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <div id="currentLogoThumb" class="rounded-3 border bg-light d-flex align-items-center justify-content-center p-2" style="width: 84px; height: 84px; flex-shrink: 0;">
                            @if($setting->logo_path)
                                <img src="{{ asset($setting->logo_path) }}" alt="Company Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            @else
                                <svg width="46" height="46" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="#0F172A"/>
                                    <path d="M24 11C16.8203 11 11 16.8203 11 24C11 31.1797 16.8203 37 24 37C30.088 37 35.197 32.815 36.609 27.167H24V22.25H37C37 15.98 31.22 11 24 11Z" fill="#2563EB"/>
                                    <circle cx="24" cy="24" r="4" fill="#FFFFFF"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <label for="sLogo" class="form-label small fw-semibold mb-1">Upload New Logo</label>
                            <input type="file" name="logo" id="sLogo" class="form-control" accept="image/*">
                            <div class="text-muted mt-1" style="font-size: 11px;" id="logoFileHint">
                                Recommended: square or horizontal transparent PNG (at least 200x200px).
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Live Document Preview & Checklist -->
        <div class="col-lg-4">
            <div class="position-sticky" style="top: 76px;">
                <div class="erp-card mb-3">
                    <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                        <h6 class="fw-semibold text-dark mb-0">Live Document Header Preview</h6>
                        <span class="badge bg-soft-success text-success">Live</span>
                    </div>
                    <div class="p-3">
                        <div class="border rounded-3 p-3 bg-white shadow-sm mb-3">
                            <div class="d-flex align-items-start gap-3 pb-3 border-bottom">
                                <div id="previewLogoWrap" style="flex-shrink: 0;">
                                    @if($setting->logo_path)
                                        <img src="{{ asset($setting->logo_path) }}" alt="Logo" style="width: 46px; height: 46px; object-fit: contain; border-radius: 10px; background: #fff; border: 1px solid #E2E8F0; padding: 3px;">
                                    @else
                                        <svg width="46" height="46" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="48" height="48" rx="12" fill="#0F172A"/>
                                            <path d="M24 11C16.8203 11 11 16.8203 11 24C11 31.1797 16.8203 37 24 37C30.088 37 35.197 32.815 36.609 27.167H24V22.25H37C37 15.98 31.22 11 24 11Z" fill="#2563EB"/>
                                            <circle cx="24" cy="24" r="4" fill="#FFFFFF"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-dark text-truncate" id="pvCompany">{{ $setting->company_name }}</div>
                                    <div class="text-primary small text-truncate" id="pvTagline">{{ $setting->tagline ?: '—' }}</div>
                                    <div class="text-muted mt-1" style="font-size: 11px; line-height: 1.45;" id="pvAddress">{{ $setting->address ?: 'Add your registered office address' }}</div>
                                </div>
                            </div>
                            <div class="pt-2 d-flex flex-column gap-1 text-muted" style="font-size: 11px;">
                                <div id="pvGstinRow" class="{{ $setting->gstin ? '' : 'd-none' }}">
                                    <span class="fw-semibold text-dark">GSTIN:</span> <span class="font-monospace" id="pvGstin">{{ $setting->gstin }}</span>
                                </div>
                                <div id="pvMeta" class="text-truncate">
                                    {{ collect([$setting->email, $setting->phone, $setting->website])->filter()->implode(' • ') ?: 'Add email, phone & website' }}
                                </div>
                                <div class="pt-2 mt-1 border-top d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Authorized Signatory</span>
                                    <span class="fw-semibold text-dark" id="pvSignatory">{{ $setting->signatory_name ?: '—' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" id="sidebarSaveBtn" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="save" style="width: 15px; height: 15px;"></i>
                                <span>Save Company Settings</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Setup Checklist -->
                <div class="erp-card">
                    <div class="erp-card-header-soft">
                        <h6 class="fw-semibold text-dark mb-0">Document Readiness</h6>
                    </div>
                    <div class="p-3 d-flex flex-column gap-2 small" id="readinessChecklist">
                        <div class="d-flex justify-content-between align-items-center" data-check="company">
                            <span class="text-secondary">Company Name</span>
                            <span class="badge bg-soft-success text-success">Set</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" data-check="address">
                            <span class="text-secondary">Office Address</span>
                            <span class="badge"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" data-check="gstin">
                            <span class="text-secondary">GSTIN Number</span>
                            <span class="badge"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" data-check="contact">
                            <span class="text-secondary">Email / Phone</span>
                            <span class="badge"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" data-check="signatory">
                            <span class="text-secondary">Authorized Signatory</span>
                            <span class="badge"></span>
                        </div>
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
    const defaultSvg = `<svg width="46" height="46" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="48" height="48" rx="12" fill="#0F172A"/><path d="M24 11C16.8203 11 11 16.8203 11 24C11 31.1797 16.8203 37 24 37C30.088 37 35.197 32.815 36.609 27.167H24V22.25H37C37 15.98 31.22 11 24 11Z" fill="#2563EB"/><circle cx="24" cy="24" r="4" fill="#FFFFFF"/></svg>`;

    function setCheckBadge(key, ok) {
        const $badge = $(`#readinessChecklist [data-check="${key}"] .badge`);
        if (ok) {
            $badge.removeClass('bg-soft-warning text-warning').addClass('bg-soft-success text-success').text('Ready');
        } else {
            $badge.removeClass('bg-soft-success text-success').addClass('bg-soft-warning text-warning').text('Missing');
        }
    }

    function updatePreview() {
        const company = $('#sCompanyName').val().trim();
        const tagline = $('#sTagline').val().trim();
        const address = $('#sAddress').val().trim();
        const gstin = $('#sGstin').val().trim().toUpperCase();
        const email = $('#sEmail').val().trim();
        const phone = $('#sPhone').val().trim();
        const website = $('#sWebsite').val().trim();
        const signatory = $('#sSignatory').val().trim();

        $('#pvCompany').text(company || 'Company Name');
        $('#pvTagline').text(tagline || '—');
        $('#pvAddress').text(address || 'Add your registered office address');
        $('#pvSignatory').text(signatory || '—');

        if (gstin) {
            $('#pvGstin').text(gstin);
            $('#pvGstinRow').removeClass('d-none');
        } else {
            $('#pvGstinRow').addClass('d-none');
        }

        const contactParts = [email, phone, website].filter(Boolean);
        $('#pvMeta').text(contactParts.join(' • ') || 'Add email, phone & website');

        const checks = {
            company: Boolean(company),
            address: Boolean(address),
            gstin: Boolean(gstin),
            contact: Boolean(email || phone),
            signatory: Boolean(signatory)
        };
        Object.entries(checks).forEach(([k, v]) => setCheckBadge(k, v));

        const done = Object.values(checks).filter(Boolean).length;
        $('#profileScoreText').text(`${done}/5 Configured`);
    }

    $('#sCompanyName, #sTagline, #sAddress, #sGstin, #sEmail, #sPhone, #sWebsite, #sSignatory').on('input', updatePreview);

    $('#sLogo').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        $('#removeLogoInput').val('0');
        $('#removeLogoBtn').removeClass('d-none');
        $('#logoFileHint').text(`Selected: ${file.name} (${Math.round(file.size / 1024)} KB)`);
        const url = URL.createObjectURL(file);
        $('#previewLogoWrap').html(`<img src="${url}" alt="Logo" style="width: 46px; height: 46px; object-fit: contain; border-radius: 10px; background: #fff; border: 1px solid #E2E8F0; padding: 3px;">`);
        $('#currentLogoThumb').html(`<img src="${url}" alt="Company Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">`);
    });

    $('#removeLogoBtn').on('click', function () {
        $('#sLogo').val('');
        $('#removeLogoInput').val('1');
        $(this).addClass('d-none');
        $('#logoFileHint').text('Logo will be removed when you save.');
        $('#previewLogoWrap').html(defaultSvg);
        $('#currentLogoThumb').html(defaultSvg);
    });

    $('#companySettingsForm').validate({
        rules: {
            company_name: { required: true, minlength: 2, maxlength: 255 },
            email: { email: true }
        },
        messages: {
            company_name: 'Please enter your company name.',
            email: 'Please enter a valid email address.'
        },
        submitHandler: function (form) {
            const $btns = $('#headerSaveBtn, #sidebarSaveBtn');
            $btns.prop('disabled', true);
            $.ajax({
                url: $(form).attr('action'),
                method: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                headers: { 'Accept': 'application/json' },
                success: function (res) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Settings saved!', showConfirmButton: false, timer: 2200, timerProgressBar: true });
                    $('#removeLogoInput').val('0');
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Unable to save settings.';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                },
                complete: function () {
                    $btns.prop('disabled', false);
                }
            });
        }
    });

    updatePreview();
});
</script>
@endpush
