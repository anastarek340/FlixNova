<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمتي المفضلة | FlixNova</title>
    <style>
        body { background:#141414; color:white; font-family:sans-serif; margin:0; padding:40px 4%; }
        .grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:20px; margin-top:30px; }
        .card { background:#181818; border-radius:4px; overflow:hidden; text-decoration:none; color:white; position:relative; }
        .card img { width:100%; height:140px; object-fit:cover; }
        .p-10 { padding:10px; }
    </style>
</head>
<body>
    <h1>قائمتي المفضلة (My List)</h1>
    <a href="index.php" style="color:#E50914; text-decoration:none;">&larr; العودة لتصفح الأفلام</a>
    <div class="grid">
        <?php
        $favs = mysqli_query($conn, "SELECT m.* FROM favorites f JOIN movies m ON f.movie_id = m.id WHERE f.user_id = $user_id ORDER BY f.id DESC");
        while($movie = mysqli_fetch_assoc($favs)):
        ?>
            <a href="movie.php?id=<?php echo $movie['id']; ?>" class="card">
                <img src="uploads/images/<?php echo $movie['image']; ?>">
                <div class="p-10">
                    <strong style="font-size:15px;"><?php echo htmlspecialchars($movie['title']); ?></strong>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
</body>
</html>