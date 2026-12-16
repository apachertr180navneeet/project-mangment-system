@extends('layouts.app')

@section('title', 'Business & Sales Reports')
@section('breadcrumb', 'Reports / Business Reports')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-end mb-3 no-print">
    <button onclick="window.print()" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer me-1"></i>Print / Export</button>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Total Leads</div><div class="kpi-value">{{ $leads->count() }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Converted</div><div class="kpi-value text-success">{{ $leads->where('status', 'Converted')->count() }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Quoted Value</div><div class="kpi-value">{{ ErpHelper::inr($quotedVal) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Approved Sales</div><div class="kpi-value text-primary">{{ ErpHelper::inr($approvedVal) }}</div></div></div>
  </div>
  <div class="row g-3">
    <div class="col-lg-6"><div class="erp-card p-3"><h6 class="fw-bold mb-2">Lead Sources</h6><canvas id="cLeadSrc" height="180"></canvas></div></div>
    <div class="col-lg-6"><div class="erp-card p-3"><h6 class="fw-bold mb-2">Quotation Status</h6><canvas id="cQtnStat" height="180"></canvas></div></div>
  </div>
@endsection

@push('scripts')
<script>
  @php
    $srcs = ['Website', 'Referral', 'Google Ads', 'Instagram', 'LinkedIn', 'Cold Call', 'WhatsApp', 'IndiaMART'];
    $srcData = collect($srcs)->map(fn($s) => $leads->where('source', $s)->count())->values();
    $qsts = ['Draft', 'Sent', 'Approved', 'Rejected'];
    $qstData = collect($qsts)->map(fn($s) => $quotations->where('status', $s)->count())->values();
  @endphp
  new Chart(document.getElementById('cLeadSrc'), { type: 'bar', data: { labels: @json($srcs), datasets: [{ label: 'Leads', data: @json($srcData), backgroundColor: '#2563EB' }] }, options: { plugins: { legend: { display: false } } } });
  new Chart(document.getElementById('cQtnStat'), { type: 'doughnut', data: { labels: @json($qsts), datasets: [{ data: @json($qstData), backgroundColor: ['#94A3B8', '#0284C7', '#16A34A', '#DC2626'] }] } });
</script>
@endpush
