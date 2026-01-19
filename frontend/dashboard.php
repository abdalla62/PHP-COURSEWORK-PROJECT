<?php
require_once "../auth/guard.php";
requireLogin();
require_once "../config/db.php";

/* ===== CHART DATA (SAFE DEMO / YOU CAN REPLACE WITH DB LATER) ===== */
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
$monthlyRevenue = [600, 720, 540, 810, 900, 750];
$salesGrowth = [40, 55, 48, 70, 85, 60];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pharmacy Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f1f5f9;
}

/* ===== TOP BAR ===== */
.topbar {
    height: 60px;
    background: linear-gradient(to right, #0f172a, #1e3a8a);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 25px;
}

.topbar a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
    font-weight: bold;
}

/* ===== LAYOUT ===== */
.container {
    display: flex;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 230px;
    background: linear-gradient(to bottom, #1e3a8a, #0f172a);
    min-height: calc(100vh - 60px);
    padding-top: 20px;
}

.sidebar a {
    display: block;
    padding: 14px 20px;
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.sidebar a:hover,
.sidebar a.active {
    background: rgba(255,255,255,0.15);
}

/* ===== CONTENT ===== */
.content {
    flex: 1;
    padding: 25px;
}

/* ===== STAT CARDS ===== */
.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.stat-card h4 {
    color: #64748b;
    font-size: 15px;
}

.stat-card h2 {
    margin-top: 10px;
    font-size: 30px;
    color: #0f172a;
}

/* ===== CHARTS ===== */
.charts {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 25px;
}

.chart-box {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.chart-box h3 {
    margin-bottom: 15px;
}

/* ===== RESPONSIVE ===== */
@media(max-width: 1000px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
    .charts {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- ===== TOP BAR ===== -->
<div class="topbar">
    <div>💊 Pharmacy Management</div>
    <div>
        Welcome, <b><?= htmlspecialchars($_SESSION['user']['name']) ?></b>
        (<?= strtoupper($_SESSION['user']['role']) ?>)
        <a href="./logout.php">Logout</a>
    </div>
</div>

<div class="container">

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <a class="active" href="dashboard.php">Dashboard</a>
    <a href="cards.php">Cards</a>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="medicines/index.php">Medicines</a>
        <a href="users/users.php">Users</a>
    <?php endif; ?>

    <?php if (in_array($_SESSION['user']['role'], ['admin','pharmacist'])): ?>
        <a href="sales/sale.php">Sales</a>
        <a href="reports.php">Reports</a>
    <?php endif; ?>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

    <!-- ===== STAT CARDS ===== -->
    <div class="stats">
        <div class="stat-card">
            <h4>Total Sales</h4>
            <h2>$4,230</h2>
        </div>

        <div class="stat-card">
            <h4>Monthly Revenue</h4>
            <h2>$610</h2>
        </div>

        <div class="stat-card">
            <h4>Medicines</h4>
            <h2>128</h2>
        </div>

        <div class="stat-card">
            <h4>Users</h4>
            <h2>32</h2>
        </div>
    </div>

    <!-- ===== CHARTS ===== -->
    <div class="charts">

        <div class="chart-box">
            <h3>Monthly Revenue</h3>
            <canvas id="barChart"></canvas>
        </div>

        <div class="chart-box">
            <h3>Sales Growth</h3>
            <canvas id="lineChart"></canvas>
        </div>

    </div>

</div>
</div>

<!-- ===== CHART JS ===== -->
<script>
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?= json_encode($monthlyRevenue) ?>,
            backgroundColor: '#2563eb'
        }]
    },
    options: { responsive: true }
});

new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Sales',
            data: <?= json_encode($salesGrowth) ?>,
            borderColor: '#16a34a',
            backgroundColor: 'rgba(22,163,74,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true }
});
</script>

</body>
</html>
