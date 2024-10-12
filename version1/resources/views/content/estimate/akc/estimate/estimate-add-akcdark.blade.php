@extends('layouts/blankLayout')


@section('title', 'Blank layout - Layouts')


@section('content')

<style>
    /* Back Arrow Styling */
    .back-arrow {
        background-color: transparent;
        border: none;
        color: #e01e10;
        font-size: 2rem; /* Increased font size */
        cursor: pointer;
        margin: 1px; /* Add some spacing around */
        position: absolute; /* Absolute position */
        z-index: 10; /* Ensure it's above other content */
        left: 20px; /* Position from the left */
        top: 1px; /* Position from the top */
    }


    .back-arrow:hover {
        text-decoration: underline; /* Underline effect on hover */
    }


    /* Adjusted Static Card Styling */
    .floating-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #1a1a1a;
        color: #e9ecef;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
        margin-top: 20px; /* Ensure space for the button above */
    }


    /* Card Sections */
    .card-left, .card-right {
        flex: 1;
        padding: 5px;
    }


    .card-center {
        flex: 2;
        text-align: center;
    }


    .estimation-title {
        font-size: 2rem;
        font-weight: bold;
        color: #e01e10;
        letter-spacing: 1.5px;
        margin: 0;
    }


    .client-title, .estimate-detail, .client-detail {
        color: #e01e10;
        font-size: 1rem;
        font-weight: 600;
    }


    .client-detail, .estimate-detail {
        color: #e9ecef;
        font-size: 0.9rem;
    }


    /* Updated Table Header: Matching Client Info Color */
    thead th {
        font-weight: 700 !important;
        background-color: #611e19 !important; /* Dark grey for a modern look */
        color: white !important;
        border-bottom: 2px solid #495057; /* Subtle separation for the header */
    }


    /* Full-width floating table */
    .floating-table {
        width: 100%;
        position: relative;
        z-index: 1;
    }


    /* Futuristic table styling */
    #estimationTable {
        background-color: #1a1a1a;
        border-radius: 8px;
        border: none;
        color: #e9ecef;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }


    /* Glowing neon buttons */
    .btn-neon {
        background-color: transparent;
        border: 2px solid #e01e10;
        color: #e01e10;
        transition: all 0.3s ease;
        padding: 10px 20px;
        border-radius: 4px;
        font-weight: 600;
    }


    .btn-neon:hover {
        background-color: #e01e10;
        color: #1a1a1a;
        box-shadow: 0px 0px 15px rgba(128, 0, 0, 0.75);
    }


    /* Glowing remove button */
    .btn-glow {
        background-color: transparent;
        color: #e01e10;
        border: none;
        text-shadow: 0px 0px 8px #ff4d4d;
    }


    .btn-glow:hover {
        color: #e01e10;
        text-shadow: 0px 0px 12px #e01e10;
        transition: 0.3s ease;
    }


    /* Interactive Total Amount Input */
    .total-amount {
        background-color: transparent;
        border: 1px solid #6c757d;
        color: #e9ecef;
        transition: all 0.3s ease;
    }


    /* On focus, change background and border to maroon */
    .total-amount:focus {
        background-color: white;
        color: #1a1a1a;
        border-color: #e01e10;
        box-shadow: 0 0 5px rgba(128, 0, 0, 0.75);
    }


    /* Textarea and input box styling */
    .form-control {
        background-color: transparent; /* Transparent background */
        color: #fff; /* Dark text */
        font-weight: bold;
        border: 1px solid #6c757d; /* Light border */
        border-radius: 5px; /* Rounded corners */
        transition: border-color 0.3s ease !important, box-shadow 0.3s ease; /* Use !important to ensure the style is applied */
    }

    .form-control:focus {
        border-color: #e01e10 !important; /* Maroon border on focus */
        box-shadow: 0 0 12px rgba(97, 30, 25, 0.75); /* Maroon glow on focus */
    }



    /* Subtle glowing inputs */
    .area-input, .rate-input, .total-amount, .remarks-input {
        width: 100%;
        padding: 8px;
    }


    /* Smooth transition for total row */
    #grandTotal {
        font-weight: bold;
        color: #fff;
        border-color: #e01e10;
    }
