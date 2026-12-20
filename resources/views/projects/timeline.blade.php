@extends('layouts.app')

@section('title', 'Project Timeline')
@section('breadcrumb', 'Delivery / Projects / Timeline')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Project Schedule &amp; Delivery Timeline</h4>
      <div class="small text-muted">Visual Gantt schedule plotted by each project's start date and expected delivery date.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="folder-kanban" class="me-1"></i>All Projects
      </a>
      <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">
        <i data-lucide="plus" class="me-1"></i>Add Project
      </a>
    </div>
  </div>

  <!-- KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Scheduled Projects</div><div class="kpi-value">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="calendar-range"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">On Track</div><div class="kpi-value text-info">{{ $stats['active'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="activity"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Overdue</div><div class="kpi-value text-danger">{{ $stats['overdue'] }}</div></div>
          <div class="kpi-icon bg-soft-danger"><i data-lucide="alert-circle"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Completed</div><div class="kpi-value text-success">{{ $stats['completed'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Timeline Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header flex-wrap gap-2">
      <form method="GET" action="{{ route('projects.timeline') }}" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:210px;" placeholder="Search project or client...">
        <select name="status" class="form-select form-select-sm" style="width:155px;" onchange="this.form.submit()">
          <option value="">All Statuses</option>
          @foreach(['New','Planning','In Progress','Testing','Client Review','On Hold','Completed','Delivered','Cancelled'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-light border">Filter</button>
        @if(request('q') || request('status'))
          <a href="{{ route('projects.timeline') }}" class="btn btn-sm btn-light border">Reset</a>
        @endif
      </form>

      <div class="d-flex align-items-center gap-3 small text-muted ms-auto">
        <span class="d-inline-flex align-items-center gap-1"><span style="width:9px;height:9px;border-radius:3px;background:#2563EB;display:inline-block;"></span>On Track</span>
        <span class="d-inline-flex align-items-center gap-1"><span style="width:9px;height:9px;border-radius:3px;background:#16A34A;display:inline-block;"></span>Completed</span>
        <span class="d-inline-flex align-items-center gap-1"><span style="width:9px;height:9px;border-radius:3px;background:#DC2626;display:inline-block;"></span>Overdue</span>
      </div>
    </div>

    @if($timelineRows->count())
      <!-- Gantt Scale Header -->
      <div class="px-3 py-2 border-bottom bg-light">
        <div class="row align-items-center">
          <div class="col-lg-4 small fw-semibold text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.05em;">
            Project &amp; Date Range
          </div>
          <div class="col-lg-8">
            <div class="d-flex justify-content-between small text-muted fw-medium" style="font-size:0.72rem;">
              <span>{{ $minStart->format('d M Y') }}</span>
              <span>{{ $minStart->copy()->addDays((int) round($minStart->diffInDays($maxEnd) / 2))->format('d M Y') }}</span>
              <span>{{ $maxEnd->format('d M Y') }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Gantt Rows -->
      <div class="divide-y">
        @foreach($timelineRows as $row)
          @php
            $p = $row['project'];
            $barColor = $row['isCompleted'] ? '#16A34A' : ($row['isOverdue'] ? '#DC2626' : '#2563EB');
            $barSoft = $row['isCompleted'] ? '#DCFCE7' : ($row['isOverdue'] ? '#FEE2E2' : '#DBEAFE');
          @endphp
          <div class="px-3 py-3 border-bottom">
            <div class="row align-items-center g-3">
              <!-- Project Meta -->
              <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                  <a href="{{ route('projects.show', $p) }}" class="badge bg-soft-primary text-primary font-monospace text-decoration-none">{{ $p->code }}</a>
                  <a href="{{ route('projects.show', $p) }}" class="fw-semibold text-dark text-decoration-none">{{ $p->name }}</a>
                  {!! ErpHelper::badge($p->status) !!}
                </div>
                <div class="small text-muted d-flex flex-wrap gap-2 align-items-center">
                  <span>{{ $p->client?->company ?: '—' }}</span>
                  <span>&bull;</span>
                  <span>{{ $row['start']->format('d M') }} &rarr; <strong class="text-dark">{{ $row['end']->format('d M Y') }}</strong></span>
                  <span class="badge bg-light text-muted border">{{ $row['durationDays'] }}d</span>
                </div>
              </div>

              <!-- Gantt Bar Track -->
              <div class="col-lg-8">
                <div class="position-relative rounded-2 border" style="height:34px;background:#F8FAFC;overflow:hidden;">
                  @if($todayPct !== null)
                    <div title="Today" style="position:absolute;top:0;bottom:0;left:{{ $todayPct }}%;width:2px;background:#F59E0B;z-index:2;opacity:0.85;"></div>
                  @endif

                  <a href="{{ route('projects.show', $p) }}"
                     title="{{ $p->name }} ({{ $row['start']->format('d M Y') }} → {{ $row['end']->format('d M Y') }}) — {{ $p->progress }}%"
                     class="position-absolute top-50 translate-middle-y rounded-2 text-decoration-none d-flex align-items-center overflow-hidden"
                     style="left:{{ $row['leftPct'] }}%;width:{{ $row['widthPct'] }}%;height:22px;background:{{ $barSoft }};border:1px solid {{ $barColor }};z-index:1;">
                    <div style="width:{{ $p->progress }}%;height:100%;background:{{ $barColor }};opacity:0.85;"></div>
                    <span class="position-absolute px-2 fw-semibold" style="font-size:0.7rem;color:#0F172A;white-space:nowrap;">
                      {{ $p->progress }}%
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="calendar-range"></i></div>
        <div class="fw-semibold text-dark mb-1">No projects on timeline</div>
        <div class="small text-muted mb-3">Create a project with start and expected delivery dates to visualize its schedule.</div>
        <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">
          <i data-lucide="plus" class="me-1"></i>Add Project
        </a>
      </div>
    @endif
  </div>
@endsection
