@extends('layouts.app')

@section('title', 'Project Delivery Reports — GSG Websoft')
@section('breadcrumb', 'Reports / Project Delivery')

@section('content')
@include('reports.partials.tabs', [
    'title' => 'Project Delivery & Task Progress',
    'subtitle' => 'Track project completion percentages, milestone progress, and task execution across all clients.',
    'csvTableId' => 'projectsReportTable',
    'csvFilename' => 'project-delivery-report.csv',
])

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Projects</div>
                    <div class="kpi-value" id="statProjTotal">{{ $stats['total'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i data-lucide="folder" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Active Delivery</div>
                    <div class="kpi-value text-info" id="statProjActive">{{ $stats['active'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-info text-info">
                    <i data-lucide="activity" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Completed</div>
                    <div class="kpi-value text-success" id="statProjCompleted">{{ $stats['completed'] }}</div>
                </div>
                <div class="kpi-icon bg-soft-success text-success">
                    <i data-lucide="check-circle-2" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Task Completion</div>
                    <div class="kpi-value text-primary" id="statProjTaskRate">{{ $stats['task_rate'] }}%</div>
                </div>
                <div class="kpi-icon bg-soft-warning text-warning">
                    <i data-lucide="list-checks" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="erp-card">
    <div class="erp-card-header-soft d-flex flex-wrap justify-content-between align-items-center gap-3 no-print">
        <div class="input-group input-group-sm" style="max-width: 320px;">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
            </span>
            <input type="text" id="projReportSearch" class="form-control border-start-0" value="{{ $search }}" placeholder="Search project, code, client...">
        </div>
        <select id="projReportStatus" class="form-select form-select-sm" style="max-width: 200px;">
            <option value="">All Statuses</option>
            @foreach(['Planning', 'In Progress', 'Testing', 'On Hold', 'Completed'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>
    <div id="projReportTableContainer">
        @include('reports.partials.projects-table', ['projects' => $projects])
    </div>
</div>
@endsection

@push('scripts')
<script>
function exportReportCsv(tableId, filename) {
    const rows = Array.from(document.querySelectorAll(`#${tableId} tr`));
    const csv = rows.map(r => Array.from(r.querySelectorAll('th, td')).map(c => `"${c.innerText.replaceAll('"', '""').trim()}"`).join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
}

$(function () {
    const url = @json(route('reports.projects'));
    let timer = null;

    function reload() {
        $.get(url, {
            q: $('#projReportSearch').val(),
            status: $('#projReportStatus').val()
        }, function (res) {
            $('#projReportTableContainer').html(res.tableHtml);
            if (res.stats) {
                $('#statProjTotal').text(res.stats.total);
                $('#statProjActive').text(res.stats.active);
                $('#statProjCompleted').text(res.stats.completed);
                $('#statProjTaskRate').text(res.stats.task_rate + '%');
            }
            if (window.lucide) lucide.createIcons();
        });
    }

    $('#projReportSearch').on('input', function () {
        clearTimeout(timer);
        timer = setTimeout(reload, 250);
    });
    $('#projReportStatus').on('change', reload);
});
</script>
@endpush
