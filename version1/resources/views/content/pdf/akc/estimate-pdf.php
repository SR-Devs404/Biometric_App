<!DOCTYPE html>
<html>
<head>
    <title>Estimate PDF</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            color: #333;
            margin: 0; /* Remove default margin */
            padding: 20px; /* Add padding */
        }

        /* Main Card Styling */
        .main-card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #ddd; /* Border instead of box-shadow */
        }

        /* Title and Client Info */
        .client-title {
            font-weight: bold;
            font-size: 1.5rem; 
            color: #611e19; 
            text-align: center; 
        }

        /* Table Styling */
        #estimationTable {
            width: 10% !important; /* Ensure full width */
            border-collapse: collapse; 
            margin-top: 20px; 
        }

        thead th {
            background-color: #611e19 !important;
            color: white !important;
            padding: 12px; 
            font-weight: bold !important;
        }

        tbody td {
            padding: 10px; 
            border-bottom: 1px solid #ddd !important; 
            color: #000 !important;
            font-weight: bold !important;
            word-wrap: break-word; /* Allow long words to wrap */
        }

        tfoot td {
            font-weight: bolder !important; 
            color: black !important; /* Black color for footer values */
        }

        table, th, td {
            border :1.5px solid #611e19 ; /* Maroon border for rows and columns */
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
        
    </style>
</head>

<body>
    <div class="main-card">
         <div class="image-container" style="position:absolute;">
             <img src="{{ $logo }}" alt="logo" class="logo-image" style="max-height:auto;width:auto;margin:auto;">
             
             <!-- Date Display -->
             <div class="date-display">
                 Date : {{ \Carbon\Carbon::parse($estimate->created_at)->format('d F Y') }}
             </div>
         </div>     

         <!-- Client Details -->
         <div class="row mb-1 text-center accent-bg">
             <p class="centered-text"><strong>Proposed Residence for Mr/Mrs. {{ $estimate->userInfo->name }} - Civil Work Quotation-reg</strong></p>
         </div>

         <!-- Editable Table for Estimation -->
         <table id="estimationTable">
             <thead>
                 <tr>
                     <th style="width: 1%;">#</th>
                     <th style="width: 10%;">Category</th>
                     <th style="width: 10%;">Description of Work</th>
                     <th style="width: 10%;">Area (sq.ft)</th>
                     <th style="width: 10%;">Rate (Rs/sq.ft)</th>
                     <th style="width: 10%;">Total Amount (Rs)</th>
                     <th style="width: 10%;">Remarks</th>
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
                             <td>{{ $service->area }}</td>
                             <td>{{ number_format($service->rate) }}</td>
                             <td>{{ number_format($service->amount) }}</td>
                             <td>{{ $service->remarks }}</td>
                         </tr>
                     @endforeach
                 @endforeach
             </tbody>

             <tfoot>
                 <tr>
                     <td colspan="5" class="text-end">Total Estimate:</td>
                     <td colspan="2">{{ number_format($estimate->total_amount) }}</td>
                 </tr>
                 <tr>
                     <td colspan="5" class="text-end">Discount:</td>
                     <td colspan="2">{{ number_format($estimate->discount) }}</td>
                 </tr>
                 <tr>
                     <td colspan="5" class="text-end">Grand Total:</td>
                     <td colspan="2">{{ number_format($estimate->grand_total) }}</td>
                 </tr>
             </tfoot>

         </table>

         <!-- Amount in Words -->
         <p class="centered-text" style="font-weight:bold;">Amount in Words : {{ $grandTotalInWords }}</p>

         <!-- Divider -->
         <div class="divider"></div>

         <!-- Footer with Contact Information -->
         <div class="footer">
             <p class="contact-info">
                Phone : +91 80568 90077 | Email : akcsalem@gmail.com
             </p>

             <p class="contact-info">
                Address : G-3, Palaniappa Complex, 3rd Main Road, Shivaya Nagar, Reddiyur, Salem - 636004.
             </p>

         </div>

    </div>

</body>

</html>
