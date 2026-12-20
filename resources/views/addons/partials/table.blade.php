@php use App\Support\ErpHelper; @endphp

@if($addons->count())
  <div class="table-responsive">
    <table class="table table-erp mb-0">
      <thead>
        <tr>
          <th>Code</th>
          <th>Add-on &amp; Project</th>
          <th>Module</th>
          <th>Timeline Ext.</th>
          <th>Pricing</th>
          <th>Date</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($addons as $a)
          <tr>
            <td><span class="fw-semibold text-primary font-monospace">{{ $a->code }}</span></td>
            <td>
              <div class="fw-medium text-dark">{{ $a->title }}</div>
              <div class="small text-muted">{{ $a->project?->name ?: '—' }}</div>
            </td>
            <td>
              @if($a->module)
                <span class="badge bg-soft-warning text-warning me-1">Add-on</span>
                <a href="{{ route('modules.edit', $a->module) }}" class="small fw-medium text-decoration-none">{{ $a->module->code }}</a>
              @else
                <span class="small text-muted">—</span>
              @endif
            </td>
            <td>
              @if($a->extra_days > 0)
                <span class="badge bg-soft-info text-info">+{{ $a->extra_days }} days</span>
              @else
                <span class="small text-muted">No change</span>
              @endif
            </td>
            <td class="fw-semibold text-dark">{{ ErpHelper::inr($a->amount) }}</td>
            <td class="small text-muted">{{ $a->addon_date }}</td>
            <td>
              <select class="form-select form-select-sm addon-status-select"
                      data-url="{{ route('addons.status', $a) }}"
                      style="width:130px;">
                @foreach(['Proposed','Approved','In Progress','Completed','Rejected'] as $st)
                  <option value="{{ $st }}" {{ $a->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button type="button"
                        class="btn btn-sm btn-light border btn-edit-addon"
                        data-addon='@json($a)'
                        title="Edit">
                  <i data-lucide="pencil"></i>
                </button>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-addon"
                        data-url="{{ route('addons.destroy', $a) }}"
                        data-name="{{ $a->title }}"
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
    <span class="small text-muted">Showing {{ $addons->firstItem() }}–{{ $addons->lastItem() }} of {{ $addons->total() }}</span>
    {{ $addons->links() }}
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="sparkles"></i></div>
    <div class="fw-semibold text-dark mb-1">No project add-ons yet</div>
    <div class="small text-muted mb-3">Log extra scope/features to update project pricing, extend delivery timeline, and add modules with an Add-on tag.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyAddAddonBtn">
      <i data-lucide="plus" class="me-1"></i>Add Project Add-on
    </button>
  </div>
@endif
