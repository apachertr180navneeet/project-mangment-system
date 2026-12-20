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
            <div class="text-muted" style="font-size:0.74rem;">Add a client and auto-select them in this project.</div>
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
            <div class="col-12">
              <label class="form-label">Email Address</label>
              <input type="email" id="qcEmail" name="email" class="form-control" placeholder="client@company.com">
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
  $('#projectForm').validate({
    rules: {
      name: { required: true, minlength: 2 },
      client_id: { required: true },
      expected_delivery: { required: true },
      amount: { required: true, number: true, min: 0 },
      progress: { required: true, number: true, min: 0, max: 100 }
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
    const clientOpt = document.getElementById('pClient').selectedOptions[0];
    $('#sumName').text($('#pName').val().trim() || 'Untitled Project');
    $('#sumClient').text(clientOpt && clientOpt.value ? clientOpt.textContent.trim() : 'Select a client');
    $('#sumAmount').text('₹' + Number($('#pAmount').val() || 0).toLocaleString('en-IN'));
    $('#sumPriority').text($('#pPriority').val() || 'High');
    $('#sumStart').text($('#pStart').val() || '—');
    $('#sumDelivery').text($('#pDelivery').val() || '—');
  }
  $('#pName, #pClient, #pAmount, #pPriority, #pStart, #pDelivery').on('input change', updateSummary);
  updateSummary();

  // Stage pill selector
  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const st = pill.dataset.stage;
      document.getElementById('pStatus').value = st;
      if (st === 'Completed' || st === 'Delivered') {
        $('#pProgress, #pProgressRange').val(100);
        $('#lblProgress').text('100%');
      }
    });
  });

  // Sync range & number progress
  $('#pProgressRange').on('input', function () {
    $('#pProgress').val(this.value);
    $('#lblProgress').text(this.value + '%');
  });
  $('#pProgress').on('input', function () {
    const val = Math.max(0, Math.min(100, Number(this.value || 0)));
    $('#pProgressRange').val(val);
    $('#lblProgress').text(val + '%');
  });

  // Quick Add Client Popup
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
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
        email: document.getElementById('qcEmail').value.trim()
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
    const selectEl = document.getElementById('pClient');
    const opt = document.createElement('option');
    opt.value = c.id;
    opt.textContent = `${c.company} (${c.contact_person || c.name})`;
    opt.selected = true;
    selectEl.appendChild(opt);
    $(selectEl).trigger('change');
    qcModal.hide();
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, showConfirmButton: false, timer: 1800 });
  });
});
</script>
@endpush
