@extends('layouts.app')

@section('title', 'Project Details - ' . $project->code)
@section('breadcrumb', 'Delivery / Projects / ' . $project->code)

@section('content')
  @php
    use App\Support\ErpHelper;
    $prioBadge = match($project->priority) {
      'High', 'Urgent' => 'bg-soft-danger text-danger',
      'Medium' => 'bg-soft-warning text-warning',
      default => 'bg-soft-info text-info',
    };
    $completedModules = $project->modules->where('status', 'Completed')->count();
    $completedTasks = $project->tasks->whereIn('status', ['Completed', 'Done'])->count();
    $collectionPct = $fin['total_amount'] > 0 ? min(100, (int) round(($fin['confirmed_payments'] / $fin['total_amount']) * 100)) : 0;
  @endphp

  <!-- Top Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('projects.index') }}" class="btn btn-sm btn-light border" style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;" title="Back to Projects">
        <i data-lucide="arrow-left"></i>
      </a>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">{{ $project->name }}</h4>
          <span class="badge bg-soft-primary text-primary font-monospace">{{ $project->code }}</span>
          <span class="badge {{ $prioBadge }}">{{ $project->priority }}</span>
          {!! ErpHelper::badge($project->status) !!}
        </div>
        <div class="small text-muted">
          Client:
          @if($project->client)
            <a href="{{ route('clients.show', $project->client) }}" class="fw-medium text-decoration-none">{{ $project->client->company }}</a>
          @else
            <span>—</span>
          @endif
          &bull; Target Delivery: <strong class="text-dark">{{ $project->expected_delivery }}</strong>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('modules.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="layers" class="me-1"></i>Add Module
      </a>
      <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-outline-secondary">
        <i data-lucide="check-square" class="me-1"></i>Add Task
      </a>
      <a href="{{ route('payments.create') }}" class="btn btn-sm btn-outline-success">
        <i data-lucide="indian-rupee" class="me-1"></i>Record Payment
      </a>
      <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-primary px-3">
        <i data-lucide="pencil" class="me-1"></i>Edit Project
      </a>
    </div>
  </div>

  <!-- Financial KPI Strip -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="kpi-label">Project Value</div>
            <div class="kpi-value text-dark">{{ ErpHelper::inr($fin['total_amount']) }}</div>
          </div>
          <div class="kpi-icon bg-soft-primary"><i data-lucide="briefcase"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="kpi-label">Received ({{ $collectionPct }}%)</div>
            <div class="kpi-value text-success">{{ ErpHelper::inr($fin['confirmed_payments']) }}</div>
          </div>
          <div class="kpi-icon bg-soft-success"><i data-lucide="check-circle-2"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="kpi-label">Balance Due</div>
            <div class="kpi-value text-warning">{{ ErpHelper::inr($fin['remaining_balance']) }}</div>
          </div>
          <div class="kpi-icon bg-soft-warning"><i data-lucide="clock"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="kpi-label">Project Expenses</div>
            <div class="kpi-value text-danger">{{ ErpHelper::inr($fin['total_expenses']) }}</div>
          </div>
          <div class="kpi-icon bg-soft-danger"><i data-lucide="receipt"></i></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Workspace -->
  <div class="row g-3 align-items-start">
    <!-- Left Column: Tabbed Workspace -->
    <div class="col-lg-8">
      <div class="erp-card overflow-hidden">
        <div class="erp-card-header-soft pb-0 border-bottom">
          <ul class="nav nav-tabs border-bottom-0 gap-1" role="tablist">
            <li class="nav-item">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tOverview">Overview</button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tModules">
                Modules <span class="badge bg-light text-dark border ms-1">{{ $project->modules->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tMilestones">
                Milestones <span class="badge bg-light text-dark border ms-1">{{ $project->milestones->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tTasks">
                Tasks <span class="badge bg-light text-dark border ms-1">{{ $project->tasks->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tPayments">
                Payments <span class="badge bg-light text-dark border ms-1">{{ $project->payments->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tExpenses">
                Expenses <span class="badge bg-light text-dark border ms-1">{{ $project->expenses->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tAddons">
                Add-ons <span class="badge bg-light text-dark border ms-1">{{ $project->addons->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tTesting">
                QA &amp; Testing <span class="badge bg-light text-dark border ms-1">{{ $project->tests->count() }}</span>
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tFeedback">
                Feedback <span class="badge bg-light text-dark border ms-1">{{ $project->feedbacks->count() }}</span>
              </button>
            </li>
          </ul>
        </div>

        <div class="tab-content">
          <!-- Overview Tab -->
          <div class="tab-pane fade show active p-3 p-md-4" id="tOverview">
            <div class="mb-4">
              <div class="small fw-semibold text-muted text-uppercase mb-1" style="font-size:0.7rem;letter-spacing:0.05em;">Project Scope &amp; Brief</div>
              <p class="text-dark small mb-0" style="line-height:1.6;">{{ $project->description ?: 'No project description added yet.' }}</p>
            </div>

            <div class="small fw-semibold text-muted text-uppercase mb-2" style="font-size:0.7rem;letter-spacing:0.05em;">Key Schedule Dates</div>
            <div class="row g-2 mb-4">
              <div class="col-6 col-md-3">
                <div class="p-2 rounded-2 bg-light border">
                  <div class="text-muted" style="font-size:0.7rem;">Received</div>
                  <div class="fw-semibold small text-dark">{{ $project->received_date ?: '—' }}</div>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="p-2 rounded-2 bg-light border">
                  <div class="text-muted" style="font-size:0.7rem;">Approved</div>
                  <div class="fw-semibold small text-dark">{{ $project->approval_date ?: '—' }}</div>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="p-2 rounded-2 bg-light border">
                  <div class="text-muted" style="font-size:0.7rem;">Start Date</div>
                  <div class="fw-semibold small text-dark">{{ $project->start_date ?: '—' }}</div>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="p-2 rounded-2 bg-light border">
                  <div class="text-muted" style="font-size:0.7rem;">Target Delivery</div>
                  <div class="fw-semibold small text-primary">{{ $project->expected_delivery ?: '—' }}</div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="small fw-semibold text-muted text-uppercase" style="font-size:0.7rem;letter-spacing:0.05em;">Milestone Delivery Roadmap</div>
              <a href="{{ route('modules.index', ['project_id' => $project->id]) }}" class="small text-primary text-decoration-none">Open Module Board</a>
            </div>
            <div class="erp-timeline">
              @forelse($project->milestones as $ms)
                <div class="erp-timeline-item">
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                    <div class="fw-semibold small text-dark">
                      <span class="badge bg-soft-info text-info font-monospace me-1">{{ $ms->code }}</span>
                      {{ $ms->title }}
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <span class="small fw-semibold text-dark">{{ ErpHelper::inr($ms->amount) }}</span>
                      {!! ErpHelper::badge($ms->status) !!}
                    </div>
                  </div>
                  <div class="small text-muted mt-1">Due: {{ $ms->due_date ?: '—' }}</div>
                </div>
              @empty
                <div class="small text-muted">No milestones created yet.</div>
              @endforelse
            </div>
          </div>

          <!-- Modules Tab -->
          <div class="tab-pane fade" id="tModules">
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Module Name</th>
                    <th>Milestone</th>
                    <th>Budget</th>
                    <th>Deadline</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->modules as $m)
                    <tr>
                      <td><span class="fw-semibold text-primary font-monospace">{{ $m->code }}</span></td>
                      <td class="fw-medium text-dark">
                        {{ $m->name }}
                        @if($m->is_addon)
                          <span class="badge bg-soft-warning text-warning ms-1">Add-on</span>
                        @endif
                      </td>
                      <td>
                        @if($m->milestone)
                          <span class="badge bg-soft-info text-info">{{ $m->milestone->code }}</span>
                        @else
                          <span class="small text-muted">—</span>
                        @endif
                      </td>
                      <td class="fw-semibold text-dark">{{ ErpHelper::inr($m->budget) }}</td>
                      <td class="small text-muted">{{ $m->deadline ?: '—' }}</td>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <div class="progress" style="height:6px;width:64px;background:#E2E8F0;">
                            <div class="progress-bar {{ $m->progress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $m->progress }}%"></div>
                          </div>
                          <span class="small text-muted">{{ $m->progress }}%</span>
                        </div>
                      </td>
                      <td>{!! ErpHelper::badge($m->status) !!}</td>
                      <td class="text-end">
                        <a href="{{ route('modules.edit', $m) }}" class="btn btn-sm btn-light border" title="Edit Module">
                          <i data-lucide="pencil"></i>
                        </a>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No modules added yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Milestones Tab -->
          <div class="tab-pane fade" id="tMilestones">
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Milestone Title</th>
                    <th>Due Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->milestones as $ms)
                    <tr>
                      <td><span class="fw-semibold text-primary font-monospace">{{ $ms->code }}</span></td>
                      <td class="fw-medium text-dark">{{ $ms->title }}</td>
                      <td class="small text-muted">{{ $ms->due_date ?: '—' }}</td>
                      <td class="fw-semibold text-dark">{{ ErpHelper::inr($ms->amount) }}</td>
                      <td>{!! ErpHelper::badge($ms->status) !!}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No milestones added yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Tasks Tab -->
          <div class="tab-pane fade" id="tTasks">
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Task</th>
                    <th>Priority</th>
                    <th>Deadline</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->tasks as $t)
                    <tr>
                      <td><a href="{{ route('tasks.show', $t) }}" class="fw-semibold font-monospace">{{ $t->code }}</a></td>
                      <td class="fw-medium text-dark">{{ $t->title }}</td>
                      <td class="small text-muted">{{ $t->priority }}</td>
                      <td class="small text-muted">{{ $t->deadline ?: '—' }}</td>
                      <td>{!! ErpHelper::badge($t->status) !!}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No tasks assigned yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Payments Tab -->
          <div class="tab-pane fade" id="tPayments">
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Receipt #</th>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Amount</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->payments as $pay)
                    <tr>
                      <td class="fw-semibold font-monospace">{{ $pay->code }}</td>
                      <td class="small text-muted">{{ $pay->payment_date }}</td>
                      <td class="small text-muted">{{ $pay->mode }}</td>
                      <td class="fw-semibold text-success">{{ ErpHelper::inr($pay->amount) }}</td>
                      <td>{!! ErpHelper::badge($pay->status) !!}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No payments recorded yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Expenses Tab -->
          <div class="tab-pane fade" id="tExpenses">
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th class="text-end">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->expenses as $e)
                    <tr>
                      <td class="fw-semibold font-monospace">{{ $e->code }}</td>
                      <td><span class="badge bg-light text-dark border">{{ $e->category }}</span></td>
                      <td class="small text-muted">{{ $e->description ?: '—' }}</td>
                      <td class="text-end fw-semibold text-danger">{{ ErpHelper::inr($e->amount) }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No expenses logged yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Add-ons Tab -->
          <div class="tab-pane fade" id="tAddons">
            <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
              <span class="small text-muted">Project add-ons, pricing additions, and timeline extensions</span>
              <a href="{{ route('addons.index', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
                <i data-lucide="plus" class="me-1"></i>Add / Manage Add-ons
              </a>
            </div>
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Add-on Feature</th>
                    <th>Timeline Ext.</th>
                    <th>Price</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->addons as $ad)
                    <tr>
                      <td class="fw-semibold text-primary font-monospace">{{ $ad->code }}</td>
                      <td>
                        <div class="fw-medium text-dark">{{ $ad->title }}</div>
                        @if($ad->module)
                          <span class="badge bg-soft-warning text-warning">Module: {{ $ad->module->code }}</span>
                        @endif
                      </td>
                      <td>
                        @if($ad->extra_days > 0)
                          <span class="badge bg-soft-info text-info">+{{ $ad->extra_days }} days</span>
                        @else
                          <span class="small text-muted">—</span>
                        @endif
                      </td>
                      <td class="fw-semibold text-dark">{{ ErpHelper::inr($ad->amount) }}</td>
                      <td>{!! ErpHelper::badge($ad->status) !!}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No add-ons added for this project yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- QA & Testing Tab -->
          <div class="tab-pane fade" id="tTesting">
            <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
              <span class="small text-muted">QA test cases &amp; module verification for this project</span>
              <a href="{{ route('testing.index', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
                <i data-lucide="plus" class="me-1"></i>Add / Manage Tests
              </a>
            </div>
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Test Case &amp; Module</th>
                    <th>Type</th>
                    <th>Severity</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->tests as $tst)
                    <tr>
                      <td class="fw-semibold text-primary font-monospace">{{ $tst->code }}</td>
                      <td>
                        <div class="fw-medium text-dark">{{ $tst->title }}</div>
                        <div class="small text-muted">{{ $tst->module?->name ?: 'General' }}</div>
                      </td>
                      <td><span class="badge bg-light text-dark border">{{ $tst->test_type }}</span></td>
                      <td class="small text-muted">{{ $tst->severity }}</td>
                      <td>{!! ErpHelper::badge($tst->status) !!}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No test cases logged for this project yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- Client Feedback Tab -->
          <div class="tab-pane fade" id="tFeedback">
            <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
              <span class="small text-muted">Client UAT reviews &amp; feedback for this project</span>
              <a href="{{ route('feedback.index', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
                <i data-lucide="plus" class="me-1"></i>Add / Manage Feedback
              </a>
            </div>
            <div class="table-responsive">
              <table class="table table-erp mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Feedback</th>
                    <th>Category</th>
                    <th>Rating</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($project->feedbacks as $fb)
                    <tr>
                      <td class="fw-semibold text-primary font-monospace">{{ $fb->code }}</td>
                      <td>
                        <div class="fw-medium text-dark">{{ $fb->title }}</div>
                        <div class="small text-muted text-truncate" style="max-width:240px;">{{ $fb->comments }}</div>
                      </td>
                      <td><span class="badge bg-light text-dark border">{{ $fb->category }}</span></td>
                      <td class="small text-warning fw-semibold">{{ $fb->rating }}/5 ★</td>
                      <td>{!! ErpHelper::badge($fb->status) !!}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No client feedback logged for this project yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
      <!-- Delivery Progress Card -->
      <div class="erp-card mb-3 overflow-hidden">
        <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
          <h6 class="erp-card-title mb-0">Delivery Progress</h6>
          <span class="fw-bold text-primary">{{ $project->progress }}%</span>
        </div>
        <div class="erp-card-body">
          <div class="progress mb-3" style="height:8px;background:#E2E8F0;">
            <div class="progress-bar {{ $project->progress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $project->progress }}%"></div>
          </div>
          <div class="row g-2 text-center small">
            <div class="col-6">
              <div class="p-2 rounded-2 bg-light border">
                <div class="text-muted" style="font-size:0.7rem;">Modules Done</div>
                <div class="fw-bold text-dark">{{ $completedModules }} / {{ $project->modules->count() }}</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-2 rounded-2 bg-light border">
                <div class="text-muted" style="font-size:0.7rem;">Tasks Done</div>
                <div class="fw-bold text-dark">{{ $completedTasks }} / {{ $project->tasks->count() }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Client & Quotation Card -->
      <div class="erp-card mb-3 overflow-hidden">
        <div class="erp-card-header-soft d-flex justify-content-between align-items-center">
          <h6 class="erp-card-title mb-0">Client &amp; Source</h6>
          @if($project->client)
            <a href="{{ route('clients.show', $project->client) }}" class="small text-primary text-decoration-none">Open Profile</a>
          @endif
        </div>
        <div class="erp-card-body small">
          @if($project->client)
            <div class="fw-semibold text-dark">{{ $project->client->company }}</div>
            <div class="text-muted mb-2">{{ $project->client->contact_person }}</div>
            <div class="d-flex justify-content-between py-1 border-top">
              <span class="text-muted">Mobile</span>
              <span class="text-dark">{{ $project->client->mobile }}</span>
            </div>
            <div class="d-flex justify-content-between py-1">
              <span class="text-muted">Email</span>
              <span class="text-dark">{{ $project->client->email ?: '—' }}</span>
            </div>
          @else
            <div class="text-muted">No client linked.</div>
          @endif
          @if($project->quotation)
            <div class="d-flex justify-content-between py-1 border-top mt-1 pt-2">
              <span class="text-muted">Quotation</span>
              <a href="{{ route('quotations.show', $project->quotation) }}" class="fw-semibold font-monospace text-decoration-none">
                {{ $project->quotation->quotation_number }}
              </a>
            </div>
          @endif
        </div>
      </div>

      <!-- Net Profitability Card -->
      <div class="erp-card overflow-hidden">
        <div class="erp-card-header-soft">
          <h6 class="erp-card-title mb-0">Financial Health</h6>
        </div>
        <div class="erp-card-body small">
          <div class="d-flex justify-content-between py-1">
            <span class="text-muted">Contract Value</span>
            <span class="fw-semibold text-dark">{{ ErpHelper::inr($fin['total_amount']) }}</span>
          </div>
          <div class="d-flex justify-content-between py-1">
            <span class="text-muted">Confirmed Payments</span>
            <span class="fw-semibold text-success">{{ ErpHelper::inr($fin['confirmed_payments']) }}</span>
          </div>
          <div class="d-flex justify-content-between py-1 border-bottom mb-2">
            <span class="text-muted">Total Expenses</span>
            <span class="fw-semibold text-danger">{{ ErpHelper::inr($fin['total_expenses']) }}</span>
          </div>
          <div class="p-2 rounded-2 d-flex justify-content-between align-items-center" style="background:#EFF6FF;border:1px solid #BFDBFE;">
            <span class="fw-semibold text-dark">Net Cash Position</span>
            <span class="fw-bold {{ $fin['profit'] >= 0 ? 'text-primary' : 'text-danger' }}">{{ ErpHelper::inr($fin['profit']) }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
