@extends('layouts.app')

@section('title', 'Reminders')
@section('breadcrumb', 'Communication / Reminders')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Today</div><div class="kpi-value text-primary">{{ $counts['today'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Upcoming</div><div class="kpi-value text-info">{{ $counts['upcoming'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Overdue</div><div class="kpi-value text-danger">{{ $counts['overdue'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="kpi-card"><div class="kpi-label">Completed</div><div class="kpi-value text-success">{{ $counts['completed'] }}</div></div></div>
  </div>

  <div class="erp-card">
    <div class="erp-card-header">
      <div class="btn-group btn-group-sm">
        @foreach(['all' => 'All', 'today' => 'Today', 'upcoming' => 'Upcoming', 'overdue' => 'Overdue', 'completed' => 'Completed'] as $key => $lbl)
          <a href="{{ route('reminders.index', ['filter' => $key]) }}" class="btn btn-outline-primary {{ $filter === $key ? 'active' : '' }}">{{ $lbl }}</a>
        @endforeach
      </div>
      <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#remModal"><i class="bi bi-plus-lg me-1"></i>Add Reminder</button>
    </div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Title</th><th>Category</th><th>Due Date &amp; Time</th><th>Related</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          @foreach($reminders as $r)
            <tr>
              <td class="fw-semibold">{{ $r->title }}</td>
              <td><span class="badge bg-light text-dark border">{{ $r->category }}</span></td>
              <td>{{ $r->due_date }} {{ $r->due_time }}</td>
              <td>{{ $r->related }}</td>
              <td>{!! ErpHelper::badge($r->status === 'Pending' && $r->due_date < $today ? 'Delayed' : $r->status) !!}</td>
              <td class="text-end">
                @if($r->status !== 'Completed')
                  <form method="POST" action="{{ route('reminders.complete', $r) }}">@csrf<button class="btn btn-sm btn-outline-success">Complete</button></form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="remModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header">
      <div class="d-flex align-items-center gap-2">
        <span class="kpi-icon bg-soft-primary" style="width:32px;height:32px;"><i data-lucide="bell-ring"></i></span>
        <h6 class="modal-title fw-semibold mb-0">Schedule Reminder</h6>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <form method="POST" action="{{ route('reminders.store') }}">
      @csrf
      <div class="modal-body row g-3">
        <div class="col-12"><label class="form-label">Reminder Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" placeholder="e.g. Follow up on quotation" required></div>
        <div class="col-12"><label class="form-label">Category</label><select name="category" class="form-select"><option>Lead Follow-up</option><option>Quotation Follow-up</option><option>Payment Due</option><option>Task Deadline</option><option>Project Deadline</option><option>Weekly Client Update</option></select></div>
        <div class="col-md-6"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
        <div class="col-md-6"><label class="form-label">Time</label><input type="time" name="due_time" class="form-control" value="11:00"></div>
        <div class="col-12"><label class="form-label">Related Code</label><input type="text" name="related" class="form-control" placeholder="e.g. GSG-P02"></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Reminder</button></div>
    </form>
  </div></div></div>
@endsection
