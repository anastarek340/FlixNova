# 🎬 FlixNova – Netflix‑like Movie Management & Streaming Platform

Welcome to **FlixNova** – a dark‑mode, responsive web application for browsing, managing, and streaming movies. Built with a simplified MVC architecture using PHP and MySQL, it offers a complete user system, admin panel, comments, favorites, and view counters – perfect as a learning project or as a foundation for a real‑world video platform.

---

## ✨ Key Features

- **Admin Dashboard** – Add, edit, or delete movies; mark any movie as *featured* to appear in the hero banner.
- **User System** – Registration, login, and role‑based access (admin / regular user).
- **Movie Watching** – Dedicated movie page with automatic view count increment.
- **Comments** – Users can leave comments; each comment shows the author’s username.
- **Favorites (“My List”)** – Each user can save their favourite movies.
- **Category‑based Browsing** – Movies are displayed in horizontal rows grouped by genre (Action, Horror, etc.).
- **File Upload** – Support for cover images and video files; required directories are created automatically.
- **Fully Responsive** – Adapts to any screen size using Flexbox and CSS Grid.
- **Smooth Animations** – Hover effects with scaling and transitions for a polished, modern feel.

---

## 🏗️ System Architecture

The project follows a **simplified Model‑View‑Controller** pattern:

| Layer     | Description                                                                 |
|-----------|-----------------------------------------------------------------------------|
| **Model** | Data management via MySQL with foreign keys to enforce referential integrity. |
| **View**  | HTML5 + CSS3 (Flexbox/Grid) with a consistent dark theme inspired by Netflix. |
| **Controller** | PHP files that handle requests, session validation, file uploads, and business logic. |


---

## 📊 Database Schema

The database consists of **4 interrelated tables**:

### 1. `users`
| Column      | Type      | Description                        |
|-------------|-----------|------------------------------------|
| `id`        | INT (PK)  | Unique user ID                     |
| `username`  | VARCHAR   | Display name                       |
| `email`     | VARCHAR   | Email address                      |
| `password`  | VARCHAR   | Plain text (consider hashing!)     |
| `role`      | ENUM      | `admin` or `user` (privileges)     |

### 2. `movies`
| Column          | Type      | Description                                |
|-----------------|-----------|--------------------------------------------|
| `id`            | INT (PK)  | Unique movie ID                            |
| `title`         | VARCHAR   | Movie title                                |
| `description`   | TEXT      | Full description                           |
| `category`      | VARCHAR   | Genre (e.g., Action, Horror)               |
| `image`         | VARCHAR   | Path to cover image                        |
| `video`         | VARCHAR   | Path to video file                         |
| `is_featured`   | BOOLEAN   | `1` = shown in hero banner                 |
| `views`         | INT       | View count (auto‑incremented)              |
| `created_at`    | DATETIME  | Timestamp of addition                      |

### 3. `comments`
| Column          | Type      | Description                        |
|-----------------|-----------|------------------------------------|
| `id`            | INT (PK)  | Unique comment ID                  |
| `user_id`       | INT (FK)  | References `users.id`              |
| `movie_id`      | INT (FK)  | References `movies.id`             |
| `comment_text`  | TEXT      | The comment itself                 |
| `created_at`    | DATETIME  | Timestamp of the comment           |

### 4. `favorites` (many‑to‑many junction)
| Column      | Type    | Description                        |
|-------------|---------|------------------------------------|
| `id`        | INT (PK)| Unique record ID                   |
| `user_id`   | INT (FK)| References `users.id`              |
| `movie_id`  | INT (FK)| References `movies.id`             |

**Relationships:**  
- `comments.user_id` → `users.id` (cascade delete).  
- `favorites` links users and movies.  
- Deleting a movie automatically removes its comments and favorite entries (via `ON DELETE CASCADE`).

---

## ⚙️ Core System Logic (In‑Depth)

### 🔐 Session & Security (`db.php`)
- `session_start()` is called on every page to maintain user state.
- Admin pages (`admin.php`, `add_movie.php`) include a gatekeeper:
  ```php
  if ($_SESSION['role'] !== 'admin') {
      header('Location: login.php');
      exit();
  }
