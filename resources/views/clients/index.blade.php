@extends('layouts.app')

@section('title', 'Clients')
@section('breadcrumb', 'CRM / Clients')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h4 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Clients</h4>
      <div class="small text-muted">Manage client profiles, GSTIN details, and project history.</div>
    </div>
    <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Client</a>
  </div>

  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('clients.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search client, company, GSTIN...">
        <select name="status" class="form-select form-select-sm" style="width:140px;" onchange="this.form.submit()">
          <option value="">All Status</option>
          <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
          <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button class="btn btn-sm btn-light border" type="submit">Apply</button>
      </form>
      <span class="small text-muted">{{ $clients->total() }} client(s)</span>
    </div>

    @if($clients->count())
      <div class="table-responsive">
        <table class="table table-erp">
          <thead><tr><th>Code</th><th>Company &amp; Contact</th><th>Mobile / Email</th><th>Type</th><th>GSTIN</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            @foreach($clients as $c)
              <tr>
                <td><a href="{{ route('clients.show', $c) }}" class="fw-semibold">{{ $c->code }}</a></td>
                <td><div class="fw-medium">{{ $c->company }}</div><div class="small text-muted">{{ $c->contact_person }}</div></td>
                <td><div>{{ $c->mobile }}</div><div class="small text-muted">{{ $c->email }}</div></td>
                <td>{{ $c->type }}</td>
                <td class="small text-muted">{{ $c->gstin ?: 'Unregistered' }}</td>
                <td>{!! ErpHelper::badge($c->status) !!}</td>
                <td class="text-end">
                  <div class="dropdown">
                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i data-lucide="more-horizontal"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('clients.show', $c) }}"><i data-lucide="eye"></i>View Profile</a></li>
                      <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('clients.edit', $c) }}"><i data-lucide="pencil"></i>Edit</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <form method="POST" action="{{ route('clients.destroy', $c) }}" onsubmit="return confirm('Delete client?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2"><i data-lucide="trash-2"></i>Delete</button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top">{{ $clients->links() }}</div>
    @else
      <div class="erp-empty-state">
        <div class="erp-empty-icon"><i data-lucide="building-2"></i></div>
        <div class="fw-semibold text-dark mb-1">No clients yet</div>
        <div class="small text-muted mb-3">Add your first client or convert a qualified lead.</div>
        <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>Add Client</a>
      </div>
    @endif
  </div>
@endsection
