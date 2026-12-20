@if($feedbacks->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Code</th>
          <th>Feedback &amp; Project</th>
          <th>Category</th>
          <th>Rating</th>
          <th>Date</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($feedbacks as $fb)
          <tr>
            <td><span class="fw-semibold text-primary font-monospace">{{ $fb->code }}</span></td>
            <td style="max-width:300px;">
              <div class="fw-medium text-dark">{{ $fb->title }}</div>
              <div class="small text-muted">
                {{ $fb->project?->name ?: '—' }}@if($fb->client) &bull; {{ $fb->client->company }}@endif
              </div>
              <div class="small text-muted text-truncate" title="{{ $fb->comments }}">{{ $fb->comments }}</div>
            </td>
            <td><span class="badge bg-light text-dark border">{{ $fb->category }}</span></td>
            <td>
              <span class="text-warning fw-semibold small">
                @for($i = 1; $i <= 5; $i++)
                  {{ $i <= $fb->rating ? '★' : '☆' }}
                @endfor
              </span>
              <span class="small text-muted ms-1">({{ $fb->rating }}/5)</span>
            </td>
            <td class="small text-muted">{{ $fb->feedback_date }}</td>
            <td>
              <select class="form-select form-select-sm fb-status-select"
                      data-url="{{ route('feedback.status', $fb) }}"
                      style="width:128px;">
                @foreach(['Open','In Review','Resolved','Approved'] as $st)
                  <option value="{{ $st }}" {{ $fb->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button type="button"
                        class="btn btn-sm btn-light border btn-edit-fb"
                        data-feedback='@json($fb)'
                        title="Edit">
                  <i data-lucide="pencil"></i>
                </button>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-fb"
                        data-url="{{ route('feedback.destroy', $fb) }}"
                        data-name="{{ $fb->title }}"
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
    <span class="small text-muted">Showing {{ $feedbacks->firstItem() }}–{{ $feedbacks->lastItem() }} of {{ $feedbacks->total() }}</span>
    {{ $feedbacks->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="message-square-heart"></i></div>
    <div class="fw-semibold text-dark mb-1">No client feedback logged yet</div>
    <div class="small text-muted mb-3">Record UAT reviews, change requests, and client satisfaction ratings per project.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyAddFbBtn">
      <i data-lucide="plus" class="me-1"></i>Add Feedback
    </button>
  </div>
@endif
