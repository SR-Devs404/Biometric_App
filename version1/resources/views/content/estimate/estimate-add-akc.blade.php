@extends('layouts/blankLayout')

@section('title', 'Blank layout - Layouts')

@section('content')
<style>
    /* Set alternating row background colors */
    tbody tr:nth-child(even) {
        background-color: #f2f2f2; /* Lighter shade for better contrast */
    }

    tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    /* Header styles */
    thead th {
        font-weight: 700; /* Increased font weight */
        background-color: #800000; /* Maroon color */
        color: white; /* White text color */
        font-size: 1.2em; /* Increased font size */
        padding: 15px; /* Added padding for better spacing */
        text-align: center; /* Centered text */
    }

    /* Expandable text area for description with increased width */
    .description-input {
        width: 100%; /* Full width */
        max-width: 400px; /* Maximum width for description area */
        resize: vertical; /* Allow vertical resizing only */
        border-radius: 4px; /* Added rounded corners */
        border: 1px solid #ccc; /* Subtle border */
        padding: 10px; /* Added padding for comfort */
    }

    /* Style remarks input with increased width */
    .remarks-input {
        width: 100%;
        border-radius: 4px; /* Added rounded corners */
        border: 1px solid #ccc; /* Subtle border */
        padding: 10px; /* Added padding for comfort */
    }

    /* Increase width of other columns slightly */
    .area-input, .rate-input, .total-amount {
        width: 100%;
        border-radius: 4px; /* Added rounded corners */
        border: 1px solid #ccc; /* Subtle border */
        padding: 10px; /* Added padding for comfort */
    }

    /* Add rounded corners to the table */
    #estimationTable {
        border-radius: 8px;
        overflow: hidden; /* Ensure rounded corners on table */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Added shadow for depth */
    }

    /* Button styles for modern look */
    .btn {
        border-radius: 5px; /* Rounded button corners */
        padding: 10px 15px; /* Increased padding for buttons */
        transition: background-color 0.3s ease; /* Smooth transition on hover */
    }

    .btn-danger {
        background-color: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333; /* Darker red on hover */
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background-color: #0056b3; /* Darker blue on hover */
    }
</style>

<div class="container mt-5">
    <!-- Client Information Section -->
    <div id="client-info" class="mb-4">
        <h4>Client Information</h4>
        <p><strong>Name:</strong> {{ $client->name }}</p>
        <p><strong>Project:</strong> {{ $client->project }}</p>
    </div>

    <!-- Editable Table for Estimation -->
    <table class="table table-bordered" id="estimationTable">
        <thead>
            <tr>
                <th>Description of Work</th>
                <th>Area (sq.ft)</th>
                <th>Rate (Rs/sq.ft)</th>
                <th>Total Amount (Rs)</th>
                <th>Remarks</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Example Row -->
            <tr>
                <td><textarea class="form-control description-input" rows="3" placeholder="Enter description"></textarea></td>
                <td><input type="number" class="form-control area-input" placeholder="Area"></td>
                <td><input type="number" class="form-control rate-input" placeholder="Rate"></td>
                <td><input type="text" class="form-control total-amount" placeholder="Total" readonly></td>
                <td><input type="text" class="form-control remarks-input" placeholder="Remarks"></td>
                <td><button class="btn btn-danger remove-row">Remove</button></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="font-weight: bold;">Total Estimate:</td>
                <td colspan="2"><input type="text" class="form-control" id="grandTotal" readonly></td>
            </tr>
            <tr>
                <td colspan="6"><button class="btn btn-primary" id="addRow">Add Row</button></td>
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
        newRow.style.backgroundColor = tableBody.rows.length % 2 === 0 ? '#f9f9f9' : '#fff';
        newRow.innerHTML = `
            <td><textarea class="form-control description-input" rows="3" placeholder="Enter description"></textarea></td>
            <td><input type="number" class="form-control area-input" placeholder="Area"></td>
            <td><input type="number" class="form-control rate-input" placeholder="Rate"></td>
            <td><input type="text" class="form-control total-amount" placeholder="Total" readonly></td>
            <td><input type="text" class="form-control remarks-input" placeholder="Remarks"></td>
            <td><button class="btn btn-danger remove-row">Remove</button></td>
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


