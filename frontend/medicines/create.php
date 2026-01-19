<?php
include "../../auth/guard.php";
onlyAdmin();
?>


<?php
include "../../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["message" => "No data received"]);
    exit;
}

$name = $data['name'] ?? '';
$category = $data['category'] ?? '';
$price = $data['price'] ?? '';
$quantity = $data['quantity'] ?? '';
$expiry_date = $data['expiry_date'] ?? '';

if (!$name || !$category || !$price || !$quantity || !$expiry_date) {
    echo json_encode(["message" => "All fields are required"]);
    exit;
}

$query = "INSERT INTO medicines (name, category, price, quantity, expiry_date)
          VALUES ('$name', '$category', '$price', '$quantity', '$expiry_date')";

if (mysqli_query($conn, $query)) {
    echo json_encode(["message" => "Medicine added successfully"]);
} else {
    echo json_encode(["message" => "Failed to add medicine"]);
}
exit;
