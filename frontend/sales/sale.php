<?php
include "../../auth/guard.php";
adminOrPharmacist();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pharmacy Sales</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #eef2ff, #f8fafc);
            padding: 30px;
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 25px;
            font-size: 26px;
        }

        /* ===== CARD ===== */
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #334155;
        }

        select, input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            margin-bottom: 15px;
            font-size: 14px;
            transition: 0.3s;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        button {
            padding: 12px;
            width: 100%;
            background: linear-gradient(to right, #1e3a8a, #2563eb);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.35);
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            animation: fadeIn 0.8s ease;
        }

        table thead {
            background: #e0e7ff;
        }

        table th {
            padding: 12px;
            text-align: left;
            color: #1e3a8a;
            font-size: 14px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #334155;
        }

        table tr:hover {
            background: #f8fafc;
        }

        h3 {
            margin-top: 20px;
            font-size: 20px;
            color: #1e3a8a;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<h2>🧾 Pharmacy Billing</h2>

<div class="card">
    <label>Medicine</label>
    <select id="medicineSelect"></select>

    <label>Quantity</label>
    <input type="number" id="qty" value="1">

    <button onclick="addToCart()">➕ Add to Cart</button>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Medicine</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody id="cartTable"></tbody>
    </table>

    <h3>Total: $<span id="total">0.00</span></h3>

    <button onclick="checkout()">✅ Checkout</button>
</div>

<script>
    const CURRENT_USER_ID = <?= json_encode($_SESSION['user']['id']) ?>;
    const APP_BASE = "/pharmacy-backend/frontend";
</script>
<script src="sales.js"></script>

</body>
</html>
