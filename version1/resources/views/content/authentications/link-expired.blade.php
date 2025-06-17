@extends('layouts/blankLayout')

@section('title', 'Link Expired')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
<div class="position-relative">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Forgot Password -->
      <div class="card p-2">
        <!-- Logo -->
        <div class="app-brand justify-content-center mt-5">
          <a href="{{url('/')}}" class="app-brand-link gap-2">
          <span class="app-brand-logo demo">
              <img src="{{ asset('profile_images/' . $settings->icon_path) }}" alt="Logo" height="50">
          </span>
          <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span>
          </a>
        </div>
        <!-- /Logo -->
        <div class="card-body mt-2 text-center">
    <h3 class="mb-3 text-warning">Link Expired ⏳</h3>
    <p class="mb-3">
        The link you used is no longer valid or has already been used.
    </p>

    <p class="mb-3">
        For security reasons, links are time-sensitive. Please request a new one if needed.
    </p>

    <p class="mb-4 text-muted">
        Need help? Contact <strong>SR INFOSOLUTIONS</strong> for further assistance.
    </p>
</div>

      </div>
      <!-- /Forgot Password -->
      <img src="{{asset('assets/img/illustrations/tree-3.png')}}" alt="auth-tree" class="authentication-image-object-left d-none d-lg-block">
      <img src="{{asset('assets/img/illustrations/auth-basic-mask-light.png')}}" class="authentication-image d-none d-lg-block" alt="triangle-bg">
      <img src="{{asset('assets/img/illustrations/tree.png')}}" alt="auth-tree" class="authentication-image-object-right d-none d-lg-block">
    </div>
  </div>
</div>
@include('content.alert.alert')


@endsection
