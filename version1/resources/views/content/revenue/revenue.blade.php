@extends('layouts/contentNavbarLayout')
@section('title', 'Stock')
@section('content')
@include('content.alert.alert')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style> 
   /* Light Theme General Styling */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: black;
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
    display: flex;
    align-items: center;
    padding: 20px;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    box-shadow: 3px 3px 10px #d1d1d1, -3px -3px 10px #ffffff;
}

.widget-card i {
    font-size: 32px;
    margin-right: 15px;
}

/* Sales Amount - Blue */
.sales { background-color: #3498db; }

/* Service Amount - Green */
.service { background-color: #2ecc71; }

/* Online Amount - Orange */
.online { background-color: #e67e22; }

/* Cash Amount - Red */
.cash { background-color: #e74c3c; }

.warning { background-color: #ffcc00; }
.success { background-color: #28a745; }
.danger { background-color: #dc3545; }
.info { background-color: #007bff; }

/* Charts in a Row */
.chart-row {
    display: flex;
    gap: 15px;
    justify-content: space-between;
}

.chart-card {
    flex: 1;
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    box-shadow: 3px 3px 10px #d1d1d1, -3px -3px 10px #ffffff;
}

/* Three Small Cards */
.info-card, .profit-card {
    flex: 1;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    font-weight: bold;
    color: white; /* Text color */
    box-shadow: 3px 3px 10px #d1d1d1, -3px -3px 10px #ffffff;
}

.company-card { background-color: #3498db; }

/* Billing Card - Green */
.billing-card { background-color: #2ecc71; }

/* Purchase Card - Orange */
.purchase-card { background-color: #e67e22; }

/* Company Profit - Purple */
.company-profit-card { background-color: #9b59b6; }

/* Billing Profit - Red */
.billing-profit-card { background-color: #e74c3c; }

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

</style>
<div class="dashboard-container">

    <!-- Four Main Cards -->
    <div class="ms-2">
        <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
    </div>

    <div class="widget-row">
    <div class="widget-card sales">
        <i class="fas fa-shopping-cart"></i>
        <div>
            <h5>Sales Amount</h5>
            <h3 class="amount">$12,500</h3>
            <small>🛒 Total Sales</small>
        </div>
    </div>

    <div class="widget-card service">
        <i class="fas fa-concierge-bell"></i>
        <div>
            <h5>Service Amount</h5>
            <h3 class="amount">$8,750</h3>
            <small>💼 Total Services</small>
        </div>
    </div>

    <div class="widget-card online">
        <i class="fas fa-globe"></i>
        <div>
            <h5>Online Amount</h5>
            <h3 class="amount">$5,300</h3>
            <small>🌍 Online Payments</small>
        </div>
    </div>

    <div class="widget-card cash">
        <i class="fas fa-wallet"></i>
        <div>
            <h5>Cash Amount</h5>
            <h3 class="amount">$3,200</h3>
            <small>💵 Cash Payments</small>
        </div>
    </div>
</div>


<div class="widget-row">
    <div class="info-card company-card">
        <h5>Company</h5>
        <h3 class="amount">$500K</h3>
        <small>Total Revenue</small>
    </div>

    <div class="info-card billing-card">
        <h5>Billing</h5>
        <h3 class="amount">$350K</h3>
        <small>Pending Payments</small>
    </div>

    <div class="info-card purchase-card">
        <h5>Purchase</h5>
        <h3 class="amount">$150K</h3>
        <small>Expenses</small>
    </div>
</div>

<!-- Two Cards in One Row -->

<div class="widget-row">
    <div class="profit-card company-profit-card">
        <h5>Company Profit</h5>
        <h3 class="amount">$200K</h3>
        <small>Net Earnings</small>
    </div>

    <div class="profit-card billing-profit-card">
        <h5>Billing Profit</h5>
        <h3 class="amount">$100K</h3>
        <small>Profit from Invoices</small>
    </div>
</div>


    <!-- Daily & Monthly Charts (Same Row) -->
    <div class="chart-row">
   
        <div class="chart-card">
            <canvas id="dailyChart"></canvas>
            <h5>Daily Sales</h5>
            <p class="text-success">↑ 55% increase in today's sales.</p>
        </div>

        <div class="chart-card">
            <canvas id="monthlyChart"></canvas>
            <h5>Monthly Revenue</h5>
            <p>Performance over the past month.</p>
        </div>
    </div>

    <!-- Yearly Chart (Separate Row) -->
    <div class="chart-card">
        <canvas id="yearlyChart"></canvas>
        <h5>Yearly Revenue</h5>
        <p>Performance over the past year.</p>
    </div>


</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // Flatpickr Initialization with Predefined Ranges
    flatpickr("#filterDateRange", {
        mode: "range", // Enable date range selection
        dateFormat: "Y-m-d", // Format the selected dates
        onClose: function(selectedDates, dateStr, instance) {
            // Submit the form when the date range selection is complete
            document.getElementById('filterForm').submit();
        },
        locale: {
            firstDayOfWeek: 1 // Start the calendar on Monday
        },
        // Custom "Today", "Yesterday", "This Week", etc. options
        plugins: [
            new flatpickr.plugins.rangePlugin({
                // Custom date ranges
                dateRanges: [
                    {
                        text: 'Today',
                        range: () => {
                            const today = new Date();
                            return [today, today];
                        }
                    },
                    {
                        text: 'Yesterday',
                        range: () => {
                            const yesterday = new Date();
                            yesterday.setDate(yesterday.getDate() - 1);
                            return [yesterday, yesterday];
                        }
                    },
                    {
                        text: 'This Week',
                        range: () => {
                            const start = new Date();
                            start.setDate(start.getDate() - start.getDay()); // Start of the week (Sunday)
                            const end = new Date(start);
                            end.setDate(end.getDate() + 6); // End of the week (Saturday)
                            return [start, end];
                        }
                    },
                    {
                        text: 'Last Week',
                        range: () => {
                            const start = new Date();
                            start.setDate(start.getDate() - start.getDay() - 7); // Start of last week
                            const end = new Date(start);
                            end.setDate(end.getDate() + 6); // End of last week
                            return [start, end];
                        }
                    },
                    {
                        text: 'This Month',
                        range: () => {
                            const start = new Date();
                            start.setDate(1); // Start of the current month
                            const end = new Date(start);
                            end.setMonth(end.getMonth() + 1); // End of the current month
                            end.setDate(0); // Set to the last day of the current month
                            return [start, end];
                        }
                    },
                    {
                        text: 'Last Month',
                        range: () => {
                            const start = new Date();
                            start.setMonth(start.getMonth() - 1); // Start of last month
                            start.setDate(1);
                            const end = new Date(start);
                            end.setMonth(end.getMonth() + 1); // End of last month
                            end.setDate(0);
                            return [start, end];
                        }
                    },
                    {
                        text: 'This Year',
                        range: () => {
                            const start = new Date();
                            start.setMonth(0); // Start of the current year
                            start.setDate(1);
                            const end = new Date(start);
                            end.setFullYear(end.getFullYear() + 1); // End of the current year
                            end.setDate(0);
                            return [start, end];
                        }
                    },
                    {
                        text: 'Last Year',
                        range: () => {
                            const start = new Date();
                            start.setFullYear(start.getFullYear() - 1); // Start of last year
                            start.setMonth(0);
                            start.setDate(1);
                            const end = new Date(start);
                            end.setFullYear(end.getFullYear() + 1); // End of last year
                            end.setDate(0);
                            return [start, end];
                        }
                    }
                ]
            })
        ]
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const options = { responsive: true, scales: { y: { beginAtZero: true } } };

        new Chart(document.getElementById("dailyChart"), {
            type: "line",
            data: {
                labels: ["M", "T", "W", "T", "F", "S", "S"],
                datasets: [{ label: "Daily Sales", data: [12, 19, 10, 15, 20, 30, 40], borderColor: "#007bff", backgroundColor: "rgba(0, 123, 255, 0.2)", fill: true }]
            },
            options
        });

        new Chart(document.getElementById("monthlyChart"), {
            type: "bar",
            data: {
                labels: ["Week 1", "Week 2", "Week 3", "Week 4"],
                datasets: [{ label: "Monthly Revenue", data: [10000, 15000, 13000, 17000], backgroundColor: "#f39c12" }]
            },
            options
        });

        new Chart(document.getElementById("yearlyChart"), {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{ label: "Yearly Revenue", data: [50, 70, 100, 120, 150, 200, 230, 250, 270, 290, 310, 330], borderColor: "#dc3545", backgroundColor: "rgba(255, 0, 0, 0.2)", fill: true }]
            },
            options
        });
    });
</script>

@endsection

