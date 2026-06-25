<?php
require 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit(); }
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. تحديد المسارات المطلقة (Absolute Paths) لضمان عملها في أي خادم
    $upload_dir_images = __DIR__ . '/uploads/images/';
    $upload_dir_videos = __DIR__ . '/uploads/videos/';

    // 2. إنشاء المجلدات تلقائياً إذا لم تكن موجودة (وهذا يحل مشكلة الـ Warning)
    if (!file_exists($upload_dir_images)) mkdir($upload_dir_images, 0777, true);
    if (!file_exists($upload_dir_videos)) mkdir($upload_dir_videos, 0777, true);

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quality = mysqli_real_escape_string($conn, $_POST['quality']);
    $year = intval($_POST['year']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    $image = $_FILES['image'];
    $video = $_FILES['video'];
    
    $new_img_name = time() . '_' . basename($image['name']);
    $new_vid_name = time() . '_' . basename($video['name']);
    
    // 3. استخدام المسار المطلق في دالة move_uploaded_file
    if (move_uploaded_file($image['tmp_name'], $upload_dir_images . $new_img_name) && 
        move_uploaded_file($video['tmp_name'], $upload_dir_videos . $new_vid_name)) {
        
        mysqli_query($conn, "INSERT INTO movies (title, image, video, description, category, quality, year, duration, is_featured) 
                             VALUES ('$title', '$new_img_name', '$new_vid_name', '$description', '$category', '$quality', $year, '$duration', $is_featured)");
        header("Location: index.php");
        exit();
    } else { 
        $msg = "خطأ: تأكد من صلاحيات المجلدات أو حجم الملفات المرفوعة."; 
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة فيلم | نتفليكس</title>
    <style>
        body { background:#141414; color:white; font-family:sans-serif; padding:40px; }
        input, textarea, select { width:100%; padding:12px; margin-bottom:15px; background:#333; border:none; color:white; border-radius:4px; box-sizing:border-box; }
        button { background:#E50914; color:white; padding:12px 30px; border:none; border-radius:4px; font-weight:bold; cursor:pointer; }
    </style>
</head>
<body>
    <h2>إضافة فيلم ونشره بالسلايدر المميز أو الأقسام</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="اسم الفيلم" required>
        <select name="category">
            <option value="أكشن">أكشن</option>
            <option value="رعب">رعب</option>
            <option value="دراما">دراما</option>
            <option value="كوميدي">كوميدي</option>
        </select>
        <select name="quality">
            <option value="4K ULTRA HD">4K ULTRA HD</option>
            <option value="Full HD 1080p">Full HD 1080p</option>
        </select>
        <input type="number" name="year" value="2026">
        <input type="text" name="duration" value="120 دقيقة">
        <textarea name="description" rows="4" placeholder="الوصف والقصة" required></textarea>
        
        <label><input type="checkbox" name="is_featured" value="1"> تثبيت كفيلم مميز رئيسي في البانر الكبير (مثل واجهة نتفليكس)</label><br><br>
        
        <label>بوستر الفيلم:</label>
        <input type="file" name="image" accept="image/*" required>
        <label>ملف الفيديو (MP4):</label>
        <input type="file" name="video" accept="video/mp4" required>
        <button type="submit">نشر البث</button>
    </form>
</body>
</html>