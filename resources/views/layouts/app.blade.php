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

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    if (window.lucide) {
      lucide.createIcons();
    }

    // Global jQuery Validation setup with Bootstrap 5 styling for all forms
    if (window.jQuery && $.validator) {
      $.validator.setDefaults({
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function (element) {
          $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function (element) {
          $(element).removeClass('is-invalid').addClass('is-valid');
        },
        errorPlacement: function (error, element) {
          if (element.parent('.input-group').length) {
            error.insertAfter(element.parent());
          } else {
            error.insertAfter(element);
          }
        }
      });

      $(function () {
        $('form').each(function () {
          const $form = $(this);
          const method = ($form.attr('method') || 'GET').toUpperCase();
          if (method === 'GET' || $form.data('no-validate') || $form.attr('id') === 'leadModalForm') {
            return;
          }
          $form.validate({
            rules: {
              mobile: { required: true, digits: true, minlength: 10, maxlength: 13 },
              whatsapp: { digits: true, minlength: 10, maxlength: 13 },
              email: { email: true },
              budget: { number: true, min: 0 },
              amount: { number: true, min: 1 }
            }
          });
        });
      });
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
