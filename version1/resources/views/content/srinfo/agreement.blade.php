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
<div class="container mx-auto p-4 bg-white shadow-md rounded">
    <h1 class="text-2xl font-bold text-center mb-6">Job Approval Agreement</h1>

    <div class="mb-4">
        <p class="text-gray-800">{{ $content }}</p>
    </div>

    <div class="mb-4">
        <p><strong>Service Amount:</strong> ₹{{ number_format($serviceAmount, 2) }}</p>
        <p><strong>Product Amount:</strong> ₹{{ number_format($productAmount, 2) }}</p>
        <p><strong>Total Amount:</strong> ₹{{ number_format($totalAmount, 2) }}</p>
    </div>

    <h2 class="text-xl font-semibold mt-6 mb-3 text-center">Terms & Conditions</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-2">
        <li>Once you agree, the decision is final and cannot be revoked.</li>
        <li>No bargaining or price negotiations will be entertained after agreement.</li>
        <li>Any backlash or negative behavior post-agreement will not be tolerated.</li>
        <li>The service/product will commence immediately after approval.</li>
        <li>Disagreement will lead to immediate cancellation of the request.</li>
    </ul>

    <div class="flex justify-center gap-6 mt-6">
        <form>
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                Agree
            </button>
        </form>

        <form>
            @csrf
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded">
                Disagree
            </button>
        </form>
    </div>
</div>

@endsection

