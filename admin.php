<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();

if (!$currentUser || $currentUser['is_admin'] != 1) {
    header('Location: profile.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_movie') {
        $title = $_POST['title'] ?? '';
        $year = $_POST['year'] ?? '';
        $genre = $_POST['genre'] ?? '';
        $country = $_POST['country'] ?? '';
        $age_rating = $_POST['age_rating'] ?? '';
        $rating = $_POST['rating'] ?? 0;
        $description = $_POST['description'] ?? '';
        $director = $_POST['director'] ?? '';
        $cast = $_POST['cast'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $poster = $_POST['poster'] ?? '';
        
        $stmt = $conn->prepare("INSERT INTO movies (title, year, genre, country, age_rating, rating, description, director, cast, duration, poster, background_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $year, $genre, $country, $age_rating, $rating, $description, $director, $cast, $duration, $poster, $poster]);
        
        header('Location: admin.php?success=Фильм добавлен');
        exit;
    }
    
    if ($action === 'edit_movie') {
        $id = $_POST['id'] ?? 0;
        $title = $_POST['title'] ?? '';
        $year = $_POST['year'] ?? '';
        $genre = $_POST['genre'] ?? '';
        $country = $_POST['country'] ?? '';
        $age_rating = $_POST['age_rating'] ?? '';
        $rating = $_POST['rating'] ?? 0;
        $description = $_POST['description'] ?? '';
        $director = $_POST['director'] ?? '';
        $cast = $_POST['cast'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $poster = $_POST['poster'] ?? '';
        
        $stmt = $conn->prepare("UPDATE movies SET title=?, year=?, genre=?, country=?, age_rating=?, rating=?, description=?, director=?, cast=?, duration=?, poster=?, background_image=? WHERE id=?");
        $stmt->execute([$title, $year, $genre, $country, $age_rating, $rating, $description, $director, $cast, $duration, $poster, $poster, $id]);
        
        header('Location: admin.php?success=Фильм обновлен');
        exit;
    }
    
    if ($action === 'delete_movie') {
        $id = $_POST['id'] ?? 0;
        $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: admin.php?success=Фильм удален');
        exit;
    }
    
    if ($action === 'add_user') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $is_admin]);
        
        $userId = $conn->lastInsertId();
        
        $stmt = $conn->prepare("INSERT INTO subscriptions (user_id, until_date) VALUES (?, DATE_ADD(NOW(), INTERVAL 1 YEAR))");
        $stmt->execute([$userId]);
        
        $stmt = $conn->prepare("INSERT INTO user_stats (user_id) VALUES (?)");
        $stmt->execute([$userId]);
        
        $stmt = $conn->prepare("INSERT INTO notification_settings (user_id) VALUES (?)");
        $stmt->execute([$userId]);
        
        header('Location: admin.php?success=Пользователь добавлен');
        exit;
    }
    
    if ($action === 'edit_user') {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, is_admin=? WHERE id=?");
        $stmt->execute([$name, $email, $is_admin, $id]);
        
        header('Location: admin.php?success=Пользователь обновлен');
        exit;
    }
    
    if ($action === 'delete_user') {
        $id = $_POST['id'] ?? 0;
        if ($id != $_SESSION['user_id']) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: admin.php?success=Пользователь удален');
        } else {
            header('Location: admin.php?error=Нельзя удалить самого себя');
        }
        exit;
    }
}

$movies = $conn->query("SELECT * FROM movies ORDER BY id DESC")->fetchAll();

