@extends('layouts.app')

@section('title', 'Financial Reports')
@section('breadcrumb', 'Reports / Financial Reports')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Project-wise Revenue, Collection, Expense &amp; Net Profitability</h6><button onclick="window.print()" class="btn btn-sm btn-outline-primary no-print">Export / Print</button></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Project</th><th>Approved Value</th><th>Received</th><th>Outstanding</th><th>Expenses</th><th>Net Cashflow</th></tr></thead>
        <tbody>
          @foreach($projects as $row)
            @php $p = $row['project']; $f = $row['fin']; @endphp
            <tr>
              <td class="fw-semibold">{{ $p->name }}</td>
              <td>{{ ErpHelper::inr($f['total_amount']) }}</td>
              <td class="text-success">{{ ErpHelper::inr($f['confirmed_payments']) }}</td>
              <td class="text-warning">{{ ErpHelper::inr($f['remaining_balance']) }}</td>
              <td class="text-danger">{{ ErpHelper::inr($f['total_expenses']) }}</td>
              <td class="fw-bold text-primary">{{ ErpHelper::inr($f['profit']) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
