<?php
session_start();
include "../../auth/guard.php";
onlyAdmin();

include "../../config/db.php";

$id = $_GET['id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];

    mysqli_query($conn, "
        UPDATE users SET name='$name', role='$role' WHERE id=$id
    ");

    header("Location: users.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>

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
    animation:fadeUp .6s ease;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(25px);}
    to{opacity:1;transform:translateY(0);}
}

.card h3{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}

/* ===== FORM ===== */
input, select{
    width:100%;
    padding:12px;
    margin-bottom:14px;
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
    <h3>✏️ Edit User</h3>

    <form method="POST">
        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($user['name']) ?>"
            required
        >

        <select name="role">
            <option value="pharmacist" <?= $user['role']=='pharmacist'?'selected':'' ?>>
                Pharmacist
            </option>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>
                Admin
            </option>
        </select>

        <button type="submit">Update User</button>
    </form>

    <a class="back" href="users.php">← Back to Users</a>
</div>

</body>
</html>
