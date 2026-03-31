<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        [
            'id' => 1,
            'name' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'password' => '123456',
            'avatar' => 'icons/user.png',
            'phone' => '+7 (999) 123-45-67',
            'birthDate' => '1990-01-01',
            'language' => 'ru',
            'is_admin' => 0,
            'subscription' => [
                'active' => true,
                'until' => '2026-02-15'
            ],
            'stats' => [
                'watched' => 42,
                'favorites' => 18,
                'series' => 7
            ],
            'history' => [
                ['id' => 1, 'title' => 'На грани', 'year' => '2025', 'genre' => 'Триллер', 'age' => '16+', 'progress' => 75, 'date' => '2026-02-24 15:30:00', 'poster' => 'images/poster1.jpg', 'link' => 'movie-granitsa.php'],
                ['id' => 2, 'title' => '8 подруг Оушена', 'year' => '2018', 'genre' => 'Комедия', 'age' => '16+', 'progress' => 100, 'date' => '2026-02-23 21:45:00', 'poster' => 'images/poster2.jpg', 'link' => 'movie-oceans8.php'],
                ['id' => 3, 'title' => 'Nancy Drew', 'year' => '2007', 'genre' => 'Детектив', 'age' => '12+', 'progress' => 45, 'date' => '2026-02-15 19:20:00', 'poster' => 'images/poster3.jpg', 'link' => 'movie-nancydrew.php'],
                ['id' => 4, 'title' => 'Парк юрского периода', 'year' => '1993', 'genre' => 'Фантастика', 'age' => '12+', 'progress' => 90, 'date' => '2026-02-10 14:10:00', 'poster' => 'images/poster5.jpg', 'link' => 'movie-jurassic.php']
            ],
            'notifications' => [
                'recommendations' => true,
                'continue' => true,
                'promos' => false,
                'weekly' => true,
                'subscription' => true,
                'quietMode' => false,
                'quietStart' => '23:00',
                'quietEnd' => '08:00',
                'frequency' => 'hourly'
            ]
        ]
    ];
}

