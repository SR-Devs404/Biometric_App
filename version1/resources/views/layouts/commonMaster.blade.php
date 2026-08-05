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
@if(auth()->check() && auth()->user()->theme == 0)
<link rel="stylesheet" href="{{ asset('assets/demo.css') }}">
@else
    <link rel="stylesheet" href="{{ asset('assets/core_dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/demo_dark.css') }}">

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
  @include('content/alert/notification')
  @include('content/alert/notification-pannel')
  @include('content/alert/notifyScript')
    @include('content/alert/voice') 
    @include('content/alert/voiceHelpTab')
  @include('layouts/sections/scripts')
 
<script>
    function confirmAndSubmit(formSelector, routeUrl, reload = true) {
    const $form = $(formSelector);
    const formData = $form.serialize();

    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, submit it!',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            showLoader();
            $.ajax({
                url: routeUrl,
                type: 'POST',
                data: formData,
                success: function (response) {
                    hideLoader();
                    if (response.success) {
                        showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                        if (reload) {
                            setTimeout(() => location.reload(), 3000);
                        }
                    } else {
                        showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                    }
                },
                error: function (xhr) {
                    hideLoader();
                    const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                    showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                },
            });
        }
    });
}

</script>
<script>
window.showAlert = function(message, alertType, iconClass) {
    const $alert = $('#alertContainer');
    const $progress = $alert.find('.progress-bar');

    // Stop previous animations and hide alert
    $alert.stop(true, true).hide();

    // Reset progress bar to full width
    $progress.stop(true, true).css({ width: '100%' });

    // Set message, type, icon
    $('#alertMessage').text(message);
    $alert.removeClass('alert-success alert-danger').addClass(alertType);
    $alert.find('.icon-left i').attr('class', iconClass);

    // Show alert
    $alert.show();

    // Trigger CSS transition from 100% → 0%
    setTimeout(() => {
        $progress.css({ width: '0%' });
    }, 50); // small delay to allow DOM to render width: 100%

    // Fade out after 3 seconds
    setTimeout(() => {
        $alert.fadeOut(() => {
            $progress.css({ width: '100%' }); // reset for next alert
        });
    }, 3000);
}
</script>

<script>
    window.showLoader = function() {
        $('#loadingOverlay').fadeIn();
    }

    window.hideLoader = function() {
        $('#loadingOverlay').fadeOut();
    }
</script>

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
