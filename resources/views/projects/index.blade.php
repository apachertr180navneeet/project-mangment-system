@extends('layouts.app')

@section('title', 'Projects')
@section('breadcrumb', 'Delivery / Projects')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Projects</h4>
      <div class="small text-muted">Monitor delivery progress, deadlines, and project budgets.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('projects.timeline') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="calendar" class="me-1"></i>Timeline</a>
      <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Project</a>
    </div>
  </div>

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
        <button class="btn btn-sm btn-light border" type="submit">Apply</button>
      </form>
      <span class="small text-muted">{{ $projects->total() }} project(s)</span>
    </div>

    @if($projects->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead><tr><th>Code</th><th>Project &amp; Client</th><th>Delivery</th><th>Value</th><th>Progress</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            @foreach($projects as $p)
              <tr>
                <td><a href="{{ route('projects.show', $p) }}" class="fw-semibold">{{ $p->code }}</a></td>
                <td><div class="fw-medium">{{ $p->name }}</div><div class="small text-muted">{{ $p->client?->company }}</div></td>
                <td class="text-muted">{{ $p->expected_delivery }}</td>
                <td class="fw-semibold">{{ ErpHelper::inr($p->amount) }}</td>
                <td><div class="progress" style="height:5px;width:85px;"><div class="progress-bar bg-primary" style="width:{{ $p->progress }}%"></div></div><span class="small text-muted">{{ $p->progress }}%</span></td>
                <td>{!! ErpHelper::badge($p->status) !!}</td>
                <td class="text-end">
                  <div class="dropdown">
                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i data-lucide="more-horizontal"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('projects.show', $p) }}"><i data-lucide="eye"></i>View Project</a></li>
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('projects.edit', $p) }}"><i data-lucide="pencil"></i>Edit</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <form method="POST" action="{{ route('projects.destroy', $p) }}" onsubmit="return confirm('Delete project?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2"><i data-lucide="trash-2"></i>Delete</button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top">{{ $projects->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="folder-kanban"></i></div>
        <div class="fw-semibold text-dark mb-1">No projects yet</div>
        <div class="small text-muted mb-3">Create a new project or convert an approved quotation.</div>
        <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Project</a>
      </div>
    @endif
  </div>
@endsection
