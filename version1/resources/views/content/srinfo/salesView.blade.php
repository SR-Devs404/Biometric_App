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
        color: {{ $theme->primaryColor}}; 
        text-align: center; 
    }

    /* Button Styling */
    .btn-neon {
        background-color: {{ $theme->primaryColor}}; /* Maroon color for buttons */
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
        color: {{ $theme->primaryColor}}; 
        box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8);
    }

    /* Table Styling */
    #estimationTable {
        width: 100%; 
        border-collapse: collapse; 
        margin-top: 20px; 
    }

    thead th {
        background-color: {{ $theme->primaryColor}} !important;
        color: white !important;
        padding: 12px; 
        font-weight: bold !important;
    }

    tbody td {
        padding: 10px; 
        border-bottom: 1px solid #ddd !important; 
        color: #000 !important;
        font-weight: bold !important;
    }

    tfoot td {
        font-weight: bolder !important; 
        color: {{ $theme->primaryColor}} !important; /* Keep footer label color maroon */
        border: 1.5px solid {{ $theme->hoverColor}} !important;
    }

    /* Change only the values in the footer to black */
    tfoot td:not(:first-child) {
        color: black !important; /* Black color for footer values */
        border: 1.5px solid {{ $theme->hoverColor}} !important;
    }

    /* Add borders to all cells */
    table, td {
        border: 1.5px solid {{ $theme->hoverColor}}; /* Maroon border for rows and columns */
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
        border-top: 1px solid {{ $theme->hoverColor}};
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
        color: {{ $theme->primaryColor}}; /* Keep the icon color as you wanted */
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
   }

   .image-container {
       position: relative; /* To position child elements relative to this container */
   }

   .date-display {
       position: absolute;
       bottom: 42px; /* Adjust as needed */
       right: 10px; /* Adjust as needed */
       background-color: rgba(255, 255, 255, 0.7); /* Optional: background for better readability */
       padding: 5px; /* Optional: padding for aesthetics */
       border-radius: 5px; /* Optional: rounded corners */
       font-weight: bold; /* Optional: bold text */
       color: {{ $theme->primaryColor}}; /* Maroon color for text */
   }

   @media print {
        /* Hide all unwanted elements */
        .header,  /* Replace with your actual header class */
        .breadcrumb,
        #print-button, /* Hide the print button if necessary */
        #other-elements, /* Any other elements you want to hide */
        .sub-card, /* Hide sub-cards */
        /* Add any additional classes or selectors here that should be hidden */
        .another-element { /* Example of another element to hide */
            display: none !important; /* Hide unwanted elements */
        }

        /* Make main card fill the entire print page */
        .main-card {
            margin: 0; /* Remove margins */
            padding: 0; /* Remove padding */
            width: 100%; /* Make it full width */
            height: 100vh; /* Make it full height */
            box-shadow: none; /* Remove any shadows */
        }

        /* Set the body to have no margin or padding for print */
        body {
            margin: 0; /* Remove body margin */
            padding: 0; /* Remove body padding */
        }
    }
</style>

<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="javascript:void(0);">Invoice</a>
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
                <h5 class="client-title">Invoice No: {{ $invoice->invoice_no }}</h5>
             </div>

             <!-- Estimate Amount -->
             <div class="text-center flex-grow-1">
                <h5 class="client-title">Invoice Amount</h5>
                <h4 style="color:#611e19; font-weight:bold;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->total_amt) }}</h4>
             </div>

             <!-- Action Buttons -->
             <div class="text-end">
                @if ($invoice->status != 3)
                <a href="{{ route('sales-edit-sr', ['id' => $invoice->id,'menuID' => $menuID]) }}" title="Edit" class="btn-neon">
                    <i class="mdi mdi-pencil"></i> Edit
                </a>
                @endif
                <a href="{{ route('sales-pdf-sr', ['id' => $invoice->id]) }}" title="Download" class="btn-neon">
                    <i class="mdi mdi-download"></i> Download
                </a>
             </div>
         </div>
     </div>

     <!-- Logo -->
     <div class="image-container" style="position: relative; display: inline-block;">
    <img src="{{ asset('assets/img/icons/brands/SR_PDF_HEADER.png') }}" alt="logo" class="logo-image" style="max-height:600px;width:900px;margin:auto;display:block;">
