@php
$isNavbar = false;
@endphp

@extends('layouts/contentNavbarLayout')
@section('title', 'Invoice')
@section('content')
<style>
    /* Global Styles */
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f7fa;
        color: #333;
    }

    /* Main Card Styling */
    .main-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-top: 20px;
        overflow-x: auto; /* Allow horizontal scrolling */
    }

    /* Sub Card Styling */
    .sub-card {
        background-color: #f8f9fa; /* Light background for sub card */
        border-radius: 8px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        padding: 15px;
        margin-bottom: 20px; /* Space between cards */
    }

    /* Title and Client Info */
    .client-title {
        font-weight: bold;
        font-size: 1.5rem; 
        color: #611e19; 
        text-align: center; 
    }

    /* Button Styling */
    .btn-neon {
        background-color: #611e19; /* Maroon color for buttons */
        border: none;
        color: #ffffff;
        padding: 10px 20px; 
        border-radius: 5px; 
        font-weight: bold; 
        text-transform: uppercase; 
        transition: all 0.3s ease; 
        margin-left: 10px; /* Space between buttons */
    }

    .btn-neon:hover {
        background-color: #ffffff; 
        color: #611e19; 
        box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8);
    }

    /* Table Styling */
    #estimationTable {
        width: 100%;
        max-width: 100%; /* Prevent overflow */
        border-collapse: collapse; 
        margin-top: 20px; 
    }

    thead th {
        background-color: #611e19 !important;
        color: white !important;
        padding: 10px; 
        font-weight: bold !important;
    }

    tbody td {
        padding: 4px; /* Reduced padding for better fit */
        border-bottom: 1px solid #ddd !important; 
        color: #000 !important;
        font-weight: bold !important;
    }

    tfoot td {
        font-weight: bolder !important; 
        color: #611e19 !important; /* Keep footer label color maroon */
        border: 1.5px solid #611e19 !important;
    }

    tfoot td:not(:first-child) {
        color: black !important; /* Black color for footer values */
    }

    table, td {
        border: 1.5px solid #611e19; /* Maroon border for rows and columns */
    }

    table, th {
        border: 1.5px solid black; /* Maroon border for rows and columns */
    }
    
    /* Footer Styles */
    .footer {
        margin-top: 20px;
        text-align: center;
        font-size: 0.9rem;
        color: #777;
    }

    .divider {
        border-top: 1px solid #611e19;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    
    /* Contact Information */
    .contact-info {
        color: #09264a; /* Set text color to navy blue or change to black if you prefer */
        font-weight: bold; /* Make the text bold */
        font-size: 18px; /* Increase the font size */
    }

    .contact-info i {
        color: #611e19; /* Keep the icon color as you wanted */
        margin-right: 8px; /* Add spacing between icon and text */
    }

    /* Centered Text */
    .centered-text {
        text-align: center;
        color: black; /* Black color for centered text */
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      .client-title {
          font-size: 1.2rem; /* Adjust title size for smaller screens */
      }
      .btn-neon {
          font-size: 1rem; /* Adjust button size for smaller screens */
      }
      tbody td {
          padding: 8px; /* Adjust padding for smaller screens */
      }
      thead th {
          padding: 8px; /* Adjust header padding for smaller screens */
      }
      #estimationTable {
          display:block; /* Make table scrollable on small screens */
          overflow-x:auto; /* Enable horizontal scrolling */
          white-space:no-wrap; /* Prevent text wrapping */
      }
   }

   .image-container {
       position: relative; /* To position child elements relative to this container */
   }

   .date-display {
       position: absolute;
       bottom: 42px; /* Adjust as needed */
       right: 10px; /* Adjust as needed */
       background-color: rgba(255, 255, 255, 0.7); /* Optional background for better readability */
       padding: 5px; /* Optional padding for aesthetics */
       border-radius: 5px; /* Optional rounded corners */
       font-weight: bold; /* Optional bold text */
       color: #611e19; /* Maroon color for text */
   }
</style>

<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="javascript:void(0);">Pre Invoice</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="javascript:void(0);">PDF View</a>
        </li>
    </ol>
</nav>

