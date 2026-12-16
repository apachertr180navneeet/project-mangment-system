<!-- Quick Manage Master Popup -->
<div class="modal fade" id="quickMasterModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;">
            <i data-lucide="layers"></i>
          </span>
          <div>
            <h6 class="modal-title fw-semibold mb-0" id="qmTitle">Manage Master</h6>
            <div class="text-muted" style="font-size:0.74rem;">Add, toggle, or remove options without leaving this form.</div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="quickMasterAddForm" class="mb-3" novalidate>
          <label class="form-label" id="qmInputLabel">New Item <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="text" id="qmNameInput" name="name" class="form-control" placeholder="Enter name..." required>
            <button type="submit" class="btn btn-primary px-3">
              <i data-lucide="plus" class="me-1"></i>Add
            </button>
          </div>
          <div id="qmError" class="text-danger small mt-1 d-none"></div>
        </form>

        <div class="modal-section-title">Existing Items</div>
        <div id="qmListWrap" class="border rounded-3 overflow-hidden" style="max-height:260px;overflow-y:auto;">
          <div class="p-3 text-center small text-muted">Loading...</div>
        </div>
      </div>
        <div class="modal-footer justify-content-between">
        <a href="{{ route('masters.index') }}" id="qmFullPageLink" class="small text-muted text-decoration-none">Open full Masters page</a>
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Done</button>
      </div>
    </div>
  </div>
</div>

