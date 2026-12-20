@extends('layouts.app')

@section('title', ($client ? 'Edit Client' : 'Add Client') . ' — GSG Websoft')
@section('breadcrumb', 'CRM / Clients / ' . ($client ? 'Edit' : 'New'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">{{ $client ? 'Edit Client: ' . $client->company : 'Add New Client' }}</h4>
        <p class="text-muted small mb-0">Manage client company profile, primary contact, WhatsApp, and GSTIN billing details.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ $client ? route('clients.show', $client) : route('clients.index') }}" class="btn btn-light border btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>Back</span>
        </a>
        <button type="submit" form="clientForm" id="headerClientSaveBtn" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 px-3">
            <i data-lucide="check" style="width: 15px; height: 15px;"></i>
            <span>{{ $client ? 'Update Client' : 'Save Client' }}</span>
        </button>
    </div>
</div>

<form id="clientForm" method="POST" action="{{ $client ? route('clients.update', $client) : route('clients.store') }}" novalidate>
    @csrf
    @if($client) @method('PUT') @endif

    <div class="row g-4 align-items-start">
        <!-- Left Form Column -->
        <div class="col-lg-8">
            <!-- Section 1: Company & Identity -->
            <div class="erp-card mb-4">
                <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-primary text-primary" style="width: 32px; height: 32px;">
                            <i data-lucide="building-2" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Company &amp; Account Identity</h6>
                            <span class="text-muted" style="font-size: 11px;">Core business details used across quotations, projects &amp; invoices</span>
                        </div>
                    </div>
                    <span class="badge bg-soft-primary text-primary font-monospace">{{ $nextCode }}</span>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Client Code</label>
                            <input type="text" name="code" class="form-control bg-light font-monospace" value="{{ $nextCode }}" readonly>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company" id="cCompany" class="form-control" placeholder="e.g. Acme Technologies Pvt Ltd" value="{{ old('company', $client?->company) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Client / Owner Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="cName" class="form-control" placeholder="Full name" value="{{ old('name', $client?->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Primary Contact Person <span class="text-danger">*</span></label>
                            <input type="text" name="contact_person" id="cContactPerson" class="form-control" placeholder="Point of contact name" value="{{ old('contact_person', $client?->contact_person) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Industry / Client Type</label>
                            <select name="type" id="cType" class="form-select">
                                @foreach($clientTypes as $t)
                                    <option value="{{ $t }}" @selected(old('type', $client?->type ?? 'Enterprise') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Account Status</label>
                            <select name="status" id="cStatus" class="form-select">
                                <option value="Active" @selected(old('status', $client?->status ?? 'Active') === 'Active')>Active</option>
                                <option value="Inactive" @selected(old('status', $client?->status) === 'Inactive')>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Contact & Communication -->
            <div class="erp-card mb-4">
                <div class="erp-card-header-soft">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-success text-success" style="width: 32px; height: 32px;">
                            <i data-lucide="phone" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Contact &amp; WhatsApp</h6>
                            <span class="text-muted" style="font-size: 11px;">Used for WhatsApp updates, payment reminders &amp; billing emails</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" id="cMobile" class="form-control" placeholder="10-digit mobile" value="{{ old('mobile', $client?->mobile) }}" required>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label small fw-semibold">WhatsApp Number</label>
                                <button type="button" id="copyMobileToWa" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 11px;">Same as Mobile</button>
                            </div>
                            <input type="text" name="whatsapp" id="cWhatsapp" class="form-control" placeholder="919876543210" value="{{ old('whatsapp', $client?->whatsapp) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Billing Email</label>
                            <input type="email" name="email" id="cEmail" class="form-control" placeholder="billing@company.com" value="{{ old('email', $client?->email) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Tax & Registered Address -->
            <div class="erp-card">
                <div class="erp-card-header-soft">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-info text-info" style="width: 32px; height: 32px;">
                            <i data-lucide="map-pin" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Tax &amp; Billing Address</h6>
                            <span class="text-muted" style="font-size: 11px;">Printed on GST invoices and formal proposals</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">GSTIN (Optional)</label>
                            <input type="text" name="gstin" id="cGstin" class="form-control font-monospace text-uppercase" placeholder="e.g. 07AAACA1234B1Z5" value="{{ old('gstin', $client?->gstin) }}">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Registered Address</label>
                            <input type="text" name="address" id="cAddress" class="form-control" placeholder="Street, City, State, PIN" value="{{ old('address', $client?->address) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Live Client Summary Card -->
        <div class="col-lg-4">
            <div class="erp-card position-sticky" style="top: 76px;">
                <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold text-dark mb-0">Client Profile Preview</h6>
                    <span class="badge bg-soft-success text-success" id="pvStatusBadge">{{ old('status', $client?->status ?? 'Active') }}</span>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom mb-3">
                        <div class="rounded-3 bg-soft-primary text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; font-size: 16px;" id="pvInitials">
                            {{ strtoupper(substr($client?->company ?? 'CL', 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate" id="pvCompany">{{ $client?->company ?: 'Company Name' }}</div>
                            <div class="text-muted small text-truncate" id="pvType">{{ $client?->type ?: 'Enterprise' }}</div>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 small mb-4">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Contact Person</span>
                            <span class="fw-medium text-dark text-end" id="pvContact">{{ $client?->contact_person ?: ($client?->name ?: '—') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Mobile</span>
                            <span class="fw-medium text-dark font-monospace" id="pvMobile">{{ $client?->mobile ?: '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Email</span>
                            <span class="fw-medium text-dark text-truncate ms-2" id="pvEmail">{{ $client?->email ?: '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">GSTIN</span>
                            <span class="fw-medium text-dark font-monospace" id="pvGstin">{{ $client?->gstin ?: 'Unregistered' }}</span>
                        </div>
                        <div class="pt-2 border-top">
                            <div class="text-muted mb-1">Address</div>
                            <div class="text-dark" id="pvAddress">{{ $client?->address ?: 'No address entered yet.' }}</div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" id="sidebarClientSaveBtn" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="save" style="width: 15px; height: 15px;"></i>
                            <span>{{ $client ? 'Update Client' : 'Save Client' }}</span>
                        </button>
                        <a href="{{ route('clients.index') }}" class="btn btn-light border">Cancel</a>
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
    function updatePreview() {
        const company = $('#cCompany').val().trim();
        const name = $('#cName').val().trim();
        const contact = $('#cContactPerson').val().trim() || name;
        const type = $('#cType').val();
        const status = $('#cStatus').val();
        const mobile = $('#cMobile').val().trim();
        const email = $('#cEmail').val().trim();
        const gstin = $('#cGstin').val().trim().toUpperCase();
        const address = $('#cAddress').val().trim();

        $('#pvCompany').text(company || 'Company Name');
        $('#pvInitials').text((company || name || 'CL').substring(0, 2).toUpperCase());
        $('#pvType').text(type || 'Enterprise');
        $('#pvContact').text(contact || '—');
        $('#pvMobile').text(mobile || '—');
        $('#pvEmail').text(email || '—');
        $('#pvGstin').text(gstin || 'Unregistered');
        $('#pvAddress').text(address || 'No address entered yet.');

        const $badge = $('#pvStatusBadge');
        $badge.text(status);
        if (status === 'Active') {
            $badge.removeClass('bg-soft-danger text-danger').addClass('bg-soft-success text-success');
        } else {
            $badge.removeClass('bg-soft-success text-success').addClass('bg-soft-danger text-danger');
        }
    }

    $('#cName').on('input', function () {
        if (!$('#cContactPerson').data('touched')) {
            $('#cContactPerson').val($(this).val());
        }
        updatePreview();
    });

    $('#cContactPerson').on('input', function () {
        $(this).data('touched', true);
        updatePreview();
    });

    $('#cCompany, #cType, #cStatus, #cMobile, #cEmail, #cGstin, #cAddress').on('input change', updatePreview);

    $('#copyMobileToWa').on('click', function () {
        const digits = $('#cMobile').val().replace(/\D+/g, '');
        if (!digits) return;
        $('#cWhatsapp').val(digits.length === 10 ? ('91' + digits) : digits);
    });

    $('#clientForm').validate({
        rules: {
            company: { required: true, minlength: 2, maxlength: 255 },
            name: { required: true, minlength: 2, maxlength: 255 },
            contact_person: { required: true, maxlength: 255 },
            mobile: { required: true, minlength: 8, maxlength: 20 },
            email: { email: true }
        },
        messages: {
            company: 'Please enter the company name.',
            name: 'Please enter the client name.',
            contact_person: 'Please enter the primary contact person.',
            mobile: 'Please enter a valid mobile number.',
            email: 'Please enter a valid email address.'
        },
        submitHandler: function (form) {
            const $btns = $('#headerClientSaveBtn, #sidebarClientSaveBtn');
            $btns.prop('disabled', true);
            $.ajax({
                url: $(form).attr('action'),
                method: 'POST',
                data: $(form).serialize(),
                headers: { 'Accept': 'application/json' },
                success: function (res) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Client saved!',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    setTimeout(() => {
                        window.location.href = res.redirect || @json(route('clients.index'));
                    }, 500);
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Unable to save client.';
                    Swal.fire({ icon: 'error', title: 'Validation Error', text: msg });
                    $btns.prop('disabled', false);
                }
            });
        }
    });

    updatePreview();
});
</script>
@endpush
