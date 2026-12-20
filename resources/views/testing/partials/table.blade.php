@if($tests->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Test ID</th>
          <th>Issue / Test Case &amp; Project</th>
          <th>Type &amp; Severity</th>
          <th>Screenshot</th>
          <th>Tested Date</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($tests as $t)
          @php
            $sevBadge = match($t->severity) {
              'Critical', 'High' => 'bg-soft-danger text-danger',
              'Medium' => 'bg-soft-warning text-warning',
              default => 'bg-soft-info text-info',
            };
          @endphp
          <tr>
            <td><span class="fw-semibold text-primary font-monospace">{{ $t->code }}</span></td>
            <td>
              <div class="fw-medium text-dark">{{ $t->title }}</div>
              <div class="small text-muted">
                {{ $t->project?->name ?: '—' }}@if($t->module) &bull; {{ $t->module->name }}@endif
              </div>
              @if($t->actual_result)
                <div class="small text-muted text-truncate" style="max-width:260px;" title="{{ $t->actual_result }}">{{ $t->actual_result }}</div>
              @endif
            </td>
            <td>
              <span class="badge bg-light text-dark border me-1">{{ $t->test_type }}</span>
              <span class="badge {{ $sevBadge }}">{{ $t->severity }}</span>
            </td>
            <td>
              @if($t->image_path)
                <button type="button"
                        class="btn p-0 border rounded-2 overflow-hidden btn-view-screenshot"
                        data-src="{{ asset($t->image_path) }}"
                        data-title="{{ $t->code }} — {{ $t->title }}"
                        title="View Screenshot">
                  <img src="{{ asset($t->image_path) }}" alt="Screenshot" style="width:42px;height:42px;object-fit:cover;display:block;">
                </button>
              @else
                <span class="small text-muted">—</span>
              @endif
            </td>
            <td class="small text-muted">{{ $t->tested_date ?: '—' }}</td>
            <td>
              <select class="form-select form-select-sm test-status-select"
                      data-url="{{ route('testing.status', $t) }}"
                      style="width:132px;">
                @foreach(['Pending','In Testing','Passed','Failed','Blocked'] as $st)
                  <option value="{{ $st }}" {{ $t->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button type="button"
                        class="btn btn-sm btn-light border btn-edit-test"
                        data-test='@json($t)'
                        title="Edit">
                  <i data-lucide="pencil"></i>
                </button>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-test"
                        data-url="{{ route('testing.destroy', $t) }}"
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
  <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination">
    <span class="small text-muted">Showing {{ $tests->firstItem() }}–{{ $tests->lastItem() }} of {{ $tests->total() }}</span>
    {{ $tests->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="flask-conical"></i></div>
    <div class="fw-semibold text-dark mb-1">No issues or test cases found</div>
    <div class="small text-muted mb-3">Log QA issues, test cases, and screenshots for your project modules.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyAddTestBtn">
      <i data-lucide="plus" class="me-1"></i>Add Issue / Test
    </button>
  </div>
@endif
