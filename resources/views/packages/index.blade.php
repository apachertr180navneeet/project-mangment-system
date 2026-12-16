@extends('layouts.app')

@section('title', 'Package Management')
@section('breadcrumb', 'CRM & Sales / Packages')

@section('content')
  @php use App\Support\ErpHelper; @endphp
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Fixed-price service packages for Website, ERP, Mobile App, and Custom projects.</div>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#pkgModal"><i class="bi bi-plus-lg me-1"></i>Add Package</button>
  </div>

  <div class="row g-3">
    @foreach($packages as $p)
      <div class="col-md-6 col-xl-4">
        <div class="erp-card h-100 d-flex flex-column">
          <div class="erp-card-header">
            <div><span class="badge bg-soft-primary mb-1">{{ $p->category }}</span><h6 class="erp-card-title">{{ $p->name }}</h6></div>
            <div class="fw-bold text-primary fs-5">{{ ErpHelper::inr($p->price) }}</div>
          </div>
          <div class="erp-card-body flex-grow-1">
            <div class="small text-muted mb-2"><i class="bi bi-clock me-1"></i>Timeline: {{ $p->duration }}</div>
            <ul class="small ps-3 mb-0">
              @foreach($p->features ?? [] as $f)<li>{{ $f }}</li>@endforeach
            </ul>
          </div>
          <div class="p-3 border-top d-flex justify-content-between">
            <a href="{{ route('quotations.create', ['pkg' => $p->id]) }}" class="btn btn-sm btn-outline-primary">Use in Quotation</a>
            <form method="POST" action="{{ route('packages.destroy', $p) }}" onsubmit="return confirm('Delete package?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="modal fade" id="pkgModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header">
      <div class="d-flex align-items-center gap-2">
        <span class="kpi-icon bg-soft-primary" style="width:32px;height:32px;"><i data-lucide="package"></i></span>
        <h6 class="modal-title fw-semibold mb-0">Add Service Package</h6>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <form method="POST" action="{{ route('packages.store') }}">
      @csrf
      <div class="modal-body row g-3">
        <div class="col-12"><label class="form-label">Package Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" placeholder="e.g. Corporate Website Starter" required></div>
        <div class="col-md-6"><label class="form-label">Category</label><select name="category" class="form-select"><option>Website Packages</option><option>ERP Packages</option><option>Mobile App Packages</option><option>Custom Packages</option></select></div>
        <div class="col-md-6"><label class="form-label">Price (INR) <span class="text-danger">*</span></label><input type="number" name="price" class="form-control" placeholder="75000" required></div>
        <div class="col-12"><label class="form-label">Delivery Duration</label><input type="text" name="duration" class="form-control" value="4 Weeks"></div>
        <div class="col-12"><label class="form-label">Features (comma separated)</label><textarea name="features_text" class="form-control" rows="2" placeholder="Responsive UI, Admin Panel, SEO..."></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Package</button></div>
    </form>
  </div></div></div>
@endsection
