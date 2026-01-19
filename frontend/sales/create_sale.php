<?php
include "../../config/db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["message" => "Invalid JSON"]);
    exit;
}

$user_id = $data['user_id'] ?? null;
$items   = $data['items'] ?? [];

if (empty($items)) {
    echo json_encode(["message" => "Missing sale data"]);
    exit;
}

// Basic sanitize (optional: sales table may not have user_id column)
$user_id = $user_id ? (int)$user_id : 0;

// Validate items & compute totals server-side (don’t trust client values)
$normalizedItems = [];
$grandTotal = 0.0;

foreach ($items as $item) {
    $mid = (int)($item['medicine_id'] ?? 0);
    $qty = (int)($item['quantity'] ?? 0);
    if ($mid <= 0 || $qty <= 0) {
        echo json_encode(["message" => "Invalid items"]);
        exit;
    }

    // Get current medicine price + stock
    $medRes = mysqli_query($conn, "SELECT id, price, quantity FROM medicines WHERE id=$mid LIMIT 1");
    $med = $medRes ? mysqli_fetch_assoc($medRes) : null;
    if (!$med) {
        echo json_encode(["message" => "Medicine not found (id=$mid)"]);
        exit;
    }
    if ((int)$med['quantity'] < $qty) {
        echo json_encode(["message" => "Not enough stock for medicine id=$mid"]);
        exit;
    }

    $price = (float)$med['price'];
    $grandTotal += $price * $qty;
    $normalizedItems[] = ["mid" => $mid, "qty" => $qty, "price" => $price];
}

mysqli_begin_transaction($conn);
try {
    /* INSERT SALE */
    $totalSql = mysqli_real_escape_string($conn, (string)$grandTotal);
    // Some schemas don't store cashier/user id in sales table
    $ok = mysqli_query($conn, "INSERT INTO sales (total) VALUES ('$totalSql')");
    if (!$ok) {
        throw new Exception("Failed to create sale");
    }
    $sale_id = (int)mysqli_insert_id($conn);

    // If sales table has sale_date but no default, try to set it (safe even if column missing)
    @mysqli_query($conn, "UPDATE sales SET sale_date = NOW() WHERE id = $sale_id");

    /* INSERT ITEMS + UPDATE STOCK */
    foreach ($normalizedItems as $it) {
        $mid = $it['mid'];
        $qty = $it['qty'];
        $priceSql = mysqli_real_escape_string($conn, (string)$it['price']);

        $ok = mysqli_query($conn, "
            INSERT INTO sale_items (sale_id, medicine_id, quantity, price)
            VALUES ($sale_id, $mid, $qty, '$priceSql')
        ");
        if (!$ok) {
            throw new Exception("Failed to create sale item");
        }

        $ok = mysqli_query($conn, "
            UPDATE medicines
            SET quantity = quantity - $qty
            WHERE id = $mid
        ");
        if (!$ok) {
            throw new Exception("Failed to update stock");
        }
    }

    mysqli_commit($conn);

    echo json_encode([
        "message" => "✅ Sale completed successfully",
        "sale_id" => $sale_id
    ]);
} catch (Throwable $e) {
    mysqli_rollback($conn);
    echo json_encode(["message" => "❌ " . $e->getMessage()]);
}
exit;
