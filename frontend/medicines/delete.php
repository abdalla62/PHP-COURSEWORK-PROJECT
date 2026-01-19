<?php
include "../../auth/guard.php";
onlyAdmin();
?>

<?php
include "../../config/db.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["message" => "Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';

if (!$id) {
    echo json_encode(["message" => "ID required"]);
    exit;
}

$query = "DELETE FROM medicines WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo json_encode(["message" => "Medicine deleted successfully"]);
} else {
    echo json_encode(["message" => "Delete failed"]);
}
