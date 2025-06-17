@extends('layouts/blankLayout')

@section('title', 'Agreed-Page')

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
    <h3 class="mb-3 text-success">Thank You for Choosing Us! 🙏</h3>
    <p class="mb-3">
        Your job approval has been received. We appreciate your trust in <strong>SR INFOSOLUTIONS</strong>.
    </p>

    <p class="mb-3">
        Our team has started working on your request. We specialize in laptop & desktop repairs, upgrades, and software support.
    </p>

    <p class="mb-4 text-primary fw-semibold">
        We'll keep you updated. For any queries, feel free to contact us.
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
