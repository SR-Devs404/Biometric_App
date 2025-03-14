@extends('layouts/contentNavbarLayout')
@section('title', 'Stock')
@section('content')
@include('content.alert.alert')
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
    justify-content: space-between;
    padding: 20px;
    border-radius: 8px;
    color: white;
    font-weight: bold;
}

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
.info-card {
    flex: 1;
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 3px 3px 10px #d1d1d1, -3px -3px 10px #ffffff;
}

/* Two Profit Cards */
.profit-card {
    flex: 1;
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 3px 3px 10px #d1d1d1, -3px -3px 10px #ffffff;
}

</style>
<div class="dashboard-container">

    <!-- Four Main Cards -->
    <div class="widget-row">
        <div class="widget-card warning">
            <i class="fas fa-tablet-alt"></i>
            <div>
                <h5>Used Space</h5>
                <h3>49/50 GB</h3>
                <small>⚠ Get More Space...</small>
            </div>
        </div>

        <div class="widget-card success">
            <i class="fas fa-store"></i>
            <div>
                <h5>Revenue</h5>
                <h3>$34,245</h3>
                <small>📅 Last 24 Hours</small>
            </div>
        </div>

        <div class="widget-card danger">
            <i class="fas fa-info-circle"></i>
            <div>
                <h5>Fixed Issues</h5>
                <h3>75</h3>
                <small>🔗 Tracked from GitHub</small>
            </div>
        </div>

        <div class="widget-card info">
            <i class="fab fa-twitter"></i>
            <div>
                <h5>Followers</h5>
                <h3>+245</h3>
                <small>📅 Just Updated</small>
            </div>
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

    <!-- Three Cards in One Row -->
    <div class="widget-row">
        <div class="info-card">
            <h5>Company</h5>
            <h3>$500K</h3>
            <small>Total Revenue</small>
        </div>

        <div class="info-card">
            <h5>Billing</h5>
            <h3>$350K</h3>
            <small>Pending Payments</small>
        </div>

        <div class="info-card">
            <h5>Purchase</h5>
            <h3>$150K</h3>
            <small>Expenses</small>
        </div>
    </div>

    <!-- Two Cards in One Row -->
    <div class="widget-row">
        <div class="profit-card">
            <h5>Company Profit</h5>
            <h3>$200K</h3>
            <small>Net Earnings</small>
        </div>

        <div class="profit-card">
            <h5>Billing Profit</h5>
            <h3>$100K</h3>
            <small>Profit from Invoices</small>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

