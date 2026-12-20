<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Code</th>
                <th>Reminder</th>
                <th>Category</th>
                <th>Related To</th>
                <th>Due Date &amp; Time</th>
                <th>Status</th>
                <th class="text-end" style="width: 190px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reminders as $r)
                @php
                    $isOverdue = $r->status !== 'Completed' && $r->due_date < $today;
                    $isToday = $r->status !== 'Completed' && $r->due_date === $today;
                @endphp
                <tr>
                    <td class="font-monospace text-muted small">{{ $r->code }}</td>
                    <td class="fw-semibold text-dark">{{ $r->title }}</td>
                    <td>
                        <span class="badge bg-soft-primary text-primary">{{ $r->category }}</span>
                    </td>
                    <td class="text-secondary small">{{ $r->related ?: '—' }}</td>
                    <td>
                        <span class="fw-medium {{ $isOverdue ? 'text-danger' : ($isToday ? 'text-warning' : 'text-dark') }}">
                            {{ $r->due_date }}
                        </span>
                        @if($r->due_time)
                            <span class="text-muted small ms-1">{{ $r->due_time }}</span>
                        @endif
                    </td>
                    <td>
                        @if($r->status === 'Completed')
                            <span class="badge bg-soft-success text-success">Completed</span>
                        @elseif($isOverdue)
                            <span class="badge bg-soft-danger text-danger">Overdue</span>
                        @elseif($isToday)
                            <span class="badge bg-soft-warning text-warning">Due Today</span>
                        @else
                            <span class="badge bg-soft-info text-info">Upcoming</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            @if($r->status !== 'Completed')
                                <button type="button"
                                        class="btn btn-sm btn-soft-success text-success border btn-complete-rem"
                                        data-url="{{ route('reminders.complete', $r) }}"
                                        title="Mark Complete">
                                    <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                                </button>
                            @endif
                            <button type="button"
                                    class="btn btn-sm btn-light border btn-edit-rem"
                                    data-url="{{ route('reminders.update', $r) }}"
                                    data-title="{{ $r->title }}"
                                    data-category="{{ $r->category }}"
                                    data-due_date="{{ $r->due_date }}"
                                    data-due_time="{{ $r->due_time }}"
                                    data-related="{{ $r->related }}"
                                    data-status="{{ $r->status }}"
                                    title="Edit Reminder">
                                <i data-lucide="pencil" style="width: 14px; height: 14px;"></i>
                            </button>
                            <button type="button"
                                    class="btn btn-sm btn-light border text-danger btn-delete-rem"
                                    data-url="{{ route('reminders.destroy', $r) }}"
                                    data-title="{{ $r->title }}"
                                    title="Delete Reminder">
                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-0 border-0">
                        <div class="erp-empty-state py-5 text-center">
                            <div class="erp-empty-icon mx-auto mb-3 bg-soft-primary text-primary">
                                <i data-lucide="bell" style="width: 24px; height: 24px;"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">No reminders in this view</h6>
                            <p class="text-muted small mb-3">Schedule a payment follow-up, milestone check-in, or client call.</p>
                            <button type="button" class="btn btn-primary btn-sm btn-add-rem">
                                <i data-lucide="plus" style="width: 14px; height: 14px;" class="me-1"></i> Schedule Reminder
                            </button>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
