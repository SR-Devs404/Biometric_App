@php
$containerNav = $containerNav ?? 'container-fluid';
$navbarDetached = ($navbarDetached ?? '');
@endphp

<!-- Navbar -->
@if(isset($navbarDetached) && $navbarDetached == 'navbar-detached')
<nav class="layout-navbar {{$containerNav}} navbar navbar-expand-xl {{$navbarDetached}} align-items-center bg-navbar-theme" id="layout-navbar">
@endif
@if(isset($navbarDetached) && $navbarDetached == '')
<nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="{{$containerNav}}">
@endif

<!--  Brand demo (display only for navbar-full and hide on below xl) -->
@if(isset($navbarFull))
<div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
    <a href="{{url('/')}}" class="app-brand-link gap-2">
        <span class="app-brand-logo demo">
            @include('_partials.macros',["height"=>20])
        </span>
        <span class="app-brand-text demo menu-text fw-semibold ms-1">{{config('variables.templateName')}}</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="mdi menu-toggle-icon d-xl-block align-middle mdi-20px"></i>
    </a>
</div>
@endif

<!-- ! Not required for layout-without-menu -->
@if(!isset($navbarHideToggle))
<div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ?' d-xl-none ' : '' }}">
    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
        <i class="mdi mdi-menu mdi-24px"></i>
    </a>
</div>
@endif

<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
    <!-- Search -->
    <!-- <div class="navbar-nav align-items-center">
        <div class="nav-item d-flex align-items-center">
            <i class="mdi mdi-magnify mdi-24px lh-0"></i>
            <input type="text" class="form-control border-0 shadow-none bg-body" placeholder="Search..." aria-label="Search...">
        </div>
    </div> -->
    <!-- /Search -->
    
    <ul class="navbar-nav flex-row align-items-center ms-auto">
 
     <li class="nav-item">
  <a href="{{ asset('help/Application_Help_Illustrated_Final.pdf') }}" 
     target="_blank" 
     class="nav-link" 
     title="Help">
      <i class="mdi mdi-help-circle fs-4 text-success"></i>
  </a>
</li>

        <!-- Place this tag where you want the button to render. -->
         <li class="nav-item lh-1 me-3">
         <div class="form-check form-switch d-flex align-items-center">
            <input class="form-check-input" type="checkbox" id="themeToggle" 
                {{ auth()->user()->theme == 1 ? 'checked' : '' }}>
                <i id="themeIcon" class="me-1 mdi {{ auth()->user()->theme == 1 ? 'mdi-white-balance-sunny text-white' : 'mdi-moon-waning-crescent' }}"></i>
        </div>


         </li>

         
        <!-- <li class="nav-item lh-1 me-3">
    <div class="form-check form-switch d-flex align-items-center">

        <input class="form-check-input" type="checkbox" id="liveToggle" {{ $settings->live == 1 ? 'checked' : '' }}>
        <label class="form-check-label me-1" for="liveToggle">Live</label>
    </div>
