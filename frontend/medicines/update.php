<?php
include "../../auth/guard.php";
onlyAdmin();
?>


<?php
include "../../config/db.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["message" => "Invalid request"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? '';
$name = $data['name'] ?? '';
$category = $data['category'] ?? '';
$price = $data['price'] ?? '';
$quantity = $data['quantity'] ?? '';
$expiry_date = $data['expiry_date'] ?? '';

if (!$id || !$name || !$category || !$price || !$quantity || !$expiry_date) {
    echo json_encode(["message" => "All fields are required"]);
    exit;
}

$query = "
    UPDATE medicines 
    SET 
        name='$name',
        category='$category',
        price='$price',
        quantity='$quantity',
        expiry_date='$expiry_date'
    WHERE id='$id'
";

if (mysqli_query($conn, $query)) {
    echo json_encode(["message" => "Medicine updated successfully"]);
} else {
    echo json_encode(["message" => "Update failed"]);
}
