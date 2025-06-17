@extends('layouts/blankLayout')

@section('title', 'Disagreed Page')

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
    <h3 class="mb-3 text-danger">Job Approval Declined</h3>
    <p class="mb-3">
        We’ve received your response. The job approval was not accepted.
    </p>

    <p class="mb-3">
        No further action will be taken on your device at this time. If you change your mind, feel free to contact us.
    </p>

    <p class="mb-3 text-warning fw-semibold">
        Please make sure to collect your device and any personal belongings from our service center at your earliest convenience.
    </p>

    <p class="mb-4 text-muted">
        At <strong>SR INFOSOLUTIONS</strong>, we’re always here to assist with your laptop & desktop service needs.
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

<!-- JavaScript to Enforce 10 Digits -->
@endsection
