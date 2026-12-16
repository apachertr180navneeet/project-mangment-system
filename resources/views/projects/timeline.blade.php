@extends('layouts.app')

@section('title', 'Project Timeline')
@section('breadcrumb', 'Project Management / Timeline')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Project Schedule &amp; Delivery Timeline</h6><a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">All Projects</a></div>
    <div class="erp-card-body">
      @foreach($projects as $p)
        <div class="mb-3 pb-3 border-bottom">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <div><a href="{{ route('projects.show', $p) }}" class="fw-bold">{{ $p->name }}</a> <span class="small text-muted">({{ $p->client?->company }})</span></div>
            <div class="small">{{ $p->start_date }} &rarr; <strong>{{ $p->expected_delivery }}</strong> {!! ErpHelper::badge($p->status) !!}</div>
          </div>
          <div class="progress" style="height:12px;">
            <div class="progress-bar {{ $p->progress == 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ max(8, $p->progress) }}%">{{ $p->progress }}%</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection
