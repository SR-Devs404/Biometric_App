@php
$isNavbar = false;
@endphp

@extends('layouts/contentNavbarLayout')

@section('title', 'Estimation PDF View')

@section('content')
<style>
    /* Back Arrow Styling */
    .back-arrow {
        background-color: transparent;
        border: none;
        color: #611e19;
        font-size: 2rem;
        cursor: pointer;
        position: absolute;
        left: 20px;
        top: 1px;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .back-arrow:hover {
        transform: scale(1.15);
        color: #ffffff;
    }

    /* Floating Card */
    .floating-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f9fa;
        color: #333333;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
        margin-top: 20px;
    }

    /* Card Sections */
    .card-left, .card-right {
        flex: 1;
        padding: 5px;
    }

    /* Table Styling */
    #estimationTable {
        background-color: #f8f9fa;
        border-radius: 8px;
        border: none;
        color: #333333;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        width: 100%;
    }

    /* Table Header */
    thead th {
        font-weight: 700 !important;
        background-color: #611e19 !important;
        color: white !important;
        border-bottom: 2px solid #495057;
    }

    /* Neon Buttons */
    .btn-neon {
        background-color: #611e19;
        border: 2px solid #611e19;
        color: #ffffff;
        transition: all 0.3s ease;
        padding: 6px 28px;
        border-radius: 8px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .btn-neon:hover {
        background-color: #ffffff;
        color: #611e19;
        box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8);
    }

    /* Inputs */
    .form-control {
        background-color: transparent;
        color: #333333;
        border: 1px solid #6c757d;
        border-radius: 5px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: #611e19;
        box-shadow: 0 0 12px rgba(97, 30, 25, 0.75);
    }
</style>

<!-- Single card design for the entire PDF view -->
<div class="card" style="margin-top: 20px;">
    <div class="card-header border-bottom">
        <!-- Breadcrumb and Header -->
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
    </div>

        <div class="card-left">
            <h5 class="client-title">Estimate Amount: ₹ 35,50,000</h5>
        </div>
        <div class="card-right">
            <h5 class="client-title">Estimate No: Est-1</h5>
        </div>
    
        <div class="row mb-1">
                <p class="client-detail"><strong> Proposed Residence for {{$estimate->userInfo->name}}-Civil Work Quotation-reg</strong></p>
        </div>

        <!-- Editable Table for Estimation -->
        <form id="estimationForm">
            @csrf
            <table class="table table-borderless floating-table" id="estimationTable">
                <thead style="background-color: #611e19; color: #fff;">
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Description of Work</th>
                        <th>Area (sq.ft)</th>
                        <th>Rate (Rs/sq.ft)</th>
                        <th>Total Amount (Rs)</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estimate->estServiceInfo as $service)
                    <tr style="background-color: #f8f9fa;">
                        <td>{{ $service->s_no }}</td>
                        <td>{{ $service->category }}</td>
                        <td>{{ $service->description }}</td>
                        <td>{{ $service->area }}</td>
                        <td>{{ $service->rate }}</td>
                        <td>{{ $service->amount }}</td>
                        <td>{{ $service->remarks }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end" style="font-weight: bold; color: #e01e10;">Total Estimate:</td>
                        <td colspan="2">{{ $estimate->total_amount }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end" style="font-weight: bold; color: #e01e10;">Discount:</td>
                        <td colspan="2">{{ $estimate->discount }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end" style="font-weight: bold; color: #e01e10;">Grand Total:</td>
                        <td colspan="2">{{ $estimate->grand_total }}</td>
                    </tr>
                </tfoot>
            </table>
        </form>
</div>

@endsection

