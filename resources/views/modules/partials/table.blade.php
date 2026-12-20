@php use App\Support\ErpHelper; @endphp

@if($modules->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>Code</th>
          <th>Module &amp; Project</th>
          <th>Milestone</th>
          <th>Budget</th>
          <th>Deadline</th>
          <th>Progress</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($modules as $m)
          <tr>
            <td>
              <span class="fw-semibold text-primary">{{ $m->code }}</span>
              <div class="small text-muted">{{ $m->priority }}</div>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="fw-medium text-dark">{{ $m->name }}</span>
                @if($m->is_addon)
                  <span class="badge bg-soft-warning text-warning">Add-on</span>
                @endif
              </div>
              <div class="small text-muted">{{ $m->project?->name ?: '—' }}</div>
            </td>
            <td>
              @if($m->milestone)
                <span class="badge bg-soft-info text-info">{{ $m->milestone->code }}</span>
                <div class="small text-muted text-truncate" style="max-width:190px;" title="{{ $m->milestone->title }}">{{ $m->milestone->title }}</div>
              @else
                <span class="small text-muted">Unassigned</span>
              @endif
            </td>
            <td class="fw-semibold text-dark">{{ ErpHelper::inr($m->budget) }}</td>
            <td class="small text-muted">{{ $m->deadline ?: '—' }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="progress" style="height:6px;width:76px;background:#E2E8F0;">
                  <div class="progress-bar {{ $m->progress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $m->progress }}%"></div>
                </div>
                <span class="small text-muted fw-medium">{{ $m->progress }}%</span>
              </div>
            </td>
            <td>
              <select class="form-select form-select-sm module-status-select"
                      data-url="{{ route('modules.status', $m) }}"
                      style="width:136px;">
                @foreach(['Planning','In Progress','Testing','Client Review','Completed'] as $st)
                  <option value="{{ $st }}" {{ $m->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('modules.edit', $m) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-module"
                        data-url="{{ route('modules.destroy', $m) }}"
                        data-name="{{ $m->name }}"
                        title="Delete">
                  <i data-lucide="trash-2"></i>
                </button>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination">
    <span class="small text-muted">Showing {{ $modules->firstItem() }}–{{ $modules->lastItem() }} of {{ $modules->total() }}</span>
    {{ $modules->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="layers"></i></div>
    <div class="fw-semibold text-dark mb-1">No project modules found</div>
    <div class="small text-muted mb-3">Convert a Quotation to Project to auto-generate milestone-wise modules, or add one manually.</div>
    <a href="{{ route('modules.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Add Module
    </a>
  </div>
@endif
