@extends('layouts.app')

@section('title', 'Project Reports')
@section('breadcrumb', 'Reports / Project Reports')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Project Progress &amp; Task Completion Report</h6><button onclick="window.print()" class="btn btn-sm btn-outline-primary no-print">Export / Print</button></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Project</th><th>Tasks (Done / Total)</th><th>Progress</th><th>Status</th></tr></thead>
        <tbody>
          @foreach($projects as $p)
            @php $done = $p->tasks->where('status', 'Done')->count(); $tot = $p->tasks->count(); @endphp
            <tr><td class="fw-semibold">{{ $p->name }}</td><td>{{ $done }} / {{ $tot }}</td><td>{{ $p->progress }}%</td><td>{!! ErpHelper::badge($p->status) !!}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
