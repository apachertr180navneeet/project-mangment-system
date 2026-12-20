@extends('layouts.app')

@section('title', 'WhatsApp Center — GSG Websoft')
@section('breadcrumb', 'Communication / WhatsApp Center')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">WhatsApp Communication Center</h4>
        <p class="text-muted small mb-0">Send client project updates, payment reminders, and track every message in one audit trail.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reminders.index') }}" class="btn btn-light border btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="bell-ring" style="width: 15px; height: 15px;"></i>
            <span>Follow-up Reminders</span>
        </a>
        <a href="{{ route('whatsapp.templates') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
            <span>Manage Templates</span>
        </a>
    </div>
</div>

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Logged</div>
                    <div class="kpi-value" id="statTotalLogs">{{ $stats['total_logs'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-success text-success">
                    <i data-lucide="message-square" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Saved Templates</div>
                    <div class="kpi-value" id="statTemplates">{{ $stats['templates'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i data-lucide="layout-template" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Clients Reached</div>
                    <div class="kpi-value" id="statClientsReached">{{ $stats['clients_reached'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-info text-info">
                    <i data-lucide="users" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Sent Today</div>
                    <div class="kpi-value" id="statTodayLogs">{{ $stats['today_logs'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-warning text-warning">
                    <i data-lucide="calendar-check" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Composer Column -->
    <div class="col-lg-6">
        <div class="erp-card h-100">
            <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-icon bg-soft-success text-success" style="width: 32px; height: 32px;">
                        <i data-lucide="send" style="width: 15px; height: 15px;"></i>
                    </div>
                    <div>
                        <h6 class="fw-semibold text-dark mb-0">Compose WhatsApp Update</h6>
                        <span class="text-muted" style="font-size: 11px;">Auto-fills client &amp; project placeholders</span>
                    </div>
                </div>
                <a href="{{ route('whatsapp.templates') }}" class="text-primary small fw-medium text-decoration-none">+ New Template</a>
            </div>
            <div class="p-4">
                <form id="waComposeForm" action="{{ route('whatsapp.log') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Client <span class="text-danger">*</span></label>
                            <select name="client_id" id="waClient" class="form-select" required>
                                <option value="">-- Select Client --</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}"
                                            data-phone="{{ preg_replace('/[^0-9]/', '', $c->whatsapp ?: ($c->mobile ?? '')) }}"
                                            data-name="{{ $c->company ?: $c->name }}">
                                        {{ $c->company ?: $c->name }} ({{ $c->whatsapp ?: ($c->mobile ?? 'No Phone') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Project Context</label>
                            <select id="waProject" class="form-select">
                                <option value="">-- Optional Project --</option>
                                @foreach($projects as $p)
                                    @php
                                        $tot = $p->tasks->count();
                                        $done = $p->tasks->where('status', 'Completed')->count();
                                        $prog = $tot ? round($done / $tot * 100) : 0;
                                        $paid = $p->payments->sum('amount');
                                        $pend = max(0, ($p->total_budget ?? 0) - $paid);
                                    @endphp
                                    <option value="{{ $p->id }}"
                                            data-name="{{ $p->name }}"
                                            data-progress="{{ $prog }}"
                                            data-pending="₹{{ number_format($pend) }}"
                                            data-due="{{ $p->delivery_date }}">
                                        {{ $p->name }} ({{ $prog }}% done)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Saved Template</label>
                            <select id="waTemplate" class="form-select">
                                <option value="">-- Custom Message --</option>
                                @foreach($templates as $t)
                                    <option value="{{ $t->name }}" data-body="{{ $t->body }}">
                                        {{ $t->name }} ({{ $t->category }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Log Label / Subject <span class="text-danger">*</span></label>
                            <input type="text" name="template_name" id="waTemplateName" class="form-control" value="Custom Update" placeholder="e.g. Project Progress Update" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                            <label class="form-label small fw-semibold mb-0">Message Body <span class="text-danger">*</span></label>
                            <span class="text-muted" style="font-size: 11px;">Click a token to insert:</span>
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            @foreach(['{client_name}', '{project_name}', '{project_progress}', '{pending_amount}', '{due_date}', '{delivery_date}'] as $var)
                                <button type="button" class="btn btn-light border btn-sm py-0 px-2 font-monospace wa-var-chip" data-var="{{ $var }}" style="font-size: 11px;">{{ $var }}</button>
                            @endforeach
                        </div>
                        <textarea name="message" id="waMessage" class="form-control" rows="6" placeholder="Write your WhatsApp message or choose a template above..." required></textarea>
                    </div>

                    <div class="bg-light border rounded-3 px-3 py-2 mb-3 d-flex align-items-center justify-content-between gap-2">
                        <div class="small text-muted text-truncate">
                            <i data-lucide="link" style="width: 13px; height: 13px;" class="me-1"></i>
                            <span id="waUrlPreview" class="font-monospace" style="font-size: 11px;">Select a client with a phone number to generate WhatsApp link</span>
                        </div>
                        <button type="button" id="waCopyBtn" class="btn btn-sm btn-white border flex-shrink-0" title="Copy message">
                            <i data-lucide="copy" style="width: 13px; height: 13px;"></i>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" id="waSendBtn" target="_blank" rel="noopener" class="btn btn-success flex-grow-1 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="external-link" style="width: 16px; height: 16px;"></i>
                            <span>Open in WhatsApp</span>
                        </a>
                        <button type="submit" id="waLogBtn" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="bookmark-check" style="width: 16px; height: 16px;"></i>
                            <span>Log to History</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- History Column -->
    <div class="col-lg-6">
        <div class="erp-card h-100 d-flex flex-column">
            <div class="erp-card-header-soft">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="kpi-icon bg-soft-primary text-primary" style="width: 32px; height: 32px;">
                            <i data-lucide="history" style="width: 15px; height: 15px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold text-dark mb-0">Communication History</h6>
                            <span class="text-muted" style="font-size: 11px;">Recent client WhatsApp logs</span>
                        </div>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-sm-7">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                            </span>
                            <input type="text" id="waLogSearch" class="form-control border-start-0" value="{{ $search }}" placeholder="Search client, template, phone...">
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <select id="waLogClientFilter" class="form-select form-select-sm">
                            <option value="">All Clients</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}" @selected($clientFilter == $c->id)>{{ $c->company ?: $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="p-0 flex-grow-1" id="waLogsContainer" style="max-height: 540px; overflow-y: auto;">
                @include('whatsapp.partials.logs', ['logs' => $logs])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const indexUrl = @json(route('whatsapp.index'));
    let searchTimer = null;

    function resolvePlaceholders(text) {
        const clientOpt = $('#waClient option:selected');
        const projectOpt = $('#waProject option:selected');

        const clientName = clientOpt.val() ? (clientOpt.data('name') || 'Client') : '{client_name}';
        const projectName = projectOpt.val() ? (projectOpt.data('name') || 'Project') : '{project_name}';
        const projectProgress = projectOpt.val() ? (projectOpt.data('progress') ?? 0) : '{project_progress}';
        const pendingAmount = projectOpt.val() ? (projectOpt.data('pending') || '₹0') : '{pending_amount}';
        const dueDate = projectOpt.val() ? (projectOpt.data('due') || 'TBD') : '{due_date}';

        return text
            .replaceAll('{client_name}', clientName)
            .replaceAll('{project_name}', projectName)
            .replaceAll('{project_progress}', projectProgress)
            .replaceAll('{pending_amount}', pendingAmount)
            .replaceAll('{due_date}', dueDate)
            .replaceAll('{delivery_date}', dueDate);
    }

    function updateWaLink() {
        const clientOpt = $('#waClient option:selected');
        let phone = String(clientOpt.data('phone') || '').replace(/[^0-9]/g, '');
        if (phone.length === 10) {
            phone = '91' + phone;
        }
        const msg = $('#waMessage').val() || '';
        const url = phone ? ('https://wa.me/' + phone + '?text=' + encodeURIComponent(msg)) : '#';
        $('#waSendBtn').attr('href', url);
        $('#waUrlPreview').text(phone ? ('https://wa.me/' + phone + '?text=...') : 'Select a client with a phone number to generate WhatsApp link');
    }

    function applyTemplateIfSelected() {
        const tplOpt = $('#waTemplate option:selected');
        if (!tplOpt.val()) return;
        $('#waTemplateName').val(tplOpt.val());
        const raw = tplOpt.data('body') || '';
        $('#waMessage').val(resolvePlaceholders(raw));
        updateWaLink();
    }

    $('#waTemplate').on('change', function () {
        if ($(this).val()) {
            applyTemplateIfSelected();
        } else {
            $('#waTemplateName').val('Custom Update');
        }
    });

    $('#waClient, #waProject').on('change', function () {
        if ($('#waTemplate').val()) {
            applyTemplateIfSelected();
        } else {
            const current = $('#waMessage').val();
            if (current) {
                $('#waMessage').val(resolvePlaceholders(current));
            }
            updateWaLink();
        }
    });

    $('#waMessage').on('input', updateWaLink);

    $('.wa-var-chip').on('click', function () {
        const token = $(this).data('var');
        const ta = document.getElementById('waMessage');
        const start = ta.selectionStart || ta.value.length;
        const end = ta.selectionEnd || ta.value.length;
        const resolved = resolvePlaceholders(token);
        ta.value = ta.value.substring(0, start) + resolved + ta.value.substring(end);
        ta.focus();
        updateWaLink();
    });

    $('#waCopyBtn').on('click', function () {
        const msg = $('#waMessage').val();
        if (!msg) return;
        navigator.clipboard?.writeText(msg);
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Message copied', showConfirmButton: false, timer: 1800 });
    });

    $('#waSendBtn').on('click', function (e) {
        if ($(this).attr('href') === '#') {
            e.preventDefault();
            Swal.fire({ icon: 'warning', title: 'Phone number missing', text: 'Please select a client with a valid mobile or WhatsApp number.' });
        }
    });

    function reloadLogs() {
        $.get(indexUrl, {
            q: $('#waLogSearch').val(),
            client_id: $('#waLogClientFilter').val()
        }, function (res) {
            $('#waLogsContainer').html(res.logsHtml);
            if (res.stats) {
                $('#statTotalLogs').text(res.stats.total_logs);
                $('#statTemplates').text(res.stats.templates);
                $('#statClientsReached').text(res.stats.clients_reached);
                $('#statTodayLogs').text(res.stats.today_logs);
            }
            if (window.lucide) lucide.createIcons();
        });
    }

    $('#waLogSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(reloadLogs, 260);
    });

    $('#waLogClientFilter').on('change', reloadLogs);

    $('#waComposeForm').validate({
        rules: {
            client_id: { required: true },
            template_name: { required: true, maxlength: 255 },
            message: { required: true }
        },
        messages: {
            client_id: 'Please select a client.',
            template_name: 'Enter a log label or template name.',
            message: 'Message body cannot be empty.'
        },
        submitHandler: function (form) {
            const $btn = $('#waLogBtn');
            $btn.prop('disabled', true);
            $.ajax({
                url: $(form).attr('action'),
                method: 'POST',
                data: $(form).serialize(),
                headers: { 'Accept': 'application/json' },
                success: function (res) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Logged!', showConfirmButton: false, timer: 2200 });
                    reloadLogs();
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Unable to log message.';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        }
    });

    $(document).on('click', '.btn-delete-log', function () {
        const url = $(this).data('url');
        Swal.fire({
            title: 'Remove log entry?',
            text: 'This communication record will be archived.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            confirmButtonText: 'Yes, remove'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                url: url,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' },
                success: function (res) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Removed', showConfirmButton: false, timer: 2000 });
                    reloadLogs();
                }
            });
        });
    });

    updateWaLink();
});
</script>
@endpush