$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
            $stmt->execute([$email, $password]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                unset($user['password']);
                echo json_encode(['success' => true, 'user' => $user]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Неверный email или пароль']);
            }
            exit;
            
        case 'register':
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Пользователь с таким email уже существует']);
                exit;
            }
            
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, 0)");
            $stmt->execute([$name, $email, $password]);
            $userId = $conn->lastInsertId();
            
            $stmt = $conn->prepare("INSERT INTO subscriptions (user_id, until_date) VALUES (?, DATE_ADD(NOW(), INTERVAL 1 YEAR))");
            $stmt->execute([$userId]);
            
            $stmt = $conn->prepare("INSERT INTO user_stats (user_id) VALUES (?)");
            $stmt->execute([$userId]);
            
            $stmt = $conn->prepare("INSERT INTO notification_settings (user_id) VALUES (?)");
            $stmt->execute([$userId]);
            
            $_SESSION['user_id'] = $userId;
            $user = ['id' => $userId, 'name' => $name, 'email' => $email, 'avatar' => 'icons/user.png', 'is_admin' => 0];
            echo json_encode(['success' => true, 'user' => $user]);
            exit;
            
        case 'forgot':
            $email = $_POST['email'] ?? '';
            
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => true, 'message' => "Инструкция по восстановлению отправлена на $email"]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Пользователь с таким email не найден']);
            }
            exit;
            
        case 'logout':
            unset($_SESSION['user_id']);
            echo json_encode(['success' => true]);
            exit;
            
        case 'add_to_history':
            $movieId = $_POST['movie_id'] ?? 0;
            $progress = $_POST['progress'] ?? 0;
            if (isset($_SESSION['user_id'])) {
                $stmt = $conn->prepare("INSERT INTO watch_history (user_id, movie_id, progress) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE progress = ?, watched_at = NOW()");
                $stmt->execute([$_SESSION['user_id'], $movieId, $progress, $progress]);
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
            
        case 'toggle_favorite':
            $movieId = $_POST['movie_id'] ?? 0;
            if (isset($_SESSION['user_id'])) {
                $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND movie_id = ?");
                $stmt->execute([$_SESSION['user_id'], $movieId]);
                if ($stmt->fetch()) {
                    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND movie_id = ?");
                    $stmt->execute([$_SESSION['user_id'], $movieId]);
                    echo json_encode(['success' => true, 'is_favorite' => false]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO favorites (user_id, movie_id) VALUES (?, ?)");
                    $stmt->execute([$_SESSION['user_id'], $movieId]);
                    echo json_encode(['success' => true, 'is_favorite' => true]);
                }
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cineflow - Кино и сериалы</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .auth-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.9);
      z-index: 1000;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(10px);
    }
    
    .auth-modal.active {
      display: flex;
    }
    
    .auth-container {
      background: #111;
      border-radius: 24px;
      padding: 40px;
      width: 90%;
      max-width: 440px;
      position: relative;
      border: 1px solid rgba(124, 77, 255, 0.3);
    }
    
    .close-modal {
      position: absolute;
      top: 20px;
      right: 20px;
      background: none;
      border: none;
      color: #aaa;
      font-size: 28px;
      cursor: pointer;
      transition: color 0.2s;
    }
    
    .close-modal:hover {
      color: #fff;
    }
    
    .auth-tabs {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding-bottom: 20px;
    }
    
    .auth-tab {
      background: none;
      border: none;
      color: #aaa;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      padding: 8px 0;
      position: relative;
    }
    
    .auth-tab.active {
      color: #7c4dff;
    }
    
    .auth-tab.active::after {
      content: '';
      position: absolute;
      bottom: -21px;
      left: 0;
      width: 100%;
      height: 3px;
      background: #7c4dff;
    }
    
    .auth-form {
      display: none;
    }
    
    .auth-form.active {
      display: block;
    }
    
    .auth-form h2 {
      font-size: 24px;
      margin-bottom: 24px;
      color: #fff;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      color: #aaa;
      font-size: 14px;
      margin-bottom: 8px;
    }
    
    .form-group input {
      width: 100%;
      padding: 14px 16px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      color: #fff;
      font-size: 16px;
      font-family: 'Karla', sans-serif;
    }
    
    .form-group input:focus {
      outline: none;
      border-color: #7c4dff;
    }
    
    .auth-btn {
      width: 100%;
      padding: 16px;
      background: #7c4dff;
      border: none;
      border-radius: 12px;
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: 10px;
    }
    
    .auth-btn:hover {
      background: #6a3be0;
    }
    
    .forgot-password {
      display: block;
      text-align: center;
      color: #7c4dff;
      text-decoration: none;
      margin: 20px 0 10px;
      font-size: 14px;
      cursor: pointer;
    }
    
    .switch-auth {
      text-align: center;
      margin-top: 20px;
      color: #aaa;
    }
    
    .switch-auth a {
      color: #7c4dff;
      text-decoration: none;
      font-weight: 600;
      cursor: pointer;
    }
    
    .message {
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      display: none;
    }
    
    .message.error {
      background: rgba(255, 71, 87, 0.15);
      border: 1px solid rgba(255, 71, 87, 0.3);
      color: #ff4757;
      display: block;
    }
    
    .message.success {
      background: rgba(76, 175, 80, 0.15);
      border: 1px solid rgba(76, 175, 80, 0.3);
      color: #4caf50;
      display: block;
    }
    
    .profile-btn {
      position: relative;
    }
    
    .profile-btn .avatar-small {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(124, 77, 255, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.2s;
    }
    
    .profile-btn .avatar-small:hover {
      transform: scale(1.1);
    }
    
    .profile-btn .avatar-small img {
      width: 20px;
      height: 20px;
      filter: invert(1);
    }
    
    .toast {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      background: #7c4dff;
      color: white;
      padding: 12px 24px;
      border-radius: 30px;
      font-weight: 500;
      z-index: 2000;
      animation: slideUp 0.3s ease;
    }
    
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translate(-50%, 20px);
      }
      to {
        opacity: 1;
        transform: translate(-50%, 0);
      }
    }
    
    .loading {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      z-index: 3000;
      display: none;
      align-items: center;
      justify-content: center;
    }
    
    .loading.active {
      display: flex;
    }
    
    .loading-spinner {
      width: 50px;
      height: 50px;
      border: 3px solid rgba(124, 77, 255, 0.3);
      border-radius: 50%;
      border-top-color: #7c4dff;
      animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    .movies-slider {
      overflow-x: auto;
      overflow-y: hidden;
      white-space: nowrap;
      padding: 20px 0;
      scroll-behavior: smooth;
    }
    
    .movies-slider::-webkit-scrollbar {
      height: 8px;
    }
    
    .movies-slider::-webkit-scrollbar-track {
      background: #1a1a1a;
      border-radius: 4px;
    }
    
    .movies-slider::-webkit-scrollbar-thumb {
      background: #7c4dff;
      border-radius: 4px;
    }
    
    .movies-slider .card-link {
      display: inline-block;
      white-space: normal;
      width: 220px;
      margin-right: 20px;
      vertical-align: top;
    }
    
    .movies-slider .card-link:last-child {
      margin-right: 0;
    }
    
    .top-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      padding: 0 30px;
    }
    
    .top-card {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      cursor: pointer;
      transition: transform 0.2s;
    }
    
    .top-card:hover {
      transform: scale(1.02);
    }
    
    .top-card img {
      width: 100%;
      height: auto;
      display: block;
      aspect-ratio: 2 / 3;
      object-fit: cover;
    }
    
    .top-card::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 60%;
      background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
      z-index: 1;
    }
    
    @media (max-width: 768px) {
      .top-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
    }
  </style>
