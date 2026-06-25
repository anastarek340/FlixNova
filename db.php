<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$conn = mysqli_connect('localhost', 'root', '', 'flixnova_premium_v2');
if (!$conn) { die("خطأ في الاتصال بقاعدة البيانات: " . mysqli_connect_error()); }
mysqli_set_charset($conn, "utf8mb4");
?>