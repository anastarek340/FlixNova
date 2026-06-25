<?php
require 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إشراف فليكس نوفا</title>
    <style>
        body { background:#141414; color:white; font-family:sans-serif; padding:40px; }
        .btn { background:#E50914; color:white; padding:10px 20px; text-decoration:none; border-radius:4px; font-weight:bold; }
    </style>
</head>
<body>
    <h1>لوحة إدارة محتوى FlixNova</h1>
    <a href="add_movie.php" class="btn">+ إضافة ونشر فيلم جديد</a>
    <a href="index.php" style="color:#aaa; margin-right:20px; text-decoration:none;">استعراض الموقع الرئيسي</a>
</body>
</html>