<!-- Quick Add Client Popup -->
<div class="modal fade" id="quickClientModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;">
            <i data-lucide="user-plus"></i>
          </span>
          <div>
            <h6 class="modal-title fw-semibold mb-0">Quick Add Client</h6>
            <div class="text-muted" style="font-size:0.74rem;">Add a client and auto-select them in this lead.</div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="quickClientForm" novalidate>
        <div class="modal-body">
          <div id="qcError" class="alert alert-danger small py-2 d-none"></div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Client Name <span class="text-danger">*</span></label>
              <input type="text" id="qcName" name="name" class="form-control" placeholder="e.g. Amitabh Mehta" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Company Name <span class="text-danger">*</span></label>
              <input type="text" id="qcCompany" name="company" class="form-control" placeholder="e.g. ABC Technologies" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
              <input type="text" id="qcMobile" name="mobile" class="form-control" placeholder="10-digit mobile" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">WhatsApp Number</label>
              <input type="text" id="qcWhatsapp" name="whatsapp" class="form-control" placeholder="Optional">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address</label>
              <input type="email" id="qcEmail" name="email" class="form-control" placeholder="client@company.com">
            </div>
            <div class="col-md-6">
              <label class="form-label">Client Type</label>
              <select id="qcType" name="type" class="form-select">
                <option value="Enterprise">Enterprise</option>
                <option value="SMB">SMB</option>
                <option value="Startup">Startup</option>
                <option value="Individual">Individual</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4">
            <i data-lucide="check" class="me-1"></i>Save Client
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(function () {
  $('#leadPageForm').validate({
    rules: {
      lead_date: { required: true },
      client_name: { required: true, minlength: 2 },
      company: { required: true, minlength: 2 },
      mobile: { required: true, digits: true, minlength: 10, maxlength: 13 },
      whatsapp: { digits: true, minlength: 10, maxlength: 13 },
      email: { email: true }
    },
    messages: {
      mobile: {
        required: 'Please enter mobile number',
        digits: 'Enter digits only',
        minlength: 'Enter at least 10 digits'
      }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function updateSummary() {
    const comp = $('#fCompany').val().trim();
    const client = ($('#fClientName').val() || '').trim();
    const label = comp || client || 'LD';
    const initials = label.split(/\s+/).slice(0, 2).map(w => w[0]?.toUpperCase() || '').join('') || 'LD';

    $('#sumAvatar').text(initials);
    $('#sumCompany').text(comp || 'Company Name');
    $('#sumClient').text(client || 'Client contact');
    $('#sumCategory').text($('#leadCategorySelect').val() || '—');
    $('#sumIndustry').text($('#leadIndustrySelect').val() || '—');
    $('#sumSource').text($('#leadSourceSelect').val() || '—');
  }
  $('#fClientName').on('change', function () {
    const opt = this.options[this.selectedIndex];
    if (opt && opt.value && opt.dataset.company !== undefined) {
      if (opt.dataset.company) $('#fCompany').val(opt.dataset.company);
      if (opt.dataset.mobile) $('#fMobile').val(opt.dataset.mobile);
      if (opt.dataset.whatsapp) $('#fWhatsapp').val(opt.dataset.whatsapp);
      if (opt.dataset.email) $('input[name="email"]').val(opt.dataset.email);
    }
    updateSummary();
  });
  $('#fCompany, #leadCategorySelect, #leadIndustrySelect, #leadSourceSelect').on('input change', updateSummary);
  updateSummary();

  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      document.getElementById('fStatus').value = pill.dataset.stage;
    });
  });

  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const qmModal = new bootstrap.Modal(document.getElementById('quickMasterModal'));
  let activeType = 'category';

  const qmValidator = $('#quickMasterAddForm').validate({
    rules: { name: { required: true, minlength: 2 } },
    messages: { name: { required: 'Please enter a name', minlength: 'Enter at least 2 characters' } },
    errorPlacement: function (error, element) {
      error.insertAfter(element.closest('.input-group'));
    }
  });

  function syncLeadDropdown(type, options, selectValue = null) {
    const selectMap = {
      category: { id: 'leadCategorySelect', placeholder: '-- Select Category --' },
      source: { id: 'leadSourceSelect', placeholder: '-- Select Source --' },
      industry: { id: 'leadIndustrySelect', placeholder: '-- Select Industry --' }
    };
    const cfg = selectMap[type] || selectMap.category;
    const selectEl = document.getElementById(cfg.id);
    const prev = selectValue !== null ? selectValue : selectEl.value;
    selectEl.innerHTML = `<option value="">${cfg.placeholder}</option>`;
    (options || []).forEach((opt) => {
      const o = document.createElement('option');
      o.value = opt;
      o.textContent = opt;
      if (opt === prev) o.selected = true;
      selectEl.appendChild(o);
    });
    updateSummary();
  }

  function renderQuickList(items) {
    const wrap = document.getElementById('qmListWrap');
    if (!items || !items.length) {
      wrap.innerHTML = `<div class="p-4 text-center small text-muted">No items yet. Add one above.</div>`;
      return;
    }
    wrap.innerHTML = items.map((item) => `
      <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-white">
        <div class="d-flex align-items-center gap-2">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input qm-toggle" type="checkbox" role="switch" data-id="${item.id}" ${item.is_active ? 'checked' : ''}>
          </div>
          <span class="small fw-medium ${item.is_active ? 'text-dark' : 'text-muted text-decoration-line-through'}">${$('<div>').text(item.name).html()}</span>
        </div>
        <button type="button" class="btn btn-sm btn-light border text-danger qm-delete" data-id="${item.id}" title="Delete">
          <i data-lucide="trash-2"></i>
        </button>
      </div>
    `).join('');
    if (window.lucide) lucide.createIcons();
  }

  async function loadQuickMasters(selectValue = null) {
    const res = await fetch(`{{ route('masters.index') }}?type=${activeType}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();
    renderQuickList(data.items);
    syncLeadDropdown(activeType, data.activeOptions, selectValue);
  }

  document.querySelectorAll('.btn-manage-master').forEach((btn) => {
    btn.addEventListener('click', async () => {
      activeType = btn.dataset.type;
      const meta = {
        category: { label: 'Project Category', placeholder: 'e.g. SaaS Platform' },
        source: { label: 'Lead Source', placeholder: 'e.g. Google Ads' },
        industry: { label: 'Industry Type', placeholder: 'e.g. Healthcare & Clinics' }
      }[activeType] || { label: 'Project Category', placeholder: 'e.g. SaaS Platform' };
      document.getElementById('qmTitle').textContent = `Manage ${meta.label}s`;
      document.getElementById('qmInputLabel').innerHTML = `Add New ${meta.label} <span class="text-danger">*</span>`;
      document.getElementById('qmNameInput').placeholder = meta.placeholder;
      document.getElementById('qmFullPageLink').href = `{{ route('masters.index') }}?type=${activeType}`;
      document.getElementById('quickMasterAddForm').reset();
      qmValidator.resetForm();
      $('#quickMasterAddForm .is-invalid').removeClass('is-invalid');
      document.getElementById('qmError').classList.add('d-none');
      qmModal.show();
      await loadQuickMasters();
      setTimeout(() => document.getElementById('qmNameInput').focus(), 200);
    });
  });

  document.getElementById('quickMasterAddForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;
    const name = document.getElementById('qmNameInput').value.trim();
    const res = await fetch("{{ route('masters.store') }}", {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: JSON.stringify({ type: activeType, name, is_active: 1 })
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('qmError');
      err.textContent = data.message || 'Unable to add item.';
      err.classList.remove('d-none');
      return;
    }
    this.reset();
    qmValidator.resetForm();
    document.getElementById('qmError').classList.add('d-none');
    await loadQuickMasters(data.master?.name || name);
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, showConfirmButton: false, timer: 1800 });
  });

  document.getElementById('qmListWrap').addEventListener('change', async function (e) {
    const sw = e.target.closest('.qm-toggle');
    if (!sw) return;
    await fetch(`{{ url('masters') }}/${sw.dataset.id}`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ is_active: sw.checked })
    });
    await loadQuickMasters();
  });

  document.getElementById('qmListWrap').addEventListener('click', async function (e) {
    const del = e.target.closest('.qm-delete');
    if (!del) return;
    await fetch(`{{ url('masters') }}/${del.dataset.id}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    });
    await loadQuickMasters();
  });

  // Quick Add Client Popup
  const qcModal = new bootstrap.Modal(document.getElementById('quickClientModal'));
  const qcValidator = $('#quickClientForm').validate({
    rules: {
      name: { required: true, minlength: 2 },
      company: { required: true, minlength: 2 },
      mobile: { required: true, digits: true, minlength: 10, maxlength: 13 },
      whatsapp: { digits: true, minlength: 10, maxlength: 13 },
      email: { email: true }
    }
  });

  document.querySelectorAll('.btn-quick-add-client').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.getElementById('quickClientForm').reset();
      qcValidator.resetForm();
      $('#quickClientForm .is-invalid').removeClass('is-invalid');
      document.getElementById('qcError').classList.add('d-none');
      qcModal.show();
      setTimeout(() => document.getElementById('qcName').focus(), 200);
    });
  });

  document.getElementById('quickClientForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;

    const res = await fetch("{{ route('clients.store') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        name: document.getElementById('qcName').value.trim(),
        company: document.getElementById('qcCompany').value.trim(),
        mobile: document.getElementById('qcMobile').value.trim(),
        whatsapp: document.getElementById('qcWhatsapp').value.trim(),
        email: document.getElementById('qcEmail').value.trim(),
        type: document.getElementById('qcType').value
      })
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('qcError');
      err.textContent = data.message || 'Unable to save client.';
      err.classList.remove('d-none');
      return;
    }

    const c = data.client;
    const selectEl = document.getElementById('fClientName');
    const opt = document.createElement('option');
    opt.value = c.name;
    opt.textContent = c.company ? `${c.name} (${c.company})` : c.name;
    opt.dataset.company = c.company || '';
    opt.dataset.mobile = c.mobile || '';
    opt.dataset.whatsapp = c.whatsapp || '';
    opt.dataset.email = c.email || '';
    opt.selected = true;
    selectEl.appendChild(opt);
    $(selectEl).trigger('change');

    qcModal.hide();
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, showConfirmButton: false, timer: 1800 });
  });
});
</script>
@endpush
