@extends('layouts.app')

@section('title', 'Lead Follow-ups')
@section('breadcrumb', 'CRM & Sales / Lead Follow-ups')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Scheduled Lead Follow-ups</h6><a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">All Leads</a></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Follow-up Date</th><th>Lead</th><th>Client</th><th>Budget</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          @foreach($leads as $l)
            <tr>
              <td class="fw-semibold">{{ $l->follow_up_date }}</td>
              <td><a href="{{ route('leads.show', $l) }}">{{ $l->lead_code }}</a></td>
              <td>{{ $l->company }}<div class="small text-muted">{{ $l->client_name }}</div></td>
              <td>{{ ErpHelper::inr($l->budget) }}</td>
              <td>{!! ErpHelper::badge($l->status) !!}</td>
              <td>
                <a href="{{ ErpHelper::whatsappUrl($l->whatsapp ?: $l->mobile, 'Hi ' . $l->client_name . ', following up on ' . $l->category) }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="bi bi-whatsapp"></i></a>
                <a href="{{ route('leads.show', $l) }}" class="btn btn-sm btn-light border">Open</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
