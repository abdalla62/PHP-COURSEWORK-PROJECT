<?php
require "config/db.php";

$password = password_hash("admin123", PASSWORD_DEFAULT);

mysqli_query($conn, "
INSERT INTO users (name,email,password,role)
VALUES (
 'Admin',
 'admin@pharmacy.com',
 '$password',
 'admin'
)
");

echo "✅ Admin user created successfully";
