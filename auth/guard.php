<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/db.php";

/* 🍪 AUTO LOGIN VIA REMEMBER ME */
if (!isset($_SESSION['user']) && isset($_COOKIE['remember_me'])) {

    $token = mysqli_real_escape_string($conn, $_COOKIE['remember_me']);

    $res = mysqli_query(
        $conn,
        "SELECT id,name,email,role FROM users WHERE remember_token='$token' LIMIT 1"
    );

    if ($user = mysqli_fetch_assoc($res)) {

        $_SESSION['user'] = [
            "id"    => $user['id'],
            "name"  => $user['name'],
            "email" => $user['email'],
            "role"  => $user['role']
        ];

    } else {
        // token invalid → delete cookie
        setcookie("remember_me", "", time() - 3600, "/");
    }
}

/* 🔐 REQUIRE LOGIN */
function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: /pharmacy-backend/frontend/login.php");
        exit();
    }
}

/* 🛡️ ADMIN ONLY */
function onlyAdmin() {
    requireLogin();
    if ($_SESSION['user']['role'] !== 'admin') {
        die("❌ Access denied. Admin only.");
    }
}

/* 👥 ADMIN OR PHARMACIST */
function adminOrPharmacist() {
    requireLogin();
    if (!in_array($_SESSION['user']['role'], ['admin','pharmacist'])) {
        die("❌ Access denied.");
    }
}
