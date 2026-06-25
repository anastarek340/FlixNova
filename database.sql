CREATE DATABASE IF NOT EXISTS flixnova_premium_v2 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE flixnova_premium_v2;

-- 1. جدول المستخدمين (تحديث خارق: يشمل الأعضاء العاديين والمشرفين)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user', -- 'admin' أو 'user'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. جدول الأفلام المطور بالكامل
CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    video VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    quality VARCHAR(50) DEFAULT '4K ULTRA HD',
    year INT DEFAULT 2026,
    duration VARCHAR(50) DEFAULT '120 دقيقة',
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0, -- 1 للأفلام المميزة التي تظهر في السلايدر الرئيسي الكبير
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. جدول التعليقات والمراجعات
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. جدول المفضلة (قائمتي - My List) ميزة نتفليكس الخارقة
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- إضافة حساب الأدمن الافتراضي وحساب مستخدم للتجربة فوراً
INSERT INTO users (name, email, password, role) VALUES 
('المشرف العام', 'admin@flixnova.com', '123456', 'admin'),
('أحمد المستخدم', 'user@flixnova.com', '123456', 'user')
ON DUPLICATE KEY UPDATE email=email;
