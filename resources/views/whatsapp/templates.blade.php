@extends('layouts.app')

@section('title', 'WhatsApp Templates')
@section('breadcrumb', 'Communication / Templates')

@section('content')
  <div class="erp-card">
    <div class="erp-card-header"><h6 class="erp-card-title">Dynamic Variable Templates</h6><a href="{{ route('whatsapp.index') }}" class="btn btn-sm btn-success"><i class="bi bi-whatsapp me-1"></i>Send Message</a></div>
    <div class="table-responsive">
      <table class="table table-erp">
        <thead><tr><th>Code</th><th>Template Name</th><th>Body</th></tr></thead>
        <tbody>@foreach($templates as $t)<tr><td>{{ $t->code }}</td><td class="fw-semibold">{{ $t->name }}</td><td class="small">{{ $t->body }}</td></tr>@endforeach</tbody>
      </table>
    </div>
  </div>
@endsection
