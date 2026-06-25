<?php
require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else { $error = "كلمة المرور خاطئة."; }
    } else { $error = "الحساب غير موجود."; }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $error = "البريد الإلكتروني مسجل بالفعل!";
    } else {
        if(mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'user')")) {
            $error = "تم إنشاء الحساب بنجاح! يمكنك الدخول الآن.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول والانضمام | FlixNova</title>
    <style>
        body { margin: 0; font-family: sans-serif; background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=2025&auto=format&fit=crop') center/cover; height: 100vh; display: flex; justify-content: center; align-items: center; }
        .box { background: rgba(0,0,0,0.75); padding: 50px; border-radius: 8px; width: 380px; box-sizing: border-box; }
        h2 { margin-top:0; margin-bottom:25px; font-size:30px; }
        input { width: 100%; padding: 14px; margin-bottom: 20px; background: #333; border: none; color: white; border-radius: 4px; box-sizing: border-box; font-size:15px; }
        button { width: 100%; padding: 14px; background: #E50914; color: white; border: none; border-radius: 4px; font-weight: bold; font-size: 16px; cursor: pointer; }
        .toggle-btn { color: #aaa; text-align: center; margin-top: 20px; cursor: pointer; font-size: 14px; }
        .toggle-btn span { color: white; font-weight: bold; }
    </style>
</head>
<body>
<div class="box" id="loginBox">
    <h2 style="color:white;">تسجيل الدخول</h2>
    <?php if($error) echo "<p style='color:#ff4d4d; font-weight:bold;'>$error</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit" name="login">تسجيل الدخول</button>
    </form>
    <div class="toggle-btn" onclick="document.getElementById('loginBox').style.display='none'; document.getElementById('regBox').style.display='block';">مشترك جديد في فليكس نوفا؟ <span>اشترك الآن</span></div>
</div>

<div class="box" id="regBox" style="display:none;">
    <h2 style="color:white;">اشتراك جديد</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="الاسم الكامل" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit" name="register">إنشاء الحساب الماسي</button>
    </form>
    <div class="toggle-btn" onclick="document.getElementById('regBox').style.display='none'; document.getElementById('loginBox').style.display='block';">لديك حساب بالفعل؟ <span>تسجيل الدخول</span></div>
</div>
</body>
</html>