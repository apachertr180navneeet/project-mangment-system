<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') | GSG WebSoft ERP</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>
  <div class="erp-wrapper">
    @include('layouts.partials.sidebar')

    <div class="erp-main">
      @include('layouts.partials.header')

      <main class="erp-content">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show small py-2 no-print" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show small py-2 no-print" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @yield('content')
      </main>

      @include('layouts.partials.footer')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    if (window.lucide) {
      lucide.createIcons();
    }
    const toggleBtn = document.getElementById('erpSidebarToggle');
    const backdrop = document.getElementById('erpSidebarBackdrop');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        if (window.innerWidth < 992) document.body.classList.toggle('sidebar-mobile-open');
        else document.body.classList.toggle('sidebar-collapsed');
      });
    }
    if (backdrop) {
      backdrop.addEventListener('click', () => document.body.classList.remove('sidebar-mobile-open'));
    }
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        document.getElementById('erpGlobalSearch')?.focus();
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
