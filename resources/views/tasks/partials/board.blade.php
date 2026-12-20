@php
  use App\Support\ErpHelper;
  $cols = [
    'To Do' => '#64748B',
    'In Progress' => '#3B82F6',
    'Review' => '#F59E0B',
    'Done' => '#16A34A',
  ];
@endphp

<div class="kanban-board">
  @foreach($cols as $col => $dotColor)
    @php $items = $tasks->where('status', $col); @endphp
    <div class="kanban-col">
      <div class="kanban-col-header">
        <span class="d-inline-flex align-items-center gap-2">
          <span style="width:8px;height:8px;border-radius:50%;background:{{ $dotColor }};display:inline-block;"></span>
          <span>{{ $col }}</span>
        </span>
        <span class="badge bg-white text-dark border">{{ $items->count() }}</span>
      </div>
      @forelse($items as $t)
        @php
          $subs = $t->subtasks ?? [];
          $subDone = collect($subs)->where('done', true)->count();
        @endphp
        <div class="kanban-card {{ $t->delayed && $t->status !== 'Done' ? 'delayed' : '' }}">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <a href="{{ route('tasks.show', $t) }}" class="small fw-semibold font-monospace">{{ $t->code }}</a>
            {!! ErpHelper::badge($t->priority) !!}
          </div>
          <a href="{{ route('tasks.show', $t) }}" class="fw-medium small text-dark text-decoration-none d-block mb-1">{{ $t->title }}</a>
          <div class="text-muted mb-2" style="font-size:0.72rem;">
            {{ $t->project?->name ?: '—' }}@if($t->module) &bull; {{ $t->module->name }}@endif
          </div>

          <div class="d-flex flex-wrap gap-1 mb-2">
            @if(count($subs))
              <span class="badge bg-light text-dark border" style="font-size:0.68rem;">{{ $subDone }}/{{ count($subs) }} subtasks</span>
            @endif
            <span class="badge bg-light text-muted border" style="font-size:0.68rem;">{{ $t->actual_hours }}/{{ $t->est_hours }}h</span>
            @if($t->delayed && $t->status !== 'Done')<span class="badge bg-soft-danger" style="font-size:0.68rem;">Delayed</span>@endif
            @if($t->carry_forward)<span class="badge bg-soft-warning" style="font-size:0.68rem;">Carry-Forward</span>@endif
          </div>

          <div class="d-flex justify-content-between align-items-center pt-2 border-top gap-1">
            <span class="small text-muted">{{ $t->deadline ?: '—' }}</span>
            <div class="d-flex align-items-center gap-1">
              <select class="form-select form-select-sm py-0 task-move-select"
                      data-url="{{ route('tasks.move', $t) }}"
                      style="width:auto;font-size:0.72rem;">
                @foreach(array_keys($cols) as $c)
                  <option value="{{ $c }}" {{ $c === $t->status ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
              </select>
              <a href="{{ route('tasks.edit', $t) }}" class="btn btn-sm btn-light border py-0 px-1" title="Edit">
                <i data-lucide="pencil" style="width:12px;height:12px;"></i>
              </a>
              <button type="button"
                      class="btn btn-sm btn-light border text-danger py-0 px-1 btn-delete-task"
                      data-url="{{ route('tasks.destroy', $t) }}"
                      data-name="{{ $t->title }}"
                      title="Delete">
                <i data-lucide="trash-2" style="width:12px;height:12px;"></i>
              </button>
            </div>
          </div>
        </div>
      @empty
        <div class="text-center text-muted small py-4">No tasks</div>
      @endforelse
    </div>
  @endforeach
</div>
