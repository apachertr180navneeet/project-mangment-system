@extends('layouts.app')

@section('title', 'Client Feedback')
@section('breadcrumb', 'Delivery / Client Feedback')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Client Feedback &amp; UAT</h4>
      <div class="small text-muted">Capture client review comments, ratings, and action items for delivered modules.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('testing.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="flask-conical" class="me-1"></i>QA &amp; Testing
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddFb">
        <i data-lucide="plus" class="me-1"></i>Add Feedback
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Feedback</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="message-square-heart"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Open / In Review</div><div class="kpi-value text-warning" id="statOpen">{{ $stats['open'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Resolved / Approved</div><div class="kpi-value text-success" id="statResolved">{{ $stats['resolved'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Average Rating</div><div class="kpi-value text-primary" id="statRating">{{ $stats['avg_rating'] }} ★</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="star"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" class="form-control form-control-sm" style="width:200px;" placeholder="Search feedback or code...">
        <select id="filterProject" class="form-select form-select-sm" style="width:190px;">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <select id="filterCategory" class="form-select form-select-sm" style="width:150px;">
          <option value="">All Categories</option>
          @foreach(['UI/UX','Feature Request','Bug Report','Performance','UAT Approval','General'] as $cat)
            <option value="{{ $cat }}">{{ $cat }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:135px;">
          <option value="">All Status</option>
          @foreach(['Open','In Review','Resolved','Approved'] as $st)
            <option value="{{ $st }}">{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="feedbackTableWrap">
      @include('feedback.partials.table', ['feedbacks' => $feedbacks])
    </div>
  </div>

  <!-- Add / Edit Feedback Modal -->
  <div class="modal fade" id="fbModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;"><i data-lucide="message-square-heart"></i></span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="fbModalTitle">Add Client Feedback</h6>
              <div class="text-muted" style="font-size:0.74rem;">Log client comments, rating, and resolution status.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="fbForm" novalidate>
          <div class="modal-body">
            <div id="fbFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="mFbId">

            <div class="modal-section-title">Project &amp; Classification</div>
            <div class="row g-3 mb-3">
              <div class="col-12">
                <label class="form-label">Feedback Title <span class="text-danger">*</span></label>
                <input type="text" id="mTitle" name="title" class="form-control" placeholder="e.g. Dashboard layout approved with minor font tweak" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Project <span class="text-danger">*</span></label>
                <select id="mProjectId" name="project_id" class="form-select" required>
                  <option value="">-- Select Project --</option>
                  @foreach($projects as $p)
                    <option value="{{ $p->id }}">{{ $p->code }} — {{ $p->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Module <span class="text-muted fw-normal">(Optional)</span></label>
                <select id="mModuleId" name="project_module_id" class="form-select">
                  <option value="">-- Optional --</option>
                  @foreach($modules as $m)
                    <option value="{{ $m->id }}" data-project-id="{{ $m->project_id }}">{{ $m->code }} — {{ $m->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Category</label>
                <select id="mCategory" name="category" class="form-select">
                  @foreach(['UI/UX','Feature Request','Bug Report','Performance','UAT Approval','General'] as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Rating (1–5)</label>
                <select id="mRating" name="rating" class="form-select">
                  <option value="5">5 ★ — Excellent</option>
                  <option value="4">4 ★ — Good</option>
                  <option value="3">3 ★ — Average</option>
                  <option value="2">2 ★ — Needs Work</option>
                  <option value="1">1 ★ — Critical Issue</option>
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Feedback Date <span class="text-danger">*</span></label>
                <input type="date" id="mDate" name="feedback_date" class="form-control" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Status</label>
                <select id="mStatus" name="status" class="form-select">
                  @foreach(['Open','In Review','Resolved','Approved'] as $st)
                    <option value="{{ $st }}">{{ $st }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="modal-section-title">Client Remarks &amp; Resolution</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Client Comments <span class="text-danger">*</span></label>
                <textarea id="mComments" name="comments" class="form-control" rows="3" placeholder="Exact client feedback or requested changes..." required></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Action Taken / Notes</label>
                <textarea id="mActionTaken" name="action_taken" class="form-control" rows="3" placeholder="How our team addressed or resolved this..."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">
              <i data-lucide="check" class="me-1"></i>Save Feedback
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
  const fbModal = new bootstrap.Modal(document.getElementById('fbModal'));
  let currentUrl = "{{ route('feedback.index') }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  function filterModules() {
    const pid = document.getElementById('mProjectId').value;
    const modSelect = document.getElementById('mModuleId');
    let valid = false;
    Array.from(modSelect.options).forEach((opt) => {
      if (!opt.value) { opt.hidden = false; return; }
      const match = !pid || opt.dataset.projectId === pid;
      opt.hidden = !match;
      if (match && opt.selected) valid = true;
    });
    if (!valid) modSelect.value = '';
  }

  document.getElementById('mProjectId').addEventListener('change', filterModules);

  async function reloadFeedback(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('feedback.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const pid = document.getElementById('filterProject').value;
    const cat = document.getElementById('filterCategory').value;
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (pid) targetUrl.searchParams.set('project_id', pid); else targetUrl.searchParams.delete('project_id');
    if (cat) targetUrl.searchParams.set('category', cat); else targetUrl.searchParams.delete('category');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('feedbackTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statOpen').textContent = data.stats.open;
      document.getElementById('statResolved').textContent = data.stats.resolved;
      document.getElementById('statRating').textContent = `${data.stats.avg_rating} ★`;
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const validator = $('#fbForm').validate({
    rules: {
      title: { required: true, minlength: 2 },
      project_id: { required: true },
      feedback_date: { required: true },
      comments: { required: true, minlength: 3 }
    }
  });

  function openAddModal() {
    document.getElementById('fbModalTitle').textContent = 'Add Client Feedback';
    document.getElementById('fbFormError').classList.add('d-none');
    document.getElementById('fbForm').reset();
    validator.resetForm();
    $('#fbForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mFbId').value = '';
    const activePid = document.getElementById('filterProject').value;
    if (activePid) document.getElementById('mProjectId').value = activePid;
    document.getElementById('mDate').value = new Date().toISOString().slice(0, 10);
    document.getElementById('mRating').value = '5';
    filterModules();
    fbModal.show();
  }

  function openEditModal(fb) {
    document.getElementById('fbModalTitle').textContent = `Edit Feedback: ${fb.code}`;
    document.getElementById('fbFormError').classList.add('d-none');
    validator.resetForm();
    $('#fbForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mFbId').value = fb.id;
    document.getElementById('mTitle').value = fb.title || '';
    document.getElementById('mProjectId').value = fb.project_id;
    filterModules();
    document.getElementById('mModuleId').value = fb.project_module_id || '';
    document.getElementById('mCategory').value = fb.category || 'UI/UX';
    document.getElementById('mRating').value = fb.rating || 5;
    document.getElementById('mDate').value = fb.feedback_date || '';
    document.getElementById('mStatus').value = fb.status || 'Open';
    document.getElementById('mComments').value = fb.comments || '';
    document.getElementById('mActionTaken').value = fb.action_taken || '';
    fbModal.show();
  }

  document.getElementById('btnOpenAddFb').addEventListener('click', openAddModal);

  document.getElementById('fbForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;

    const id = document.getElementById('mFbId').value;
    const url = id ? `{{ url('feedback') }}/${id}` : "{{ route('feedback.store') }}";
    const formData = new FormData(this);
    if (id) formData.append('_method', 'PUT');

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: formData
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('fbFormError');
      err.textContent = data.message || 'Unable to save feedback.';
      err.classList.remove('d-none');
      return;
    }

    fbModal.hide();
    toast(data.message);
    await reloadFeedback(currentUrl);
  });

  document.getElementById('feedbackTableWrap').addEventListener('click', async function (e) {
    if (e.target.closest('#emptyAddFbBtn')) { openAddModal(); return; }

    const editBtn = e.target.closest('.btn-edit-fb');
    if (editBtn) { openEditModal(JSON.parse(editBtn.dataset.feedback)); return; }

    const delBtn = e.target.closest('.btn-delete-fb');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Feedback?',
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
      await reloadFeedback(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) { e.preventDefault(); await reloadFeedback(pageLink.href); }
  });

  document.getElementById('feedbackTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.fb-status-select');
    if (!sel) return;
    const res = await fetch(sel.dataset.url, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ status: sel.value })
    });
    const data = await res.json();
    toast(data.message);
    await reloadFeedback(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadFeedback(), 250);
  });
  ['filterProject', 'filterCategory', 'filterStatus'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => reloadFeedback());
  });
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterProject').value = '';
    document.getElementById('filterCategory').value = '';
    document.getElementById('filterStatus').value = '';
    reloadFeedback();
  });
})();
</script>
@endpush