</head>
<body>

<div class="loading" id="loading">
  <div class="loading-spinner"></div>
</div>

<div class="auth-modal" id="authModal">
  <div class="auth-container">
    <button class="close-modal" id="closeModal">&times;</button>
    
    <div class="auth-tabs">
      <button class="auth-tab active" id="loginTab">Вход</button>
      <button class="auth-tab" id="registerTab">Регистрация</button>
    </div>
    
    <div class="auth-form active" id="loginForm">
      <h2>Добро пожаловать!</h2>
      <div class="message" id="loginMessage"></div>
      <form id="loginFormElement" onsubmit="return false;">
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="loginEmail" placeholder="Введите email" required>
        </div>
        <div class="form-group">
          <label>Пароль</label>
          <input type="password" id="loginPassword" placeholder="Введите пароль" required>
        </div>
        <button type="submit" class="auth-btn" onclick="handleLogin()">Войти</button>
        <a href="#" class="forgot-password" id="forgotPassword">Забыли пароль?</a>
      </form>
    </div>
    
    <div class="auth-form" id="registerForm">
      <h2>Создать аккаунт</h2>
      <div class="message" id="registerMessage"></div>
      <form id="registerFormElement" onsubmit="return false;">
        <div class="form-group">
          <label>Имя пользователя</label>
          <input type="text" id="registerName" placeholder="Введите имя" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="registerEmail" placeholder="Введите email" required>
        </div>
        <div class="form-group">
          <label>Пароль</label>
          <input type="password" id="registerPassword" placeholder="Минимум 6 символов" required>
        </div>
        <div class="form-group">
          <label>Подтвердите пароль</label>
          <input type="password" id="registerConfirmPassword" placeholder="Повторите пароль" required>
        </div>
        <button type="submit" class="auth-btn" onclick="handleRegister()">Зарегистрироваться</button>
      </form>
      <div class="switch-auth">
        Уже есть аккаунт? <a href="#" id="switchToLogin">Войти</a>
      </div>
    </div>
    
    <div class="auth-form" id="forgotForm">
      <h2>Восстановление пароля</h2>
      <div class="message" id="forgotMessage"></div>
      <form id="forgotFormElement" onsubmit="return false;">
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="forgotEmail" placeholder="Введите email" required>
        </div>
        <button type="submit" class="auth-btn" onclick="handleForgot()">Отправить</button>
      </form>
      <div class="switch-auth">
        <a href="#" id="backToLogin">← Вернуться к входу</a>
      </div>
    </div>
  </div>
