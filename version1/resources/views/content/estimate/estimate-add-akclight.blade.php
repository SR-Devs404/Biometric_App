@extends('layouts/blankLayout')

@section('title', 'Blank layout - Layouts')

@section('content')

<style>
    /* Back Arrow Styling */
    .back-arrow {
        background-color: transparent;
        border: none;
        color: #611e19; /* Maroon color */
        font-size: 2rem; /* Increased font size */
        cursor: pointer;
        margin: 1px; /* Add some spacing around */
        position: absolute; /* Absolute position */
        z-index: 10; /* Ensure it's above other content */
        left: 20px; /* Position from the left */
        top: 1px; /* Position from the top */
        transition: transform 0.3s ease, color 0.3s ease; /* Smooth transition */
    }

    .back-arrow:hover {
        transform: scale(1.15); /* Hover effect with scale */
        color: #ffffff; /* Invert on hover */
    }

    /* Floating Card */
    .floating-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f9fa; /* Light gray */
        color: #333333; /* Dark text */
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3); /* Soft shadow */
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
        margin-top: 20px;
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
        font-size: 2rem; /* Large font */
        font-weight: bold;
        color: #611e19; /* Maroon color */
        letter-spacing: 1.5px; /* Wide letter-spacing */
        margin: 0;
    }

    .client-title, .estimate-detail, .client-detail{
        color: #333333; /* Dark text */
        font-size: 1rem;
        font-weight: 600;
    }

    .client-detail, .estimate-detail {
        color: #333333; /* Dark text */
        font-size: 0.9rem;
    }

    /* Table Header */
    thead th {
        font-weight: 700 !important;
        background-color: #611e19 !important; /* Dark grey for a modern look */
        color: white !important;
        border-bottom: 2px solid #495057; /* Subtle separation for the header */
    }

    /* Table Styling */
    #estimationTable {
        background-color: #f8f9fa; /* Light gray */
        border-radius: 8px;
        border: none;
        color: #333333; /* Dark text */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        transition: all 0.4s ease-in-out;
    }

    .floating-table {
        width: 100%;
        position: relative;
        z-index: 1;
    }

    /* Neon Buttons */
    .btn-neon {
        background-color: #611e19; /* Maroon button */
        border: 2px solid #611e19; /* Matching border */
        color: #ffffff; /* White text */
        transition: all 0.3s ease;
        padding: 6px 28px;
        border-radius: 4px; /* Circular button */
        font-weight: 700;
        text-transform: uppercase;
    }

    .btn-neon:hover {
        background-color: #ffffff; /* White on hover */
        color: #611e19; /* Maroon text on hover */
        box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8); /* Glow effect */
    }

    /* Glowing Remove Button */
    .btn-glow {
        background-color: #ff4d4d; /* Red background */
        color: #ffffff; /* White text */
        border: none;
        text-shadow: 0px 0px 12px #ff4d4d; /* Glowing effect */
        transition: background-color 0.3s ease;
    }

    .btn-glow:hover {
        background-color: #d90429; /* Darker red on hover */
        text-shadow: 0px 0px 18px #d90429; /* Stronger glow on hover */
    }

    /* Inputs */
    .form-control {
        background-color: transparent; /* Transparent background */
        color: #333333; /* Dark text */
        border: 1px solid #6c757d; /* Light border */
        border-radius: 5px; /* Rounded corners */
        transition: border-color 0.3s ease !important, box-shadow 0.3s ease; /* Use !important to ensure the style is applied */
    }

    .form-control:focus {
        border-color: #611e19 !important; /* Maroon border on focus */
        box-shadow: 0 0 12px rgba(97, 30, 25, 0.75); /* Maroon glow on focus */
    }

    .area-input, .rate-input, .total-amount, .remarks-input {
        width: 100%; /* Full width */
        padding: 8px; /* Padding for inputs */
    }

    /* Smooth transition for total row */
    #grandTotal {
        font-weight: bold; /* Bold text */
        color: #333333; /* Dark text */
        border-color: #611e19; /* Maroon border */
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
            <p class="estimate-detail"><strong>Date:</strong> {{ date('Y-m-d') }}</p>
            <p class="estimate-detail"><strong>Estimate No:</strong> 123456</p>
        </div>
    </div>

    <!-- Editable Table for Estimation -->
    <table class="table table-borderless floating-table" id="estimationTable">
    <thead style="background-color: #1a1a1a; color: #800000; font-weight: 600; text-transform: uppercase;">
        <tr>
            <th style="width: 1%">#</th> <!-- Serial Number Column -->
            <th style="width: 15%">Category</th> <!-- Category Column -->
            <th style="width: 30%">Description of Work</th>
            <th style="width: 12%">Area (sq.ft)</th>
            <th style="width: 12%">Rate (Rs/sq.ft)</th>
            <th style="width: 12%">Total Amount (Rs)</th>
            <th style="width: 25%">Remarks</th>
            <th style="width: 2%">Actions</th>
        </tr>
    </thead>
    <tbody>
        <!-- Example Row -->
        <tr style="background-color: rgba(255, 255, 255, 0.05);">
            <td class="serial-number">1</td> <!-- Serial Number Cell -->
            <td>
                <input type="text" list="categorySuggestions" class="form-control category-input" placeholder="Category" required />
                <datalist id="categorySuggestions">
                    @foreach($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </datalist>
            </td>
            <td>
           <input type="text" class="form-control description-input" placeholder="Click to enter description" readonly data-bs-toggle="modal" data-bs-target="#descriptionModal" />
            </td>
            <td><input type="number" class="form-control area-input" placeholder="Area"></td>
            <td><input type="number" class="form-control rate-input" placeholder="Rate"></td>
            <td><input type="text" class="form-control total-amount" placeholder="Total" readonly></td>
            <td><input type="text" class="form-control remarks-input" placeholder="Remarks"></td>
            <td>
                <button class="btn btn-glow add-row">+</button>
                <button class="btn btn-glow remove-row">-</button>
            </td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" style="font-weight: bold; color: #e01e10; text-align: right;">Total Estimate:</td>
            <td colspan="2"><input type="text" class="form-control total-input" id="grandTotal" readonly></td>
        </tr>
    </tfoot>
</table>
</div>
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="descriptionModalLabel">Enter Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea id="modalDescription" class="form-control" rows="5" placeholder="Type your description here..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn-neon" id="saveDescription">Save</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('page-script')

<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentRow; // Variable to track the current row for description input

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

    // Function to update serial numbers
    function updateSerialNumbers() {
        document.querySelectorAll('#estimationTable tbody tr').forEach((row, index) => {
            row.querySelector('.serial-number').textContent = index + 1; // Start numbering from 1
        });
    }

    // Add event listener to calculate total when area or rate changes
    document.querySelectorAll('.area-input, .rate-input').forEach(function(input) {
        input.addEventListener('input', function() {
            calculateRowTotal(this.closest('tr'));
        });
    });

    // Add new row functionality using event delegation
    document.querySelector('#estimationTable tbody').addEventListener('click', function(e) {
        if (e.target.classList.contains('add-row')) {
            let tableBody = document.querySelector('#estimationTable tbody');
            let newRow = document.createElement('tr');
            newRow.style.backgroundColor = "rgba(255, 255, 255, 0.05)";
            newRow.innerHTML = `
                <td class="serial-number"></td> <!-- Serial Number Cell -->
                <td>
                    <input type="text" list="categorySuggestions" class="form-control category-input" placeholder="Category" required />
                    <datalist id="categorySuggestions">
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </datalist>
                </td>
                <td><input type="text" class="form-control description-input" placeholder="Click to enter description" readonly data-bs-toggle="modal" data-bs-target="#descriptionModal" /></td>
                <td><input type="number" class="form-control area-input" placeholder="Area"></td>
                <td><input type="number" class="form-control rate-input" placeholder="Rate"></td>
                <td><input type="text" class="form-control total-amount" placeholder="Total" readonly></td>
                <td><input type="text" class="form-control remarks-input" placeholder="Remarks"></td>
                <td>
                    <button class="btn btn-glow add-row">+</button>
                    <button class="btn btn-glow remove-row">-</button>
                </td>
            `;
            tableBody.appendChild(newRow);

            // Attach event listeners to the new row inputs
            newRow.querySelector('.area-input').addEventListener('input', function() {
                calculateRowTotal(newRow);
            });
            newRow.querySelector('.rate-input').addEventListener('input', function() {
                calculateRowTotal(newRow);
            });

            // Update serial numbers after adding a new row
            updateSerialNumbers();
        }

        // Show modal when clicking on description input
        if (e.target.classList.contains('description-input')) {
            currentRow = e.target.closest('tr'); // Save the current row
            document.getElementById('modalDescription').value = currentRow.querySelector('.description-input').value; // Pre-fill modal with existing description
        }

        // Remove row functionality
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr').remove();
            calculateGrandTotal();
            updateSerialNumbers(); // Update serial numbers after row removal
        }
    });

    // Save description and populate the corresponding row
    document.getElementById('saveDescription').addEventListener('click', function() {
        const description = document.getElementById('modalDescription').value;
        if (currentRow) {
            currentRow.querySelector('.description-input').value = description; // Set the description input
        }
        // Close the modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('descriptionModal'));
        modal.hide();
    });

    // Initialize serial numbers for existing rows
    updateSerialNumbers();
});
</script>

@endsection


