@php use App\Support\ErpHelper; @endphp

@if($clients->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>Client Code</th>
          <th>Company &amp; Contact</th>
          <th>Phone &amp; Email</th>
          <th>GSTIN</th>
          <th>Projects</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($clients as $c)
          <tr>
            <td>
              <a href="{{ route('clients.show', $c) }}" class="fw-semibold">{{ $c->code }}</a>
              <div class="small text-muted">{{ $c->type }}</div>
            </td>
            <td>
              <div class="fw-medium text-dark">{{ $c->company }}</div>
              <div class="small text-muted">{{ $c->name }}</div>
            </td>
            <td>
              <div>{{ $c->mobile }}</div>
              <div class="small text-muted">{{ $c->email ?: '—' }}</div>
            </td>
            <td>
              @if($c->gstin)
                <span class="badge bg-light text-dark border font-monospace">{{ $c->gstin }}</span>
              @else
                <span class="small text-muted">Unregistered</span>
              @endif
            </td>
            <td>
              <span class="badge bg-soft-primary text-primary">{{ $c->projects_count ?? 0 }}</span>
            </td>
            <td>
              <select class="form-select form-select-sm client-status-select"
                      data-url="{{ route('clients.status', $c) }}"
                      style="width:120px;">
                <option value="Active" {{ $c->status === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ $c->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('clients.show', $c) }}" class="btn btn-sm btn-light border" title="View Profile">
                  <i data-lucide="eye"></i>
                </a>
                <a href="{{ route('clients.edit', $c) }}" class="btn btn-sm btn-light border" title="Edit">
                  <i data-lucide="pencil"></i>
                </a>
                <a href="{{ ErpHelper::whatsappUrl($c->whatsapp ?: $c->mobile, 'Hello ' . $c->name . ' from GSG WebSoft Solutions.') }}"
                   target="_blank"
                   class="btn btn-sm btn-light border text-success"
                   title="WhatsApp">
                  <i data-lucide="message-circle"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-client"
                        data-url="{{ route('clients.destroy', $c) }}"
                        data-name="{{ $c->company }}"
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
    <span class="small text-muted">Showing {{ $clients->firstItem() }}–{{ $clients->lastItem() }} of {{ $clients->total() }}</span>
    {{ $clients->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="building-2"></i></div>
    <div class="fw-semibold text-dark mb-1">No clients found</div>
    <div class="small text-muted mb-3">Add your first client or adjust your search filters.</div>
    <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary">
      <i data-lucide="plus" class="me-1"></i>Add Client
    </a>
  </div>
@endif
