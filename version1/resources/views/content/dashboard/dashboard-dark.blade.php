@extends('layouts/contentNavbarLayout')
@section('title', 'Dashboard')
@section('content')
@include('content.alert.alert')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style> 
   /* Light Theme General Styling */
   body {
    font-family: Arial, sans-serif;
    background-color: #202124;
    color: #fff;
    margin: 0;
    padding: 20px;
}

/* Dashboard Container */
.dashboard-container {
    max-width: 1200px;
    margin: auto;
}

/* Widget Row */
.widget-row {
    display: flex;
    gap: 15px;
    justify-content: space-between;
    margin-bottom: 20px;
}

/* Four Main Cards */
.widget-card {
    flex: 1;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    font-weight: bold;
    color: #ffffff;
    box-shadow: 3px 3px 10px rgba(255, 255, 255, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.widget-card i {
    font-size: 24px;
    padding-left: 50px;
    color: #f1f1f1;
}

/* Cards by Category (adjusting shades for dark contrast) */
.sales { background-color: #2980b9; }
.service { background-color: #27ae60; }
.online { background-color: #d35400; }
.cash { background-color: #bd2130; }

.warning { background-color: #e1b000; }
.success { background-color: #1e7e34; }
.danger { background-color: #bd2130; }
.info { background-color: #0d6efd; }

/* Charts in a Row */
.chart-row {
    display: flex;
    gap: 15px;
    justify-content: space-between;
}

.chart-card {
    flex: 1;
    background: #1f1f1f;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.3);
    color: #e0e0e0;
}

/* Info and Profit Cards */
.info-card, .profit-card {
    flex: 1;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    font-weight: bold;
    color: #ffffff;
    box-shadow: 3px 3px 10px rgba(255, 255, 255, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

/* Specific Profit Cards */
.company-card { background-color: #2980b9; }
.billing-card { background-color: #27ae60; }
.purchase-card { background-color: #d35400; }
.company-profit-card { background-color: #2980b9; }
.billing-profit-card { background-color: #bd2130; }
.sales-profit-card { background-color: #27ae60; }
.total-expense-card { background-color: #bd2130; }
.in-stock-card { background-color: #d35400; }

/* Amount Style */
.amount {
    font-size: 24px;
    font-weight: bold;
    color: white; /* White text for amounts */
}

h5 {
    font-size: 18px;
    font-weight: bold;
    color: black;
}
.dashboard-container {
    margin-top: 20px;
}

.ms-2 {
    margin-bottom: 20px; /* Adds spacing below the date picker */
}
/* Modern design for the input box */
.date-btn {
    background-color: #333; /* Darker background color */
    color: #fff; /* White text color */
    border: 2px solid #444; /* Dark border */
    border-radius: 25px;
    margin: 5px;
    padding: 8px 18px;
    font-size: 14px; /* Smaller font size */
    font-weight: bold; /* Bold text */
    transition: all 0.3s ease;
}

.date-btn.active {
    background-color: #fff; /* White background when active */
    color: #007bff; /* Blue text color when active */
    border: 2px solid #007bff; /* Blue border when active */
}

.date-btn:hover {
    background-color: #444; /* Slightly lighter dark background when hovered */
    color: #fff; /* Keep text white on hover */
}

.date-btn:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.3);
}

.date-picker {
    width: 270px;
    padding: 10px 15px;
    border-radius: 10px;
    border: 2px solid #ddd;
    font-size: 16px;
    font-weight: 600;
    background-color: #333;
    border-color: {{ $theme->primaryColor}};
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.date-picker:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 10000;
    transition: opacity 0.3s ease;
}


.modal-content {
    width: 90%;
    max-width: 1020px;
    max-height: 500px;
    background: #1c1c1c;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
    animation: slideIn 0.3s ease-out;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #f1f1f1;
}

.table-responsive {
    overflow-x: auto;
    overflow-y: auto;
    max-height: 400px;
    border: 1px solid #333;
    border-radius: 6px;
}

#jobTable {
    width: 100%;
    border-collapse: collapse;
    color: #fff;
}

#jobTable thead th {
    background-color: #2b2b2b;
    color: #ffffff;
    text-transform: uppercase;
    font-weight: 600;
    font-size: 13px;
    position: sticky;
    top: 0;
    z-index: 2;
    padding: 12px;
}

#jobTable tbody td {
    padding: 14px;
    font-size: 14px;
    color: #ffffff;
    font-weight: 500;
    border-bottom: 1px solid #444;
    white-space: normal;
    word-break: break-word;
}

#jobTable tbody tr:hover {
    background-color: rgb(63, 62, 62);
}

/* Close Button */
.modal-content button {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
}
.modal-content button:hover {
    background-color: #c82333;
}

/* Scrollbar */
.table-responsive::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.table-responsive::-webkit-scrollbar-thumb {
    background-color: #555;
    border-radius: 10px;
}
.table-responsive::-webkit-scrollbar-track {
    background-color: #1c1c1c;
}
@keyframes slideIn {
    from {
        transform: translateY(-30px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
.widget-card:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.info-card:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.profit-card:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}


</style>

<div class="dashboard-container">

    <!-- Four Main Cards -->
    <div class="ms-2">
    <input type="text" id="filterDateRange" name="filter_date_range" value="" class="form-control date-picker" placeholder="Select Date Range">
</div>

<div class="ms-2">
    <div class="btn-group" role="group" aria-label="Date Range Selection">
        <button type="button" class="btn date-btn" data-range="today">Today</button>
        <button type="button" class="btn date-btn" data-range="yesterday">Yesterday</button>
        <button type="button" class="btn date-btn" data-range="this-week">This Week</button>
        <button type="button" class="btn date-btn" data-range="last-week">Last Week</button>
        <button type="button" class="btn date-btn" data-range="this-month">This Month</button>
        <button type="button" class="btn date-btn" data-range="last-month">Last Month</button>
        <button type="button" class="btn date-btn" data-range="this-year">This Year</button>
        <button type="button" class="btn date-btn" data-range="last-year">Last Year</button>
    </div>
</div>



<div class="widget-row">
    <div class="widget-card sales" data-type="all">
    <div>
        <h5>All Jobs</h5>
        <h3 class="amount" id="today-job">Loading...</h3>
        <small>Total Jobs Created</small>
    </div>
</div>

<div class="widget-card service" data-type="open">
    <div>
        <h5>Open Jobs</h5>
        <h3 class="amount" id="open-job">Loading...</h3>
        <small>Jobs Yet to Start</small>
    </div>
</div>

<div class="widget-card online" data-type="completed">
    <div>
        <h5>Completed Jobs</h5>
        <h3 class="amount" id="completed-job">Loading...</h3>
        <small>Jobs Ready for Delivery</small>
    </div>
</div>

<div class="widget-card cash" data-type="delivered">
    <div>
        <h5>Delivered Jobs</h5>
        <h3 class="amount" id="delivered-job">Loading...</h3>
        <small>Jobs Successfully Delivered</small>
    </div>
</div>

</div>

<div class="widget-row">
    <div class="info-card company-card" data-type="waiting">
    <h5>Pending Approval</h5>
    <h3 class="amount" id="approval-waiting">Loading...</h3>
    <small>Jobs Awaiting Approval</small>
</div>

<div class="info-card billing-card" data-type="approved">
    <h5>Approved Jobs</h5>
    <h3 class="amount" id="job-approved">Loading...</h3>
    <small>Jobs Approved and Ready</small>
</div>

<div class="info-card purchase-card" data-type="return">
    <h5>Returned Jobs</h5>
    <h3 class="amount" id="job-return">Loading...</h3>
    <small>Jobs Returned for Rework</small>
</div>

<div class="profit-card billing-profit-card" data-type="warning">
    <h5>Warnings</h5>
    <h3 class="amount" id="warning">Loading...</h3>
    <small>Jobs with Issues or Alerts</small>
</div>

</div>

<div class="widget-row">
    <div class="profit-card company-profit-card" data-type="total_service">
    <h5>Total Services</h5>
    <h3 class="amount" id="total-service">Loading...</h3>
    <small>All Services Recorded</small>
</div>

<div class="profit-card sales-profit-card" data-type="completed_service">
    <h5>Completed Services</h5>
    <h3 class="amount" id="completed-Service">Loading...</h3>
    <small>Services Successfully Completed</small>
</div>

<div class="profit-card total-expense-card" data-type="not_completed_service">
    <h5>Uncompleted Services</h5>
    <h3 class="amount" id="not-competed-service">Loading...</h3>
    <small>Service Not Completed</small>
</div>
</div>


    <!-- Daily & Monthly Charts (Same Row) -->
    <div class="chart-row">
   
        <div class="chart-card">
            <canvas id="dailyChart"></canvas>
            <h5>Daily Basis</h5>
            <p class="text-success"></p>
        </div>

        <div class="chart-card">
            <canvas id="monthlyChart"></canvas>
            <h5>Monthly Basis</h5>
            <p></p>
        </div>
    </div>

    <!-- Yearly Chart (Separate Row) -->
    <div class="chart-card">
        <canvas id="yearlyChart"></canvas>
        <h5>Yearly Basis</h5>
        <p>Performance over the past year</p>
    </div>

    <div class="chart-card">
        <canvas id="wholeChart"></canvas>
        <h5>Yearly Service</h5>
        <p>Service of whole year</p>
    </div>

</div>

<div id="jobModal" class="modal" style="display:none;">
    <div class="modal-content">
        <h4>Job Details</h4>
        
        <div class="table-responsive">
            <table id="jobTable">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Status</th>
                        <th>Job ID</th>
                        <th>Client Name</th>
                        <th>Mobile No</th>
                        <th>Complaint</th>
                        <th>Service Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Job rows here -->
                </tbody>
            </table>
        </div>

        <div style="text-align: right; margin-top: 20px;">
            <button onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const dateBtns = document.querySelectorAll(".date-btn");
    const filterDateRangeInput = document.getElementById("filterDateRange");

    let dailyChart, monthlyChart; // Store chart instances

    // Initialize Flatpickr for custom date range selection
    flatpickr("#filterDateRange", {
        mode: "range",
        dateFormat: "Y-m-d",
        onClose: function (selectedDates) {
            if (selectedDates.length === 2) {
                const startDate = formatDate(selectedDates[0]);
                const endDate = formatDate(selectedDates[1]);
                fetchRevenueData(startDate, endDate);
            }
        }
    });

    // Helper function to format the date as YYYY-MM-DD
    const formatDate = (date) => {
        const d = new Date(date);
        const year = d.getFullYear();
        const month = ("0" + (d.getMonth() + 1)).slice(-2);
        const day = ("0" + d.getDate()).slice(-2);
        return `${year}-${month}-${day}`;
    };

    // Function to set date range based on the selected button
    const setDateRange = (range) => {
        let startDate, endDate;
        const today = new Date();

        switch (range) {
            case "today":
                startDate = new Date(today);
                endDate = new Date(today);
                break;
            case "yesterday":
                startDate = new Date(today);
                startDate.setDate(today.getDate() - 1);
                endDate = new Date(startDate);
                break;
            case "this-week":
                startDate = new Date(today);
                let dayOfWeek = today.getDay(); // 0 (Sunday) to 6 (Saturday)
                let diff = dayOfWeek === 0 ? -6 : 1 - dayOfWeek; // Adjust for Monday as start
                startDate.setDate(today.getDate() + diff);
                endDate = new Date(startDate);
                endDate.setDate(startDate.getDate() + 6); // End on Sunday
                break;
            case "last-week":
                startDate = new Date(today);
                let lastWeekDiff = today.getDay() === 0 ? -13 : -6 - today.getDay();
                startDate.setDate(today.getDate() + lastWeekDiff);
                endDate = new Date(startDate);
                endDate.setDate(startDate.getDate() + 6);
                break;
            case "this-month":
                startDate = new Date(today.getFullYear(), today.getMonth(), 1);
                endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                break;
            case "last-month":
                startDate = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                endDate = new Date(today.getFullYear(), today.getMonth(), 0);
                break;
            case "this-year":
                startDate = new Date(today.getFullYear(), 0, 1);
                endDate = new Date(today.getFullYear(), 11, 31);
                break;
            case "last-year":
                startDate = new Date(today.getFullYear() - 1, 0, 1);
                endDate = new Date(today.getFullYear() - 1, 11, 31);
                break;
            default:
                return;
        }


        filterDateRangeInput.value = `${formatDate(startDate)} to ${formatDate(endDate)}`;
        fetchRevenueData(formatDate(startDate), formatDate(endDate));
    };

    // Function to fetch revenue data
    const fetchRevenueData = (startDate, endDate) => {
        fetch("{{ route('dashboard-data') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ start_date: startDate, end_date: endDate })
        })
        .then(response => response.json())
        .then(data => {
            document.querySelector(".sales .amount").textContent = data.todayJob;
            document.querySelector(".service .amount").textContent = data.openJob;
            document.querySelector(".online .amount").textContent = data.completedJob;
            document.querySelector(".cash .amount").textContent = data.deliveredJob;

            document.querySelector(".company-card .amount").textContent = data.approvalWaiting;
            document.querySelector(".billing-card .amount").textContent = data.approvedJob;
            document.querySelector(".purchase-card .amount").textContent = data.returnJob;
            document.querySelector(".billing-profit-card .amount").textContent = data.warning;

            document.querySelector(".company-profit-card .amount").textContent = data.totalService;
            document.querySelector(".sales-profit-card .amount").textContent = data.completedService;
            document.querySelector(".total-expense-card .amount").textContent = data.notCompletedService;

            updateCharts(data);
        })
        .catch(error => console.error("Error fetching revenue data:", error));
    };

    // Function to update charts with both Sales and Service data
    const updateCharts = (data) => {
        // Update daily chart
        dailyChart.data.datasets[0].data = data.dailyService; // Add service data to the chart
        dailyChart.update();

        // Update monthly chart
        monthlyChart.data.datasets[0].data = data.monthlyService; // Add service data to the chart
        monthlyChart.update();

        // Update yearly chart
        yearlyChart.data.datasets[0].data = data.yearlyService;
        yearlyChart.data.datasets[1].data = data.yearlyOpen; // Add service data to the chart
        yearlyChart.data.datasets[2].data = data.yearlyCompleted; // Add service data to the chart
        yearlyChart.data.datasets[3].data = data.yearlyDeliver; // Add service data to the chart
        yearlyChart.data.datasets[4].data = data.yearlyReturn; // Add service data to the chart
        yearlyChart.update();
    };

    // Function to initialize charts
    const initCharts = () => {
        const options = {
    responsive: true,
    plugins: {
        legend: {
            labels: {
                color: '#ffffff' // White legend text
            }
        },
        tooltip: {
            callbacks: {
                label: function(context) {
                    const value = context.raw;
                    return `${value.toLocaleString('en-IN')}`;
                }
            }
        }
    },
    scales: {
        x: {
            ticks: {
                color: '#ffffff'
            },
            grid: {
                color: '#444444'
            }
        },
        y: {
            beginAtZero: true,
            ticks: {
                color: '#ffffff',
                callback: function(value) {
                    return `${value.toLocaleString('en-IN')}`;
                }
            },
            grid: {
                color: '#444444'
            }
        }
    }
};


        // Initialize daily chart
        dailyChart = new Chart(document.getElementById("dailyChart"), {
            type: "line",
            data: {
                labels: ["M", "T", "W", "T", "F", "S", "S"],
                datasets: [
                    { label: "Daily Service", data: [], borderColor: "#28a745", backgroundColor: "rgba(40, 167, 69, 0.2)", fill: true }
                ]
            },
            options
        });

        // Initialize monthly chart
        monthlyChart = new Chart(document.getElementById("monthlyChart"), {
            type: "bar",
            data: {
                labels: ["Week 1", "Week 2", "Week 3", "Week 4"],
                datasets: [
                    { label: "Monthly Service", data: [], backgroundColor: "#28a745" }
                ]
            },
            options
        });

        // Initialize yearly chart
        yearlyChart = new Chart(document.getElementById("yearlyChart"), {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [
                    { label: "Yearly Service", data: [], borderColor: "#007bff", backgroundColor: "rgba(0, 123, 255, 0.2)", fill: true },
                    { label: "Yearly Open", data: [], borderColor: "#FFC107", backgroundColor: "rgba(255, 193, 7, 0.2)", fill: true },
                    { label: "Yearly Completed", data: [], borderColor: "#dc3545", backgroundColor: "rgba(190, 17, 17, 0.2)", fill: true },
                    { label: "Yearly Deliverd", data: [], borderColor: "#28a745", backgroundColor: "rgba(23, 219, 68, 0.2)", fill: true },
                    { label: "Yearly Return", data: [], borderColor: "#6f42c1", backgroundColor: "rgb(58, 27, 116)", fill: true }
                ]
            },
            options
        });

    };

    // Add event listeners to date buttons
    dateBtns.forEach((btn) => {
        btn.addEventListener("click", function () {
            dateBtns.forEach((btn) => btn.classList.remove("active"));
            btn.classList.add("active");
            setDateRange(btn.getAttribute("data-range"));
        });
    });

    // Initialize charts and set default date filter
    initCharts();
    const todayButton = document.querySelector(".date-btn[data-range='today']");
    todayButton.classList.add("active");
    setDateRange("today");
});

</script>
<script>
    $(document).ready(function() {
        let startYear = 2025;
        let endYear = 2035;

        // Fetch the profit data dynamically for each year in the range
        function fetchChartData(startYear, endYear) {
            return $.ajax({
                url: '/service-data', // Endpoint for fetching the profit data
                method: 'POST',
                data: {
                    startYear: startYear,
                    endYear: endYear,
                    _token: '{{ csrf_token() }}', // CSRF token for security
                },
                success: function(response) {
                    // Handle the response from the backend
                    const years = [];
                    const profits = [];

                    // Populate the years and profits arrays from the response
                    response.data.forEach(function(item) {
                        years.push(item.year);
                        profits.push(item.profit);
                    });

                    // Call your chart rendering function with the fetched data
                    createChart(years, profits);
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        // Create the chart with shadow effect
        function createChart(years, profits) {
            const ctx = document.getElementById('wholeChart').getContext('2d');

            // Destroy the old chart if it exists and create a new one
            if (window.chartInstance) {
                window.chartInstance.destroy();
            }

            // Create a new chart with the updated year range and data
            window.chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: years,
                    datasets: [{
                        label: 'Yearly Service',
                        data: profits,
                        backgroundColor: (ctx) => {
                            const value = ctx.dataset.data[ctx.dataIndex];
                            return value > 50 ? '{{ $theme->primaryColor }}' : '{{ $theme->hoverColor }}';
                        },
                        borderColor: '{{ $theme->primaryColor }}',
                        borderWidth: 1,
                        hoverBackgroundColor: '{{ $theme->hoverColor }}',
                        hoverBorderColor: '{{ $theme->hoverColor }}',
                        hoverBorderWidth: 2,
                        barThickness: 30,
                        borderRadius: 5,
                        shadowOffsetX: 4,
                        shadowOffsetY: 4,
                        shadowBlur: 10,
                        shadowColor: 'rgba(0, 0, 0, 0.3)',
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#ffffff' // White legend text
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    let value = context.parsed.y || 0;
                                    return value.toLocaleString('en-IN');
                                }
                            }
                        },
                        
                    },
                    scales: {
        x: {
            ticks: {
                color: '#ffffff'
            },
            grid: {
                color: '#444444'
            }
        },
        y: {
            beginAtZero: true,
            ticks: {
                color: '#ffffff',
                callback: function(value) {
                    return `${value.toLocaleString('en-IN')}`;
                }
            },
            grid: {
                color: '#444444'
            }
        }
    }
                    
                }
            });
            }

        // Initial chart creation by calling fetchChartData when the page is loaded
        fetchChartData(startYear, endYear);

        // Set an interval to check if the year has changed and update the chart
        setInterval(function() {
            const currentDate = new Date();
            const endDateStr = new Date(`${endYear}-12-31T23:59:59`).toISOString();

            // Check if the current date has passed the end of the range
            if (currentDate.toISOString() > endDateStr) {
                startYear = endYear;
                endYear = startYear + 10; // Update the range for the next 10 years

                // Fetch new data and update the chart
                fetchChartData(startYear, endYear);
            }
        }, 1000);  // Check every second if we need to update the chart
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // When a widget-card is clicked
        document.querySelectorAll('.widget-card').forEach(card => {
            card.addEventListener('click', function () {
                const type = this.getAttribute('data-type');
                const dateRangeValue = document.getElementById("filterDateRange").value;
                
                if (!dateRangeValue.includes('to')) {
                    alert('Please select a valid date range first.');
                    return;
                }

                const [startDate, endDate] = dateRangeValue.split(' to ');

                // Send AJAX request with type, startDate, and endDate
                fetch("{{ route('card-data') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        type: type,
                        start_date: startDate.trim(),
                        end_date: endDate.trim()
                    })
                })
                .then(response => response.json())
                .then(data => {
                    let rows = '';
                    if (data.length === 0) {
                        rows = '<tr><td colspan="7" style="text-align: center">No jobs found for the selected filter.</td></tr>';
                    } else {
                        data.forEach((job, index) => {
                            rows += `<tr>
                                <td>${index + 1}</td>
                                <td>
                                <span class="badge status-badge" 
                                style="background-color: ${ job.status_info.color };">${job.status_info.name}</span></td>
                                <td>${job.job_id}</td>
                                <td style="word-wrap: break-word; white-space: normal;">${job.client_info.name}</td>
                                <td>${job.client_info.mobile_no}</td>
                                <td style="word-wrap: break-word; white-space: normal;">${job.complaints}</td>
                                <td>${job.total_amount}</td>
                            </tr>`;
                        });
                    }

                    document.querySelector("#jobTable tbody").innerHTML = rows;
                    document.getElementById("jobModal").style.display = "flex";
                })
                .catch(error => {
                    console.error("Error fetching job data:", error);
                });
            });
        });
    });
    function closeModal() {
    $('#jobModal').hide();
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // When a widget-card is clicked
        document.querySelectorAll('.info-card').forEach(card => {
            card.addEventListener('click', function () {
                const type = this.getAttribute('data-type');
                const dateRangeValue = document.getElementById("filterDateRange").value;
                
                if (!dateRangeValue.includes('to')) {
                    alert('Please select a valid date range first.');
                    return;
                }

                const [startDate, endDate] = dateRangeValue.split(' to ');

                // Send AJAX request with type, startDate, and endDate
                fetch("{{ route('card-data') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        type: type,
                        start_date: startDate.trim(),
                        end_date: endDate.trim()
                    })
                })
                .then(response => response.json())
                .then(data => {
                    let rows = '';
                    if (data.length === 0) {
                        rows = '<tr><td colspan="7" style="text-align: center">No jobs found for the selected filter.</td></tr>';
                    } else {
                        data.forEach((job, index) => {
                            rows += `<tr>
                                <td>${index + 1}</td>
                                <td>
                                <span class="badge status-badge" 
                                style="background-color: ${ job.status_info.color };">${job.status_info.name}</span></td>
                                <td>${job.job_id}</td>
                                <td style="word-wrap: break-word; white-space: normal;">${job.client_info.name}</td>
                                <td>${job.client_info.mobile_no}</td>
                                <td style="word-wrap: break-word; white-space: normal;">${job.complaints}</td>
                                <td>${job.total_amount}</td>
                            </tr>`;
                        });
                    }

                    document.querySelector("#jobTable tbody").innerHTML = rows;
                    document.getElementById("jobModal").style.display = "flex";
                })
                .catch(error => {
                    console.error("Error fetching job data:", error);
                });
            });
        });
    });
    function closeModal() {
    $('#jobModal').hide();
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // When a widget-card is clicked
        document.querySelectorAll('.profit-card').forEach(card => {
            card.addEventListener('click', function () {
                const type = this.getAttribute('data-type');
                const dateRangeValue = document.getElementById("filterDateRange").value;
                
                if (!dateRangeValue.includes('to')) {
                    alert('Please select a valid date range first.');
                    return;
                }

                const [startDate, endDate] = dateRangeValue.split(' to ');

                // Send AJAX request with type, startDate, and endDate
                fetch("{{ route('card-data') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        type: type,
                        start_date: startDate.trim(),
                        end_date: endDate.trim()
                    })
                })
                .then(response => response.json())
                .then(data => {
                    let rows = '';
                    if (data.length === 0) {
                        rows = '<tr><td colspan="7" style="text-align: center">No jobs found for the selected filter.</td></tr>';
                    } else {
                        data.forEach((job, index) => {
                            rows += `<tr>
                                <td>${index + 1}</td>
                                <td>
                                <span class="badge status-badge" 
                                style="background-color: ${ job.status_info.color };">${job.status_info.name}</span></td>
                                <td>${job.job_id}</td>
                                <td style="word-wrap: break-word; white-space: normal;">${job.client_info.name}</td>
                                <td>${job.client_info.mobile_no}</td>
                                <td style="word-wrap: break-word; white-space: normal;">${job.complaints}</td>
                                <td>${job.total_amount}</td>
                            </tr>`;
                        });
                    }

                    document.querySelector("#jobTable tbody").innerHTML = rows;
                    document.getElementById("jobModal").style.display = "flex";
                })
                .catch(error => {
                    console.error("Error fetching job data:", error);
                });
            });
        });
    });
    function closeModal() {
    $('#jobModal').hide();
}
</script>

@endsection