<!-- Main Card Content -->
<div class="main-card">
    
     <!-- Separate Card for Estimate Details -->
     <div class="sub-card">
         <div class="d-flex justify-content-between align-items-center mb-3">
             
             <!-- Estimate Number -->
             <div class="text-start">
                <h5 class="client-title">Estimate No.: Est-{{$invoice->id }}</h5>
             </div>

             <!-- Estimate Amount -->
             <div class="text-center flex-grow-1">
                <h5 class="client-title">Estimate Amount</h5>
                <h4 style="color:#611e19; font-weight:bold;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->grand_total) }}</h4>
             </div>

             <!-- Action Buttons -->
             <div class="text-end">
                <a href="{{ route('invoice-edit-akc', ['id' => $invoice->id , 'type' => $invoice->type]) }}" title="Edit" class="btn-neon">
                    <i class="mdi mdi-pencil"></i> Edit
                </a>
                <a href="{{ route('inv-pdf-akc', ['id' => $invoice->id,'type' => $invoice->type]) }}" title="Download" class="btn-neon">
                    <i class="mdi mdi-download"></i> Download
                </a>
             </div>
         </div>
     </div>

     <!-- Logo -->
     <div class="image-container" style="position: relative;">
         <img src="{{ asset('assets/img/icons/brands/akc_pdf.png') }}" alt="logo" class="logo-image" style="max-height:600px;width:auto;margin:auto;display:block;">
        
         <!-- Date Display -->
         <div class="date-display">
             Date: {{ \Carbon\Carbon::parse($invoice->created_at)->format('d F Y') }}
         </div>
     </div>     
     
     <!-- Client Details -->
     <div class="row mb-1 text-center accent-bg">
         <p style="text-align:left;padding-left:px;font-weight:bold;"><strong>To:</strong></p>
         <p style="text-align:left;padding-left:px;font-weight:bold;"><strong>{{$invoice->userInfo->name}},<br>Salem</strong></p>
         <p class="centered-text"><strong>Sub : Proposed construction of residential building – Quote – Abstract - reg</strong></p><br/>
         <p style="text-align:right;padding-right:px;font-weight:bold;"><strong>Total invoice amount : {{ \App\Helpers\NumberFormatter::formatIndian($invoice->grand_total) }}</strong></p>
     </div>

     <form id="estimationForm">
         @csrf
         <table class="table table-borderless" id="estimationTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Description of Work</th>
                    <th>Percentage of amount to be released</th>
                    <th>Achieved Percentage of work</th>
                    <th>Total Amount (Rs)</th>
                    <th>Amount of Completed works</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($groupedServices as $category => $services)
                    @php
                        $rowCount = count($services); // Total number of services in this category
                    @endphp

                    @foreach ($services as $index => $service)
                        <tr style="background-color:#f8f9fa;">
                            <td>{{ $service->s_no }}</td>

                            <!-- Display category only on the first row -->
                            @if ($index === 0)
                                <td rowspan="{{ $rowCount }}">{{ $category }}</td>
                            @endif

                            <td>{{ $service->description }}</td>
                            <td>{{ $service->unit }}%</td>
                            <td>{{ $service->unit_2 }}%</td>
                            <td>{{ \App\Helpers\NumberFormatter::formatIndian($service->amount) }}</td>
                            <td>{{ \App\Helpers\NumberFormatter::formatIndian($service->amount_2) }}</td>
                            <td>{{ $service->remarks }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end">Total Amount:</td>
                    <td colspan="2">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->total_amount) }}</td>
                    <td colspan="2">
                        <div style="display:flex;align-items:center;">
                            <span style="margin-right:px;color:#611e19;">A:</span>{{ \App\Helpers\NumberFormatter::formatIndian($invoice->total_amount_2)}}
                        </div>
                    </td>
                </tr>

                <!-- Received Amount Section -->
                <tr>
                    @if ($invoice->paid_amount == 0 && $invoice->userInfo->advance_amount == $invoice->received_amount)
                        <td colspan="6" class="text-end">Received amount as Advance on {{ $invoice->userInfo->advance_date }}:</td>
                        <td colspan="2">
                            <div style="display:flex;align-items:center;">
                                <span style="margin-right:px;color:#611e19;">B:</span>{{ \App\Helpers\NumberFormatter::formatIndian($invoice->received_amount) }}
                            </div>
                        </td>

                    @elseif ($invoice->paid_amount == 0 && $invoice->received_amount == 0)   
                        <td colspan="6" class="text-end">Received amount:</td>
                        <td colspan="2">
                            <div style="display:flex;align-items:center;">
                                <span style="margin-right:px;color:#611e19;">B:</span>{{ \App\Helpers\NumberFormatter::formatIndian(0) }}
                            </div>  
                        </td> 

                    @else
                        <td colspan="6" class="text-end">Received amount as on {{ $invoice->paid_date }}:</td>
                        <td colspan="2">
                            <div style="display:flex;align-items:center;">
                                <span style="margin-right:px;color:#611e19;">B:</span>{{ \App\Helpers\NumberFormatter::formatIndian($invoice->received_amount) }}
                            </div>
                        </td>

                    @endif
                </tr>

                <!-- Balance Amount Section -->
                <tr>
                    <td colspan="6" class="text-end">Balance Amount to be paid at this stage C = A - B</td>
                    <td colspan="2">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->grand_total) }}</td>
                </tr>

            </tfoot>
         </table>  

         <!-- Amount in Words -->
         <p class="centered-text" style="font-weight:bold;">Amount in Words : {{$grandTotalInWords}}</p>

         <!-- Note Section -->
         <p class="centered-text" style="padding-right:px;padding-top:px;">Note:</p>
         <p class="centered-text" style="font-size:px;font-style:bold;">
            Other specified extra works will be provided in separate running bills.
         </p>

         <!-- Divider -->
         <div class="divider"></div>

         <!-- Footer with Contact Information -->
         <div class="footer">
             <p class="contact-info">
                 <i class="mdi mdi-phone"></i> +91 80568 90077  
                 |
                 <i class="mdi mdi-email"></i> akcsalem@gmail.com
             </p>

             <p class="contact-info">
                 <i class="mdi mdi-map-marker"></i> G-3, Palaniappa Complex, 
                 3rd Main Road, Shivaya Nagar, Reddiyur, Salem - 
                 636004.
             </p>
         </div>

     </form>

</div>

@endsection