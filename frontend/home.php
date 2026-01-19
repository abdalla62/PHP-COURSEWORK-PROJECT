<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pharmacy Management System</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

/* ===== BACKGROUND ===== */
body{
    height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
        url("images/bg-image.jpg") center/cover no-repeat;
}

/* ===== NAVBAR ===== */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 50px;
    color:white;
    background: blue
}

.logo{
    font-size:22px;
    font-weight:bold;
}

.navbar a{
    color:white;
    text-decoration:none;
    border:2px solid white;
    padding:8px 18px;
    border-radius:6px;
    transition:.3s;
}

.navbar a:hover{
    background:white;
    color:#1e3a8a;
}

/* ===== HERO ===== */
.hero{
    height:calc(100vh - 80px);
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
}

.hero h1{
    font-size:48px;
    animation:slideDown 1.5s ease;
}

.hero p{
    font-size:18px;
    margin-top:12px;
    opacity:.9;
    animation:fadeIn 2.5s ease;
}

/* ===== ANIMATIONS ===== */
@keyframes slideDown{
    from{transform:translateY(-40px);opacity:0;}
    to{transform:translateY(0);opacity:1;}
}

@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">💊 Pharmacy</div>
    <a href="register.php">Sign Up</a>
</div>

<!-- HERO -->
<div class="hero">
    <div>
        <h1>Pharmacy Management System</h1>
        <p>welcome our pharmacy open Hands</p>
    </div>
</div>

</body>
</html>
