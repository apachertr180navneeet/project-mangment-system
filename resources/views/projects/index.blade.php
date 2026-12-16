@extends('layouts.app')

@section('title', 'Project Management')
@section('breadcrumb', 'Project Management / Projects')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('projects.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search project, code...">
        <select name="status" class="form-select form-select-sm" style="width:160px;" onchange="this.form.submit()">
          <option value="">All Statuses</option>
          @foreach(['New','Planning','In Progress','Testing','Client Review','On Hold','Completed','Delivered','Cancelled'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <div class="d-flex gap-2">
        <a href="{{ route('projects.timeline') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Timeline</a>
        <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Project</a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Code</th><th>Project &amp; Client</th><th>Delivery</th><th>Value</th><th>Progress</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse($projects as $p)
            <tr>
              <td><a href="{{ route('projects.show', $p) }}" class="fw-semibold">{{ $p->code }}</a></td>
              <td><div class="fw-semibold">{{ $p->name }}</div><div class="small text-muted">{{ $p->client?->company }}</div></td>
              <td>{{ $p->expected_delivery }}</td>
              <td class="fw-semibold">{{ ErpHelper::inr($p->amount) }}</td>
              <td><div class="progress" style="height:6px;width:85px;"><div class="progress-bar bg-primary" style="width:{{ $p->progress }}%"></div></div><span class="small">{{ $p->progress }}%</span></td>
              <td>{!! ErpHelper::badge($p->status) !!}</td>
              <td class="text-end">
                <a href="{{ route('projects.show', $p) }}" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></a>
                <a href="{{ route('projects.edit', $p) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('projects.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Delete project?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No projects found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $projects->links() }}</div>
  </div>
@endsection