$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Karla', sans-serif;
            background: #000;
            color: #fff;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #333;
            margin-bottom: 30px;
        }
        
        .admin-header h1 {
            font-size: 28px;
            color: #7c4dff;
        }
        
        .admin-header a {
            color: #7c4dff;
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid #7c4dff;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .admin-header a:hover {
            background: #7c4dff;
            color: #fff;
        }
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }
        
        .tab-btn {
            background: none;
            border: none;
            color: #aaa;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Karla', sans-serif;
        }
        
        .tab-btn.active {
            color: #7c4dff;
            border-bottom: 2px solid #7c4dff;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .success-msg {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid #4caf50;
            color: #4caf50;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .error-msg {
            background: rgba(255, 71, 87, 0.2);
            border: 1px solid #ff4757;
            color: #ff4757;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .add-btn {
            background: #7c4dff;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
            font-family: 'Karla', sans-serif;
        }
        
        .add-btn:hover {
            background: #6a3be0;
        }
        
        .movie-form, .user-form {
            background: #111;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: none;
        }
        
        .movie-form.show, .user-form.show {
            display: block;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            color: #aaa;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-family: 'Karla', sans-serif;
        }
        
        .form-group textarea {
            min-height: 100px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .form-actions button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Karla', sans-serif;
        }
        
        .form-actions button[type="submit"] {
            background: #7c4dff;
            color: white;
        }
        
        .form-actions button[type="button"] {
            background: #333;
            color: white;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: #111;
            border-radius: 12px;
            overflow: hidden;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        
        th {
            background: #1a1a1a;
            color: #7c4dff;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-family: 'Karla', sans-serif;
        }
        
        .edit-btn {
            background: #7c4dff;
            color: white;
        }
        
        .delete-btn {
            background: rgba(255, 71, 87, 0.2);
            color: #ff4757;
            border: 1px solid #ff4757;
        }
        
        .delete-btn:hover {
            background: rgba(255, 71, 87, 0.4);
        }
        
        .movie-poster {
            width: 50px;
            height: 70px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>🔧 Админ-панель Cineflow</h1>
            <a href="index.php">← На сайт</a>
        </div>
        
        <?php if ($success): ?>
            <div class="success-msg">✅ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error-msg">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('movies')">🎬 Фильмы</button>
            <button class="tab-btn" onclick="showTab('users')">👥 Пользователи</button>
            <button class="tab-btn" onclick="showTab('stats')">📊 Статистика</button>
        </div>
        
        <div id="movies-tab" class="tab-content active">
            <button class="add-btn" onclick="toggleMovieForm()">+ Добавить фильм</button>
            
            <div id="movieForm" class="movie-form">
                <h3>Добавить новый фильм</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_movie">
                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Год</label>
                        <input type="number" name="year" required>
                    </div>
                    <div class="form-group">
                        <label>Жанр</label>
                        <input type="text" name="genre" required>
                    </div>
                    <div class="form-group">
                        <label>Страна</label>
                        <input type="text" name="country" required>
                    </div>
                    <div class="form-group">
                        <label>Возрастной рейтинг</label>
                        <select name="age_rating">
                            <option value="0+">0+</option>
                            <option value="6+">6+</option>
                            <option value="12+">12+</option>
                            <option value="16+">16+</option>
                            <option value="18+">18+</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Рейтинг</label>
                        <input type="number" step="0.1" name="rating" required>
                    </div>
                    <div class="form-group">
                        <label>Описание</label>
                        <textarea name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Режиссёр</label>
                        <input type="text" name="director" required>
                    </div>
                    <div class="form-group">
                        <label>В ролях</label>
                        <input type="text" name="cast" required>
                    </div>
                    <div class="form-group">
                        <label>Длительность</label>
                        <input type="text" name="duration" placeholder="2 ч 37 мин" required>
                    </div>
                    <div class="form-group">
                        <label>Постер (путь к картинке)</label>
                        <input type="text" name="poster" placeholder="images/poster1.jpg" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit">Сохранить</button>
                        <button type="button" onclick="toggleMovieForm()">Отмена</button>
                    </div>
                </form>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Постер</th>
                        <th>Название</th>
                        <th>Год</th>
                        <th>Жанр</th>
                        <th>Рейтинг</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $movie): ?>
                    <tr>
                        <td><?php echo $movie['id']; ?></td>
                        <td><img src="<?php echo htmlspecialchars($movie['poster']); ?>" class="movie-poster" alt=""></td>
                        <td><?php echo htmlspecialchars($movie['title']); ?></td>
                        <td><?php echo $movie['year']; ?></td>
                        <td><?php echo htmlspecialchars($movie['genre']); ?></td>
                        <td><?php echo $movie['rating']; ?></td>
                        <td class="action-buttons">
                            <button class="edit-btn" onclick="editMovie(<?php echo htmlspecialchars(json_encode($movie)); ?>)">✏️</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить фильм?')">
                                <input type="hidden" name="action" value="delete_movie">
                                <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">
                                <button type="submit" class="delete-btn">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div id="users-tab" class="tab-content">
            <button class="add-btn" onclick="toggleUserForm()">+ Добавить пользователя</button>
            
            <div id="userForm" class="user-form">
                <h3>Добавить нового пользователя</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_user">
                    <div class="form-group">
                        <label>Имя</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_admin"> Сделать администратором
                        </label>
                    </div>
                    <div class="form-actions">
                        <button type="submit">Сохранить</button>
                        <button type="button" onclick="toggleUserForm()">Отмена</button>
                    </div>
                </form>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Админ</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo $user['is_admin'] ? '✅ Да' : '❌ Нет'; ?></td>
                        <td><?php echo $user['created_at']; ?></td>
                        <td class="action-buttons">
                            <button class="edit-btn" onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">✏️</button>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить пользователя?')">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="delete-btn">🗑️</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div id="stats-tab" class="tab-content">
            <?php
            $totalMovies = $conn->query("SELECT COUNT(*) as count FROM movies")->fetch()['count'];
            $totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
            $totalAdmins = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 1")->fetch()['count'];
            $totalViews = $conn->query("SELECT COUNT(*) as count FROM watch_history")->fetch()['count'];
            $totalFavorites = $conn->query("SELECT COUNT(*) as count FROM favorites")->fetch()['count'];
            ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div style="background: #111; padding: 20px; border-radius: 12px;">
                    <h3>🎬 Фильмов</h3>
                    <p style="font-size: 36px; color: #7c4dff;"><?php echo $totalMovies; ?></p>
                </div>
                <div style="background: #111; padding: 20px; border-radius: 12px;">
                    <h3>👥 Пользователей</h3>
                    <p style="font-size: 36px; color: #7c4dff;"><?php echo $totalUsers; ?></p>
                </div>
                <div style="background: #111; padding: 20px; border-radius: 12px;">
                    <h3>👑 Администраторов</h3>
                    <p style="font-size: 36px; color: #7c4dff;"><?php echo $totalAdmins; ?></p>
                </div>
                <div style="background: #111; padding: 20px; border-radius: 12px;">
                    <h3>👁️ Просмотров</h3>
                    <p style="font-size: 36px; color: #7c4dff;"><?php echo $totalViews; ?></p>
                </div>
                <div style="background: #111; padding: 20px; border-radius: 12px;">
                    <h3>❤️ В избранном</h3>
                    <p style="font-size: 36px; color: #7c4dff;"><?php echo $totalFavorites; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div id="editMovieModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); justify-content:center; align-items:center; z-index:1000;">
        <div style="background:#111; padding:30px; border-radius:16px; max-width:600px; width:90%; max-height:90%; overflow:auto;">
            <h2 style="margin-bottom:20px;">✏️ Редактировать фильм</h2>
            <form method="POST" id="editMovieForm">
                <input type="hidden" name="action" value="edit_movie">
                <input type="hidden" name="id" id="edit_movie_id">
                <div class="form-group">
                    <label>Название</label>
                    <input type="text" name="title" id="edit_title" required>
                </div>
                <div class="form-group">
                    <label>Год</label>
                    <input type="number" name="year" id="edit_year" required>
                </div>
                <div class="form-group">
                    <label>Жанр</label>
                    <input type="text" name="genre" id="edit_genre" required>
                </div>
                <div class="form-group">
                    <label>Страна</label>
                    <input type="text" name="country" id="edit_country" required>
                </div>
                <div class="form-group">
                    <label>Возрастной рейтинг</label>
                    <select name="age_rating" id="edit_age_rating">
                        <option value="0+">0+</option>
                        <option value="6+">6+</option>
                        <option value="12+">12+</option>
                        <option value="16+">16+</option>
                        <option value="18+">18+</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Рейтинг</label>
                    <input type="number" step="0.1" name="rating" id="edit_rating" required>
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description" id="edit_description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Режиссёр</label>
                    <input type="text" name="director" id="edit_director" required>
                </div>
                <div class="form-group">
                    <label>В ролях</label>
                    <input type="text" name="cast" id="edit_cast" required>
                </div>
                <div class="form-group">
                    <label>Длительность</label>
                    <input type="text" name="duration" id="edit_duration" required>
                </div>
                <div class="form-group">
                    <label>Постер</label>
                    <input type="text" name="poster" id="edit_poster" required>
                </div>
                <div class="form-actions">
                    <button type="submit">Сохранить</button>
                    <button type="button" onclick="closeEditModal()">Отмена</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="editUserModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); justify-content:center; align-items:center; z-index:1000;">
        <div style="background:#111; padding:30px; border-radius:16px; max-width:500px; width:90%;">
            <h2 style="margin-bottom:20px;">✏️ Редактировать пользователя</h2>
            <form method="POST" id="editUserForm">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="id" id="edit_user_id">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="name" id="edit_user_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_user_email" required>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_admin" id="edit_user_admin"> Администратор
                    </label>
                </div>
                <div class="form-actions">
                    <button type="submit">Сохранить</button>
                    <button type="button" onclick="closeEditUserModal()">Отмена</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function showTab(tab) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tab + '-tab').classList.add('active');
            event.target.classList.add('active');
        }
        
        function toggleMovieForm() {
            document.getElementById('movieForm').classList.toggle('show');
        }
        
        function toggleUserForm() {
            document.getElementById('userForm').classList.toggle('show');
        }
        
        function editMovie(movie) {
            document.getElementById('edit_movie_id').value = movie.id;
            document.getElementById('edit_title').value = movie.title;
            document.getElementById('edit_year').value = movie.year;
            document.getElementById('edit_genre').value = movie.genre;
            document.getElementById('edit_country').value = movie.country;
            document.getElementById('edit_age_rating').value = movie.age_rating;
            document.getElementById('edit_rating').value = movie.rating;
            document.getElementById('edit_description').value = movie.description;
            document.getElementById('edit_director').value = movie.director;
            document.getElementById('edit_cast').value = movie.cast;
            document.getElementById('edit_duration').value = movie.duration;
            document.getElementById('edit_poster').value = movie.poster;
            document.getElementById('editMovieModal').style.display = 'flex';
        }
        
        function closeEditModal() {
            document.getElementById('editMovieModal').style.display = 'none';
        }
        
        function editUser(user) {
            document.getElementById('edit_user_id').value = user.id;
            document.getElementById('edit_user_name').value = user.name;
            document.getElementById('edit_user_email').value = user.email;
            document.getElementById('edit_user_admin').checked = user.is_admin == 1;
            document.getElementById('editUserModal').style.display = 'flex';
        }
        
        function closeEditUserModal() {
            document.getElementById('editUserModal').style.display = 'none';
        }
    </script>
</body>
</html>