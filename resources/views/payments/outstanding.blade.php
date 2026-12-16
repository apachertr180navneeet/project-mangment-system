@extends('layouts.app')

@section('title', 'Outstanding Payments')
@section('breadcrumb', 'Finance / Outstanding Payments')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Project-wise Outstanding Balances</h6><a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary">Record Payment</a></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Project</th><th>Client</th><th>Approved Value</th><th>Paid</th><th>Remaining Balance</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($projects as $row)
            @php
              $p = $row['project'];
              $f = $row['fin'];
              $wa = ErpHelper::whatsappUrl($p->client?->whatsapp ?: $p->client?->mobile, "Dear {$p->client?->contact_person}, gentle reminder regarding pending balance of " . ErpHelper::inr($f['remaining_balance']) . " for {$p->name}.");
            @endphp
            <tr>
              <td><a href="{{ route('projects.show', $p) }}" class="fw-semibold">{{ $p->name }}</a></td>
              <td>{{ $p->client?->company }}</td>
              <td>{{ ErpHelper::inr($f['total_amount']) }}</td>
              <td class="text-success">{{ ErpHelper::inr($f['confirmed_payments']) }}</td>
              <td class="fw-bold text-warning">{{ ErpHelper::inr($f['remaining_balance']) }}</td>
              <td><a href="{{ $wa }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="bi bi-whatsapp me-1"></i>Remind</a></td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No outstanding payments!</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
