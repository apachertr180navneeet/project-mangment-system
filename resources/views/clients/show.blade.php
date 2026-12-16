@extends('layouts.app')

@section('title', 'Client 360° Profile')
@section('breadcrumb', 'CRM & Sales / Clients / ' . $client->code)

@section('content')
  @php
    use App\Support\ErpHelper;
    $totalBilled = $client->projects->sum('amount');
    $totalPaid = $client->payments->where('status', 'Confirmed')->sum('amount');
  @endphp
  <div class="erp-card mb-3">
    <div class="erp-card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-0">{{ $client->company }} <span class="badge bg-light text-dark border">{{ $client->code }}</span></h5>
        <div class="small text-muted">{{ $client->contact_person }} &bull; {{ $client->mobile }} &bull; {{ $client->email }}</div>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ ErpHelper::whatsappUrl($client->whatsapp ?: $client->mobile, 'Hello ' . $client->contact_person . ', greetings from GSG WebSoft Solutions.') }}" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a>
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Edit Client</a>
        <a href="{{ route('clients.index') }}" class="btn btn-sm btn-light border">Back</a>
      </div>
    </div>
  </div>

  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabOverview">Overview</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabProjects">Projects ({{ $client->projects->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabQuotations">Quotations ({{ $client->quotations->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabInvoices">Invoices ({{ $client->invoices->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabPayments">Payments ({{ $client->payments->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabComms">Communication</button></li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade show active" id="tabOverview">
      <div class="row g-3">
        <div class="col-md-6"><div class="erp-card p-3">
          <h6 class="fw-bold mb-3">Company Details</h6>
          <p class="small mb-1"><strong>Address:</strong> {{ $client->address }}</p>
          <p class="small mb-1"><strong>GSTIN:</strong> {{ $client->gstin ?: 'N/A' }}</p>
          <p class="small mb-1"><strong>Type:</strong> {{ $client->type }}</p>
          <p class="small mb-0"><strong>Status:</strong> {!! ErpHelper::badge($client->status) !!}</p>
        </div></div>
        <div class="col-md-6"><div class="erp-card p-3">
          <h6 class="fw-bold mb-3">Financial Summary</h6>
          <p class="small mb-1"><strong>Total Project Value:</strong> {{ ErpHelper::inr($totalBilled) }}</p>
          <p class="small mb-1 text-success"><strong>Total Received:</strong> {{ ErpHelper::inr($totalPaid) }}</p>
          <p class="small mb-0 text-warning"><strong>Outstanding Balance:</strong> {{ ErpHelper::inr(max(0, $totalBilled - $totalPaid)) }}</p>
        </div></div>
      </div>
    </div>
    <div class="tab-pane fade" id="tabProjects"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>Code</th><th>Name</th><th>Amount</th><th>Progress</th><th>Status</th></tr></thead><tbody>@forelse($client->projects as $p)<tr><td><a href="{{ route('projects.show', $p) }}">{{ $p->code }}</a></td><td>{{ $p->name }}</td><td>{{ ErpHelper::inr($p->amount) }}</td><td>{{ $p->progress }}%</td><td>{!! ErpHelper::badge($p->status) !!}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No projects</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tabQuotations"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>Quotation #</th><th>Project</th><th>Total</th><th>Status</th></tr></thead><tbody>@forelse($client->quotations as $q)<tr><td><a href="{{ route('quotations.show', $q) }}">{{ $q->quotation_number }}</a></td><td>{{ $q->project_name }}</td><td>{{ ErpHelper::inr($q->calculateTotals()['grand_total']) }}</td><td>{!! ErpHelper::badge($q->status) !!}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">No quotations</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tabInvoices"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>Invoice #</th><th>Date</th><th>Total</th><th>Status</th></tr></thead><tbody>@forelse($client->invoices as $i)<tr><td><a href="{{ route('invoices.preview', $i) }}">{{ $i->invoice_number }}</a></td><td>{{ $i->invoice_date }}</td><td>{{ ErpHelper::inr($i->calculateTotals()['grand_total']) }}</td><td>{!! ErpHelper::badge($i->payment_status) !!}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">No invoices</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tabPayments"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>Code</th><th>Date</th><th>Mode</th><th>Amount</th><th>Status</th></tr></thead><tbody>@forelse($client->payments as $pay)<tr><td>{{ $pay->code }}</td><td>{{ $pay->payment_date }}</td><td>{{ $pay->mode }}</td><td>{{ ErpHelper::inr($pay->amount) }}</td><td>{!! ErpHelper::badge($pay->status) !!}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No payments</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tabComms"><div class="erp-card p-3">@forelse($client->whatsappLogs as $w)<div class="border-bottom pb-2 mb-2"><div class="small fw-semibold">{{ $w->template_name }} ({{ $w->created_at->format('Y-m-d H:i') }})</div><div class="small text-muted">{{ $w->message }}</div></div>@empty<p class="small text-muted mb-0">No WhatsApp messages logged.</p>@endforelse</div></div>
  </div>
@endsection