</style>
<div class="container-fluid p-4">
    <!-- Back Arrow Above the Card -->
    <button class="back-arrow" onclick="window.history.back();">
        &#8592; <!-- Unicode for left arrow -->
    </button>


    <!-- Static Floating Card for Client Info and Estimation Details -->
    <div class="floating-card">
        <!-- Left Side: Client Info -->
        <div class="card-left">
            <h4 class="client-title">Client Information</h4>
            <p class="client-detail"><strong>Name:</strong> {{ $client->name }}</p>
            <p class="client-detail"><strong>Project:</strong> {{ $client->project }}</p>
        </div>
       
        <!-- Center: Estimation Title -->
        <div class="card-center">
            <h1 class="estimation-title">ESTIMATION</h1>
        </div>
       
        <!-- Right Side: Date and Estimate No. -->
        <div class="card-right">
        <h4 class="client-title">Estimate Information</h4>
            <p class="estimate-detail"><strong>Date:</strong> {{ date('Y-m-d') }}</p>
            <p class="estimate-detail"><strong>Estimate No:</strong> 123456</p>
        </div>
    </div>


    <!-- Editable Table for Estimation -->
    <table class="table table-borderless floating-table" id="estimationTable">
        <thead style="background-color: #1a1a1a; color: #800000; font-weight: 600; text-transform: uppercase;">
            <tr>
                <th style="width: 35%">Description of Work</th>
                <th style="width: 15%">Area (sq.ft)</th>
                <th style="width: 15%">Rate (Rs/sq.ft)</th>
                <th style="width: 15%">Total Amount (Rs)</th>
                <th style="width: 20%">Remarks</th>
                <th style="width: 6%">Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Example Row -->
            <tr style="background-color: rgba(255, 255, 255, 0.05);">
                <td><textarea class="form-control description-input" rows="3" placeholder="Enter description"></textarea></td>
                <td><input type="number" class="form-control area-input" placeholder="Area"></td>
                <td><input type="number" class="form-control rate-input" placeholder="Rate"></td>
                <td><input type="text" class="form-control total-amount" placeholder="Total Estimate" readonly></td>
                <td><input type="text" class="form-control remarks-input" placeholder="Remarks"></td>
                <td><button class="btn btn-glow remove-row">Remove</button></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="font-weight: bold; color: #e01e10; text-align: right;">Total Estimate:</td>
                <td colspan="2"><input type="text" class="form-control total-input" id="grandTotal" readonly></td>
            </tr>
            <tr>
                <td colspan="6"><button class="btn btn-neon" id="addRow">Add Row</button></td>
            </tr>
        </tfoot>
    </table>
</div>

@endsection
@section('page-script')


<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to calculate total for a row
    function calculateRowTotal(row) {
        let area = parseFloat(row.querySelector('.area-input').value) || 0;
        let rate = parseFloat(row.querySelector('.rate-input').value) || 0;
        let total = area * rate;
        row.querySelector('.total-amount').value = total.toFixed(2);
        calculateGrandTotal();
    }


    // Function to calculate the grand total
    function calculateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.total-amount').forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        document.getElementById('grandTotal').value = grandTotal.toFixed(2);
    }


    // Add event listener to calculate total when area or rate changes
    document.querySelectorAll('.area-input, .rate-input').forEach(function(input) {
        input.addEventListener('input', function() {
            calculateRowTotal(this.closest('tr'));
        });
    });


    // Add new row functionality
    document.getElementById('addRow').addEventListener('click', function() {
        let tableBody = document.querySelector('#estimationTable tbody');
        let newRow = document.createElement('tr');
        newRow.style.backgroundColor = "rgba(255, 255, 255, 0.05)";
        newRow.innerHTML = `
            <td><textarea class="form-control description-input" rows="3" placeholder="Enter description"></textarea></td>
            <td><input type="number" class="form-control area-input" placeholder="Area"></td>
            <td><input type="number" class="form-control rate-input" placeholder="Rate"></td>
            <td><input type="text" class="form-control total-amount" placeholder="Total" readonly></td>
            <td><input type="text" class="form-control remarks-input" placeholder="Remarks"></td>
            <td><button class="btn btn-glow remove-row">Remove</button></td>
        `;
        tableBody.appendChild(newRow);


        // Attach event listeners to the new row inputs
        newRow.querySelector('.area-input').addEventListener('input', function() {
            calculateRowTotal(newRow);
        });
        newRow.querySelector('.rate-input').addEventListener('input', function() {
            calculateRowTotal(newRow);
        });


        // Attach event listener to remove row button
        newRow.querySelector('.remove-row').addEventListener('click', function() {
            newRow.remove();
            calculateGrandTotal();
        });
    });


    // Remove row functionality
    document.querySelectorAll('.remove-row').forEach(function(button) {
        button.addEventListener('click', function() {
            this.closest('tr').remove();
            calculateGrandTotal();
        });
    });
});
</script>
@endsection







