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

    .description-textarea {
        position: relative;
        width: 100%;
        resize: none; /* Prevent resizing the textarea directly */
    }

    .zoom-icon {
        position: absolute;
        bottom: 5px;
        right: 10px;
        cursor: pointer;
        font-size: 1.2rem;
        color: #333;
    }

    .zoom-icon:hover {
        color: #000;
    }

    .suggestions-container {
        position: absolute;
        background-color: black;
        color: white;
        border: 1px solid #ccc;
        max-height: 150px;
        overflow-y: auto;
        display: none;
        width: 100%; /* Adjusted width to match the textarea */
        z-index: 1000;
    }

    .suggestions-container .suggestion-item {
        padding: 10px;
        cursor: pointer;
        color: #6c757d; /* Light text color for suggestions */
    }

    .suggestions-container .suggestion-item:hover {
        background-color: #1a1a1a;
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
            <td style="position: relative;">
                <!-- Textarea -->
                <textarea class="form-control description-textarea" rows="3" placeholder="Click to enter description"></textarea>
                <!-- Zoom icon with modal trigger -->
                <span class="zoom-icon" data-bs-toggle="modal" data-bs-target="#descriptionModal">&#x1F50D;</span>
                <!-- Custom suggestion dropdown for the textarea -->
                <div class="suggestions-container" style="position: absolute; background-color: white; border: 1px solid #ccc; max-height: 150px; overflow-y: auto; display: none; width: 100%; z-index: 1000;"></div>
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

<!-- Modal for Description -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="descriptionModalLabel">Enter Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea id="modalDescription" class="form-control" rows="5" placeholder="Type your description here..."></textarea>
                <!-- Custom suggestion dropdown for the modal textarea -->
                <div class="suggestions-container" style="position: absolute; background-color: black; -webkit-text-fill-color: whitesmoke; border: px solid #ccc; max-height: 150px; border-radius:10px; overflow-y: auto; display: none; width: 90%; z-index: 1000;"></div>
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

    // Descriptions array from Laravel (assuming 'name' is fetched from CommonData table)
    const descriptions = @json($descriptions);

    // Debugging: Check the contents of the descriptions array
    console.log('Descriptions array:', descriptions); 
    descriptions.forEach((description, index) => {
        console.log(`Description ${index}: ${description}`);
    });

    // Function to open the modal and pre-fill it with the textarea's content
    function openModalWithDescription(row) {
        currentRow = row; // Set the current row
        const description = currentRow.querySelector('.description-textarea').value;
        document.getElementById('modalDescription').value = description; // Pre-fill modal with existing description
        attachModalSuggestionHandler(); // Attach suggestions to modal textarea
    }

    // Save description and populate the corresponding text area
    document.getElementById('saveDescription').addEventListener('click', function() {
        const description = document.getElementById('modalDescription').value;
        if (currentRow) {
            currentRow.querySelector('.description-textarea').value = description; // Set the description in the textarea
        }
        const modal = bootstrap.Modal.getInstance(document.getElementById('descriptionModal'));
        modal.hide();
    });

    // Handle custom suggestions for the textarea
    function attachSuggestionHandler(textarea) {
        const suggestionContainer = textarea.parentElement.querySelector('.suggestions-container');

        textarea.addEventListener('input', function() {
            const value = this.value.toLowerCase();
            const words = value.split(' '); // Split the input into words
            const lastWord = words[words.length - 1]; // Get the last word for suggestion

            // Filter suggestions based on the last word input
            const filteredSuggestions = descriptions.filter(description =>
                description.toLowerCase().includes(lastWord) // Match the last word only
            );

            // Debugging: Log the filtered suggestions
            console.log('Filtered Suggestions:', filteredSuggestions);

            // Display filtered suggestions
            suggestionContainer.innerHTML = ''; // Clear old suggestions
            if (filteredSuggestions.length > 0) {
                filteredSuggestions.forEach(suggestion => {
                    const suggestionDiv = document.createElement('div');
                    suggestionDiv.textContent = suggestion;
                    suggestionDiv.classList.add('suggestion-item');
                    suggestionDiv.style.color = '#6c757d'; // Light text color for suggestions

                    suggestionDiv.addEventListener('click', function() {
                        // Replace the last word with the selected suggestion
                        words[words.length - 1] = suggestion;
                        textarea.value = words.join(' '); // Update textarea with new input
                        suggestionContainer.style.display = 'none'; // Hide suggestions after selection
                    });

                    suggestionContainer.appendChild(suggestionDiv);
                });
                suggestionContainer.style.display = 'block'; // Show suggestions container
            } else {
                suggestionContainer.style.display = 'none'; // Hide if no suggestions match
            }
        });

        // Handle Tab key to select suggestion
        textarea.addEventListener('keydown', function(event) {
            if (event.key === 'Tab') {
                event.preventDefault(); // Prevent default tab behavior
                if (suggestionContainer.children.length > 0) {
                    const firstSuggestion = suggestionContainer.children[0];
                    if (firstSuggestion) {
                        const suggestion = firstSuggestion.textContent;
                        const words = textarea.value.split(' ');
                        words[words.length - 1] = suggestion; // Replace last word
                        textarea.value = words.join(' '); // Update textarea with new input
                        suggestionContainer.style.display = 'none'; // Hide suggestions after selection
                    }
                }
            }
        });

        // Hide suggestions when the user clicks outside
        document.addEventListener('click', function(event) {
            if (!textarea.contains(event.target) && !suggestionContainer.contains(event.target)) {
                suggestionContainer.style.display = 'none'; // Hide suggestions
            }
        });
    }

    // Attach modal suggestion handler for the modal textarea
    function attachModalSuggestionHandler() {
        const modalTextarea = document.getElementById('modalDescription');
        const modalSuggestionContainer = document.querySelector('#descriptionModal .suggestions-container');

        modalTextarea.addEventListener('input', function() {
            const value = this.value.toLowerCase();
            const words = value.split(' ');
            const lastWord = words[words.length - 1];

            // Filter suggestions based on the last word input
            const filteredSuggestions = descriptions.filter(description =>
                description.toLowerCase().includes(lastWord)
            );

            // Display filtered suggestions
            modalSuggestionContainer.innerHTML = ''; // Clear old suggestions
            if (filteredSuggestions.length > 0) {
                filteredSuggestions.forEach(suggestion => {
                    const suggestionDiv = document.createElement('div');
                    suggestionDiv.textContent = suggestion;
                    suggestionDiv.classList.add('suggestion-item');
                    suggestionDiv.style.color = '#6c757d'; // Light text color for suggestions
                    suggestionDiv.addEventListener('click', function() {
                        // Replace the last word with the selected suggestion
                        words[words.length - 1] = suggestion;
                        modalTextarea.value = words.join(' '); // Update modal textarea with new input
                        modalSuggestionContainer.style.display = 'none'; // Hide suggestions after selection
                    });
                    modalSuggestionContainer.appendChild(suggestionDiv);
                });
                modalSuggestionContainer.style.display = 'block'; // Show suggestions container
            } else {
                modalSuggestionContainer.style.display = 'none'; // Hide if no suggestions match
            }
        });

        // Handle Tab key to select suggestion in modal
        modalTextarea.addEventListener('keydown', function(event) {
            if (event.key === 'Tab') {
                event.preventDefault(); // Prevent default tab behavior
                if (modalSuggestionContainer.children.length > 0) {
                    const firstSuggestion = modalSuggestionContainer.children[0];
                    if (firstSuggestion) {
                        const suggestion = firstSuggestion.textContent;
                        const words = modalTextarea.value.split(' ');
                        words[words.length - 1] = suggestion; // Replace last word
                        modalTextarea.value = words.join(' '); // Update modal textarea with new input
                        modalSuggestionContainer.style.display = 'none'; // Hide suggestions after selection
                    }
                }
            }
        });
    }

    // Event delegation for handling clicks on the zoom icon
    document.querySelector('#estimationTable tbody').addEventListener('click', function(e) {
        if (e.target.classList.contains('zoom-icon')) {
            const row = e.target.closest('tr');
            openModalWithDescription(row);
        }

        // Add new row functionality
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
                <td style="position: relative;">
                    <!-- Textarea -->
                    <textarea class="form-control description-textarea" rows="3" placeholder="Click to enter description"></textarea>
                    <!-- Zoom icon with modal trigger -->
                    <span class="zoom-icon" data-bs-toggle="modal" data-bs-target="#descriptionModal">&#x1F50D;</span>
                    <!-- Custom suggestion dropdown for the textarea -->
                <div class="suggestions-container" style="position: absolute; background-color: white; border: 1px solid #ccc; max-height: 150px; overflow-y: auto; display: none; width: 100%; z-index: 1000;"></div>
                </td>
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

            // Attach suggestion handler to the new textarea
            attachSuggestionHandler(newRow.querySelector('.description-textarea'));

            // Update serial numbers after adding a new row
            updateSerialNumbers();
        }

        // Remove row functionality
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr').remove();
            calculateGrandTotal();
            updateSerialNumbers(); // Update serial numbers after row removal
        }
    });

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

    // Attach suggestion handler to existing rows
    document.querySelectorAll('.description-textarea').forEach(function(textarea) {
        attachSuggestionHandler(textarea);
    });

    // Initialize serial numbers for existing rows
    updateSerialNumbers();
});

</script>
@endsection
