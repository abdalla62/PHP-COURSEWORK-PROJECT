<?php
session_start();
include "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = 'pharmacist';

    if (!$name || !$email || !$password) {
        $message = "All fields are required";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Email already exists";
        } else {
            mysqli_query(
                $conn,
                "INSERT INTO users(name,email,password,role)
                 VALUES('$name','$email','$hashed','$role')"
            );

            $_SESSION['success'] = "Account created successfully. You can login now.";
            header("Location: login.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}

/* ===== BACKGROUND ===== */
body{
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
        url("images/bg-image.jpg") center/cover no-repeat;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ===== SIGNUP CARD ===== */
.form-box{
    width:400px;
    background:rgba(255,255,255,.95);
    padding:35px;
    border-radius:18px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    animation:slideUp .7s ease;
}

@keyframes slideUp{
    from{opacity:0;transform:translateY(40px);}
    to{opacity:1;transform:translateY(0);}
}

/* ===== TITLE ===== */
.form-box h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}

/* ===== INPUTS ===== */
input{
    width:100%;
    padding:12px;
    margin-bottom:14px;
    border-radius:8px;
    border:1px solid #c7d2fe;
    font-size:14px;
    outline:none;
    transition:.3s;
}

input:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.2);
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    background:linear-gradient(to right,#1e3a8a,#2563eb);
    border:none;
    color:white;
    font-size:16px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 30px rgba(30,58,138,.4);
}

/* ===== MESSAGE ===== */
.msg{
    text-align:center;
    margin-bottom:12px;
    font-size:14px;
    color:red;
}

/* ===== FOOTER LINK ===== */
.form-box p{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.form-box a{
    color:#1e3a8a;
    text-decoration:none;
    font-weight:600;
}

.form-box a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="form-box">
    <h2>📝 Create Account</h2>

    <?php if ($message): ?>
        <div class="msg"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Sign Up</button>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>
