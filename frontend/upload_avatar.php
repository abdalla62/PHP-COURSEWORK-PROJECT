<?php
session_start();
require_once "../config/db.php";

/* =========================
   BASIC SECURITY CHECK
========================= */
if (!isset($_SESSION['user'])) {
    die("Access denied");
}

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== 0) {
    die("No image selected");
}

/* =========================
   USER INFO
========================= */
$loggedUserId = $_SESSION['user']['id'];
$role = $_SESSION['user']['role'];

/* =========================
   WHO IS ALLOWED TO UPLOAD
========================= */
if ($role === 'admin') {
    // Admin can upload for anyone
    $targetUserId = (int)$_POST['user_id'];
} else {
    // Normal user → ONLY himself (force ID)
    $targetUserId = $loggedUserId;
}

/* =========================
   IMAGE VALIDATION
========================= */
$allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
$fileType = mime_content_type($_FILES['avatar']['tmp_name']);

if (!in_array($fileType, $allowedTypes)) {
    die("Only JPG and PNG images allowed");
}

/* =========================
   UPLOAD DIRECTORY
========================= */
$uploadDir = "../uploads/avatars/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* =========================
   DELETE OLD AVATAR
========================= */
$oldQuery = mysqli_query($conn, "SELECT avatar FROM users WHERE id = $targetUserId");
$oldUser = mysqli_fetch_assoc($oldQuery);

if (!empty($oldUser['avatar']) && file_exists($uploadDir . $oldUser['avatar'])) {
    unlink($uploadDir . $oldUser['avatar']);
}

/* =========================
   SAVE NEW IMAGE
========================= */
$extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
$newFileName = "avatar_" . $targetUserId . "_" . time() . "." . $extension;
$destination = $uploadDir . $newFileName;

if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $destination)) {
    die("Upload failed");
}

/* =========================
   UPDATE DATABASE
========================= */
mysqli_query(
    $conn,
    "UPDATE users SET avatar = '$newFileName' WHERE id = $targetUserId"
);

/* =========================
   REDIRECT BACK
========================= */
header("Location: ../frontend/cards.php");
exit();
