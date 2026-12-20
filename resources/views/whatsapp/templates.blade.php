@extends('layouts.app')

@section('title', 'WhatsApp Templates — GSG Websoft')
@section('breadcrumb', 'Communication / WhatsApp Templates')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">WhatsApp Message Templates</h4>
        <p class="text-muted small mb-0">Standardize client updates, payment reminders, and delivery notifications with dynamic placeholders.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('whatsapp.index') }}" class="btn btn-light border btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
            <span>WhatsApp Center</span>
        </a>
        <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 btn-add-tpl">
            <i data-lucide="plus" style="width: 15px; height: 15px;"></i>
            <span>New Template</span>
        </button>
    </div>
</div>

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Templates</div>
                    <div class="kpi-value" id="statTplTotal">{{ $stats['total'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i data-lucide="layout-template" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Categories</div>
                    <div class="kpi-value" id="statTplCategories">{{ $stats['categories'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-info text-info">
                    <i data-lucide="tag" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Messages Logged</div>
                    <div class="kpi-value" id="statTplUsed">{{ $stats['used_count'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-success text-success">
                    <i data-lucide="send" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="erp-card">
    <div class="erp-card-header-soft d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="input-group input-group-sm" style="max-width: 340px;">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
            </span>
            <input type="text" id="tplSearch" class="form-control border-start-0" value="{{ $search }}" placeholder="Search templates by name, category, body...">
        </div>
        <div class="text-muted small">
            Supported tokens: <code>{client_name}</code>, <code>{project_name}</code>, <code>{project_progress}</code>, <code>{pending_amount}</code>, <code>{due_date}</code>
        </div>
    </div>
    <div id="tplTableContainer">
        @include('whatsapp.partials.templates-table', ['templates' => $templates])
    </div>
</div>

<!-- Create / Edit Template Modal -->
<div class="modal fade" id="tplModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="tplForm" class="modal-content" novalidate>
            @csrf
            <input type="hidden" id="tplMethod" name="_method" value="POST">
            <div class="modal-header">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="tplModalTitle">New WhatsApp Template</h6>
                    <span class="text-muted small">Define a reusable message with dynamic variables.</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-section-title">Template Details</div>
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Template Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="tplName" class="form-control" placeholder="e.g. Weekly Project Progress" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category" id="tplCategory" class="form-select" required>
                            <option value="Project Update">Project Update</option>
                            <option value="Payment Reminder">Payment Reminder</option>
                            <option value="Quotation Follow-up">Quotation Follow-up</option>
                            <option value="Delivery Notice">Delivery Notice</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                </div>

                <div class="modal-section-title">Message Body &amp; Placeholders</div>
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @foreach(['{client_name}', '{project_name}', '{project_progress}', '{pending_amount}', '{due_date}', '{delivery_date}'] as $var)
                        <button type="button" class="btn btn-light border btn-sm py-0 px-2 font-monospace tpl-var-chip" data-var="{{ $var }}" style="font-size: 11px;">+ {{ $var }}</button>
                    @endforeach
                </div>
                <textarea name="body" id="tplBody" class="form-control" rows="5" placeholder="Hello {client_name}, your project {project_name} is now {project_progress}% complete..." required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" id="tplSaveBtn" class="btn btn-primary">Save Template</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const indexUrl = @json(route('whatsapp.templates'));
    const storeUrl = @json(route('whatsapp.templates.store'));
    const tplModal = new bootstrap.Modal(document.getElementById('tplModal'));
    let searchTimer = null;

    function reloadTemplates() {
        $.get(indexUrl, { q: $('#tplSearch').val() }, function (res) {
            $('#tplTableContainer').html(res.tableHtml);
            if (res.stats) {
                $('#statTplTotal').text(res.stats.total);
                $('#statTplCategories').text(res.stats.categories);
                $('#statTplUsed').text(res.stats.used_count);
            }
            if (window.lucide) lucide.createIcons();
        });
    }

    $('#tplSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(reloadTemplates, 250);
    });

    $(document).on('click', '.btn-add-tpl', function () {
        $('#tplModalTitle').text('New WhatsApp Template');
        $('#tplForm').attr('action', storeUrl);
        $('#tplMethod').val('POST');
        $('#tplName').val('');
        $('#tplCategory').val('Project Update');
        $('#tplBody').val('');
        $('#tplForm').validate().resetForm();
        $('#tplForm .is-invalid').removeClass('is-invalid');
        tplModal.show();
    });

    $(document).on('click', '.btn-edit-tpl', function () {
        const $btn = $(this);
        $('#tplModalTitle').text('Edit WhatsApp Template');
        $('#tplForm').attr('action', $btn.data('url'));
        $('#tplMethod').val('PUT');
        $('#tplName').val($btn.data('name'));
        $('#tplCategory').val($btn.data('category'));
        $('#tplBody').val($btn.data('body'));
        $('#tplForm').validate().resetForm();
        $('#tplForm .is-invalid').removeClass('is-invalid');
        tplModal.show();
    });

    $('.tpl-var-chip').on('click', function () {
        const token = $(this).data('var');
        const ta = document.getElementById('tplBody');
        const start = ta.selectionStart || ta.value.length;
        const end = ta.selectionEnd || ta.value.length;
        ta.value = ta.value.substring(0, start) + token + ta.value.substring(end);
        ta.focus();
    });

    $('#tplForm').validate({
        rules: {
            name: { required: true, maxlength: 255 },
            category: { required: true },
            body: { required: true }
        },
        messages: {
            name: 'Please enter a template name.',
            category: 'Please choose a category.',
            body: 'Message body is required.'
        },
        submitHandler: function (form) {
            const $btn = $('#tplSaveBtn');
            $btn.prop('disabled', true);
            $.ajax({
                url: $(form).attr('action'),
                method: 'POST',
                data: $(form).serialize(),
                headers: { 'Accept': 'application/json' },
                success: function (res) {
                    tplModal.hide();
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Saved!', showConfirmButton: false, timer: 2000 });
                    reloadTemplates();
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Unable to save template.';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        }
    });

    $(document).on('click', '.btn-delete-tpl', function () {
        const url = $(this).data('url');
        const name = $(this).data('name');
        Swal.fire({
            title: 'Delete template?',
            text: `"${name}" will be moved to trash.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            confirmButtonText: 'Yes, delete'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                url: url,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' },
                success: function (res) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Deleted', showConfirmButton: false, timer: 2000 });
                    reloadTemplates();
                }
            });
        });
    });
});
</script>
@endpush
