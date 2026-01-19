<?php
session_start();
include "../../auth/guard.php";
onlyAdmin();

include "../../config/db.php";

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");
    
    if (mysqli_num_rows($check) > 0) {
        $error = "❌ Email already exists. Please use a different email address.";
    } else {
        // Insert new user
        $result = mysqli_query($conn, "
            INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$password', '$role')
        ");
        
        if ($result) {
            $message = "✅ User created successfully";
        } else {
            $error = "❌ Failed to create user. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create User</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}

body{
    background:linear-gradient(120deg,#eef2ff,#f8fafc);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ===== CARD ===== */
.card{
    background:white;
    width:380px;
    padding:30px;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
    animation:slideUp .6s ease;
}

@keyframes slideUp{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

.card h3{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}

/* ===== SUCCESS MESSAGE ===== */
.success{
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:8px;
    font-size:14px;
    margin-bottom:15px;
    text-align:center;
}

/* ===== ERROR MESSAGE ===== */
.error{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:8px;
    font-size:14px;
    margin-bottom:15px;
    text-align:center;
}

/* ===== FORM ===== */
input, select{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:8px;
    border:1px solid #c7d2fe;
    font-size:14px;
    outline:none;
    transition:.3s;
}

input:focus, select:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.15);
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    background:linear-gradient(to right,#1e3a8a,#2563eb);
    color:white;
    border:none;
    border-radius:10px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(30,58,138,.4);
}

/* ===== BACK LINK ===== */
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    font-size:14px;
    color:#1e3a8a;
    font-weight:600;
}

.back:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="card">
    <h3>➕ Create User</h3>

    <?php if ($message): ?>
        <div class="success"><?= $message ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role">
            <option value="pharmacist">Pharmacist</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Create User</button>
    </form>

    <a class="back" href="users.php">← Back to Users</a>
</div>

</body>
</html>
