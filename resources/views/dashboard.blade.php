@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <!-- Executive Welcome Strip -->
  <div class="erp-hero-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 mb-2">
        <i class="bi bi-stars me-1"></i>GSG WebSoft Command Center
      </span>
      <h4 class="fw-bold mb-1">Welcome back, {{ auth()->user()->name ?? 'Navneet' }}</h4>
      <div class="small text-white-50">Here is your live business snapshot across leads, active projects, and INR collections.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('leads.create') }}" class="btn btn-sm btn-light fw-semibold"><i class="bi bi-plus-lg me-1"></i>New Lead</a>
      <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-file-earmark-plus me-1"></i>New Quotation</a>
      <a href="{{ route('projects.create') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-kanban me-1"></i>New Project</a>
      <a href="{{ route('payments.create') }}" class="btn btn-sm btn-success"><i class="bi bi-currency-rupee me-1"></i>Record Payment</a>
    </div>
  </div>
@endsection
