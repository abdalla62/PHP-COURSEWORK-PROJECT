<?php
session_start();
include "../../auth/guard.php";
adminOrPharmacist();

include "../../config/db.php";

$sale_id = $_GET['sale_id'] ?? null;

if (!$sale_id || !ctype_digit((string)$sale_id)) {
    die("Invalid sale");
}
$sale_id = (int)$sale_id;

// Sale info
$saleQuery = mysqli_query($conn, "
    SELECT *
    FROM sales
    WHERE id = $sale_id
    LIMIT 1
");
$sale = mysqli_fetch_assoc($saleQuery);
if (!$sale) {
    die("Sale not found");
}

// Sale items
$itemsQuery = mysqli_query($conn, "
    SELECT 
        si.quantity,
        si.price,
        m.name
    FROM sale_items si
    JOIN medicines m ON si.medicine_id = m.id
    WHERE si.sale_id = $sale_id
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }
        .receipt {
            width: 350px;
            background: #fff;
            margin: 30px auto;
            padding: 20px;
            border-radius: 8px;
        }
        h2, h4 {
            text-align: center;
            margin: 5px 0;
        }
        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        td {
            padding: 6px 0;
        }
        .total {
            border-top: 1px dashed #000;
            font-weight: bold;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>💊 Pharmacy Receipt</h2>
    <h4>Date: <?= htmlspecialchars((string)$sale['sale_date']) ?></h4>

    <table>
        <?php $calcTotal = 0.0; ?>
        <?php while ($item = mysqli_fetch_assoc($itemsQuery)) { ?>
            <?php $line = (float)$item['price'] * (int)$item['quantity']; $calcTotal += $line; ?>
            <tr>
                <td><?= htmlspecialchars((string)$item['name']) ?> (x<?= (int)$item['quantity'] ?>)</td>
                <td align="right">$<?= number_format($line, 2) ?></td>
            </tr>
        <?php } ?>
        <tr class="total">
            <td>Total</td>
            <td align="right">$<?= number_format($calcTotal > 0 ? $calcTotal : (float)$sale['total'], 2) ?></td>
        </tr>
    </table>

    <button onclick="window.print()">🖨 Print Receipt</button>
</div>

</body>
</html>
