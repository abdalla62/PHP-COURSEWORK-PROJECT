<?php
session_start();

// Unset all session variables
session_unset();
setcookie("remember_me", "", time() - 3600, "/");


// Destroy the session
session_destroy();

// Delete remember-me cookie if exists
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

// Redirect to login page
header("Location: home.php");
exit();

