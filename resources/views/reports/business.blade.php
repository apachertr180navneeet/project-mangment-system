@extends('layouts.app')

@section('title', 'Business & Sales Reports — GSG Websoft')
@section('breadcrumb', 'Reports / Business & Sales')

@section('content')
@php use App\Support\ErpHelper; @endphp

@include('reports.partials.tabs', [
    'title' => 'Business & Sales Analytics',
    'subtitle' => 'Lead acquisition performance, conversion funnel, and quotation pipeline value.',
    'csvTableId' => 'businessQuotesTable',
    'csvFilename' => 'business-quotations-report.csv',
])

<!-- Date Range Filter -->
<div class="erp-card mb-4 no-print">
    <div class="p-3">
        <form method="GET" action="{{ route('reports.business') }}" class="row g-2 align-items-end">
            <div class="col-sm-4 col-md-3">
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
            </div>
            <div class="col-sm-4 col-md-3">
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
            </div>
            <div class="col-sm-4 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                    <i data-lucide="filter" style="width: 14px; height: 14px;"></i> Apply Range
                </button>
                @if($from || $to)
                    <a href="{{ route('reports.business') }}" class="btn btn-light border btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Leads</div>
                    <div class="kpi-value">{{ $leads->count() }}</div>
                </div>
                <div class="kpi-icon bg-soft-primary text-primary">
                    <i data-lucide="users" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Converted Leads</div>
                    <div class="kpi-value text-success">{{ $convertedCount }} <span class="fs-6 fw-normal text-muted">({{ $conversionRate }}%)</span></div>
                </div>
                <div class="kpi-icon bg-soft-success text-success">
                    <i data-lucide="user-check" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Quoted Value</div>
                    <div class="kpi-value">{{ ErpHelper::inr($quotedVal) }}</div>
                </div>
                <div class="kpi-icon bg-soft-info text-info">
                    <i data-lucide="file-text" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Approved Sales</div>
                    <div class="kpi-value text-primary">{{ ErpHelper::inr($approvedVal) }}</div>
                </div>
                <div class="kpi-icon bg-soft-warning text-warning">
                    <i data-lucide="award" style="width: 18px; height: 18px;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="erp-card h-100">
            <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold text-dark mb-0">Lead Acquisition by Source</h6>
                <span class="text-muted small">{{ $leads->count() }} total</span>
            </div>
            <div class="p-4">
                <canvas id="cLeadSrc" height="140"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="erp-card h-100">
            <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold text-dark mb-0">Quotation Pipeline Status</h6>
                <span class="text-muted small">{{ $quotations->count() }} proposals</span>
            </div>
            <div class="p-4 d-flex align-items-center justify-content-center">
                <div style="max-width: 260px; width: 100%;">
                    <canvas id="cQtnStat"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quotation Breakdown Table -->
<div class="erp-card">
    <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
        <h6 class="fw-semibold text-dark mb-0">Quotations Summary</h6>
        <span class="badge bg-soft-primary text-primary">{{ $quotations->count() }} Records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="businessQuotesTable">
            <thead>
                <tr>
                    <th>Quotation #</th>
                    <th>Client</th>
                    <th>Project / Scope</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Grand Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotations as $q)
                    @php $tot = $q->calculateTotals(); @endphp
                    <tr>
                        <td class="font-monospace fw-semibold text-primary">{{ $q->code }}</td>
                        <td class="fw-medium text-dark">{{ $q->client->company ?? ($q->client->name ?? '—') }}</td>
                        <td class="text-secondary">{{ $q->project_name ?: '—' }}</td>
                        <td class="text-muted small">{{ $q->quotation_date }}</td>
                        <td>{!! ErpHelper::badge($q->status) !!}</td>
                        <td class="text-end fw-semibold text-dark">{{ ErpHelper::inr($tot['grand_total']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-0 border-0">
                            <div class="erp-empty-state py-5 text-center">
                                <div class="erp-empty-icon mx-auto mb-3 bg-soft-primary text-primary">
                                    <i data-lucide="bar-chart-3" style="width: 24px; height: 24px;"></i>
                                </div>
                                <h6 class="fw-semibold text-dark mb-1">No quotation data for this period</h6>
                                <p class="text-muted small mb-0">Create leads and quotations to populate your sales analytics.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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

@php
    $srcs = ['Website', 'Referral', 'Google Ads', 'Instagram', 'LinkedIn', 'Cold Call', 'WhatsApp', 'IndiaMART'];
    $srcData = collect($srcs)->map(fn($s) => $leads->where('source', $s)->count())->values();
    $qsts = ['Draft', 'Sent', 'Approved', 'Rejected'];
    $qstData = collect($qsts)->map(fn($s) => $quotations->where('status', $s)->count())->values();
@endphp

new Chart(document.getElementById('cLeadSrc'), {
    type: 'bar',
    data: {
        labels: @json($srcs),
        datasets: [{
            label: 'Leads',
            data: @json($srcData),
            backgroundColor: '#2563EB',
            borderRadius: 6,
            maxBarThickness: 32
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } },
            x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('cQtnStat'), {
    type: 'doughnut',
    data: {
        labels: @json($qsts),
        datasets: [{
            data: @json($qstData),
            backgroundColor: ['#94A3B8', '#0284C7', '#16A34A', '#DC2626'],
            borderWidth: 0
        }]
    },
    options: {
        cutout: '66%',
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush
