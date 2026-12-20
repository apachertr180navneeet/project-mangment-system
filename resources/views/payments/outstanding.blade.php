@extends('layouts.app')

@section('title', 'Outstanding Payments')
@section('breadcrumb', 'Finance / Outstanding Payments')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Outstanding Payments</h4>
      <div class="small text-muted">Project-wise pending receivables, collection progress, and one-click WhatsApp reminders.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="arrow-left" class="me-1"></i>All Payments
      </a>
      <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Record Payment
      </a>
    </div>
  </div>

  <!-- KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Projects With Due</div><div class="kpi-value">{{ $stats['count'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="folder-kanban"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Contract Value</div><div class="kpi-value">{{ ErpHelper::inr($stats['contract']) }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="briefcase"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Collected</div><div class="kpi-value text-success">{{ ErpHelper::inr($stats['paid']) }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Outstanding</div><div class="kpi-value text-warning">{{ ErpHelper::inr($stats['due']) }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="alert-circle"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('payments.outstanding') }}" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:240px;" placeholder="Search project, code, client...">
        <button type="submit" class="btn btn-sm btn-light border">Search</button>
        @if(request('q'))
          <a href="{{ route('payments.outstanding') }}" class="btn btn-sm btn-light border">Reset</a>
        @endif
      </form>
      <span class="small text-muted">{{ $projects->count() }} project(s) pending</span>
    </div>

    @if($projects->count())
      <div class="table-responsive">
        <table class="table table-erp mb-0">
          <thead>
            <tr>
              <th>Project &amp; Client</th>
              <th>Contract Value</th>
              <th>Collected</th>
              <th>Collection %</th>
              <th>Remaining Due</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($projects as $row)
              @php
                $p = $row['project'];
                $f = $row['fin'];
                $pct = $f['total_amount'] > 0 ? min(100, (int) round(($f['confirmed_payments'] / $f['total_amount']) * 100)) : 0;
                $wa = ErpHelper::whatsappUrl(
                  $p->client?->whatsapp ?: $p->client?->mobile,
                  "Dear {$p->client?->contact_person}, gentle reminder regarding pending balance of " . ErpHelper::inr($f['remaining_balance']) . " for {$p->name}."
                );
              @endphp
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('projects.show', $p) }}" class="badge bg-soft-primary text-primary font-monospace text-decoration-none">{{ $p->code }}</a>
                    <a href="{{ route('projects.show', $p) }}" class="fw-medium text-dark text-decoration-none">{{ $p->name }}</a>
                  </div>
                  <div class="small text-muted mt-1">{{ $p->client?->company ?: '—' }} &bull; Due: {{ $p->expected_delivery }}</div>
                </td>
                <td class="fw-semibold text-dark">{{ ErpHelper::inr($f['total_amount']) }}</td>
                <td class="fw-semibold text-success">{{ ErpHelper::inr($f['confirmed_payments']) }}</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="progress" style="height:6px;width:72px;background:#E2E8F0;">
                      <div class="progress-bar bg-success" style="width:{{ $pct }}%"></div>
                    </div>
                    <span class="small text-muted">{{ $pct }}%</span>
                  </div>
                </td>
                <td class="fw-bold text-warning">{{ ErpHelper::inr($f['remaining_balance']) }}</td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <a href="{{ route('payments.create', ['project_id' => $p->id]) }}" class="btn btn-sm btn-outline-primary" title="Record Payment">
                      <i data-lucide="plus" class="me-1"></i>Collect
                    </a>
                    @if($p->client)
                      <a href="{{ $wa }}" target="_blank" class="btn btn-sm btn-outline-success" title="Send WhatsApp Reminder">
                        <i data-lucide="message-circle" class="me-1"></i>Remind
                      </a>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="check-circle-2"></i></div>
        <div class="fw-semibold text-dark mb-1">All caught up! No outstanding balances</div>
        <div class="small text-muted mb-3">Every active project has been fully collected.</div>
        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">View All Payments</a>
      </div>
    @endif
  </div>
@endsection
