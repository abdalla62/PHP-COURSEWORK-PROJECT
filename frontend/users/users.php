<?php
include "../../auth/guard.php";
onlyAdmin();

include "../../config/db.php";
$result = mysqli_query($conn, "SELECT id,name,email,role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management</title>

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
}

/* ===== TOP NAVBAR ===== */
.topbar{
    height:60px;
    background:linear-gradient(to right,#1e3a8a,#2563eb);
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 25px;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
}

.topbar div:first-child{
    font-size:18px;
    font-weight:bold;
}

.topbar a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    font-weight:600;
    transition:.3s;
}

.topbar a:hover{
    text-decoration:underline;
}

/* ===== CONTAINER ===== */
.container{
    padding:30px;
    animation:fadeIn .6s ease;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(10px);}
    to{opacity:1;transform:translateY(0);}
}

/* ===== BUTTONS ===== */
.btn{
    padding:8px 14px;
    text-decoration:none;
    color:white;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    transition:.3s;
    display:inline-block;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(0,0,0,.2);
}

.add{background:#22c55e;}
.edit{background:#3b82f6;}
.delete{background:#ef4444; margin-left:20%}

/* ===== TABLE CARD ===== */
.table-card{
    background:white;
    border-radius:14px;
    padding:20px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:#e0e7ff;
    padding:12px;
    text-align:left;
    color:#1e3a8a;
    font-size:14px;
}

td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    font-size:14px;
    color:#334155;
}

tr:hover{
    background:#f8fafc;
}

/* ===== ROLE BADGES ===== */
.role{
    padding:4px 10px;
    border-radius:12px;
    font-size:12px;
    font-weight:600;
    color:white;
}

.role.admin{color:#ef4444;}
.role.pharmacist{color:#3b82f6;}
.role.user{color:#22c55e;}

/* ===== RESPONSIVE ===== */
@media(max-width:700px){
    .container{padding:15px;}
    table{font-size:13px;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="topbar">
    <div>👤 User Management</div>
    <div>
        <span><?= $_SESSION['user']['name'] ?> (Admin)</span>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <a class="btn add" href="create_user.php">➕ Create User</a>

    <br><br>

    <div class="table-card">
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>

            <?php while ($u = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <span class="role <?= $u['role'] ?>">
                        <?= ucfirst($u['role']) ?>
                    </span>
                </td>
                <td>
                    <a class="btn edit" href="edit_user.php?id=<?= $u['id'] ?>">Edit</a>
                    <a class="btn delete"
                       href="delete_user.php?id=<?= $u['id'] ?>"
                       onclick="return confirm('Delete user?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
