<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Pharmacy System</title>

<style>
*{
    box-sizing:border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body{
    min-height:100vh;
    margin:0;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#1e3a8a,#22c55e);
}

/* ===== LOGIN CARD ===== */
form{
    width:380px;
    background:#ffffff;
    padding:35px;
    border-radius:14px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
    animation:slideFade .8s ease;
}

/* animation */
@keyframes slideFade{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e3a8a;
}

/* ===== INPUTS ===== */
input[type=email],
input[type=password]{
    width:100%;
    padding:12px 14px;
    margin-bottom:14px;
    border:1px solid #e5e7eb;
    border-radius:8px;
    font-size:15px;
    transition:.3s;
}

input:focus{
    outline:none;
    border-color:#22c55e;
    box-shadow:0 0 0 3px rgba(34,197,94,.15);
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    background:#22c55e;
    border:none;
    color:white;
    font-size:16px;
    font-weight:bold;
    border-radius:8px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#16a34a;
}

/* ===== MESSAGES ===== */
.success{
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:6px;
    margin-bottom:12px;
    text-align:center;
    font-size:14px;
}

.error{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:6px;
    margin-bottom:12px;
    text-align:center;
    font-size:14px;
}

/* ===== REMEMBER ===== */
.remember{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:14px;
    margin-top:8px;
    color:#374151;
}

/* ===== FOOTER ===== */
p{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

a{
    color:#1e3a8a;
    text-decoration:none;
    font-weight:600;
}

a:hover{
    text-decoration:underline;
}
</style>

</head>
<body>

<form action="../auth/login.php" method="POST">

    <h2>🔐 Login</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success">
            <?= $_SESSION['success']; ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <input type="email" name="email" placeholder="Email address" required>
    <input type="password" name="password" placeholder="Password" required>

    <div class="remember">
        <input type="checkbox" name="remember">
        <span>Remember me</span>
    </div>

    <button type="submit">Login</button>

    <p>
        Don’t have an account?
        <a href="register.php">Create new account</a>
    </p>

</form>

</body>
</html>
