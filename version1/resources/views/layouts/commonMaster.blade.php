<!DOCTYPE html>

<html class="light-style layout-menu-fixed" data-theme="theme-default" data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{url('/')}}" data-framework="laravel" data-template="vertical-menu-laravel-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') | {{ config('custom.appSuffix') ? config('custom.appSuffix') : '' }} </title>
  <meta name="description" content="{{ config('variables.templateDescription') ? config('variables.templateDescription') : '' }}" />
  <meta name="keywords" content="{{ config('variables.templateKeyword') ? config('variables.templateKeyword') : '' }}">
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Canonical SEO -->
  <link rel="canonical" href="{{ config('variables.productPage') ? config('variables.productPage') : '' }}">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset(config('custom.appIcon')) }}" />

  

  <!-- Include Styles -->
  @include('layouts/sections/styles')
  <!-- <link rel="stylesheet" href="{{ asset('assets/css/table.css') }}"> -->
<link rel="stylesheet" href="{{ asset('assets/css/alert.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/select.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/modal.css') }}">
@if(auth()->check() && auth()->user()->theme == 1)
    <link rel="stylesheet" href="{{ asset('assets/core_dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/demo_dark.css') }}">
@else
    <link rel="stylesheet" href="{{ asset('assets/demo.css') }}">
@endif


  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes') 
  <script src="{{ asset('assets/js/theme.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="{{ asset('assets/js/select.js') }}"></script>
<script src="{{ asset('assets/js/delete.js') }}"></script>
<script src="{{ asset('assets/js/loader.js') }}"></script>
<script>
let idleTime = 0;
let sessionCheckInterval = 60000; // Check session every 60 seconds (1 minute)

$(document).ready(function () {
    // Reset idle timer when user interacts
    $(document).on('mousemove keydown click scroll', function () {
        idleTime = 0;
    });

    // Start idle timer
    setInterval(() => {
        idleTime++;

        if (idleTime >= 60) { // 60 minutes = 1 hour
            logoutUser();
        }
    }, 60000); // Runs every minute

    // Function to check session and log out
    function logoutUser() {
        $.ajax({
            url: "{{ route('session-check') }}",
            type: 'GET',
            success: function (response) {
                if (!response.active) {
                    Swal.fire({
                        title: 'Session Expired',
                        text: 'Your session has expired. Please log in again.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = "{{ route('logout') }}";
                        var youtubeLink = "{{ $settings->youtube_link }}";
                        window.open(youtubeLink,'_blank');
                    });
                }
            }
        });
    }
});
</script>


@stack('scripts')

</head>

<body>
  

  <!-- Layout Content -->
  @yield('layoutContent')
  <link rel="stylesheet" href="{{ asset('assets/css/table.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/alert.css') }}">

<style>
  /* Ensure the content is scrollable horizontally */
  #scrollable-container {
      overflow-x: auto;
      position: relative; /* Ensure it's positioned relative for children positioning */
  }

  /* Ensure the buttons move with the horizontal scrollbar but fixed vertically */
  .dt-action-buttons, .add-new, #DataTables_Table_0_filter {
      position: sticky;
      top: 0; /* Fixed to the top for vertical scroll */
      z-index: 10; /* Ensure it appears above the table during scroll */
      padding: 10px;
  }

  :root {
    --primary-color: {{ $themeColors->primaryColor }};
  --primary-hover-color: {{ $themeColors->hoverColor }};
  --primary-focus-color: {{ $themeColors->focusColor }};
  --primary-text-color: {{ $themeColors->textColor }};
  
  }
</style>
  <!--/ Layout Content -->

 
  <!-- Include Scripts -->
  @include('layouts/sections/scripts')
  <!-- Scripts -->

    
  @push('scripts')
    <!-- <script>
            setTheme(
                '{{ $themeColors->primaryColor }}', 
                '{{ $themeColors->hoverColor }}', 
                '{{ $themeColors->focusColor }}', 
                '{{ $themeColors->textColor }}'
            );
    </script> -->
@endpush

    @stack('scripts')
</body>

</html>
