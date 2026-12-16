@extends('layouts.app')

@section('title', 'WhatsApp Communication')
@section('breadcrumb', 'Communication / WhatsApp Messages')

@section('content')
  <div class="row g-3">
    <div class="col-lg-6">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Compose WhatsApp Update</h6><a href="{{ route('whatsapp.templates') }}" class="btn btn-sm btn-outline-secondary">Templates</a></div>
        <div class="erp-card-body">
          <form method="POST" action="{{ route('whatsapp.log') }}">
            @csrf
            <div class="row g-2 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Client</label>
                <select name="client_id" id="waClient" class="form-select form-select-sm">
                  @foreach($clients as $c)
                    <option value="{{ $c->id }}" data-name="{{ $c->contact_person }}" data-phone="{{ $c->whatsapp ?: $c->mobile }}">{{ $c->company }} ({{ $c->contact_person }})</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Project</label>
                <select id="waProject" class="form-select form-select-sm">
                  @foreach($projects as $p)
                    @php $f = $p->financials(); @endphp
                    <option value="{{ $p->id }}" data-name="{{ $p->name }}" data-progress="{{ $p->progress }}" data-pending="{{ $f['remaining_balance'] }}" data-delivery="{{ $p->expected_delivery }}">{{ $p->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Template</label>
                <select id="waTemplate" class="form-select form-select-sm">
                  @foreach($templates as $t)
                    <option value="{{ $t->name }}" data-body="{{ $t->body }}">{{ $t->name }}</option>
                  @endforeach
                </select>
                <input type="hidden" name="template_name" id="waTemplateName">
              </div>
            </div>
            <div class="mb-3"><label class="form-label small fw-semibold">Message Preview</label><textarea name="message" id="waMessage" class="form-control" rows="4" required></textarea></div>
            <div class="mb-3"><label class="form-label small text-muted">Generated Click-to-WhatsApp URL</label><input type="text" id="waUrlPreview" class="form-control form-control-sm bg-light" readonly></div>
            <div class="d-flex gap-2">
              <a id="waSendBtn" href="#" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp me-1"></i>Send on WhatsApp</a>
              <button type="submit" class="btn btn-outline-primary">Log in History</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="erp-card h-100">
        <div class="erp-card-header"><h6 class="erp-card-title">Communication History</h6></div>
        <div class="erp-card-body">
          @forelse($logs as $h)
            <div class="border-bottom pb-2 mb-2">
              <div class="d-flex justify-content-between small fw-semibold">
                <span>{{ $h->client?->company }} &bull; <span class="badge bg-soft-success">{{ $h->template_name }}</span></span>
                <span class="text-muted">{{ $h->created_at->format('Y-m-d H:i') }}</span>
              </div>
              <div class="small text-muted mt-1">{{ $h->message }}</div>
            </div>
          @empty
            <p class="small text-muted mb-0">No messages logged yet.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function fillTemplate() {
    const cl = document.getElementById('waClient').selectedOptions[0];
    const prj = document.getElementById('waProject').selectedOptions[0];
    const tpl = document.getElementById('waTemplate').selectedOptions[0];
    if (!cl || !prj || !tpl) return;
    document.getElementById('waTemplateName').value = tpl.value;
    let msg = (tpl.dataset.body || '')
      .replace(/\{client_name\}/g, cl.dataset.name)
      .replace(/\{project_name\}/g, prj.dataset.name)
      .replace(/\{project_progress\}/g, prj.dataset.progress)
      .replace(/\{pending_amount\}/g, '₹' + Number(prj.dataset.pending || 0).toLocaleString('en-IN'))
      .replace(/\{due_date\}/g, prj.dataset.delivery)
      .replace(/\{delivery_date\}/g, prj.dataset.delivery);
    document.getElementById('waMessage').value = msg;
    updateUrl();
  }
  function updateUrl() {
    const cl = document.getElementById('waClient').selectedOptions[0];
    let digits = (cl?.dataset.phone || '').replace(/\D/g, '');
    if (digits.length === 10) digits = '91' + digits;
    const url = `https://wa.me/${digits}?text=${encodeURIComponent(document.getElementById('waMessage').value)}`;
    document.getElementById('waUrlPreview').value = url;
    document.getElementById('waSendBtn').href = url;
  }
  ['waClient', 'waProject', 'waTemplate'].forEach(id => document.getElementById(id).addEventListener('change', fillTemplate));
  document.getElementById('waMessage').addEventListener('input', updateUrl);
  fillTemplate();
</script>
@endpush
