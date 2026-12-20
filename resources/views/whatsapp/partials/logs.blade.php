@forelse($logs as $l)
    <div class="wa-log-item p-3 border-bottom d-flex align-items-start justify-content-between gap-3">
        <div class="min-w-0 flex-grow-1">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="fw-semibold text-dark">{{ $l->client->company ?? ($l->client->name ?? 'Client') }}</span>
                <span class="badge bg-soft-success text-success">{{ $l->template_name }}</span>
                @if($l->phone)
                    <span class="text-muted small font-monospace">{{ $l->phone }}</span>
                @endif
            </div>
            <p class="text-secondary small mb-1" style="white-space: pre-line; line-height: 1.5;">{{ $l->message }}</p>
            <div class="text-muted" style="font-size: 11px;">
                <i data-lucide="clock" style="width: 11px; height: 11px;" class="me-1"></i>
                {{ $l->created_at?->format('d M Y, h:i A') ?? $l->created_at }}
            </div>
        </div>
        <button type="button"
                class="btn btn-sm btn-light text-danger border-0 px-2 py-1 btn-delete-log flex-shrink-0"
                data-url="{{ route('whatsapp.log.destroy', $l) }}"
                title="Remove log">
            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
        </button>
    </div>
@empty
    <div class="erp-empty-state py-5 text-center">
        <div class="erp-empty-icon mx-auto mb-3 bg-soft-success text-success">
            <i data-lucide="message-circle" style="width: 24px; height: 24px;"></i>
        </div>
        <h6 class="fw-semibold text-dark mb-1">No WhatsApp messages logged yet</h6>
        <p class="text-muted small mb-0">Compose a client update on the left and log it to build your communication audit trail.</p>
    </div>
@endforelse
