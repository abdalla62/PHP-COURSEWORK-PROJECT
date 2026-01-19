<?php
include "../config/db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$email = $data['email'];
$password = $data['password'];
$role = $data['role']; // admin or pharmacist

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(["message" => "Email already exists"]);
    exit;
}

// Insert user
$query = "INSERT INTO users(name,email,password,role)
          VALUES('$name','$email','$hashedPassword','$role')";

if (mysqli_query($conn, $query)) {
    echo json_encode(["message" => "User registered successfully"]);
} else {
    echo json_encode(["message" => "Registration failed"]);
}
