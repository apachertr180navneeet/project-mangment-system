@extends('layouts.app')

@section('title', 'Project Milestones')
@section('breadcrumb', 'Delivery / Milestones')

@section('content')
  @php use App\Support\ErpHelper; @endphp

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Project Milestones</h4>
      <div class="small text-muted">Track delivery phases, billing amounts, and linked modules across projects.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('modules.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="layers" class="me-1"></i>Project Modules
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddMls">
        <i data-lucide="plus" class="me-1"></i>Add Milestone
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Milestones</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="flag"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Pending</div><div class="kpi-value text-warning" id="statPending">{{ $stats['pending'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Completed</div><div class="kpi-value text-success" id="statCompleted">{{ $stats['completed'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Milestone Value</div><div class="kpi-value text-primary" id="statAmount">{{ ErpHelper::inr($stats['amount']) }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="indian-rupee"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" value="{{ request('q') }}" class="form-control form-control-sm" style="width:210px;" placeholder="Search milestone, code...">
        <select id="filterProject" class="form-select form-select-sm" style="width:210px;">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Status</option>
          <option value="Pending">Pending</option>
          <option value="Completed">Completed</option>
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="milestonesTableWrap">
      @include('milestones.partials.table', ['milestones' => $milestones])
    </div>
  </div>

  <!-- Add / Edit Milestone Modal -->
  <div class="modal fade" id="mlsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;"><i data-lucide="flag"></i></span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="mlsModalTitle">Add Milestone</h6>
              <div class="text-muted" style="font-size:0.74rem;">Define delivery phase, due date, and billing value.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="mlsForm" novalidate>
          <div class="modal-body">
            <div id="mlsFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="mMlsId">

            <div class="mb-3">
              <label class="form-label">Project <span class="text-danger">*</span></label>
              <select id="mProjectId" name="project_id" class="form-select" required>
                <option value="">-- Select Project --</option>
                @foreach($projects as $p)
                  <option value="{{ $p->id }}">{{ $p->code }} — {{ $p->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Milestone Title <span class="text-danger">*</span></label>
              <input type="text" id="mTitle" name="title" class="form-control" placeholder="e.g. Phase 1 UAT Sign-off" required>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Due Date <span class="text-danger">*</span></label>
                <input type="date" id="mDueDate" name="due_date" class="form-control" value="{{ now()->addDays(15)->toDateString() }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Amount (INR) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted fw-semibold">₹</span>
                  <input type="number" id="mAmount" name="amount" class="form-control" value="50000" min="0" required>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">
              <i data-lucide="check" class="me-1"></i>Save Milestone
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const mlsModal = new bootstrap.Modal(document.getElementById('mlsModal'));
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function formatInr(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  async function reloadMilestones() {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const url = new URL("{{ route('milestones.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const pid = document.getElementById('filterProject').value;
    const st = document.getElementById('filterStatus').value;
    if (q) url.searchParams.set('q', q);
    if (pid) url.searchParams.set('project_id', pid);
    if (st) url.searchParams.set('status', st);

    const res = await fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('milestonesTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statPending').textContent = data.stats.pending;
      document.getElementById('statCompleted').textContent = data.stats.completed;
      document.getElementById('statAmount').textContent = formatInr(data.stats.amount);
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const validator = $('#mlsForm').validate({
    rules: {
      project_id: { required: true },
      title: { required: true, minlength: 2 },
      due_date: { required: true },
      amount: { required: true, number: true, min: 0 }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function openAddModal() {
    document.getElementById('mlsModalTitle').textContent = 'Add Milestone';
    document.getElementById('mlsFormError').classList.add('d-none');
    document.getElementById('mlsForm').reset();
    validator.resetForm();
    $('#mlsForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mMlsId').value = '';
    document.getElementById('mDueDate').value = new Date(Date.now() + 15 * 86400000).toISOString().slice(0, 10);
    document.getElementById('mAmount').value = 50000;
    mlsModal.show();
  }

  function openEditModal(ms) {
    document.getElementById('mlsModalTitle').textContent = `Edit Milestone: ${ms.code}`;
    document.getElementById('mlsFormError').classList.add('d-none');
    validator.resetForm();
    $('#mlsForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mMlsId').value = ms.id;
    document.getElementById('mProjectId').value = ms.project_id;
    document.getElementById('mTitle').value = ms.title || '';
    document.getElementById('mDueDate').value = ms.due_date || '';
    document.getElementById('mAmount').value = ms.amount || 0;
    mlsModal.show();
  }

  document.getElementById('btnOpenAddMls').addEventListener('click', openAddModal);

  document.getElementById('mlsForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;

    const id = document.getElementById('mMlsId').value;
    const url = id ? `{{ url('milestones') }}/${id}` : "{{ route('milestones.store') }}";
    const formData = new FormData(this);
    if (id) formData.append('_method', 'PUT');

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: formData
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('mlsFormError');
      err.textContent = data.message || 'Unable to save milestone.';
      err.classList.remove('d-none');
      return;
    }

    mlsModal.hide();
    toast(data.message);
    await reloadMilestones();
  });

  document.getElementById('milestonesTableWrap').addEventListener('click', async function (e) {
    if (e.target.closest('#emptyAddMlsBtn')) {
      openAddModal();
      return;
    }

    const editBtn = e.target.closest('.btn-edit-mls');
    if (editBtn) {
      openEditModal(JSON.parse(editBtn.dataset.milestone));
      return;
    }

    const completeBtn = e.target.closest('.btn-complete-mls');
    if (completeBtn) {
      const res = await fetch(completeBtn.dataset.url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      await reloadMilestones();
      return;
    }

    const delBtn = e.target.closest('.btn-delete-mls');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Milestone?',
        text: `Remove "${delBtn.dataset.name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        confirmButtonText: 'Delete'
      });
      if (!result.isConfirmed) return;

      const res = await fetch(delBtn.dataset.url, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      await reloadMilestones();
    }
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(reloadMilestones, 250);
  });
  document.getElementById('filterProject').addEventListener('change', reloadMilestones);
  document.getElementById('filterStatus').addEventListener('change', reloadMilestones);
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterProject').value = '';
    document.getElementById('filterStatus').value = '';
    reloadMilestones();
  });
})();
</script>
@endpush
