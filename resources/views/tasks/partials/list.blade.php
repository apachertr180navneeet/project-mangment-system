@php use App\Support\ErpHelper; @endphp

@if($tasks->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Task ID</th>
          <th>Task &amp; Project</th>
          <th>Deadline</th>
          <th>Hours (Act / Est)</th>
          <th>Subtasks</th>
          <th>Priority</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($tasks as $t)
          @php
            $subs = $t->subtasks ?? [];
            $subDone = collect($subs)->where('done', true)->count();
          @endphp
          <tr>
            <td><a href="{{ route('tasks.show', $t) }}" class="fw-semibold font-monospace">{{ $t->code }}</a></td>
            <td>
              <div class="fw-medium text-dark">{{ $t->title }}</div>
              <div class="small text-muted">{{ $t->project?->name ?: '—' }}@if($t->module) &bull; {{ $t->module->name }}@endif</div>
            </td>
            <td class="small text-muted">{{ $t->deadline ?: '—' }}</td>
            <td class="small text-dark">{{ $t->actual_hours }}h / {{ $t->est_hours }}h</td>
            <td>
              @if(count($subs))
                <span class="badge bg-light text-dark border">{{ $subDone }}/{{ count($subs) }}</span>
              @else
                <span class="small text-muted">—</span>
              @endif
            </td>
            <td>{!! ErpHelper::badge($t->priority) !!}</td>
            <td>
              <select class="form-select form-select-sm task-move-select"
                      data-url="{{ route('tasks.move', $t) }}"
                      style="width:130px;">
                @foreach(['To Do','In Progress','Review','Done'] as $st)
                  <option value="{{ $st }}" {{ $t->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('tasks.show', $t) }}" class="btn btn-sm btn-light border" title="View & Timer">
                  <i data-lucide="eye"></i>
                </a>
                <a href="{{ route('tasks.edit', $t) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-task"
                        data-url="{{ route('tasks.destroy', $t) }}"
                        data-name="{{ $t->title }}"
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
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="check-square"></i></div>
    <div class="fw-semibold text-dark mb-1">No tasks found</div>
    <div class="small text-muted mb-3">Create a task under any project to start tracking deliverables and time.</div>
    <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Add Task
    </a>
  </div>
@endif
