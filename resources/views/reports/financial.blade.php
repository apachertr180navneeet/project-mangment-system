@extends('layouts.app')

@section('title', 'Financial Reports — GSG Websoft')
@section('breadcrumb', 'Reports / Financial P&L')

@section('content')
@php use App\Support\ErpHelper; @endphp

@include('reports.partials.tabs', [
    'title' => 'Financial & Profitability Report',
    'subtitle' => 'Project-wise contract value, confirmed collections, outstanding receivables, expenses, and net cashflow.',
    'csvTableId' => 'financialReportTable',
    'csvFilename' => 'financial-pnl-report.csv',
])

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="kpi-card">
            <div class="kpi-label">Contract Value</div>
            <div class="kpi-value">{{ ErpHelper::inr($totals['contract']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="kpi-card">
            <div class="kpi-label">Collected</div>
            <div class="kpi-value text-success">{{ ErpHelper::inr($totals['collected']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="kpi-card">
            <div class="kpi-label">Outstanding</div>
            <div class="kpi-value text-warning">{{ ErpHelper::inr($totals['outstanding']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="kpi-card">
            <div class="kpi-label">Expenses</div>
            <div class="kpi-value text-danger">{{ ErpHelper::inr($totals['expenses']) }}</div>
        </div>
    </div>
    <div class="col-12 col-xl">
        <div class="kpi-card">
            <div class="kpi-label">Net Cashflow</div>
            <div class="kpi-value text-primary">{{ ErpHelper::inr($totals['profit']) }}</div>
        </div>
    </div>
</div>

@if($projects->isNotEmpty())
<div class="erp-card mb-4">
    <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
        <h6 class="fw-semibold text-dark mb-0">Revenue vs Collection vs Expenses</h6>
        <span class="text-muted small">Top {{ min($projects->count(), 10) }} projects</span>
    </div>
    <div class="p-4">
        <canvas id="cFinChart" height="100"></canvas>
    </div>
</div>
@endif

<div class="erp-card">
    <div class="erp-card-header-soft d-flex flex-wrap justify-content-between align-items-center gap-3 no-print">
        <h6 class="fw-semibold text-dark mb-0">Project-wise Financial Breakdown</h6>
        <div class="input-group input-group-sm" style="max-width: 320px;">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
            </span>
            <input type="text" id="finReportSearch" class="form-control border-start-0" value="{{ $search }}" placeholder="Search project, code, client...">
        </div>
    </div>
    <div id="finReportTableContainer">
        @include('reports.partials.financial-table', ['projects' => $projects])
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

@if($projects->isNotEmpty())
@php
    $top = $projects->take(10);
    $labels = $top->map(fn($r) => $r['project']->name)->values();
    $contractData = $top->map(fn($r) => $r['fin']['total_amount'])->values();
    $collectedData = $top->map(fn($r) => $r['fin']['confirmed_payments'])->values();
    $expenseData = $top->map(fn($r) => $r['fin']['total_expenses'])->values();
@endphp
new Chart(document.getElementById('cFinChart'), {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [
            { label: 'Contract Value', data: @json($contractData), backgroundColor: '#2563EB', borderRadius: 4 },
            { label: 'Collected', data: @json($collectedData), backgroundColor: '#16A34A', borderRadius: 4 },
            { label: 'Expenses', data: @json($expenseData), backgroundColor: '#DC2626', borderRadius: 4 }
        ]
    },
    options: {
        plugins: { legend: { position: 'bottom' } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
            x: { grid: { display: false } }
        }
    }
});
@endif

$(function () {
    const url = @json(route('reports.financial'));
    let timer = null;
    $('#finReportSearch').on('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            $.get(url, { q: $('#finReportSearch').val() }, function (res) {
                $('#finReportTableContainer').html(res.tableHtml);
                if (window.lucide) lucide.createIcons();
            });
        }, 250);
    });
});
</script>
@endpush
