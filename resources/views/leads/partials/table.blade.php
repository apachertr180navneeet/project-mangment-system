@php use App\Support\ErpHelper; @endphp

@if($leads->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>Lead ID</th>
          <th>Client &amp; Company</th>
          <th>Category &amp; Source</th>
          <th>Budget</th>
          <th>Follow-up</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($leads as $l)
          <tr>
            <td>
              <a href="{{ route('leads.show', $l) }}" class="fw-semibold">{{ $l->lead_code }}</a>
              <div class="small text-muted">{{ $l->lead_date }}</div>
            </td>
            <td>
              <div class="fw-medium">{{ $l->company }}</div>
              <div class="small text-muted">{{ $l->client_name }} &bull; {{ $l->mobile }}</div>
            </td>
            <td>
              <div>{{ $l->category }}</div>
              <div class="small text-muted">{{ $l->source }}</div>
            </td>
            <td class="fw-semibold">{{ ErpHelper::inr($l->budget) }}</td>
            <td class="text-muted">{{ $l->follow_up_date ?: '-' }}</td>
            <td>
              <select class="form-select form-select-sm lead-status-select"
                      data-url="{{ route('leads.status', $l) }}"
                      style="width:142px;">
                @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
                  <option value="{{ $st }}" {{ $l->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('leads.show', $l) }}" class="btn btn-sm btn-light border" title="View">
                  <i data-lucide="eye"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border btn-edit-lead"
                        data-lead='@json($l)'
                        title="Edit">
                  <i data-lucide="pencil"></i>
                </button>
                <a href="{{ ErpHelper::whatsappUrl($l->whatsapp ?: $l->mobile, 'Hello ' . $l->client_name . ', following up regarding ' . $l->category) }}"
                   target="_blank"
                   class="btn btn-sm btn-light border text-success"
                   title="WhatsApp">
                  <i data-lucide="message-circle"></i>
                </a>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-lead"
                        data-url="{{ route('leads.destroy', $l) }}"
                        data-name="{{ $l->company }}"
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
    <span class="small text-muted">Showing {{ $leads->firstItem() }}–{{ $leads->lastItem() }} of {{ $leads->total() }}</span>
    {{ $leads->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="user-plus"></i></div>
    <div class="fw-semibold text-dark mb-1">No leads found</div>
    <div class="small text-muted mb-3">Add your first lead or adjust your search filters.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyAddLeadBtn">
      <i data-lucide="plus" class="me-1"></i>Add Lead
    </button>
  </div>
@endif
