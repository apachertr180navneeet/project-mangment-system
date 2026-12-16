@if($items->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th style="width:60px;">#</th>
          <th>Name</th>
          <th>Status</th>
          <th>Updated</th>
          <th class="text-end" style="width:120px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $idx => $item)
          <tr>
            <td class="text-muted">{{ $idx + 1 }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="kpi-icon {{ $item->type === 'category' ? 'bg-soft-primary' : 'bg-soft-info' }}" style="width:28px;height:28px;border-radius:7px;">
                  <i data-lucide="{{ $item->type === 'category' ? 'folder-kanban' : 'share-2' }}" style="width:14px;height:14px;"></i>
                </span>
                <span class="fw-medium text-dark">{{ $item->name }}</span>
              </div>
            </td>
            <td>
              <div class="d-inline-flex align-items-center gap-2">
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input btn-toggle-master"
                         type="checkbox"
                         role="switch"
                         data-url="{{ route('masters.update', $item) }}"
                         {{ $item->is_active ? 'checked' : '' }}>
                </div>
                <span class="badge {{ $item->is_active ? 'bg-soft-success text-success' : 'bg-light text-muted border' }}">
                  {{ $item->is_active ? 'Active' : 'Inactive' }}
                </span>
              </div>
            </td>
            <td class="text-muted small">{{ $item->updated_at?->format('d M Y') ?? '-' }}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button type="button"
                        class="btn btn-sm btn-light border btn-edit-master"
                        data-master='@json($item)'
                        title="Edit">
                  <i data-lucide="pencil"></i>
                </button>
                <button type="button"
                        class="btn btn-sm btn-light border text-danger btn-delete-master"
                        data-url="{{ route('masters.destroy', $item) }}"
                        data-name="{{ $item->name }}"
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
    <div class="erp-empty-icon"><i data-lucide="layers"></i></div>
    <div class="fw-semibold text-dark mb-1">No {{ $type === 'category' ? 'project categories' : 'lead sources' }} found</div>
    <div class="small text-muted mb-3">Add an item to populate dropdowns in Leads and CRM forms.</div>
    <button type="button" class="btn btn-sm btn-primary" id="emptyAddMasterBtn">
      <i data-lucide="plus" class="me-1"></i>Add {{ $type === 'category' ? 'Category' : 'Source' }}
    </button>
  </div>
@endif
