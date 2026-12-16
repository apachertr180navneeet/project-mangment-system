@extends('layouts.app')

@section('title', 'Project Details')
@section('breadcrumb', 'Project Management / Projects / ' . $project->code)

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card mb-3">
    <div class="erp-card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <h5 class="fw-bold mb-1">{{ $project->name }} <span class="badge bg-light text-dark border">{{ $project->code }}</span></h5>
        <div class="small text-muted">Client: <a href="{{ route('clients.show', $project->client) }}">{{ $project->client?->company }}</a> &bull; Expected: {{ $project->expected_delivery }}</div>
      </div>
      <div class="d-flex align-items-center gap-3">
        <div style="width:150px;">
          <div class="d-flex justify-content-between small fw-semibold mb-1"><span>Progress</span><span>{{ $project->progress }}%</span></div>
          <div class="progress" style="height:8px;"><div class="progress-bar bg-primary" style="width:{{ $project->progress }}%"></div></div>
        </div>
        {!! ErpHelper::badge($project->status) !!}
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">Edit</a>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Project Value</div><div class="kpi-value fs-5">{{ ErpHelper::inr($fin['total_amount']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Received</div><div class="kpi-value fs-5 text-success">{{ ErpHelper::inr($fin['confirmed_payments']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Balance Due</div><div class="kpi-value fs-5 text-warning">{{ ErpHelper::inr($fin['remaining_balance']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Expenses</div><div class="kpi-value fs-5 text-danger">{{ ErpHelper::inr($fin['total_expenses']) }}</div></div></div>
  </div>

  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tOverview">Overview</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tModules">Modules ({{ $project->modules->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tTasks">Tasks ({{ $project->tasks->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tMilestones">Milestones ({{ $project->milestones->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tPayments">Payments ({{ $project->payments->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tExpenses">Expenses ({{ $project->expenses->count() }})</button></li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade show active" id="tOverview"><div class="erp-card p-3"><p class="mb-2">{{ $project->description }}</p><div class="small text-muted">Start: {{ $project->start_date }} | Expected Delivery: {{ $project->expected_delivery }} | Priority: {{ $project->priority }}</div></div></div>
    <div class="tab-pane fade" id="tModules"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>Module</th><th>Deadline</th><th>Progress</th><th>Status</th></tr></thead><tbody>@forelse($project->modules as $m)<tr><td>{{ $m->name }}</td><td>{{ $m->deadline }}</td><td>{{ $m->progress }}%</td><td>{!! ErpHelper::badge($m->status) !!}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">No modules</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tTasks"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>ID</th><th>Task</th><th>Deadline</th><th>Status</th></tr></thead><tbody>@forelse($project->tasks as $t)<tr><td><a href="{{ route('tasks.show', $t) }}">{{ $t->code }}</a></td><td>{{ $t->title }}</td><td>{{ $t->deadline }}</td><td>{!! ErpHelper::badge($t->status) !!}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">No tasks</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tMilestones"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>Milestone</th><th>Due Date</th><th>Amount</th><th>Status</th></tr></thead><tbody>@forelse($project->milestones as $m)<tr><td>{{ $m->title }}</td><td>{{ $m->due_date }}</td><td>{{ ErpHelper::inr($m->amount) }}</td><td>{!! ErpHelper::badge($m->status) !!}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">No milestones</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tPayments"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>ID</th><th>Date</th><th>Mode</th><th>Amount</th><th>Status</th></tr></thead><tbody>@forelse($project->payments as $pay)<tr><td>{{ $pay->code }}</td><td>{{ $pay->payment_date }}</td><td>{{ $pay->mode }}</td><td>{{ ErpHelper::inr($pay->amount) }}</td><td>{!! ErpHelper::badge($pay->status) !!}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No payments</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="tab-pane fade" id="tExpenses"><div class="erp-card"><div class="table-responsive"><table class="table table-erp"><thead><tr><th>ID</th><th>Category</th><th>Description</th><th>Amount</th></tr></thead><tbody>@forelse($project->expenses as $e)<tr><td>{{ $e->code }}</td><td>{{ $e->category }}</td><td>{{ $e->description }}</td><td>{{ ErpHelper::inr($e->amount) }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">No expenses</td></tr>@endforelse</tbody></table></div></div></div>
  </div>
@endsection
