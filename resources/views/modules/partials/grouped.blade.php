@php use App\Support\ErpHelper; @endphp

@if($groupedModules->count())
  <div class="d-flex flex-column gap-3 p-3">
    @foreach($groupedModules as $key => $items)
      @php
        $first = $items->first();
        $ms = $first?->milestone;
        $prj = $first?->project;
        $avgProgress = (int) round($items->avg('progress'));
        $groupBudget = (float) $items->sum('budget');
        $collapseId = 'msGroup_' . $key;
      @endphp
      <div class="border rounded-3 bg-white overflow-hidden">
        <!-- Milestone Group Header -->
        <div class="px-3 py-2 d-flex justify-content-between align-items-center flex-wrap gap-2"
             style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button"
                    class="btn btn-sm btn-light border p-1"
                    data-bs-toggle="collapse"
                    data-bs-target="#{{ $collapseId }}"
                    aria-expanded="true"
                    style="width:26px;height:26px;display:inline-flex;align-items:center;justify-content:center;">
              <i data-lucide="chevron-down" style="width:14px;height:14px;"></i>
            </button>
            @if($ms)
              <span class="badge bg-soft-primary text-primary font-monospace">{{ $ms->code }}</span>
              <span class="fw-semibold text-dark">{{ $ms->title }}</span>
              @if($prj)
                <span class="small text-muted">&bull; {{ $prj->name }}</span>
              @endif
            @else
              <span class="badge bg-light text-muted border">General</span>
              <span class="fw-semibold text-dark">Unassigned Modules</span>
              @if($prj)
                <span class="small text-muted">&bull; {{ $prj->name }}</span>
              @endif
            @endif
          </div>

          <div class="d-flex align-items-center gap-3 flex-wrap">
            @if($ms?->due_date)
              <span class="small text-muted d-inline-flex align-items-center gap-1">
                <i data-lucide="calendar" style="width:13px;height:13px;"></i>
                Due {{ \Carbon\Carbon::parse($ms->due_date)->format('d M Y') }}
              </span>
            @endif
            <span class="small fw-semibold text-dark">{{ ErpHelper::inr($groupBudget) }}</span>
            <div class="d-flex align-items-center gap-2">
              <div class="progress" style="height:6px;width:70px;background:#E2E8F0;">
                <div class="progress-bar {{ $avgProgress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $avgProgress }}%"></div>
              </div>
              <span class="small text-muted fw-medium">{{ $avgProgress }}%</span>
            </div>
            <span class="badge bg-light text-dark border">{{ $items->count() }} module(s)</span>
            <a href="{{ route('modules.create', ['project_id' => $prj?->id, 'milestone_id' => $ms?->id]) }}"
               class="btn btn-sm btn-light border py-0 px-2"
               title="Add module to this milestone">
              <i data-lucide="plus" style="width:13px;height:13px;"></i>
            </a>
          </div>
        </div>

        <!-- Milestone Modules List -->
        <div class="collapse show" id="{{ $collapseId }}">
          <div class="table-responsive">
            <table class="table table-erp mb-0">
              <thead>
                <tr>
                  <th style="width:110px;">Code</th>
                  <th>Module Name</th>
                  <th style="width:100px;">Priority</th>
                  <th style="width:120px;">Budget</th>
                  <th style="width:115px;">Deadline</th>
                  <th style="width:130px;">Progress</th>
                  <th style="width:90px;">Tasks</th>
                  <th style="width:150px;">Status</th>
                  <th class="text-end" style="width:105px;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $m)
                  @php
                    $prioBadge = match($m->priority) {
                      'High', 'Critical' => 'bg-soft-danger text-danger',
                      'Medium' => 'bg-soft-warning text-warning',
                      default => 'bg-soft-info text-info',
                    };
                  @endphp
                  <tr>
                    <td><span class="fw-semibold text-primary font-monospace">{{ $m->code }}</span></td>
                    <td>
                      <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="fw-medium text-dark">{{ $m->name }}</span>
                        @if($m->is_addon)
                          <span class="badge bg-soft-warning text-warning">Add-on</span>
                        @endif
                      </div>
                      @if($m->description)
                        <div class="small text-muted text-truncate" style="max-width:260px;">{{ $m->description }}</div>
                      @endif
                    </td>
                    <td><span class="badge {{ $prioBadge }}">{{ $m->priority }}</span></td>
                    <td class="fw-semibold text-dark">{{ ErpHelper::inr($m->budget) }}</td>
                    <td class="small text-muted">{{ $m->deadline ?: '—' }}</td>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="progress" style="height:6px;width:68px;background:#E2E8F0;">
                          <div class="progress-bar {{ $m->progress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $m->progress }}%"></div>
                        </div>
                        <span class="small text-muted fw-medium">{{ $m->progress }}%</span>
                      </div>
                    </td>
                    <td>
                      <a href="{{ route('tasks.index', ['project_id' => $m->project_id]) }}" class="badge bg-light text-dark border text-decoration-none">
                        {{ $m->tasks_count ?? 0 }} tasks
                      </a>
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
        </div>
      </div>
    @endforeach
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
