@php
  use App\Support\ErpHelper;
  $today = now()->toDateString();
@endphp

@if($leads->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>Next Follow-up</th>
          <th>Lead</th>
          <th>Client &amp; Company</th>
          <th>Last Conversation / Meeting</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($leads as $l)
          @php
            $isOverdue = $l->follow_up_date && $l->follow_up_date < $today;
            $isToday = $l->follow_up_date && $l->follow_up_date === $today;
            $latestLog = $l->followups->first();
            $logCount = $l->followups->count();
          @endphp
          <tr>
            <td>
              @if($l->follow_up_date)
                <div class="d-flex align-items-center gap-2">
                  <span class="badge {{ $isOverdue ? 'bg-soft-danger text-danger' : ($isToday ? 'bg-soft-warning text-warning' : 'bg-soft-info text-info') }}">
                    {{ $isOverdue ? 'Overdue' : ($isToday ? 'Due Today' : 'Upcoming') }}
                  </span>
                  <span class="fw-semibold text-dark small">{{ \Carbon\Carbon::parse($l->follow_up_date)->format('d M Y') }}</span>
                </div>
              @else
                <span class="badge bg-light text-muted border">Not scheduled</span>
              @endif
            </td>
            <td>
              <a href="{{ route('leads.show', $l) }}" class="fw-semibold">{{ $l->lead_code }}</a>
              <div class="small text-muted">{{ $l->lead_date }}</div>
            </td>
            <td>
              <div class="fw-medium">{{ $l->company }}</div>
              <div class="small text-muted">{{ $l->client_name }} &bull; {{ $l->mobile }}</div>
            </td>
            <td style="max-width:260px;">
              @if($latestLog)
                <div class="d-flex align-items-center gap-1 mb-1">
                  <span class="badge bg-soft-primary text-primary">{{ $latestLog->interaction_type }}</span>
                  @if($latestLog->outcome)
                    <span class="badge bg-light text-dark border">{{ $latestLog->outcome }}</span>
                  @endif
                  <span class="small text-muted ms-1">({{ $logCount }})</span>
                </div>
                <div class="small text-muted text-truncate" title="{{ $latestLog->summary }}">{{ $latestLog->summary ?: '—' }}</div>
              @else
                <div class="small text-muted text-truncate" title="{{ $l->notes }}">{{ $l->notes ?: 'No conversation logged yet' }}</div>
              @endif
            </td>
            <td>{!! ErpHelper::badge($l->status) !!}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button type="button"
                        class="btn btn-sm btn-outline-primary btn-schedule-followup"
                        data-lead='@json($l)'
                        title="Log Conversation & Schedule Follow-up">
                  <i data-lucide="calendar-plus" class="me-1"></i>Log / Schedule
                </button>
                <a href="{{ ErpHelper::whatsappUrl($l->whatsapp ?: $l->mobile, 'Hi ' . $l->client_name . ', following up regarding ' . ($l->category ?: 'your inquiry')) }}"
                   target="_blank"
                   class="btn btn-sm btn-light border text-success"
                   title="WhatsApp">
                  <i data-lucide="message-circle"></i>
                </a>
                <a href="{{ route('leads.show', $l) }}" class="btn btn-sm btn-light border" title="Open Lead">
                  <i data-lucide="eye"></i>
                </a>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="calendar-check"></i></div>
    <div class="fw-semibold text-dark mb-1">No follow-ups in this view</div>
    <div class="small text-muted mb-3">Log a conversation or schedule a follow-up for any open lead.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyScheduleBtn">
      <i data-lucide="calendar-plus" class="me-1"></i>Log Follow-up
    </button>
  </div>
@endif
