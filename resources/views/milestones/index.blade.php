@extends('layouts.app')

@section('title', 'Project Milestones')
@section('breadcrumb', 'Project Management / Milestones')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">All Project Milestones</h6><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#mlsModal"><i class="bi bi-plus-lg me-1"></i>Add Milestone</button></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>ID</th><th>Project</th><th>Milestone</th><th>Due Date</th><th>Amount</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          @foreach($milestones as $m)
            <tr>
              <td>{{ $m->code }}</td>
              <td>{{ $m->project?->name }}</td>
              <td class="fw-semibold">{{ $m->title }}</td>
              <td>{{ $m->due_date }}</td>
              <td>{{ ErpHelper::inr($m->amount) }}</td>
              <td>{!! ErpHelper::badge($m->status) !!}</td>
              <td class="text-end">
                @if($m->status !== 'Completed')
                  <form method="POST" action="{{ route('milestones.complete', $m) }}">@csrf<button class="btn btn-sm btn-outline-success">Complete</button></form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="mlsModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header">
      <div class="d-flex align-items-center gap-2">
        <span class="kpi-icon bg-soft-primary" style="width:32px;height:32px;"><i data-lucide="flag"></i></span>
        <h6 class="modal-title fw-semibold mb-0">Add Milestone</h6>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <form method="POST" action="{{ route('milestones.store') }}">
      @csrf
      <div class="modal-body row g-3">
        <div class="col-12"><label class="form-label">Project</label><select name="project_id" class="form-select">@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
        <div class="col-12"><label class="form-label">Milestone Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" placeholder="e.g. Phase 1 UAT Sign-off" required></div>
        <div class="col-md-6"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ now()->addDays(15)->toDateString() }}" required></div>
        <div class="col-md-6"><label class="form-label">Amount (INR)</label><input type="number" name="amount" class="form-control" value="100000" required></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Milestone</button></div>
    </form>
  </div></div></div>
@endsection