</div>     
     <!-- Client Details -->
     <div class="row mb-1 text-center accent-bg" style="padding: 15px; border: 1px solid #ccc;">
    <!-- Left Side: Client Info -->
    <div class="col-md-4 text-start">
        <p style="margin: 0; font-size: 16px; font-weight: bold;">
            <span>Name:</span> {{ $invoice->clientInfo->name }}<br>
            <span>Mobile:</span> {{ $invoice->clientInfo->mobile_no }}<br>
            @if (!empty($invoice->clientInfo->address))
            <span>Address:</span> {{ $invoice->clientInfo->address }}
            @endif
        </p>
    </div>

    <!-- Center: Estimation Title -->
    <div class="col-md-4 text-center">
        <h4 style="margin: 0; font-size: 18px; font-weight: bold; color: #e41f26;">Invoice</h4>
    </div>

    <!-- Right Side: Estimation Info -->
    <div class="col-md-4 text-end">
        <p style="margin: 0; font-size: 16px; font-weight: bold; line-height: 1.5;">
            <span>Invoice No:</span> {{ $invoice->invoice_no }}<br>
            <span style="padding-left: 25px;">Invoice Date:</span>{{ \Carbon\Carbon::parse($invoice->date)->format('d-m-Y') }}<br>
        </p>
    </div>
</div>



     <!-- Editable Table for Estimation -->
     <form id="estimationForm">
         @csrf
         <table class="table table-borderless" id="estimationTable">
    <thead>
        <tr>
            <th>#</th>
            <th>Item Description</th>
            <th>HSN/SAC</th>
            <th>GST %</th>
            <th>Qty</th>
            <th>Rate</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->billingItemInfo as $item)
        <tr>
                    <td>{{ $item->s_no }}</td>
                    <td>
                        {{ $item->product }}
                        <ul>
                            @foreach(explode(',', $item->sno) as $sno)
                                <li>{{ $sno }}</li>
                            @endforeach
                        </ul>
                    </td>

                    <td>{{ $item->hsn }}</td>
                    <td>{{ $item->tax }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ \App\Helpers\NumberFormatter::formatIndian($item->rate) }}</td>
                    <td>{{ \App\Helpers\NumberFormatter::formatIndian($item->total_amt) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="7" class="text-end">
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px;">
                <span style="color: red;">Total Amount  :  <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->total_amt) }}</span></span>
                <span style="color: red;">Total Taxable  : <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->toatal_tax) }}</span></span>
                <span style="color: red;">CGST Value  : <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->cgst_amt) }}</span></span>    
                <span style="color: red;">SGST Value  : <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->sgst_amt) }}</span></span>
                <span style="color: red;">Round Off  : <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->round_off) }}</span></span>
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="7" class="text-center" style="font-size: 16px; font-weight: bold;">
            @if ($invoice->discount != 0)
            Discount: 
            <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->discount) }}</span><br>
            @endif
            Net Quotation Value: 
            <span style="color: black;">{{ \App\Helpers\NumberFormatter::formatIndian($invoice->total_amt) }}</span>
            <p class="centered-text" style="font-weight: bold;">
            <span style="color: red;"> Amount in Words: <span style="color: black;">{{ $grandTotalInWords }}</span></span>
            </p>
        </td>
    </tr>
    
</tfoot>
</table>
<!-- <table class="table table-borderlessd" >
    <thead>
        <tr>
            <th rowspan="2">HSN Code</th>
            <th rowspan="2">Taxable</th>
            <th colspan="2">Central GST</th>
            <th colspan="2">State GST</th>
        </tr>
        <tr>
            <th>%</th>
            <th>Amount</th>
            <th>%</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->billingItemInfo as $gst)
        <tr>
            <td>{{ $gst->hsn }}</td>
            <td>{{ \App\Helpers\NumberFormatter::formatIndian($gst->total_rate) }}</td>
            <td>9</td>
            <td>{{ \App\Helpers\NumberFormatter::formatIndian($gst->cgst_amt) }}</td>
            <td>9</td>
            <td>{{ \App\Helpers\NumberFormatter::formatIndian($gst->sgst_amt) }}</td>
        </tr>
        @endforeach
    </tbody>
</table> -->
         <!-- Divider -->
         <div class="divider"></div>

         <!-- Footer with Contact Information -->
         <div class="footer">
              <img src="{{ asset('assets/img/icons/brands/SR_PDF_FOOTER.png') }}" alt="Footer Details" class="footer-image">
         </div>


     </form>

</div>

@endsection