</div>

<header class="header">
  <div class="logo">
    <img src="images/logo.png" alt="Cineflow">
    <span class="logo-text">CINEFLOW</span>
  </div>
  <nav>
    <a href="subscription.php" class="trial">7 дней за 0₽</a>
    <a href="promo.php">Промокод</a>
    <a href="#" class="profile-btn" id="profileBtn">
      <?php if ($currentUser): ?>
      <div class="avatar-small">
        <img src="<?php echo htmlspecialchars($currentUser['avatar'] ?? 'icons/user.png'); ?>" alt="<?php echo htmlspecialchars($currentUser['name']); ?>">
      </div>
      <?php else: ?>
      <img src="icons/user.png" alt="Профиль">
      <?php endif; ?>
    </a>
  </nav>
</header>

<section class="hero">
  <div class="hero-content">
    <div class="hero-header">
      <h1>RIVERDALE</h1>
    </div>
    <div class="hero-meta">
      <span class="hero-rating">7.9</span>
      <span>2025 • Детектив • США • 16+</span>
    </div>
    <div class="hero-buttons">
      <a href="#" class="btn primary" onclick="checkAuthAndRedirect('movie-riverdale.php'); return false;">Подробнее</a>
      <button class="btn icon" aria-label="В избранное" onclick="checkAuthAndAction('favorite', 6)">
        <img src="icons/heart.png" alt="">
      </button>
      <button class="btn icon" aria-label="Смотреть позже" onclick="checkAuthAndAction('watchlist', 6)">
        <img src="icons/bookmark.png" alt="">
      </button>
      <button class="btn icon" aria-label="Поделиться" onclick="shareMovie()">
        <img src="icons/share.png" alt="">
      </button>
    </div>
  </div>
</section>

<section class="section">
  <h2>Новинки</h2>
  <div class="movies-slider">
    <?php
    $stmt = $conn->prepare("SELECT * FROM movies ORDER BY id DESC");
    $stmt->execute();
    $movies = $stmt->fetchAll();
    
    foreach ($movies as $movie):
        $pageFile = '';
        switch($movie['id']) {
            case 1:
                $pageFile = 'movie-granitsa.php';
                break;
            case 2:
                $pageFile = 'movie-oceans8.php';
                break;
            case 3:
                $pageFile = 'movie-nancydrew.php';
                break;
            case 4:
                $pageFile = 'movie-westfront.php';
                break;
            case 5:
                $pageFile = 'movie-jurassic.php';
                break;
            case 6:
                $pageFile = 'movie.php';
                break;
            default:
                $pageFile = 'movie-detail.php?id=' . $movie['id'];
                break;
        }
    ?>
    <a href="#" class="card-link" onclick="checkAuthAndRedirect('<?php echo $pageFile; ?>'); return false;">
      <div class="card">
        <img src="<?php echo htmlspecialchars($movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
        <div class="rating"><?php echo $movie['rating']; ?></div>
        <div class="card-info">
          <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
          <p class="card-meta"><?php echo $movie['year']; ?>, <?php echo $movie['duration']; ?></p>
          <p class="card-desc"><?php echo mb_substr(htmlspecialchars($movie['description']), 0, 80) . '...'; ?></p>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="promo-section">
  <div class="promo-container">
    <div class="promo-text">
      <h2>СМОТРИ ЗАРУБЕЖНОЕ КИНО</h2>
      <ul class="features">
        <li><img src="icons/like.png" alt="Лайк" class="feature-icon"> От 149 ₽ в месяц</li>
        <li><img src="icons/device.png" alt="Устройство" class="feature-icon"> Доступно на любом устройстве</li>
        <li><img src="icons/ad.png" alt="Реклама" class="feature-icon"> Никакой рекламы</li>
        <li><img src="icons/star.png" alt="Звезда" class="feature-icon"> Единая подписка без доплат</li>
      </ul>
      <a href="subscription.php" class="promo-btn">Смотреть 7 дней за 0 ₽</a>
    </div>
    <div class="promo-image">
      <img src="images/popcorn.png" alt="Попкорн" class="popcorn">
      <div class="label label-dub">Дубляж</div>
      <div class="label label-sub">Субтитры</div>
      <div class="label label-hd">Full HD</div>
    </div>
  </div>
