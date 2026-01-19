<?php
include "../../config/db.php";

header("Content-Type: application/json");

$result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY id DESC");

$medicines = [];
while ($row = mysqli_fetch_assoc($result)) {
    $medicines[] = $row;
}

echo json_encode($medicines);
exit;
