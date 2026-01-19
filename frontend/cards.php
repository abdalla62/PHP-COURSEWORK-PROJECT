<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$currentUserId = $_SESSION['user']['id'];
$isAdmin = $_SESSION['user']['role'] === 'admin';

$result = mysqli_query($conn, "SELECT id, name, role, avatar FROM users");
?>
<!DOCTYPE html>
<html>
<head>
<title>User Cards</title>

<style>
*{
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}
body{
    margin:0;
    background:#f1f5f9;
}

/* ===== TOP NAVBAR ===== */
.topbar{
    height:60px;
    background:linear-gradient(90deg,#0a3d62,#1e3799);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
}
.topbar h2{
    font-size:20px;
}
.topbar a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

/* ===== PAGE CONTENT ===== */
.container{
    padding:30px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(230px,1fr));
    gap:25px;
}

/* ===== CARD ===== */
.card{
    background:#fff;
    padding:22px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    transition:.3s;
}
.card:hover{
    transform:translateY(-6px);
}

/* ===== AVATAR ===== */
.avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    margin:auto;
    object-fit:cover;
    background:#1e3a8a;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    font-weight:bold;
    border:4px solid #1e3a8a;
}

/* ===== TEXT ===== */
.name{
    margin-top:10px;
    font-weight:bold;
    font-size:16px;
    color:#1e293b;
}
.role{
    font-size:13px;
    color:#6b7280;
    margin-bottom:10px;
}

/* ===== UPLOAD ===== */
.set-image{
    font-size:13px;
    margin-top:8px;
    padding:6px 16px;
    border:none;
    background:linear-gradient(90deg,#1e3a8a,#38ada9);
    color:white;
    border-radius:20px;
    cursor:pointer;
    display:inline-block;
}
input[type=file]{display:none;}

button{
    display:none;
    margin-top:10px;
    padding:6px 18px;
    border:none;
    background:#0a3d62;
    color:white;
    border-radius:20px;
    cursor:pointer;
}

.admin-tag{
    font-size:11px;
    color:#16a34a;
    margin-top:8px;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<div class="topbar">
    <h2>👥 User Cards</h2>
    <a href="dashboard.php">⬅ Dashboard</a>
</div>

<!-- ===== CONTENT ===== -->
<div class="container">
<div class="cards">

<?php while($u = mysqli_fetch_assoc($result)){ 
    $canEdit = $isAdmin || $u['id'] == $currentUserId;
?>
<div class="card">

<?php if(!empty($u['avatar']) && file_exists("../uploads/avatars/".$u['avatar'])){ ?>
    <img src="../uploads/avatars/<?= htmlspecialchars($u['avatar']) ?>" class="avatar">
<?php } else { ?>
    <div class="avatar"><?= strtoupper($u['name'][0]) ?></div>
<?php } ?>

<div class="name"><?= htmlspecialchars($u['name']) ?></div>
<div class="role"><?= ucfirst($u['role']) ?></div>

<?php if($canEdit){ ?>
<form action="upload_avatar.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">

    <label class="set-image">
        Set image
        <input type="file" name="avatar"
        onchange="this.form.querySelector('button').style.display='inline-block'"
        required>
    </label>

    <br>
    <button type="submit">Upload</button>
</form>
<?php } ?>

<?php if($isAdmin && $u['role']!=='admin'){ ?>
    <div class="admin-tag">Editable by admin</div>
<?php } ?>

</div>
<?php } ?>

</div>
</div>

</body>
</html>
