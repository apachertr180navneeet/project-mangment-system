@php
  use App\Support\ErpHelper;
  $today = now()->toDateString();
@endphp

@if($milestones->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Code</th>
          <th>Milestone &amp; Project</th>
          <th>Modules</th>
          <th>Due Date</th>
          <th>Amount</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($milestones as $m)
          @php
            $isOverdue = $m->status !== 'Completed' && $m->due_date && $m->due_date < $today;
            $isToday = $m->status !== 'Completed' && $m->due_date && $m->due_date === $today;
          @endphp
          <tr>
            <td><span class="fw-semibold text-primary font-monospace">{{ $m->code }}</span></td>
            <td>
              <div class="fw-medium text-dark">{{ $m->title }}</div>
              <div class="small text-muted">{{ $m->project?->name ?: '—' }}</div>
            </td>
            <td>
              <a href="{{ route('modules.index', ['milestone_id' => $m->id]) }}" class="badge bg-light text-dark border text-decoration-none">
                {{ $m->modules_count ?? 0 }} module(s)
              </a>
            </td>
            <td>
              @if($m->due_date)
                <div class="d-flex align-items-center gap-2">
                  <span class="small fw-medium {{ $isOverdue ? 'text-danger' : ($isToday ? 'text-warning' : 'text-dark') }}">
                    {{ \Carbon\Carbon::parse($m->due_date)->format('d M Y') }}
                  </span>
                  @if($isOverdue)
                    <span class="badge bg-soft-danger text-danger">Overdue</span>
                  @elseif($isToday)
                    <span class="badge bg-soft-warning text-warning">Due Today</span>
                  @endif
                </div>
              @else
                <span class="small text-muted">—</span>
              @endif
            </td>
            <td class="fw-semibold text-dark">{{ ErpHelper::inr($m->amount) }}</td>
            <td>{!! ErpHelper::badge($m->status) !!}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                @if($m->status !== 'Completed')
                  <button type="button"
                          class="btn btn-sm btn-outline-success btn-complete-mls"
                          data-url="{{ route('milestones.complete', $m) }}"
                          title="Mark Completed">
                    <i data-lucide="check" class="me-1"></i>Complete
                  </button>
                @endif
                <button type="button"
                        class="btn btn-sm btn-light border btn-edit-mls"
                        data-milestone='@json($m)'
                        title="Edit">
                  <i data-lucide="pencil"></i>
                </button>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-mls"
                        data-url="{{ route('milestones.destroy', $m) }}"
                        data-name="{{ $m->title }}"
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
    <div class="erp-empty-icon"><i data-lucide="flag"></i></div>
    <div class="fw-semibold text-dark mb-1">No milestones found</div>
    <div class="small text-muted mb-3">Convert a Quotation to Project or add a milestone to track delivery phases.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyAddMlsBtn">
      <i data-lucide="plus" class="me-1"></i>Add Milestone
    </button>
  </div>
@endif
