<?php 
require 'db.php'; 
// جلب الفيلم المميز الكبير للسلايدر مثل نتفليكس
$featured_res = mysqli_query($conn, "SELECT * FROM movies WHERE is_featured = 1 ORDER BY id DESC LIMIT 1");
if(mysqli_num_rows($featured_res) == 0) {
    $featured_res = mysqli_query($conn, "SELECT * FROM movies ORDER BY id DESC LIMIT 1");
}
$featured = mysqli_fetch_assoc($featured_res);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlixNova Premium | نتفليكس العرب</title>
    <style>
        :root {
            --netflix-red: #E50914;
            --netflix-dark: #141414;
            --card-bg: #181818;
            --glow: rgba(229, 9, 20, 0.6);
        }
        body { margin: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: var(--netflix-dark); color: white; overflow-x: hidden; }
        
        /* نيتفليكس هيدر شفاف وانسيابي */
        header { 
            background: linear-gradient(to bottom, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
            padding: 20px 4%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: fixed; 
            top: 0; left: 0; right: 0;
            z-index: 1000; 
            transition: background 0.4s;
        }
        .logo { font-size: 32px; font-weight: 900; text-decoration: none; color: var(--netflix-red); letter-spacing: 0.5px; text-transform: uppercase; }
        .nav-menu { display: flex; align-items: center; gap: 20px; }
        .nav-menu a { color: #e5e5e5; text-decoration: none; font-size: 14px; transition: 0.3s; font-weight: 500; }
        .nav-menu a:hover { color: #b3b3b3; }
        
        .user-actions { display: flex; align-items: center; gap: 15px; }
        .btn-netflix { background-color: var(--netflix-red); color: white; padding: 7px 18px; border-radius: 4px; text-decoration: none; font-size: 14px; font-weight: bold; transition: 0.2s; }
        .btn-netflix:hover { background-color: #bf0810; }
        .welcome-text { font-size: 14px; color: #aaa; }

        /* نيتفليكس البانر الرئيسي الكبير (Hero Section Like Netflix) */
        .netflix-banner { 
            height: 85vh; 
            position: relative; 
            display: flex; 
            align-items: center; 
            padding: 0 4%;
            background-size: cover !important;
            background-position: center center !important;
        }
        .netflix-banner::before {
            content: ''; position: absolute; top:0; left:0; right:0; bottom:0;
            background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 60%, rgba(20,20,20,1) 100%),
                        linear-gradient(to top, rgba(20,20,20,1) 0%, rgba(20,20,20,0) 30%);
            z-index: 1;
        }
        .banner-content { max-width: 650px; z-index: 2; position: relative; }
        .banner-title { font-size: 56px; font-weight: bold; margin: 0 0 15px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.6); line-height: 1.1; }
        .banner-meta { font-size: 16px; color: #46d369; font-weight: bold; margin-bottom: 20px; display: flex; gap: 15px; }
        .banner-desc { font-size: 18px; line-height: 1.4; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.8); margin-bottom: 25px; }
        .banner-btns { display: flex; gap: 15px; }
        .btn-play { background: white; color: black; padding: 12px 35px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 18px; display: inline-flex; align-items: center; gap: 10px; transition: 0.2s; }
        .btn-play:hover { background: rgba(255,255,255,0.75); }
        .btn-info { background: rgba(109, 109, 110, 0.7); color: white; padding: 12px 35px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 18px; transition: 0.2s; }
        .btn-info:hover { background: rgba(109, 109, 110, 0.4); }

        /* صفوف أفلام نيتفليكس الرائعة */
        .netflix-row { padding: 30px 4% 0 4%; position: relative; z-index: 3; margin-top: -50px; }
        .row-title { font-size: 22px; font-weight: bold; color: #e5e5e5; margin-bottom: 15px; transition: color 0.3s; }
        .movie-slider { display: flex; gap: 10px; overflow-x: auto; scroll-behavior: smooth; padding-bottom: 25px; }
        .movie-slider::-webkit-scrollbar { height: 8px; }
        .movie-slider::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        
        /* كارت فيلم نيتفليكس فاجر وتفاعلي */
        .netflix-card { 
            flex: 0 0 240px; 
            height: 140px; 
            background-color: var(--card-bg); 
            border-radius: 4px; 
            overflow: hidden; 
            position: relative; 
            text-decoration: none; 
            color: white;
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        .netflix-card img { width: 100%; height: 100%; object-fit: cover; }
        .card-hover-info { 
            position: absolute; bottom: 0; left: 0; right: 0; top: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 100%);
            padding: 15px; display: flex; flex-direction: column; justify-content: flex-end;
            opacity: 0; transition: opacity 0.3s;
        }
        .netflix-card:hover { transform: scale(1.15); z-index: 10; box-shadow: 0 10px 25px rgba(0,0,0,0.8); }
        .netflix-card:hover .card-hover-info { opacity: 1; }
        .card-title { font-size: 15px; font-weight: bold; margin: 0 0 5px 0; }
        .card-meta { font-size: 11px; color: #46d369; font-weight: bold; display: flex; gap: 8px; }
    </style>
</head>
<body>

<header id="mainHeader">
    <div style="display: flex; align-items: center; gap: 40px;">
        <a href="index.php" class="logo">FlixNova</a>
        <div class="nav-menu">
            <a href="index.php">الرئيسية</a>
            <a href="#movies-section">أفلام</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="mylist.php">قائمتي المفضلة</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="user-actions">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span class="welcome-text">مرحباً، <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <?php if($_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="btn-netflix" style="background:#555;">لوحة التحكم</a>
            <?php endif; ?>
            <a href="logout.php" class="btn-netflix" style="background:transparent; border: 1px solid #888;">خروج</a>
        <?php else: ?>
            <a href="login.php" class="btn-netflix">تسجيل الدخول</a>
        <?php endif; ?>
    </div>
</header>

<?php if($featured): ?>
<div class="netflix-banner" style="background: url('uploads/images/<?php echo $featured['image']; ?>');">
    <div class="banner-content">
        <h1 class="banner-title"><?php echo htmlspecialchars($featured['title']); ?></h1>
        <div class="banner-meta">
            <span><?php echo $featured['year']; ?></span>
            <span><?php echo htmlspecialchars($featured['quality']); ?></span>
            <span><?php echo htmlspecialchars($featured['duration']); ?></span>
            <span style="color: #aaa;">🎞 <?php echo htmlspecialchars($featured['category']); ?></span>
        </div>
        <p class="banner-desc"><?php echo htmlspecialchars($featured['description']); ?></p>
        <div class="banner-btns">
            <a href="movie.php?id=<?php echo $featured['id']; ?>" class="btn-play">▶ تشغيل الآن</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="add_to_list.php?id=<?php echo $featured['id']; ?>" class="btn-info">+ إضافة لقائمتي</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div id="movies-section" style="position: relative; z-index: 5; background: var(--netflix-dark); padding-bottom: 60px;">
    
    <!-- صف الأكشن -->
    <div class="netflix-row" style="margin-top: -80px;">
        <div class="row-title">أفلام حركة وإثارة (أكشن)</div>
        <div class="movie-slider">
            <?php
            $action_q = mysqli_query($conn, "SELECT * FROM movies WHERE category='أكشن' ORDER BY id DESC");
            while($movie = mysqli_fetch_assoc($action_q)):
            ?>
                <a href="movie.php?id=<?php echo $movie['id']; ?>" class="netflix-card">
                    <img src="uploads/images/<?php echo $movie['image']; ?>" alt="Poster">
                    <div class="card-hover-info">
                        <h3 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h3>
                        <div class="card-meta">
                            <span><?php echo $movie['year']; ?></span>
                            <span><?php echo $movie['quality']; ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- صف الرعب -->
    <div class="netflix-row">
        <div class="row-title">أفلام رعب وتشويق</div>
        <div class="movie-slider">
            <?php
            $horror_q = mysqli_query($conn, "SELECT * FROM movies WHERE category='رعب' ORDER BY id DESC");
            while($movie = mysqli_fetch_assoc($horror_q)):
            ?>
                <a href="movie.php?id=<?php echo $movie['id']; ?>" class="netflix-card">
                    <img src="uploads/images/<?php echo $movie['image']; ?>" alt="Poster">
                    <div class="card-hover-info">
                        <h3 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h3>
                        <div class="card-meta">
                            <span><?php echo $movie['year']; ?></span>
                            <span><?php echo $movie['quality']; ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- بقية الأفلام -->
    <div class="netflix-row">
        <div class="row-title">كل الأفلام المتاحة</div>
        <div class="movie-slider">
            <?php
            $all_q = mysqli_query($conn, "SELECT * FROM movies ORDER BY id DESC");
            while($movie = mysqli_fetch_assoc($all_q)):
            ?>
                <a href="movie.php?id=<?php echo $movie['id']; ?>" class="netflix-card">
                    <img src="uploads/images/<?php echo $movie['image']; ?>" alt="Poster">
                    <div class="card-hover-info">
                        <h3 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h3>
                        <div class="card-meta">
                            <span><?php echo $movie['year']; ?></span>
                            <span><?php echo $movie['quality']; ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

</div>

<script>
    window.addEventListener('scroll', () => {
        const header = document.getElementById('mainHeader');
        if (window.scrollY > 50) {
            header.style.background = '#141414';
        } else {
            header.style.background = 'linear-gradient(to bottom, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%)';
        }
    });
</script>
</body>
</html>