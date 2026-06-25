<?php
require 'db.php';
if(isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $uid = $_SESSION['user_id'];
    $mid = intval($_GET['id']);
    mysqli_query($conn, "INSERT IGNORE INTO favorites (user_id, movie_id) VALUES ($uid, $mid)");
}
header("Location: index.php");
exit();
?>