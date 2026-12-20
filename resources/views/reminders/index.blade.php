@extends('layouts.app')

@section('title', 'Reminders & Follow-ups — GSG Websoft')
@section('breadcrumb', 'Communication / Reminders & Follow-ups')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Reminders &amp; Follow-up Alerts</h4>
        <p class="text-muted small mb-0">Stay on top of payment follow-ups, project deadlines, renewals, and client meetings.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('whatsapp.index') }}" class="btn btn-light border btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="message-circle" style="width: 15px; height: 15px;"></i>
            <span>WhatsApp Center</span>
        </a>
        <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 btn-add-rem">
            <i data-lucide="plus" style="width: 15px; height: 15px;"></i>
            <span>Add Reminder</span>
        </button>
    </div>
</div>

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Due Today</div>
                    <div class="kpi-value text-warning" id="countToday">{{ $counts['today'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-warning text-warning">
                    <i data-lucide="clock" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Upcoming</div>
                    <div class="kpi-value text-primary" id="countUpcoming">{{ $counts['upcoming'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i data-lucide="calendar" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Overdue</div>
                    <div class="kpi-value text-danger" id="countOverdue">{{ $counts['overdue'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-danger text-danger">
                    <i data-lucide="alert-circle" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Completed</div>
                    <div class="kpi-value text-success" id="countCompleted">{{ $counts['completed'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-success text-success">
                    <i data-lucide="check-circle-2" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="erp-card">
    <div class="erp-card-header-soft d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap gap-2" id="remFilterTabs">
            @foreach(['all' => 'All', 'today' => 'Today', 'upcoming' => 'Upcoming', 'overdue' => 'Overdue', 'completed' => 'Completed'] as $k => $lbl)
                <button type="button"
                        class="btn btn-sm rem-filter-btn {{ $filter === $k ? 'btn-primary' : 'btn-light border' }}"
                        data-filter="{{ $k }}">
                    {{ $lbl }}
                </button>
            @endforeach
        </div>
        <div class="input-group input-group-sm" style="max-width: 300px;">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
            </span>
            <input type="text" id="remSearch" class="form-control border-start-0" value="{{ $search }}" placeholder="Search title, code, client...">
        </div>
    </div>
    <div id="remTableContainer">
        @include('reminders.partials.table', ['reminders' => $reminders, 'today' => $today])
    </div>
</div>

<!-- Add / Edit Reminder Modal -->
<div class="modal fade" id="remModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="remForm" class="modal-content" novalidate>
            @csrf
            <input type="hidden" id="remMethod" name="_method" value="POST">
            <div class="modal-header">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="remModalTitle">Schedule Reminder</h6>
                    <span class="text-muted small">Set a follow-up alert for a client, payment, or deliverable.</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-section-title">Reminder Details</div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="remTitle" class="form-control" placeholder="e.g. Follow up on QTN-2026-001" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category" id="remCategory" class="form-select" required>
                            <option value="Payment Follow-up">Payment Follow-up</option>
                            <option value="Lead Follow-up">Lead Follow-up</option>
                            <option value="Project Deadline">Project Deadline</option>
                            <option value="Meeting">Meeting</option>
                            <option value="Renewal">Renewal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Related Client / Project</label>
                        <input type="text" name="related" id="remRelated" class="form-control" placeholder="Client or Project name">
                    </div>
                </div>

                <div class="modal-section-title">Schedule</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Due Date <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" id="remDueDate" class="form-control" value="{{ $today }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Due Time</label>
                        <input type="text" name="due_time" id="remDueTime" class="form-control" placeholder="11:00 AM">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" id="remSaveBtn" class="btn btn-primary">Save Reminder</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const indexUrl = @json(route('reminders.index'));
    const storeUrl = @json(route('reminders.store'));
    const todayDate = @json($today);
    const remModal = new bootstrap.Modal(document.getElementById('remModal'));
    let activeFilter = @json($filter);
    let searchTimer = null;

    function reloadReminders() {
        $.get(indexUrl, {
            filter: activeFilter,
            q: $('#remSearch').val()
        }, function (res) {
            $('#remTableContainer').html(res.tableHtml);
            if (res.counts) {
                $('#countToday').text(res.counts.today);
                $('#countUpcoming').text(res.counts.upcoming);
                $('#countOverdue').text(res.counts.overdue);
                $('#countCompleted').text(res.counts.completed);
            }
            if (window.lucide) lucide.createIcons();
        });
    }

    $('.rem-filter-btn').on('click', function () {
        activeFilter = $(this).data('filter');
        $('.rem-filter-btn').removeClass('btn-primary').addClass('btn-light border');
        $(this).removeClass('btn-light border').addClass('btn-primary');
        reloadReminders();
    });

    $('#remSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(reloadReminders, 250);
    });

    $(document).on('click', '.btn-add-rem', function () {
        $('#remModalTitle').text('Schedule Reminder');
        $('#remForm').attr('action', storeUrl);
        $('#remMethod').val('POST');
        $('#remTitle').val('');
        $('#remCategory').val('Payment Follow-up');
        $('#remRelated').val('');
        $('#remDueDate').val(todayDate);
        $('#remDueTime').val('');
        $('#remForm').validate().resetForm();
        $('#remForm .is-invalid').removeClass('is-invalid');
        remModal.show();
    });

    $(document).on('click', '.btn-edit-rem', function () {
        const $btn = $(this);
        $('#remModalTitle').text('Edit Reminder');
        $('#remForm').attr('action', $btn.data('url'));
        $('#remMethod').val('PUT');
        $('#remTitle').val($btn.data('title'));
        $('#remCategory').val($btn.data('category'));
        $('#remRelated').val($btn.data('related'));
        $('#remDueDate').val($btn.data('due_date'));
        $('#remDueTime').val($btn.data('due_time'));
        $('#remForm').validate().resetForm();
        $('#remForm .is-invalid').removeClass('is-invalid');
        remModal.show();
    });

    $('#remForm').validate({
        rules: {
            title: { required: true, maxlength: 255 },
            category: { required: true },
            due_date: { required: true, date: true }
        },
        messages: {
            title: 'Please enter a reminder title.',
            category: 'Please select a category.',
            due_date: 'Please select a valid due date.'
        },
        submitHandler: function (form) {
            const $btn = $('#remSaveBtn');
            $btn.prop('disabled', true);
            $.ajax({
                url: $(form).attr('action'),
                method: 'POST',
                data: $(form).serialize(),
                headers: { 'Accept': 'application/json' },
                success: function (res) {
                    remModal.hide();
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Saved!', showConfirmButton: false, timer: 2000 });
                    reloadReminders();
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Unable to save reminder.';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        }
    });

    $(document).on('click', '.btn-complete-rem', function () {
        const url = $(this).data('url');
        $.ajax({
            url: url,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' },
            success: function (res) {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Completed', showConfirmButton: false, timer: 2000 });
                reloadReminders();
            }
        });
    });

    $(document).on('click', '.btn-delete-rem', function () {
        const url = $(this).data('url');
        const title = $(this).data('title');
        Swal.fire({
            title: 'Delete reminder?',
            text: `"${title}" will be archived.`,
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
                    reloadReminders();
                }
            });
        });
    });
});
</script>
@endpush
