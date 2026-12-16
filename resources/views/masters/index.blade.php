@extends('layouts.app')

@section('title', 'Masters')
@section('breadcrumb', 'CRM / Masters')

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Master Data</h4>
      <div class="small text-muted">Manage dynamic dropdown options for Project Categories and Lead Sources.</div>
    </div>
  </div>

  <ul class="nav nav-tabs mb-3">
    <li class="nav-item">
      <a class="nav-link {{ $type === 'category' ? 'active' : '' }}" href="{{ route('masters.index', ['type' => 'category']) }}">Project Categories</a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $type === 'source' ? 'active' : '' }}" href="{{ route('masters.index', ['type' => 'source']) }}">Lead Sources</a>
    </li>
  </ul>

  <div class="erp-card mb-3">
    <div class="erp-card-body">
      <form id="masterAddForm" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="col-md-6">
          <label class="form-label">Add New {{ $type === 'category' ? 'Project Category' : 'Lead Source' }} <span class="text-danger">*</span></label>
          <input type="text" name="name" id="masterNameInput" class="form-control" placeholder="e.g. {{ $type === 'category' ? 'Company Website Development' : 'Website' }}" required>
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-primary"><i data-lucide="plus" class="me-1"></i>Add Item</button>
        </div>
      </form>
    </div>
  </div>

  <div class="erp-card">
    <div class="erp-card-header">
      <h6 class="erp-card-title">{{ $type === 'category' ? 'Project Categories' : 'Lead Sources' }}</h6>
      <span id="masterLoader" class="small text-primary d-none">Updating...</span>
    </div>
    <div id="masterTableWrap">
      @include('masters.partials.table', ['items' => $items])
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const currentType = "{{ $type }}";

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000 });
  }

  async function reloadMasters() {
    document.getElementById('masterLoader').classList.remove('d-none');
    const res = await fetch(`{{ route('masters.index') }}?type=${currentType}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();
    document.getElementById('masterTableWrap').innerHTML = data.tableHtml;
    if (window.lucide) lucide.createIcons();
    document.getElementById('masterLoader').classList.add('d-none');
  }

  document.getElementById('masterAddForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;
    const res = await fetch("{{ route('masters.store') }}", {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: new FormData(this)
    });
    const data = await res.json();
    if (res.ok) {
      this.reset();
      toast(data.message);
      reloadMasters();
    }
  });

  document.getElementById('masterTableWrap').addEventListener('change', async function (e) {
    const sw = e.target.closest('.btn-toggle-master');
    if (!sw) return;
    const res = await fetch(sw.dataset.url, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ is_active: sw.checked })
    });
    const data = await res.json();
    toast(data.message);
    reloadMasters();
  });

  document.getElementById('masterTableWrap').addEventListener('click', async function (e) {
    const editBtn = e.target.closest('.btn-edit-master');
    if (editBtn) {
      const { value: newName } = await Swal.fire({
        title: 'Edit Master Item',
        input: 'text',
        inputValue: editBtn.dataset.name,
        showCancelButton: true,
        inputValidator: (v) => !v ? 'Name is required' : null
      });
      if (!newName) return;
      const res = await fetch(`{{ url('masters') }}/${editBtn.dataset.id}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ name: newName })
      });
      const data = await res.json();
      toast(data.message);
      reloadMasters();
      return;
    }

    const delBtn = e.target.closest('.btn-delete-master');
    if (delBtn) {
      const confirmRes = await Swal.fire({
        title: 'Delete Item?',
        text: `Remove "${delBtn.dataset.name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        confirmButtonText: 'Delete'
      });
      if (!confirmRes.isConfirmed) return;
      const res = await fetch(delBtn.dataset.url, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      reloadMasters();
    }
  });
})();
</script>
@endpush
