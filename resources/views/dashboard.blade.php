@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <div class="erp-card">
    <div class="erp-card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <h4 class="fw-bold mb-1" style="letter-spacing:-0.02em;">Good day, {{ auth()->user()->name ?? 'Navneet' }}</h4>
        <div class="small text-muted">Overview of your CRM pipeline, project delivery, and INR collections.</div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('leads.create') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="user-plus" class="me-1"></i>New Lead</a>
        <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="file-plus" class="me-1"></i>New Quotation</a>
        <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary"><i data-lucide="plus" class="me-1"></i>New Project</a>
      </div>
    </div>
  </div>
@endsection
