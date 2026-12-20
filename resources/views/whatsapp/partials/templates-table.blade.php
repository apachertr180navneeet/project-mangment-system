<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Template Name</th>
                <th>Category</th>
                <th>Message Preview</th>
                <th class="text-end" style="width: 140px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($templates as $t)
                <tr>
                    <td>
                        <div class="fw-semibold text-dark">{{ $t->name }}</div>
                        <div class="text-muted" style="font-size: 11px;">Updated {{ $t->updated_at?->diffForHumans() ?? 'recently' }}</div>
                    </td>
                    <td>
                        <span class="badge bg-soft-primary text-primary">{{ $t->category }}</span>
                    </td>
                    <td>
                        <div class="text-secondary small" style="max-width: 520px; white-space: pre-line;">{{ $t->body }}</div>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <button type="button"
                                    class="btn btn-sm btn-light border btn-edit-tpl"
                                    data-id="{{ $t->id }}"
                                    data-name="{{ $t->name }}"
                                    data-category="{{ $t->category }}"
                                    data-body="{{ $t->body }}"
                                    data-url="{{ route('whatsapp.templates.update', $t) }}"
                                    title="Edit Template">
                                <i data-lucide="pencil" style="width: 14px; height: 14px;"></i>
                            </button>
                            <button type="button"
                                    class="btn btn-sm btn-light border text-danger btn-delete-tpl"
                                    data-url="{{ route('whatsapp.templates.destroy', $t) }}"
                                    data-name="{{ $t->name }}"
                                    title="Delete Template">
                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-0 border-0">
                        <div class="erp-empty-state py-5 text-center">
                            <div class="erp-empty-icon mx-auto mb-3 bg-soft-primary text-primary">
                                <i data-lucide="file-text" style="width: 24px; height: 24px;"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">No WhatsApp templates found</h6>
                            <p class="text-muted small mb-3">Create reusable templates with dynamic placeholders like <code>{client_name}</code> and <code>{project_progress}</code>.</p>
                            <button type="button" class="btn btn-primary btn-sm btn-add-tpl">
                                <i data-lucide="plus" style="width: 14px; height: 14px;" class="me-1"></i> Create First Template
                            </button>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
