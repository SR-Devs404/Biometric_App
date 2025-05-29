@php
use Carbon\Carbon;
use App\Helpers\NumberFormatter;
@endphp
@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Analytics')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection

@section('content')
@include('content.alert.alert')
<style>
  /* Transparent full-screen overlay */
  .agreement-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7); /* semi-transparent background */
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .agreement-box {
  background: #fff;
  border-radius: 12px;
  padding: 30px;
  width: 90%;
  max-width: 600px;
  max-height: 100vh; /* LIMIT height */
  overflow-y: auto; /* SCROLL when content overflows */
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
  animation: slideUp 0.5s ease;
}

.agreement-box::-webkit-scrollbar {
  width: 8px;
}
.agreement-box::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 4px;
}


  @keyframes slideUp {
    from {
      transform: translateY(100px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  .agreement-title {
    font-size: 28px;
    font-weight: bold;
    color: #2c2c2c;
    text-align: center;
    margin-bottom: 20px;
  }

  .agreement-note {
    margin-bottom: 20px;
    color: #555;
    font-size: 16px;
  }

  .agreement-note b {
    color: #000;
  }

  .terms {
    margin-top: 20px;
    font-size: 16px;
    color: #000000;
  }

  .terms ul {
    margin-top: 10px;
    padding-left: 20px;
  }

  .terms li {
    margin-bottom: 10px;
  }

  .btn-group {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
  }

  .btn-agree, .btn-disagree {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    color: white;
    transition: 0.3s;
  }

  .btn-agree {
    background-color: #28a745;
  }

  .btn-agree:hover {
    background-color: #218838;
  }

  .btn-disagree {
    background-color: #dc3545;
  }

  .btn-disagree:hover {
    background-color: #c82333;
  }
</style>

<div class="agreement-overlay">
  <div class="agreement-box">
    <div class="agreement-title">Job Approval Agreement {{ $jobId }}</div>

    <div class="agreement-note">
      <p><b>Note: </b>{{ $content }}</p>
      <p><b>Service Amount:</b> {{ NumberFormatter::formatIndian($serviceAmount) }}</p>
      <p><b>Product Amount:</b> {{ NumberFormatter::formatIndian($productAmount) }}</p>
      <p><b>Total Amount:</b> {{ NumberFormatter::formatIndian($totalAmount) }}</p>
    </div>

    <div class="terms">
      <h4>Terms & Conditions</h4>
      <ul>
        <li>Once you agree, the decision is final and cannot be revoked.</li>
        <li>No bargaining or price negotiations will be entertained after agreement.</li>
        <li>Any backlash or negative behavior post-agreement will not be tolerated.</li>
        <li>The service/product will commence immediately after approval.</li>
        <li>Disagreement will lead to immediate return of the request.</li>
      </ul>
    </div>

    <div class="btn-group">
      <form>
        @csrf
        <button type="submit" class="btn-agree">Agree</button>
      </form>
      <form>
        @csrf
        <button type="submit" class="btn-disagree">Disagree</button>
      </form>
    </div>
  </div>
</div>
@endsection

