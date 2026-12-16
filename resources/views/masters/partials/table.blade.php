@if($items->count())
  <div class="table-responsive">
    <table class="table table-erp">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $idx => $item)
          <tr>
            <td class="text-muted">{{ $idx + 1 }}</td>
            <td class="fw-medium">{{ $item->name }}</td>
            <td>
              <div class="form-check form-switch mb-0">
                <input class="form-check-input btn-toggle-master"
                       type="checkbox"
                       data-url="{{ route('masters.update', $item) }}"
                       {{ $item->is_active ? 'checked' : '' }}>
                <span class="small ms-1 {{ $item->is_active ? 'text-success' : 'text-muted' }}">
                  {{ $item->is_active ? 'Active' : 'Inactive' }}
                </span>
              </div>
            </td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-light border btn-edit-master"
                      data-id="{{ $item->id }}" data-name="{{ $item->name }}" title="Edit">
                <i data-lucide="pencil"></i>
              </button>
              <button type="button" class="btn btn-sm btn-light border text-danger btn-delete-master"
                      data-url="{{ route('masters.destroy', $item) }}" data-name="{{ $item->name }}" title="Delete">
                <i data-lucide="trash-2"></i>
              </button>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@else
  <div class="erp-empty-state">
    <div class="erp-empty-icon"><i data-lucide="layers"></i></div>
    <div class="fw-semibold text-dark mb-1">No items in this master</div>
    <div class="small text-muted mb-3">Add your first item above to populate dropdowns across the ERP.</div>
  </div>
@endif
