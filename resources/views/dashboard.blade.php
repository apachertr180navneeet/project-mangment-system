@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <style>
    .dash-hero-card {
      background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 65%, #EFF6FF 100%);
      border: 1px solid #E2E8F0;
      border-top: 3px solid #2563EB;
      border-radius: 14px;
      padding: 1.75rem 2rem;
      color: #0F172A;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    }
    .dash-date-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      background: #EFF6FF;
      color: #1D4ED8;
      border: 1px solid #BFDBFE;
      border-radius: 999px;
      padding: 0.3rem 0.85rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    .dash-action-tile {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 12px;
      padding: 0.8rem 1rem;
      color: #0F172A;
      transition: all 0.16s ease;
      text-decoration: none;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .dash-action-tile:hover {
      background: #EFF6FF;
      border-color: #93C5FD;
      color: #1D4ED8;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.1);
    }
    .dash-action-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: #EFF6FF;
      color: #2563EB;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.05rem;
      flex-shrink: 0;
      transition: all 0.16s ease;
    }
    .dash-action-tile:hover .dash-action-icon {
      background: #2563EB;
      color: #FFFFFF;
    }
  </style>

  <div class="dash-hero-card">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <div class="dash-date-pill mb-3">
          <i class="bi bi-calendar3"></i>
          <span>{{ now()->format('l, d M Y') }} &bull; FY 2026-27</span>
        </div>
        <h3 class="fw-bold mb-2" style="letter-spacing:-0.02em;color:#0F172A;">
          Welcome back, {{ auth()->user()->name ?? 'Navneet' }}
        </h3>
        <p class="text-muted mb-0 small" style="max-width:440px;font-size:0.88rem;">
          GSG WebSoft Command Center &mdash; manage your leads, client quotations, project milestones, and INR collections in one place.
        </p>
      </div>

      <div class="col-lg-6">
        <div class="row g-2">
          <div class="col-6">
            <a href="{{ route('leads.create') }}" class="dash-action-tile">
              <span class="dash-action-icon"><i class="bi bi-person-plus"></i></span>
              <div>
                <div class="fw-semibold small lh-1">New Lead</div>
                <div class="text-muted mt-1" style="font-size:0.72rem;">Add inquiry</div>
              </div>
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('quotations.create') }}" class="dash-action-tile">
              <span class="dash-action-icon"><i class="bi bi-file-earmark-plus"></i></span>
              <div>
                <div class="fw-semibold small lh-1">New Quotation</div>
                <div class="text-muted mt-1" style="font-size:0.72rem;">Send GST quote</div>
              </div>
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('projects.create') }}" class="dash-action-tile">
              <span class="dash-action-icon"><i class="bi bi-kanban"></i></span>
              <div>
                <div class="fw-semibold small lh-1">New Project</div>
                <div class="text-muted mt-1" style="font-size:0.72rem;">Start delivery</div>
              </div>
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('payments.create') }}" class="dash-action-tile">
              <span class="dash-action-icon"><i class="bi bi-currency-rupee"></i></span>
              <div>
                <div class="fw-semibold small lh-1">Record Payment</div>
                <div class="text-muted mt-1" style="font-size:0.72rem;">Log INR receipt</div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
