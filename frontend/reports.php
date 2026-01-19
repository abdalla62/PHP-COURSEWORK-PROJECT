

<?php
session_start();

/* ===== AUTH ===== */
include "../auth/guard.php";
adminOrPharmacist();

/* ===== DB ===== */
include "../config/db.php";

/* ===== TOTAL REVENUE ===== */
$totalRevenue = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT IFNULL(SUM(total),0) AS total 
        FROM sales
    ")
)['total'];

/* ===== TODAY REVENUE ===== */
$todayRevenue = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT IFNULL(SUM(total),0) AS total 
        FROM sales 
        WHERE DATE(sale_date) = CURDATE()
    ")
)['total'];

/* ===== TOTAL SALES COUNT ===== */
$totalSales = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COUNT(*) AS count 
        FROM sales
    ")
)['count'];

/* ===== RECENT SALES ===== */
$recentSales = mysqli_query($conn, "
    SELECT id, total, sale_date
    FROM sales
    ORDER BY (sale_date IS NULL) ASC, sale_date DESC, id DESC
    LIMIT 10
");


$monthlyQuery = mysqli_query($conn, "
    SELECT 
        MONTH(sale_date) AS month,
        SUM(total) AS total
    FROM sales
    WHERE YEAR(sale_date) = YEAR(CURDATE())
    GROUP BY MONTH(sale_date)
");

$months = [];
$totals = [];

while ($row = mysqli_fetch_assoc($monthlyQuery)) {
    $months[] = date("F", mktime(0, 0, 0, $row['month'], 1));
    $totals[] = $row['total'];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Reports</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(to right, #eef2ff, #f8fafc);
            margin: 0;
            padding: 0;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(to right, #1e3a8a, #2563eb);
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        /* CONTAINER */
        .container {
            padding: 25px;
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            animation: fadeIn 0.7s ease;
        }

        .card h3 {
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 24px;
            font-weight: bold;
            color: #111827;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 12px;
            text-align: left;
        }

        table th {
            background: #e0e7ff;
            color: #1e3a8a;
        }

        table tr:nth-child(even) {
            background: #f8fafc;
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>📊 Sales Reports</div>
    <div>
        <span><?= $_SESSION['user']['name'] ?></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">

    <h2>📈 Overview</h2>

    <div class="stats">
        <div class="card">
            <h3>💰 Total Revenue</h3>
            <p>$<?= number_format($totalRevenue, 2) ?></p>
        </div>

        <div class="card">
            <h3>📅 Today Revenue</h3>
            <p>$<?= number_format($todayRevenue, 2) ?></p>
        </div>

        <div class="card">
            <h3>🧾 Total Sales</h3>
            <p><?= $totalSales ?></p>
        </div>
    </div>

    <h2>🕒 Recent Sales</h2>

    <table>
        <tr>
            <th>Sale ID</th>
            <th>Total ($)</th>
            <th>Date</th>
            <th>Receipt</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($recentSales)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= number_format($row['total'], 2) ?></td>
                <td>
                    <?php if (!empty($row['sale_date'])): ?>
                        <?= date("Y-m-d H:i", strtotime($row['sale_date'])) ?>
                    <?php else: ?>
                        <?= "—" ?>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="sales/receipt.php?sale_id=<?= (int)$row['id'] ?>">View</a>
                </td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
