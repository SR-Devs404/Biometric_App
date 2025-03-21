@php
$isNavbar = false;
@endphp
@php
use App\Helpers\NumberFormatter;
@endphp

@extends('layouts/contentNavbarLayout')
@section('title', 'Revenue')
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
    gap: 15px;
    border-radius: 8px;
    /* color: white; */
    font-weight: bold;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
}

.widget-card i {
    font-size: 24px;
    padding-left: 50px;
    color: #333;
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
    /* color: white; */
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

.sales-profit-card { background-color: #f39c12; }

.total-expense-card { background-color: #3498db; }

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
    border: 1px solid #ddd;
    font-size: 16px;
    background-color: #f0f0f0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.date-picker:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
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
    <div class="widget-card sales">
        <i class="fas fa-shopping-cart"></i>
        <div>
            <h5>Sales Amount</h5>
            <h3 class="amount" id="sales-amount">Loading...</h3>
            <small>🛒 Total Sales</small>
        </div>
    </div>

    <div class="widget-card service">
        <i class="fas fa-tools"></i>
        <div>
            <h5>Service Amount</h5>
            <h3 class="amount" id="service-amount">Loading...</h3>
            <small>💼 Total Services</small>
        </div>
    </div>

    <div class="widget-card online">
        <i class="fas fa-globe"></i>
        <div>
            <h5>Online Amount</h5>
            <h3 class="amount" id="online-amount">Loading...</h3>
            <small>🌍 Online Payments</small>
        </div>
    </div>

    <div class="widget-card cash">
        <i class="fas fa-wallet"></i>
        <div>
            <h5>Cash Amount</h5>
            <h3 class="amount" id="cash-amount">Loading...</h3>
            <small>💵 Cash Payments</small>
        </div>
    </div>
</div>

<div class="widget-row">
    <div class="info-card company-card">
        <h5>Company</h5>
        <h3 class="amount" id="company-revenue">Loading...</h3>
        <small>Total Sales Company</small>
    </div>

    <div class="info-card billing-card">
        <h5>Billing</h5>
        <h3 class="amount" id="pending-payments">Loading...</h3>
        <small>Total Sales Auditing</small>
    </div>

    <div class="info-card purchase-card">
        <h5>Purchase</h5>
        <h3 class="amount" id="expenses">Loading...</h3>
        <small>Expenses</small>
    </div>
    <div class="profit-card billing-profit-card">
        <h5>Taxing Amount</h5>
        <h3 class="amount" id="billing-profit">Loading...</h3>
        <small>Tax Filing Amount</small>
    </div>

</div>

<div class="widget-row">
    <div class="profit-card company-profit-card">
        <h5>Company Profit</h5>
        <h3 class="amount" id="company-profit">Loading...</h3>
        <small>Net Earnings</small>
    </div>

    <div class="profit-card sales-profit-card">
        <h5>Sales Profit</h5>
        <h3 class="amount" id="sales-profit">Loading...</h3>
        <small>Sales Net Earnings</small>
    </div>

    <div class="profit-card total-expense-card">
        <h5>Office Expenses</h5>
        <h3 class="amount" id="total-expense">Loading...</h3>
        <small>Company Expenses</small>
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
        <h5>Yearly Profit</h5>
        <p>Profits of whole year</p>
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
        fetch("{{ route('revenue-data') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ start_date: startDate, end_date: endDate })
        })
        .then(response => response.json())
        .then(data => {
            document.querySelector(".sales .amount").textContent = data.sales;
            document.querySelector(".service .amount").textContent = data.service;
            document.querySelector(".online .amount").textContent = data.online;
            document.querySelector(".cash .amount").textContent = data.cash;

            document.querySelector(".company-card .amount").textContent = data.companyRevenue;
            document.querySelector(".billing-card .amount").textContent = data.billingRevenue;
            document.querySelector(".purchase-card .amount").textContent = data.purchase;

            document.querySelector(".company-profit-card .amount").textContent = data.companyProfit;
            document.querySelector(".billing-profit-card .amount").textContent = data.billingProfit;
            document.querySelector(".sales-profit-card .amount").textContent = data.saleProfit;
            document.querySelector(".total-expense-card .amount").textContent = data.expense;

            updateCharts(data);
        })
        .catch(error => console.error("Error fetching revenue data:", error));
    };

    // Function to update charts with both Sales and Service data
    const updateCharts = (data) => {
        // Update daily chart
        dailyChart.data.datasets[0].data = data.dailySales;
        dailyChart.data.datasets[1].data = data.dailyService; // Add service data to the chart
        dailyChart.update();

        // Update monthly chart
        monthlyChart.data.datasets[0].data = data.monthlyRevenue;
        monthlyChart.data.datasets[1].data = data.monthlyService; // Add service data to the chart
        monthlyChart.update();

        // Update yearly chart
        yearlyChart.data.datasets[0].data = data.yearlyRevenue;
        yearlyChart.data.datasets[1].data = data.yearlyService; // Add service data to the chart
        yearlyChart.data.datasets[2].data = data.yearlyExpense; // Add service data to the chart
        yearlyChart.data.datasets[3].data = data.yearlyProfit; // Add service data to the chart
        yearlyChart.update();
    };

    // Function to initialize charts
    const initCharts = () => {
        const options = { responsive: true, scales: { y: { beginAtZero: true } } };

        // Initialize daily chart
        dailyChart = new Chart(document.getElementById("dailyChart"), {
            type: "line",
            data: {
                labels: ["M", "T", "W", "T", "F", "S", "S"],
                datasets: [
                    { label: "Daily Sales", data: [], borderColor: "#007bff", backgroundColor: "rgba(0, 123, 255, 0.2)", fill: true },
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
                    { label: "Monthly Sales", data: [], backgroundColor: "#f39c12" },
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
                    { label: "Yearly Sales", data: [], borderColor: "#007bff", backgroundColor: "rgba(0, 123, 255, 0.2)", fill: true },
                    { label: "Yearly Service", data: [], borderColor: "#FFC107", backgroundColor: "rgba(255, 193, 7, 0.2)", fill: true },
                    { label: "Yearly Expense", data: [], borderColor: "#dc3545", backgroundColor: "rgba(190, 17, 17, 0.2)", fill: true },
                    { label: "Yearly Profit", data: [], borderColor: "#28a745", backgroundColor: "rgba(23, 219, 68, 0.2)", fill: true }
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
            let currentYear = new Date().getFullYear();
            let startYear = 2025;
            let endYear = 2035;

            // Fetch the profit data dynamically for each year in the range
            function fetchChartData(startYear, endYear) {
                return $.ajax({
                    url: '/profit-data', // Endpoint for fetching the profit data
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
                        response.forEach(function(item) {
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
            function createChart(startYear, endYear) {
                const ctx = document.getElementById('wholeChart').getContext('2d');

                // Fetch chart data dynamically
                fetchChartData(startYear, endYear).then(chartData => {
                    const labels = [];

                    // Create labels for each year in the range
                    for (let year = startYear; year <= endYear; year++) {
                        labels.push(year.toString());
                    }

                    // Destroy the old chart if it exists and create a new one
                    if (window.chartInstance) {
                        window.chartInstance.destroy();
                    }

                    // Create a new chart with the updated year range and data
                    window.chartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Yearly Profit',
                                data: chartData,
                                backgroundColor: (ctx) => {
                                    // Set dynamic background color based on the value
                                    const value = ctx.dataset.data[ctx.dataIndex];
                                    return value > 50 ? '{{ $theme->primaryColor }}' : '{{ $theme->hoverColor }}';
                                },
                                borderColor: '{{ $theme->primaryColor }}',
                                borderWidth: 1,
                                hoverBackgroundColor: '{{ $theme->hoverColor }}',
                                hoverBorderColor: '{{ $theme->hoverColor }}',
                                hoverBorderWidth: 2,
                                // Adding shadow effect to bars
                                barThickness: 30,
                                borderRadius: 5,
                                backgroundColor: (ctx) => {
                                    const value = ctx.dataset.data[ctx.dataIndex];
                                    return value > 50 ? '{{ $theme->primaryColor }}' : '{{ $theme->hoverColor }}';
                                },
                                // Custom shadow effect
                                shadowOffsetX: 4,
                                shadowOffsetY: 4,
                                shadowBlur: 10,
                                shadowColor: 'rgba(0, 0, 0, 0.3)',
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Profit'
                                    },
                                    // Adding shadow to Y axis gridlines
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.1)',
                                        lineWidth: 1
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Year'
                                    },
                                    // Adding shadow to X axis gridlines
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.1)',
                                        lineWidth: 1
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        // Displaying tooltip shadow effect
                                        bodyColor: 'rgba(0, 0, 0, 0.6)',
                                        titleColor: 'rgba(0, 0, 0, 0.8)',
                                    }
                                }
                            }
                        }
                    });
                });
            }


            // Initial chart creation
            createChart(startYear, endYear);

            // Set an interval to check if the year has changed and update the chart
            setInterval(function() {
                const currentDate = new Date();
                const currentDateStr = currentDate.toISOString();
                const endDateStr = new Date(`${endYear}-12-31T23:59:59`).toISOString();

                // Check if the current date has passed the end of the range
                if (currentDateStr > endDateStr) {
                    startYear = endYear + 1;
                    endYear = startYear + 10; // Update the range for the next 10 years
                    createChart(startYear, endYear);
                }
            }, 1000);  // Check every second if we need to update the chart
        });
    </script>


@endsection