</section>

<section class="section">
  <h2>Топ недели</h2>
  <div class="top-grid">
    <div class="top-card" onclick="checkAuthAndRedirect('movie-top1.php')">
      <img src="images/top1.png" alt="Моё прекрасное несчастье">
    </div>
    <div class="top-card" onclick="checkAuthAndRedirect('movie-top2.php')">
      <img src="images/top2.png" alt="Стартрек: Бесконечность">
    </div>
    <div class="top-card" onclick="checkAuthAndRedirect('movie-top3.php')">
      <img src="images/top3.png" alt="Джон Уик 4">
    </div>
  </div>
</section>

<footer class="footer">
  <p>© 2025 CINEFLOW • 18+</p>
</footer>

<script>
let currentUser = <?php echo json_encode($currentUser); ?>;

const authModal = document.getElementById('authModal');
const closeModal = document.getElementById('closeModal');
const profileBtn = document.getElementById('profileBtn');
const loginTab = document.getElementById('loginTab');
const registerTab = document.getElementById('registerTab');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const forgotForm = document.getElementById('forgotForm');
const switchToLogin = document.getElementById('switchToLogin');
const backToLogin = document.getElementById('backToLogin');
const forgotPassword = document.getElementById('forgotPassword');
const loading = document.getElementById('loading');

function showLoading(show) {
  if (show) {
    loading.classList.add('active');
  } else {
    loading.classList.remove('active');
  }
}

function showMessage(elementId, type, text) {
  const messageEl = document.getElementById(elementId);
  messageEl.className = `message ${type}`;
  messageEl.textContent = text;
  setTimeout(() => {
    messageEl.className = 'message';
    messageEl.textContent = '';
  }, 3000);
}

function checkAuth() {
  if (!currentUser) {
    authModal.classList.add('active');
    document.body.style.overflow = 'hidden';
    return false;
  }
  return true;
}

function checkAuthAndRedirect(url) {
  if (checkAuth()) {
    window.location.href = url;
  }
}

function checkAuthAndAction(action, movieId) {
  if (!checkAuth()) return;
  
  if (action === 'favorite') {
    toggleFavorite(movieId);
  } else if (action === 'watchlist') {
    showToast('Добавлено в «Смотреть позже» 📌');
  }
}

function toggleFavorite(movieId) {
  const formData = new FormData();
  formData.append('action', 'toggle_favorite');
  formData.append('movie_id', movieId);
  
  fetch('index.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      if (data.is_favorite) {
        showToast('Добавлено в избранное ❤️');
      } else {
        showToast('Удалено из избранного 💔');
      }
    }
  });
}

function showToast(text) {
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.textContent = text;
  document.body.appendChild(toast);
  setTimeout(() => {
    toast.remove();
  }, 2000);
}

function shareMovie() {
  showToast('Ссылка скопирована');
}

