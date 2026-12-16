@extends('layouts.app')

@section('title', 'Lead Follow-ups')
@section('breadcrumb', 'CRM / Leads / Follow-ups')

@section('content')
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Lead Follow-ups</h4>
      <div class="small text-muted">Schedule next follow-up dates, log call remarks, and stay on top of open inquiries.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="arrow-left" class="me-1"></i>All Leads
      </a>
      <button type="button" class="btn btn-sm btn-primary" id="btnOpenFollowupModal" {{ $allOpenLeads->isEmpty() ? 'disabled' : '' }}>
        <i data-lucide="calendar-plus" class="me-1"></i>Schedule Follow-up
      </button>
    </div>
  </div>

  <!-- Live KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Open Leads</div><div class="kpi-value" id="cntAll">{{ $counts['all'] }}</div></div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="users"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Due Today / Overdue</div><div class="kpi-value text-danger" id="cntDue">{{ $counts['due'] }}</div></div>
          <div class="kpi-icon bg-soft-danger"><i data-lucide="alert-circle"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Upcoming</div><div class="kpi-value text-info" id="cntUpcoming">{{ $counts['upcoming'] }}</div></div>
          <div class="kpi-icon bg-soft-info"><i data-lucide="calendar"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="kpi-label">Unscheduled</div><div class="kpi-value text-warning" id="cntUnscheduled">{{ $counts['unscheduled'] }}</div></div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="erp-card">
    <div class="erp-card-header flex-wrap gap-2">
      <div class="btn-group btn-group-sm" role="group" id="followupFilterGroup">
        <button type="button" class="btn {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}" data-filter="all">All Open <span class="opacity-75 ms-1" id="tabCntAll">({{ $counts['all'] }})</span></button>
        <button type="button" class="btn {{ $filter === 'due' ? 'btn-primary' : 'btn-outline-secondary' }}" data-filter="due">Due / Overdue <span class="opacity-75 ms-1" id="tabCntDue">({{ $counts['due'] }})</span></button>
        <button type="button" class="btn {{ $filter === 'upcoming' ? 'btn-primary' : 'btn-outline-secondary' }}" data-filter="upcoming">Upcoming <span class="opacity-75 ms-1" id="tabCntUpcoming">({{ $counts['upcoming'] }})</span></button>
        <button type="button" class="btn {{ $filter === 'unscheduled' ? 'btn-primary' : 'btn-outline-secondary' }}" data-filter="unscheduled">Unscheduled <span class="opacity-75 ms-1" id="tabCntUnscheduled">({{ $counts['unscheduled'] }})</span></button>
      </div>
      <div class="d-flex align-items-center gap-2 ms-auto">
        <input type="text" id="followupSearch" class="form-control form-control-sm" style="width:220px;" placeholder="Search lead or company...">
        <div id="followupLoader" class="small text-primary d-none">
          <span class="spinner-border spinner-border-sm me-1"></span>Updating...
        </div>
      </div>
    </div>

    <div id="followupsTableWrap">
      @include('leads.partials.followups-table', ['leads' => $leads])
    </div>
  </div>

  <!-- Schedule / Log Conversation Modal -->
  <div class="modal fade" id="followupModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon bg-soft-primary" style="width:34px;height:34px;">
              <i data-lucide="message-square-plus"></i>
            </span>
            <div>
              <h6 class="modal-title fw-semibold mb-0" id="fuModalTitle">Log Conversation &amp; Follow-up</h6>
              <div class="text-muted" style="font-size:0.74rem;">Record what was discussed (call/meeting), outcome, and next follow-up date.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="followupForm" novalidate>
          <div class="modal-body">
            <div id="fuFormError" class="alert alert-danger small py-2 d-none"></div>
            <input type="hidden" id="fuLogId">

            <div class="modal-section-title">Lead &amp; Conversation Type</div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Select Lead <span class="text-danger">*</span></label>
                <select id="fuLeadId" name="lead_id" class="form-select" required>
                  <option value="">-- Choose Lead --</option>
                  @foreach($allOpenLeads as $ol)
                    <option value="{{ $ol->id }}"
                            data-date="{{ $ol->follow_up_date }}"
                            data-status="{{ $ol->status }}">
                      {{ $ol->lead_code }} — {{ $ol->company }} ({{ $ol->client_name }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Type <span class="text-danger">*</span></label>
                <select id="fuType" name="interaction_type" class="form-select" required>
                  <option value="First Call">First Call</option>
                  <option value="Follow-up Call">Follow-up Call</option>
                  <option value="Meeting">Meeting</option>
                  <option value="Demo">Demo</option>
                  <option value="WhatsApp">WhatsApp</option>
                  <option value="Email">Email</option>
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" id="fuConvDate" name="conversation_date" class="form-control" required>
              </div>
            </div>

            <div class="modal-section-title">What Happened &amp; Next Schedule</div>
            <div class="row g-3 mb-3">
              <div class="col-md-4">
                <label class="form-label">Outcome</label>
                <select id="fuOutcome" name="outcome" class="form-select">
                  <option value="">-- Select Outcome --</option>
                  <option value="Interested">Interested</option>
                  <option value="Meeting Scheduled">Meeting Scheduled</option>
                  <option value="Meeting Done">Meeting Done</option>
                  <option value="Proposal Requested">Proposal Requested</option>
                  <option value="Callback Requested">Callback Requested</option>
                  <option value="Not Reachable">Not Reachable</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Next Follow-up Date <span class="text-danger">*</span></label>
                <input type="date" id="fuDate" name="follow_up_date" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Pipeline Status <span class="text-danger">*</span></label>
                <select id="fuStatus" name="status" class="form-select" required>
                  @foreach(['New','Contacted','Follow-up','Quotation Sent','Converted','Lost'] as $st)
                    <option value="{{ $st }}">{{ $st }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Conversation / Meeting Summary <span class="text-danger">*</span></label>
                <textarea id="fuNotes" name="notes" class="form-control" rows="2" placeholder="e.g. First call done — client asked for a meeting tomorrow at 4 PM to discuss scope..." required></textarea>
              </div>
            </div>

            <div class="modal-section-title">Conversation &amp; Meeting History</div>
            <div id="fuHistoryWrap" class="border rounded-3 bg-light p-2" style="max-height:190px;overflow-y:auto;">
              <div class="text-center small text-muted py-2">Select a lead to view conversation history.</div>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <div>
              <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="btnCancelFuEdit">
                Cancel Edit
              </button>
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary px-4" id="btnSaveFu">
                <i data-lucide="check" class="me-1"></i>Save Conversation
              </button>
            </div>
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
  const fuModal = new bootstrap.Modal(document.getElementById('followupModal'));
  let activeFilter = "{{ $filter }}";
  let searchTimer = null;

  function toast(msg) {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 2000, timerProgressBar: true });
  }

  async function reloadFollowups() {
    const loader = document.getElementById('followupLoader');
    loader.classList.remove('d-none');

    const url = new URL("{{ route('leads.followups') }}", window.location.origin);
    url.searchParams.set('filter', activeFilter);
    const q = document.getElementById('followupSearch').value.trim();
    if (q) url.searchParams.set('q', q);

    const res = await fetch(url.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();
    document.getElementById('followupsTableWrap').innerHTML = data.tableHtml;
    if (data.counts) {
      document.getElementById('cntAll').textContent = data.counts.all;
      document.getElementById('cntDue').textContent = data.counts.due;
      document.getElementById('cntUpcoming').textContent = data.counts.upcoming;
      document.getElementById('cntUnscheduled').textContent = data.counts.unscheduled;
      document.getElementById('tabCntAll').textContent = `(${data.counts.all})`;
      document.getElementById('tabCntDue').textContent = `(${data.counts.due})`;
      document.getElementById('tabCntUpcoming').textContent = `(${data.counts.upcoming})`;
      document.getElementById('tabCntUnscheduled').textContent = `(${data.counts.unscheduled})`;
    }
    if (window.lucide) lucide.createIcons();
    loader.classList.add('d-none');
  }

  const validator = $('#followupForm').validate({
    rules: {
      lead_id: { required: true },
      interaction_type: { required: true },
      conversation_date: { required: true },
      follow_up_date: { required: true },
      status: { required: true },
      notes: { required: true, minlength: 3 }
    }
  });

  async function loadLeadHistory(leadId) {
    const wrap = document.getElementById('fuHistoryWrap');
    if (!leadId) {
      wrap.innerHTML = `<div class="text-center small text-muted py-2">Select a lead to view conversation history.</div>`;
      return;
    }
    wrap.innerHTML = `<div class="text-center small text-muted py-2">Loading history...</div>`;
    const res = await fetch(`{{ url('leads') }}/${leadId}/followup-history`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    const data = await res.json();
    const list = data.history || [];
    if (!list.length) {
      wrap.innerHTML = `<div class="text-center small text-muted py-2">No previous conversations logged. This will be the <strong>First Call / Conversation</strong>.</div>`;
      document.getElementById('fuType').value = 'First Call';
      return;
    }
    document.getElementById('fuType').value = 'Follow-up Call';
    wrap.innerHTML = list.map((item) => `
      <div class="bg-white border rounded-2 p-2 mb-2">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <div class="d-flex align-items-center gap-1">
            <span class="badge bg-soft-primary text-primary">${$('<div>').text(item.interaction_type).html()}</span>
            ${item.outcome ? `<span class="badge bg-light text-dark border">${$('<div>').text(item.outcome).html()}</span>` : ''}
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="small text-muted">${item.conversation_date}</span>
            <button type="button" class="btn btn-sm btn-light border py-0 px-1 btn-edit-fu-log" data-log='${JSON.stringify(item).replace(/'/g, '&#39;')}' title="Edit">
              <i data-lucide="pencil" style="width:12px;height:12px;"></i>
            </button>
            <button type="button" class="btn btn-sm btn-light border text-danger py-0 px-1 btn-delete-fu-log" data-id="${item.id}" title="Delete">
              <i data-lucide="trash-2" style="width:12px;height:12px;"></i>
            </button>
          </div>
        </div>
        <div class="small text-dark">${$('<div>').text(item.summary || '—').html()}</div>
        ${item.next_follow_up_date ? `<div class="text-muted mt-1" style="font-size:0.72rem;">Next follow-up: <strong>${item.next_follow_up_date}</strong></div>` : ''}
      </div>
    `).join('');
    if (window.lucide) lucide.createIcons();
  }

  function resetFuEditMode() {
    document.getElementById('fuLogId').value = '';
    document.getElementById('btnCancelFuEdit').classList.add('d-none');
    document.getElementById('btnSaveFu').innerHTML = '<i data-lucide="check" class="me-1"></i>Save Conversation';
    document.getElementById('fuConvDate').value = new Date().toISOString().slice(0, 10);
    document.getElementById('fuOutcome').value = '';
    document.getElementById('fuNotes').value = '';
    if (window.lucide) lucide.createIcons();
  }

  function openFollowupModal(lead = null) {
    document.getElementById('fuFormError').classList.add('d-none');
    validator.resetForm();
    $('#followupForm .is-invalid').removeClass('is-invalid');
    resetFuEditMode();

    const todayPlus2 = new Date(Date.now() + 2 * 86400000).toISOString().slice(0, 10);

    if (lead) {
      document.getElementById('fuModalTitle').textContent = `Conversation Log: ${lead.company}`;
      document.getElementById('fuLeadId').value = lead.id;
      document.getElementById('fuDate').value = lead.follow_up_date || todayPlus2;
      document.getElementById('fuStatus').value = lead.status === 'New' ? 'Follow-up' : (lead.status || 'Follow-up');
      loadLeadHistory(lead.id);
    } else {
      document.getElementById('fuModalTitle').textContent = 'Log Conversation & Follow-up';
      document.getElementById('fuLeadId').value = '';
      document.getElementById('fuDate').value = todayPlus2;
      document.getElementById('fuStatus').value = 'Follow-up';
      loadLeadHistory(null);
    }
    fuModal.show();
  }

  document.getElementById('fuLeadId').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    if (!opt || !opt.value) {
      loadLeadHistory(null);
      return;
    }
    if (opt.dataset.date) document.getElementById('fuDate').value = opt.dataset.date;
    if (opt.dataset.status) document.getElementById('fuStatus').value = opt.dataset.status === 'New' ? 'Follow-up' : opt.dataset.status;
    loadLeadHistory(opt.value);
  });

  document.getElementById('btnOpenFollowupModal').addEventListener('click', () => openFollowupModal());

  document.getElementById('followupsTableWrap').addEventListener('click', function (e) {
    if (e.target.closest('#emptyScheduleBtn')) {
      openFollowupModal();
      return;
    }
    const btn = e.target.closest('.btn-schedule-followup');
    if (btn) {
      openFollowupModal(JSON.parse(btn.dataset.lead));
    }
  });

  document.getElementById('btnCancelFuEdit').addEventListener('click', resetFuEditMode);

  document.getElementById('fuHistoryWrap').addEventListener('click', async function (e) {
    const editBtn = e.target.closest('.btn-edit-fu-log');
    if (editBtn) {
      const log = JSON.parse(editBtn.dataset.log);
      document.getElementById('fuLogId').value = log.id;
      document.getElementById('fuType').value = log.interaction_type || 'Follow-up Call';
      document.getElementById('fuConvDate').value = log.conversation_date || '';
      document.getElementById('fuOutcome').value = log.outcome || '';
      if (log.next_follow_up_date) document.getElementById('fuDate').value = log.next_follow_up_date;
      document.getElementById('fuNotes').value = log.summary || '';
      document.getElementById('btnCancelFuEdit').classList.remove('d-none');
      document.getElementById('btnSaveFu').innerHTML = '<i data-lucide="check" class="me-1"></i>Update Conversation';
      if (window.lucide) lucide.createIcons();
      document.getElementById('fuNotes').focus();
      return;
    }

    const delBtn = e.target.closest('.btn-delete-fu-log');
    if (delBtn) {
      const res = await fetch(`{{ url('leads/followup-logs') }}/${delBtn.dataset.id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
      });
      const data = await res.json();
      toast(data.message);
      await loadLeadHistory(document.getElementById('fuLeadId').value);
      await reloadFollowups();
    }
  });

  document.getElementById('followupForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!$(this).valid()) return;
    const leadId = document.getElementById('fuLeadId').value;
    const logId = document.getElementById('fuLogId').value;
    const url = logId
      ? `{{ url('leads/followup-logs') }}/${logId}`
      : `{{ url('leads') }}/${leadId}/followup`;

    const res = await fetch(url, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        interaction_type: document.getElementById('fuType').value,
        conversation_date: document.getElementById('fuConvDate').value,
        outcome: document.getElementById('fuOutcome').value,
        follow_up_date: document.getElementById('fuDate').value,
        status: document.getElementById('fuStatus').value,
        notes: document.getElementById('fuNotes').value
      })
    });
    const data = await res.json();
    if (!res.ok) {
      const err = document.getElementById('fuFormError');
      err.textContent = data.message || 'Unable to save follow-up.';
      err.classList.remove('d-none');
      return;
    }
    if (logId) {
      resetFuEditMode();
      toast(data.message);
      await loadLeadHistory(leadId);
      await reloadFollowups();
    } else {
      fuModal.hide();
      toast(data.message);
      await reloadFollowups();
    }
  });

  document.getElementById('followupFilterGroup').addEventListener('click', function (e) {
    const btn = e.target.closest('[data-filter]');
    if (!btn) return;
    activeFilter = btn.dataset.filter;
    this.querySelectorAll('[data-filter]').forEach((b) => {
      b.classList.toggle('btn-primary', b === btn);
      b.classList.toggle('btn-outline-secondary', b !== btn);
    });
    reloadFollowups();
  });

  document.getElementById('followupSearch').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(reloadFollowups, 250);
  });
})();
</script>
@endpush