</li> -->

        <!-- User -->
        <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
            @if ($settings->live == 1)
                            @if (!empty(auth()->user()->profile_image))
                                <div class="avatar avatar-online">
                                        <img src="{{ asset('profile_images/' . auth()->user()->profile_image) }}" alt class="w-px-40 h-auto rounded-circle">
                                </div>
                            @else
                                <div class="avatar avatar-online">
                                    <img src="{{ asset("assets/img/avatars/1.png") }}" alt class="w-px-40 h-auto rounded-circle">
                                </div>
                            @endif
                            @else
                            @if (!empty(auth()->user()->profile_image))
                                <div class="avatar avatar-offline">
                                        <img src="{{ asset('profile_images/' . auth()->user()->profile_image) }}" alt class="w-px-40 h-auto rounded-circle">
                                </div>
                            @else
                                <div class="avatar avatar-offline">
                                    <img src="{{ asset("assets/img/avatars/1.png") }}" alt class="w-px-40 h-auto rounded-circle">
                                </div>
                            @endif
                            @endif

            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-3 py-2">
                <li>
                    <a class="dropdown-item pb-2 mb-1" href="javascript:void(0);">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-2 pe-1">
                            @if ($settings->live == 1)
                                    @if (!empty(auth()->user()->profile_image))
                                        <div class="avatar avatar-online">
                                                <img src="{{ asset('profile_images/' . auth()->user()->profile_image) }}" alt class="w-px-40 h-auto rounded-circle">
                                        </div>
                                    @else
                                        <div class="avatar avatar-online">
                                            <img src="{{ asset("assets/img/avatars/1.png") }}" alt class="w-px-40 h-auto rounded-circle">
                                        </div>
                                    @endif
                            @else
                            @if (!empty(auth()->user()->profile_image))
                                <div class="avatar avatar-offline">
                                        <img src="{{ asset('profile_images/' . auth()->user()->profile_image) }}" alt class="w-px-40 h-auto rounded-circle">
                                </div>
                            @else
                                <div class="avatar avatar-offline">
                                    <img src="{{ asset("assets/img/avatars/1.png") }}" alt class="w-px-40 h-auto rounded-circle">
                                </div>
                            @endif
                            @endif

                                
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ auth()->user()->name }}</h6> <!-- Display user's name -->
                                <small class="text-muted">{{ auth()->user()->roleInfo->role }}</small> <!-- Display user's role -->
                            </div>
                        </div>
                    </a>
                </li>
                <li>
                    <div class="dropdown-divider my-1"></div>
                </li>
                <li>
                    <a class="dropdown-item" href={{ route('my-profile') }}>
                        <i class="mdi mdi-account-outline me-1 mdi-20px"></i>
                        <span class="align-middle">My Profile</span>
                    </a>
                </li>
                @if (auth()->user()->role_id == 1)
                <li>
                    <a class="dropdown-item" href={{ route('app-settings') }}>
                        <i class='mdi mdi-cog-outline me-1 mdi-20px'></i>
                        <span class="align-middle">Settings</span>
                    </a>
                </li>
                @endif
                <li>
                    <div class="dropdown-divider my-1"></div>
                </li>
                <li>
                    <form id="logout-form" action="{{ route('logout') }}" method="GET" style="display: none;">
                        @csrf
                    </form>
                    <a class="dropdown-item" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class='mdi mdi-power me-1 mdi-20px'></i>
                        <span class="align-middle">Log Out</span>
                    </a>
                </li>
            </ul>
        </li>
        <!--/ User -->
    </ul>
</div>

@if(!isset($navbarDetached))
</div>
@endif
</nav>
<!-- / Navbar -->
<script>
    $(document).ready(function () {
    $('#liveToggle').change(function () {
        let liveStatus = $(this).is(':checked') ? 1 : 0;

        showLoader();

        $.ajax({
            url: "{{ route('live') }}", // Make sure this route is defined in your Laravel routes
            type: 'POST',
            data: {
                live: liveStatus,
                _token: "{{ csrf_token() }}" // CSRF token for security
            },
            success: function (response) {
                hideLoader();
                if (response.success) {
                    showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                    setTimeout(() => {
                                location.reload();
                            }, 3000);
                } else {
                    showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                    setTimeout(() => {
                                location.reload();
                            }, 3000);
                }
            },
            error: function (xhr) {
                hideLoader();
                const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                setTimeout(() => {
                                location.reload();
                            }, 3000);
            }
        });
    });

    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message);
        $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType);
        $('#alertContainer').show();
        $('#alertContainer .icon-left i').attr('class', iconClass);

        $('.progress-bar').css('width', '100%');
        setTimeout(() => {
            $('.progress-bar').css('width', '0%');
        }, 50);

        setTimeout(() => {
            $('#alertContainer').fadeOut();
        }, 3000);
    }
});


</script>

<script>
    $(document).ready(function () {
    $('#themeToggle').change(function () {
        let themeStatus = $(this).is(':checked') ? 1 : 0;

        showLoader();

        $.ajax({
            url: "{{ route('theme') }}", // Make sure this route is defined in your Laravel routes
            type: 'POST',
            data: {
                theme: themeStatus,
                _token: "{{ csrf_token() }}" // CSRF token for security
            },
            success: function (response) {
                if (response.success) {
                    hideLoader();
                    showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                    setTimeout(() => {
                                location.reload();
                            }, 3000);
                } else {
                    showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                    setTimeout(() => {
                                location.reload();
                            }, 3000);
                }
            },
            error: function (xhr) {
                hideLoader();
                const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                setTimeout(() => {
                                location.reload();
                            }, 3000);
            }
        });
    });

    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message);
        $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType);
        $('#alertContainer').show();
        $('#alertContainer .icon-left i').attr('class', iconClass);

        $('.progress-bar').css('width', '100%');
        setTimeout(() => {
            $('.progress-bar').css('width', '0%');
        }, 50);

        setTimeout(() => {
            $('#alertContainer').fadeOut();
        }, 3000);
    }
});


</script>

