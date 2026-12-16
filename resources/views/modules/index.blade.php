@extends('layouts.app')

@section('title', 'Project Modules')
@section('breadcrumb', 'Project Management / Modules')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('modules.index') }}" class="d-flex flex-wrap gap-2">
        <select name="project_id" class="form-select form-select-sm" style="width:240px;" onchange="this.form.submit()">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:200px;" placeholder="Search module...">
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <a href="{{ route('modules.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Module</a>
    </div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Code</th><th>Module Name</th><th>Project</th><th>Deadline</th><th>Progress</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @foreach($modules as $m)
            <tr>
              <td>{{ $m->code }}</td>
              <td class="fw-semibold">{{ $m->name }}</td>
              <td>{{ $m->project?->name }}</td>
              <td>{{ $m->deadline }}</td>
              <td><div class="progress" style="height:6px;width:80px;"><div class="progress-bar" style="width:{{ $m->progress }}%"></div></div><span class="small">{{ $m->progress }}%</span></td>
              <td>{!! ErpHelper::badge($m->status) !!}</td>
              <td class="text-end">
                <a href="{{ route('modules.edit', $m) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('modules.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Delete module?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button></form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $modules->links() }}</div>
  </div>
@endsection
