@extends('layouts.app')

@section('title', 'Client Management')
@section('breadcrumb', 'CRM & Sales / Clients')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header">
      <form method="GET" action="{{ route('clients.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px;" placeholder="Search client, company, GSTIN...">
        <select name="status" class="form-select form-select-sm" style="width:140px;" onchange="this.form.submit()">
          <option value="">All Status</option>
          <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
          <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button class="btn btn-sm btn-light border" type="submit">Filter</button>
      </form>
      <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Client</a>
    </div>

    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Code</th><th>Company &amp; Contact</th><th>Mobile / Email</th><th>Type</th><th>GSTIN</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse($clients as $c)
            <tr>
              <td><a href="{{ route('clients.show', $c) }}" class="fw-semibold">{{ $c->code }}</a></td>
              <td><div class="fw-semibold">{{ $c->company }}</div><div class="small text-muted">{{ $c->contact_person }}</div></td>
              <td><div>{{ $c->mobile }}</div><div class="small text-muted">{{ $c->email }}</div></td>
              <td>{{ $c->type }}</td>
              <td class="small">{{ $c->gstin ?: 'Unregistered' }}</td>
              <td>{!! ErpHelper::badge($c->status) !!}</td>
              <td class="text-end">
                <a href="{{ route('clients.show', $c) }}" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></a>
                <a href="{{ route('clients.edit', $c) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('clients.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete client?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No clients found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3 border-top">{{ $clients->links() }}</div>
  </div>
@endsection
