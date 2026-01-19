<?php
session_start();
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../frontend/login.php");
    exit();
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (!$email || !$password) {
    $_SESSION['error'] = "Email and password required";
    header("Location: ../frontend/login.php");
    exit();
}

/* 🔍 GET USER */
$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Invalid email or password";
    header("Location: ../frontend/login.php");
    exit();
}

$user = mysqli_fetch_assoc($result);

/* 🔐 PASSWORD VERIFY */
if (!password_verify($password, $user['password'])) {
    $_SESSION['error'] = "Invalid email or password";
    header("Location: ../frontend/login.php");
    exit();
}

/* 🍪 REMEMBER ME (AFTER LOGIN SUCCESS) */
if ($remember) {
    $token = bin2hex(random_bytes(32));
    mysqli_query($conn, "
        UPDATE users SET remember_token='$token'
        WHERE id='{$user['id']}'
    ");

    setcookie(
        "remember_me",
        $token,
        time() + (86400 * 30),
        "/",
        "",
        false,
        true
    );
}

/* ✅ SAVE SESSION */
$_SESSION['user'] = [
    "id" => $user['id'],
    "name" => $user['name'],
    "email" => $user['email'],
    "role" => $user['role']
];

/* 🔁 ROLE-BASED REDIRECT */
header("Location: ../frontend/dashboard.php");
exit();
