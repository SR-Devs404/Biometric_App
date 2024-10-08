@php
$isNavbar = false;
@endphp

@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')

<!-- Layout Demo -->
<nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">Estimate</a>
        </li>
        <li class="breadcrumb-item active">
          <a href="javascript:void(0);">PDF View</a>
        </li>
      </ol>
    </nav>
    
<div class="card">
<div class="card-header border-bottom">
  
</div>
</div>

@endsection
@section('page-script')

@endsection