profileBtn.addEventListener('click', (e) => {
  e.preventDefault();
  if (currentUser) {
    window.location.href = 'profile.php';
  } else {
    authModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
});

closeModal.addEventListener('click', () => {
  authModal.classList.remove('active');
  document.body.style.overflow = 'auto';
});

authModal.addEventListener('click', (e) => {
  if (e.target === authModal) {
    authModal.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
});

loginTab.addEventListener('click', () => {
  loginTab.classList.add('active');
  registerTab.classList.remove('active');
  loginForm.classList.add('active');
  registerForm.classList.remove('active');
  forgotForm.classList.remove('active');
});

registerTab.addEventListener('click', () => {
  registerTab.classList.add('active');
  loginTab.classList.remove('active');
  registerForm.classList.add('active');
  loginForm.classList.remove('active');
  forgotForm.classList.remove('active');
});

switchToLogin.addEventListener('click', (e) => {
  e.preventDefault();
  loginTab.click();
});

backToLogin.addEventListener('click', (e) => {
  e.preventDefault();
  loginTab.click();
});

forgotPassword.addEventListener('click', (e) => {
  e.preventDefault();
  loginTab.classList.remove('active');
  registerTab.classList.remove('active');
  loginForm.classList.remove('active');
  registerForm.classList.remove('active');
  forgotForm.classList.add('active');
});

function handleLogin() {
  const email = document.getElementById('loginEmail').value;
  const password = document.getElementById('loginPassword').value;
  
  if (!email || !password) {
    showMessage('loginMessage', 'error', 'Заполните все поля');
    return;
  }
  
  showLoading(true);
  
  const formData = new FormData();
  formData.append('action', 'login');
  formData.append('email', email);
  formData.append('password', password);
  
  fetch('index.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    showLoading(false);
    
    if (data.success) {
      showMessage('loginMessage', 'success', 'Вход выполнен успешно!');
      currentUser = data.user;
      
      setTimeout(() => {
        authModal.classList.remove('active');
        document.body.style.overflow = 'auto';
        window.location.reload();
      }, 1500);
    } else {
      showMessage('loginMessage', 'error', data.message);
    }
  })
  .catch(error => {
    showLoading(false);
    showMessage('loginMessage', 'error', 'Произошла ошибка');
  });
}

function handleRegister() {
  const name = document.getElementById('registerName').value;
  const email = document.getElementById('registerEmail').value;
  const password = document.getElementById('registerPassword').value;
  const confirmPassword = document.getElementById('registerConfirmPassword').value;
  
  if (!name || !email || !password || !confirmPassword) {
    showMessage('registerMessage', 'error', 'Заполните все поля');
    return;
  }
  
  if (password !== confirmPassword) {
    showMessage('registerMessage', 'error', 'Пароли не совпадают');
    return;
  }
  
  if (password.length < 6) {
    showMessage('registerMessage', 'error', 'Пароль должен содержать минимум 6 символов');
    return;
  }
  
  showLoading(true);
  
  const formData = new FormData();
  formData.append('action', 'register');
  formData.append('name', name);
  formData.append('email', email);
  formData.append('password', password);
  
  fetch('index.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    showLoading(false);
    
    if (data.success) {
      showMessage('registerMessage', 'success', 'Регистрация прошла успешно!');
      currentUser = data.user;
      
      setTimeout(() => {
        authModal.classList.remove('active');
        document.body.style.overflow = 'auto';
        window.location.reload();
      }, 1500);
    } else {
      showMessage('registerMessage', 'error', data.message);
    }
  })
  .catch(error => {
    showLoading(false);
    showMessage('registerMessage', 'error', 'Произошла ошибка');
  });
}

function handleForgot() {
  const email = document.getElementById('forgotEmail').value;
  
  if (!email) {
    showMessage('forgotMessage', 'error', 'Введите email');
    return;
  }
  
  showLoading(true);
  
  const formData = new FormData();
  formData.append('action', 'forgot');
  formData.append('email', email);
  
  fetch('index.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    showLoading(false);
    
    if (data.success) {
      showMessage('forgotMessage', 'success', data.message);
      document.getElementById('forgotEmail').value = '';
      
      setTimeout(() => {
        loginTab.click();
      }, 2000);
    } else {
      showMessage('forgotMessage', 'error', data.message);
    }
  })
  .catch(error => {
    showLoading(false);
    showMessage('forgotMessage', 'error', 'Произошла ошибка');
  });
}

window.logout = function() {
  if (confirm('Вы уверены, что хотите выйти?')) {
    showLoading(true);
    
    const formData = new FormData();
    formData.append('action', 'logout');
    
    fetch('index.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      showLoading(false);
      
      if (data.success) {
        currentUser = null;
        window.location.href = 'index.php';
      }
    })
    .catch(error => {
      showLoading(false);
      alert('Произошла ошибка');
    });
  }
};
</script>

</body>
</html>