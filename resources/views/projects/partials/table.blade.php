@php use App\Support\ErpHelper; @endphp

@if($projects->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>Project Code</th>
          <th>Project &amp; Client</th>
          <th>Delivery</th>
          <th>Priority</th>
          <th>Value</th>
          <th>Progress</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($projects as $p)
          @php
            $prioBadge = match($p->priority) {
              'High', 'Urgent' => 'bg-soft-danger text-danger',
              'Medium' => 'bg-soft-warning text-warning',
              default => 'bg-soft-info text-info',
            };
          @endphp
          <tr>
            <td>
              <a href="{{ route('projects.show', $p) }}" class="fw-semibold">{{ $p->code }}</a>
              <div class="small text-muted">{{ $p->start_date ?: '-' }}</div>
            </td>
            <td>
              <div class="fw-medium text-dark">{{ $p->name }}</div>
              <div class="small text-muted">{{ $p->client?->company ?: '—' }}</div>
            </td>
            <td class="small text-muted">{{ $p->expected_delivery }}</td>
            <td><span class="badge {{ $prioBadge }}">{{ $p->priority }}</span></td>
            <td class="fw-semibold text-primary">{{ ErpHelper::inr($p->amount) }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="progress" style="height:6px;width:82px;background:#E2E8F0;">
                  <div class="progress-bar {{ $p->progress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $p->progress }}%"></div>
                </div>
                <span class="small text-muted fw-medium">{{ $p->progress }}%</span>
              </div>
            </td>
            <td>
              <select class="form-select form-select-sm project-status-select"
                      data-url="{{ route('projects.status', $p) }}"
                      style="width:142px;">
                @foreach(['New','Planning','In Progress','Testing','Client Review','On Hold','Completed','Delivered','Cancelled'] as $st)
                  <option value="{{ $st }}" {{ $p->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('projects.show', $p) }}" class="btn btn-sm btn-light border" title="View Project">
                  <i data-lucide="eye"></i>
                </a>
                <a href="{{ route('projects.edit', $p) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-project"
                        data-url="{{ route('projects.destroy', $p) }}"
                        data-name="{{ $p->name }}"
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
    <span class="small text-muted">Showing {{ $projects->firstItem() }}–{{ $projects->lastItem() }} of {{ $projects->total() }}</span>
    {{ $projects->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="folder-kanban"></i></div>
    <div class="fw-semibold text-dark mb-1">No projects found</div>
    <div class="small text-muted mb-3">Create a new project or convert an approved quotation.</div>
    <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Add Project
    </a>
  </div>
@endif
