<?php
require 'db.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header("Location: index.php"); exit(); }
$id = intval($_GET['id']);

// جلب تفاصيل الفيلم
mysqli_query($conn, "UPDATE movies SET views = views + 1 WHERE id = $id");
$movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id = $id"));
if (!$movie) { die("الفيلم غير موجود."); }

// معالجة التعليقات المرتبطة بحساب المستخدم المسجل
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $comment_text = mysqli_real_escape_string($conn, trim($_POST['comment_text']));
    if(!empty($comment_text)) {
        mysqli_query($conn, "INSERT INTO comments (movie_id, user_id, comment_text) VALUES ($id, $user_id, '$comment_text')");
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($movie['title']); ?> - FlixNova</title>
    <style>
        body { margin: 0; font-family: sans-serif; background-color: #141414; color: white; }
        header { background: #000; padding: 15px 4%; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 28px; font-weight: 900; color: #E50914; text-decoration: none; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .player { background: black; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.9); }
        video { width: 100%; display: block; }
        .details { background: #181818; padding: 30px; margin-top: 20px; border-radius: 8px; }
        .title-row { display: flex; justify-content: space-between; align-items: center; }
        .meta { color: #46d369; font-weight: bold; margin: 15px 0; display: flex; gap: 15px; }
        .comments-box { background: #181818; padding: 30px; margin-top: 20px; border-radius: 8px; }
        .comment { background: rgba(255,255,255,0.05); padding: 15px; border-radius: 6px; margin-bottom: 10px; }
        .author { color: #E50914; font-weight: bold; margin-bottom: 5px; }
        textarea, input[type="text"] { width: 100%; padding: 12px; background: #2f2f2f; border: none; color: white; border-radius: 4px; box-sizing: border-box; margin-bottom: 15px; }
        button { background: #E50914; color: white; border: none; padding: 10px 25px; border-radius: 4px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<header>
    <a href="index.php" class="logo">FlixNova</a>
    <a href="index.php" style="color:white; text-decoration:none;">&larr; العودة للرئيسية</a>
</header>
<div class="container">
    <div class="player">
        <video controls autoplay poster="uploads/images/<?php echo $movie['image']; ?>">
            <source src="uploads/videos/<?php echo $movie['video']; ?>" type="video/mp4">
        </video>
    </div>
    <div class="details">
        <div class="title-row">
            <h1 style="margin:0;"><?php echo htmlspecialchars($movie['title']); ?></h1>
            <span style="color:#aaa;">👁 <?php echo $movie['views']; ?> مشاهدة</span>
        </div>
        <div class="meta">
            <span><?php echo $movie['year']; ?></span>
            <span><?php echo htmlspecialchars($movie['quality']); ?></span>
            <span><?php echo htmlspecialchars($movie['duration']); ?></span>
            <span style="color:#aaa;"><?php echo htmlspecialchars($movie['category']); ?></span>
        </div>
        <p style="line-height:1.6; color:#d2d2d2;"><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>
    </div>

    <div class="comments-box">
        <h2>التعليقات والمراجعات</h2>
        <?php if(isset($_SESSION['user_id'])): ?>
            <form method="POST">
                <textarea name="comment_text" rows="3" placeholder="أضف تعليقك السينمائي هنا..." required></textarea>
                <button type="submit" name="submit_comment">إرسال التعليق</button>
            </form>
        <?php else: ?>
            <p style="color:#aaa;">يرجى <a href="login.php" style="color:#E50914;">تسجيل الدخول</a> لتتمكن من إضافة تعليق.</p>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <?php
            $comments = mysqli_query($conn, "SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.movie_id = $id ORDER BY c.id DESC");
            while($com = mysqli_fetch_assoc($comments)):
            ?>
                <div class="comment">
                    <div class="author">👤 <?php echo htmlspecialchars($com['name']); ?></div>
                    <div style="font-size:15px;"><?php echo nl2br(htmlspecialchars($com['comment_text'])); ?></div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
</body>
</html>