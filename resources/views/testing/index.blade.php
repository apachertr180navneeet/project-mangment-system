@extends('layouts.app')

@section('title', 'QA & Testing')
@section('breadcrumb', 'Delivery / QA & Testing')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">QA &amp; Testing</h4>
      <div class="small text-muted">Track functional, UI/UX, API, and UAT test cases across project modules.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('feedback.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="message-square-heart" class="me-1"></i>Client Feedback
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddTest">
        <i data-lucide="plus" class="me-1"></i>Add Issue / Test
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Total Test Cases</div><div class="kpi-value" id="statTotal">{{ $stats['total'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="flask-conical"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Passed</div><div class="kpi-value text-success" id="statPassed">{{ $stats['passed'] }}</div></div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Failed / Blocked</div><div class="kpi-value text-danger" id="statFailed">{{ $stats['failed'] }}</div></div>
          <div class="kpi-icon bg-soft-danger"><i data-lucide="x-circle"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Pending / In Testing</div><div class="kpi-value text-warning" id="statPending">{{ $stats['pending'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card overflow-hidden">
    <div class="erp-card-header">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" id="filterQ" class="form-control form-control-sm" style="width:200px;" placeholder="Search test case or code...">
        <select id="filterProject" class="form-select form-select-sm" style="width:190px;">
          <option value="">All Projects</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
        <select id="filterType" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Types</option>
          @foreach(['Bug / Issue','Functional','UI/UX','API','Performance','Security','UAT'] as $tp)
            <option value="{{ $tp }}">{{ $tp }}</option>
          @endforeach
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="width:140px;">
          <option value="">All Status</option>
          @foreach(['Pending','In Testing','Passed','Failed','Blocked'] as $st)
            <option value="{{ $st }}">{{ $st }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-light border" id="btnResetFilters">Reset</button>
      </div>
      <div id="tableLoader" class="small text-primary d-none">
        <span class="spinner-border spinner-border-sm me-1"></span>Updating...
      </div>
    </div>

    <div id="testsTableWrap">
      @include('testing.partials.table', ['tests' => $tests])
    </div>
  </div>

  <!-- Add / Edit Test Modal -->
  <div class="modal fade" id="testModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;"><i data-lucide="flask-conical"></i></span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="testModalTitle">Add Test Case</h6>
              <div class="text-muted" style="font-size:0.74rem;">Document test steps, expected outcome, and actual QA result.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="testForm" enctype="multipart/form-data" novalidate>
          <div class="modal-body">
            <div id="testFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="mTestId">
            <input type="hidden" id="mRemoveImage" name="remove_image" value="0">

            <div class="modal-section-title">Issue / Test Case &amp; Module</div>
            <div class="row g-3 mb-3">
              <div class="col-12">
                <label class="form-label">Issue / Test Title <span class="text-danger">*</span></label>
                <input type="text" id="mTitle" name="title" class="form-control" placeholder="e.g. Alignment issue on Quotation PDF mobile view" required>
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
                <label class="form-label">Type</label>
                <select id="mType" name="test_type" class="form-select">
                  @foreach(['Bug / Issue','Functional','UI/UX','API','Performance','Security','UAT'] as $tp)
                    <option value="{{ $tp }}">{{ $tp }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Severity</label>
                <select id="mSeverity" name="severity" class="form-select">
                  @foreach(['Low','Medium','High','Critical'] as $sv)
                    <option value="{{ $sv }}">{{ $sv }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Status</label>
                <select id="mStatus" name="status" class="form-select">
                  @foreach(['Pending','In Testing','Passed','Failed','Blocked'] as $st)
                    <option value="{{ $st }}">{{ $st }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Tested Date</label>
                <input type="date" id="mTestedDate" name="tested_date" class="form-control">
              </div>
            </div>

            <div class="modal-section-title">Execution Details &amp; Screenshot</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Steps / Issue Details</label>
                <textarea id="mSteps" name="steps" class="form-control" rows="2" placeholder="1. Open page... 2. Click save..."></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Expected Result</label>
                <textarea id="mExpected" name="expected_result" class="form-control" rows="2" placeholder="Expected system behavior..."></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Actual Result / Observation</label>
                <textarea id="mActual" name="actual_result" class="form-control" rows="2" placeholder="What actually happened..."></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Screenshot / Image <span class="text-muted fw-normal">(Optional, max 5MB)</span></label>
                <input type="file" id="mImage" name="image" class="form-control" accept="image/*">
                <div id="mImagePreviewWrap" class="mt-2 d-none align-items-center gap-2">
                  <img id="mImagePreview" src="" alt="Preview" style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #E2E8F0;">
                  <button type="button" class="btn btn-sm btn-light border text-danger" id="btnRemoveTestImage">Remove</button>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">
              <i data-lucide="check" class="me-1"></i>Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Screenshot Lightbox Modal -->
  <div class="modal fade" id="screenshotModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h6 class="modal-title fw-semibold mb-0" id="scTitle">Screenshot Preview</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center bg-light">
          <img id="scImg" src="" alt="Screenshot" class="img-fluid rounded border" style="max-height:70vh;">
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const testModal = new bootstrap.Modal(document.getElementById('testModal'));
  const screenshotModal = new bootstrap.Modal(document.getElementById('screenshotModal'));
  let currentUrl = "{{ route('testing.index') }}";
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

  async function reloadTests(url = null) {
    const loader = document.getElementById('tableLoader');
    loader.classList.remove('d-none');

    const targetUrl = new URL(url || "{{ route('testing.index') }}", window.location.origin);
    const q = document.getElementById('filterQ').value.trim();
    const pid = document.getElementById('filterProject').value;
    const tp = document.getElementById('filterType').value;
    const st = document.getElementById('filterStatus').value;
    if (q) targetUrl.searchParams.set('q', q); else targetUrl.searchParams.delete('q');
    if (pid) targetUrl.searchParams.set('project_id', pid); else targetUrl.searchParams.delete('project_id');
    if (tp) targetUrl.searchParams.set('test_type', tp); else targetUrl.searchParams.delete('test_type');
    if (st) targetUrl.searchParams.set('status', st); else targetUrl.searchParams.delete('status');
    currentUrl = targetUrl.toString();

    const res = await fetch(currentUrl, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();

    document.getElementById('testsTableWrap').innerHTML = data.tableHtml;
    if (data.stats) {
      document.getElementById('statTotal').textContent = data.stats.total;
      document.getElementById('statPassed').textContent = data.stats.passed;
      document.getElementById('statFailed').textContent = data.stats.failed;
      document.getElementById('statPending').textContent = data.stats.pending;
    }

    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const validator = $('#testForm').validate({
    rules: {
      title: { required: true, minlength: 2 },
      project_id: { required: true }
    }
  });

  function setImagePreview(src) {
    const wrap = document.getElementById('mImagePreviewWrap');
    if (src) {
      document.getElementById('mImagePreview').src = src;
      wrap.classList.remove('d-none');
      wrap.classList.add('d-flex');
    } else {
      document.getElementById('mImagePreview').src = '';
      wrap.classList.add('d-none');
      wrap.classList.remove('d-flex');
    }
  }

  document.getElementById('mImage').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      document.getElementById('mRemoveImage').value = '0';
      setImagePreview(URL.createObjectURL(file));
    }
  });

  document.getElementById('btnRemoveTestImage').addEventListener('click', () => {
    document.getElementById('mImage').value = '';
    document.getElementById('mRemoveImage').value = '1';
    setImagePreview(null);
  });

  function openAddModal() {
    document.getElementById('testModalTitle').textContent = 'Add Issue / Test Case';
    document.getElementById('testFormError').classList.add('d-none');
    document.getElementById('testForm').reset();
    validator.resetForm();
    $('#testForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mTestId').value = '';
    document.getElementById('mRemoveImage').value = '0';
    setImagePreview(null);
    const activePid = document.getElementById('filterProject').value;
    if (activePid) document.getElementById('mProjectId').value = activePid;
    document.getElementById('mTestedDate').value = new Date().toISOString().slice(0, 10);
    filterModules();
    testModal.show();
  }

  function openEditModal(t) {
    document.getElementById('testModalTitle').textContent = `Edit Issue / Test: ${t.code}`;
    document.getElementById('testFormError').classList.add('d-none');
    validator.resetForm();
    $('#testForm .is-invalid').removeClass('is-invalid');
    document.getElementById('mTestId').value = t.id;
    document.getElementById('mRemoveImage').value = '0';
    document.getElementById('mImage').value = '';
    setImagePreview(t.image_path ? `/${t.image_path}` : null);
    document.getElementById('mTitle').value = t.title || '';
    document.getElementById('mProjectId').value = t.project_id;
    filterModules();
    document.getElementById('mModuleId').value = t.project_module_id || '';
    document.getElementById('mType').value = t.test_type || 'Bug / Issue';
    document.getElementById('mSeverity').value = t.severity || 'Medium';
    document.getElementById('mStatus').value = t.status || 'Pending';
    document.getElementById('mTestedDate').value = t.tested_date || '';
    document.getElementById('mSteps').value = t.steps || '';
    document.getElementById('mExpected').value = t.expected_result || '';
    document.getElementById('mActual').value = t.actual_result || '';
    testModal.show();
  }

  document.getElementById('btnOpenAddTest').addEventListener('click', openAddModal);

  document.getElementById('testForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;

    const id = document.getElementById('mTestId').value;
    const url = id ? `{{ url('testing') }}/${id}` : "{{ route('testing.store') }}";
    const formData = new FormData(this);
    if (id) formData.append('_method', 'PUT');

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: formData
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('testFormError');
      err.textContent = data.message || 'Unable to save test case.';
      err.classList.remove('d-none');
      return;
    }

    testModal.hide();
    toast(data.message);
    await reloadTests(currentUrl);
  });

  document.getElementById('testsTableWrap').addEventListener('click', async function (e) {
    const viewImg = e.target.closest('.btn-view-screenshot');
    if (viewImg) {
      document.getElementById('scTitle').textContent = viewImg.dataset.title || 'Screenshot Preview';
      document.getElementById('scImg').src = viewImg.dataset.src;
      screenshotModal.show();
      return;
    }

    if (e.target.closest('#emptyAddTestBtn')) { openAddModal(); return; }

    const editBtn = e.target.closest('.btn-edit-test');
    if (editBtn) { openEditModal(JSON.parse(editBtn.dataset.test)); return; }

    const delBtn = e.target.closest('.btn-delete-test');
    if (delBtn) {
      const result = await Swal.fire({
        title: 'Delete Test Case?',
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
      await reloadTests(currentUrl);
      return;
    }

    const pageLink = e.target.closest('.ajax-pagination a.page-link');
    if (pageLink) { e.preventDefault(); await reloadTests(pageLink.href); }
  });

  document.getElementById('testsTableWrap').addEventListener('change', async function (e) {
    const sel = e.target.closest('.test-status-select');
    if (!sel) return;
    const res = await fetch(sel.dataset.url, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ status: sel.value })
    });
    const data = await res.json();
    toast(data.message);
    await reloadTests(currentUrl);
  });

  document.getElementById('filterQ').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => reloadTests(), 250);
  });
  ['filterProject', 'filterType', 'filterStatus'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => reloadTests());
  });
  document.getElementById('btnResetFilters').addEventListener('click', () => {
    document.getElementById('filterQ').value = '';
    document.getElementById('filterProject').value = '';
    document.getElementById('filterType').value = '';
    document.getElementById('filterStatus').value = '';
    reloadTests();
  });
})();
</script>
@endpush
