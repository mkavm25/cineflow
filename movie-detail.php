<?php
session_start();
require_once 'db.php';

$movieId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($movieId <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$movieId]);
$movie = $stmt->fetch();

if (!$movie) {
    header('Location: index.php');
    exit;
}

$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch();
}

$isFavorite = false;
if ($currentUser) {
    $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND movie_id = ?");
    $stmt->execute([$currentUser['id'], $movieId]);
    $isFavorite = $stmt->fetch() !== false;
}

$watchStatus = 'Не просмотрено';
$watchProgress = 0;
if ($currentUser) {
    $stmt = $conn->prepare("SELECT progress FROM watch_history WHERE user_id = ? AND movie_id = ?");
    $stmt->execute([$currentUser['id'], $movieId]);
    $history = $stmt->fetch();
    if ($history) {
        $watchProgress = $history['progress'];
        if ($watchProgress >= 100) {
            $watchStatus = 'Просмотрено';
        } elseif ($watchProgress > 0) {
            $watchStatus = 'Просмотрено ' . $watchProgress . '%';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> - Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="movie.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .watch-status {
            font-size: 14px;
            color: #4CAF50;
            font-weight: 500;
            margin-left: 15px;
        }
        .progress-bar-container {
            width: 200px;
            height: 6px;
            background: rgba(255,255,255,0.2);
            border-radius: 3px;
            margin-top: 8px;
        }
        .progress-bar-fill {
            height: 100%;
            background: #7c4dff;
            border-radius: 3px;
            width: 0%;
        }
        .favorite-btn.active {
            background: rgba(255, 71, 87, 0.15);
            border-color: #ff4757;
        }
        .favorite-btn.active img {
            filter: invert(0.5) sepia(1) saturate(5) hue-rotate(315deg);
        }
        .back-to-home {
            display: inline-block;
            margin-bottom: 20px;
            color: #7c4dff;
            text-decoration: none;
            font-weight: 500;
        }
        .back-to-home:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="movie-background">
        <img src="<?php echo htmlspecialchars($movie['background_image'] ?: $movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
    </div>
    
    <div class="background-overlay"></div>

    <header class="movie-header">
        <div class="header-content">
            <div class="movie-logo">
                <img src="images/logo.png" alt="Cineflow">
                <span>CINEFLOW</span>
            </div>
            <nav class="header-nav">
                <a href="subscription.php" class="nav-link trial">7 дней за 0₽</a>
                <a href="promo.php" class="nav-link">Промокод</a>
                <a href="index.php" class="nav-link">Главная</a>
                <?php if ($currentUser): ?>
                    <a href="profile.php" class="nav-link profile-btn">
                        <img src="<?php echo htmlspecialchars($currentUser['avatar'] ?? 'icons/user.png'); ?>" alt="Профиль" style="width: 32px; height: 32px; border-radius: 50%;">
                    </a>
                <?php else: ?>
                    <button class="nav-link login-btn" id="loginBtn">Войти</button>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="movie-container">
        <a href="index.php" class="back-to-home">← На главную</a>
        
        <section class="movie-hero">
            <div class="movie-hero-content">
                <h1 class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></h1>
                
                <div class="movie-meta">
                    <span class="rating-badge"><?php echo $movie['rating']; ?></span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item"><?php echo $movie['year']; ?></span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item"><?php echo htmlspecialchars($movie['genre']); ?></span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item"><?php echo htmlspecialchars($movie['country']); ?></span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item age"><?php echo $movie['age_rating']; ?></span>
                </div>
                
                <p class="movie-description">
                    <?php echo htmlspecialchars($movie['description']); ?>
                </p>
                
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <button class="watch-btn" id="watchBtn" onclick="startWatching(<?php echo $movie['id']; ?>)">
                        <i class="fas fa-play"></i>
                        Смотреть
                    </button>
                    <?php if ($watchProgress > 0): ?>
                        <div style="margin-left: 20px;">
                            <span class="watch-status"><?php echo $watchStatus; ?></span>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: <?php echo $watchProgress; ?>%;"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="details-section">
            <h2 class="section-title">Описание</h2>
            
            <div class="details-tabs">
                <button class="detail-tab active" data-tab="description">Описание</button>
                <button class="detail-tab" data-tab="crew">Съемочная группа</button>
                <button class="detail-tab" data-tab="info">Информация</button>
            </div>
            
            <div class="tab-content">
                <div class="tab-pane active" id="description">
                    <p class="movie-full-description">
                        <?php echo nl2br(htmlspecialchars($movie['description'])); ?>
                    </p>
                </div>
                <div class="tab-pane" id="crew">
                    <p class="movie-full-description">
                        <strong>Режиссёр:</strong> <?php echo htmlspecialchars($movie['director']); ?><br>
                        <strong>В главных ролях:</strong> <?php echo htmlspecialchars($movie['cast']); ?>
                    </p>
                </div>
                <div class="tab-pane" id="info">
                    <p class="movie-full-description">
                        <strong>Год выпуска:</strong> <?php echo $movie['year']; ?><br>
                        <strong>Страна:</strong> <?php echo htmlspecialchars($movie['country']); ?><br>
                        <strong>Жанр:</strong> <?php echo htmlspecialchars($movie['genre']); ?><br>
                        <strong>Продолжительность:</strong> <?php echo $movie['duration']; ?><br>
                        <strong>Возрастное ограничение:</strong> <?php echo $movie['age_rating']; ?>
                    </p>
                </div>
            </div>
        </section>
    </main>

    <div class="auth-modal" id="authModal">
        <div class="auth-content">
            <button class="auth-close" id="closeAuth">&times;</button>
            <div class="auth-form active" id="loginForm">
                <div class="auth-header">
                    <div class="auth-logo">
                        <img src="images/logo.png" alt="Cineflow">
                        <span>CINEFLOW</span>
                    </div>
                    <h2>Вход</h2>
                </div>
                <form id="loginFormElement" onsubmit="return false;">
                    <div class="form-group">
                        <label for="email">Эл. почта</label>
                        <input type="email" id="email" placeholder="example@mail.ru" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Пароль</label>
                        <input type="password" id="password" placeholder="••••••••" required>
                    </div>
                    <div class="form-options">
                        <label class="checkbox">
                            <input type="checkbox">
                            <span>Запомнить меня</span>
                        </label>
                    </div>
                    <button type="submit" class="auth-btn" onclick="handleLogin()">Войти</button>
                    <div class="auth-links">
                        <a href="#" class="forgot-password">Забыли пароль?</a>
                        <p class="auth-switch">Нет аккаунта? <a href="#" id="showRegister">Зарегистрироваться</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="player-modal" id="playerModal">
        <div class="player-container">
            <div class="player-header">
                <button class="player-back-btn" id="closePlayer">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <span class="player-title"><?php echo htmlspecialchars($movie['title']); ?></span>
                <button class="player-menu-btn">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <div class="video-player">
                <div class="video-wrapper">
                    <video id="movieVideo" controls>
                        <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4" type="video/mp4">
                    </video>
                    <div class="custom-controls">
                        <div class="control-buttons">
                            <button class="ctrl-btn" id="rewindBtn">
                                <i class="fas fa-backward"></i>
                                <span class="ctrl-label">10с</span>
                            </button>
                            <button class="ctrl-btn play-btn" id="playPauseBtn">
                                <i class="fas fa-play"></i>
                            </button>
                            <button class="ctrl-btn" id="forwardBtn">
                                <i class="fas fa-forward"></i>
                                <span class="ctrl-label">10с</span>
                            </button>
                        </div>
                        <div class="progress-area">
                            <div class="progress-bar" id="progressBar">
                                <div class="progress-fill" id="progressFill"></div>
                            </div>
                            <div class="time-display">
                                <span id="currentTime">0:00</span> / 
                                <span id="totalTime"><?php echo $movie['duration']; ?></span>
                            </div>
                        </div>
                        <div class="additional-controls">
                            <button class="extra-ctrl-btn" id="volumeBtn">
                                <i class="fas fa-volume-up"></i>
                            </button>
                            <button class="extra-ctrl-btn" id="fullscreenBtn">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentUser = <?php echo json_encode($currentUser !== false); ?>;
        let movieId = <?php echo $movie['id']; ?>;
        let isFavorite = <?php echo $isFavorite ? 'true' : 'false'; ?>;
        
        if (isFavorite) {
            document.getElementById('favoriteBtn')?.classList.add('active');
        }
        
        function startWatching(id) {
            if (!currentUser) {
                document.getElementById('authModal').classList.add('active');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'add_to_history');
            formData.append('movie_id', id);
            formData.append('progress', 10);
            
            fetch('index.php', {
                method: 'POST',
                body: formData
            }).then(() => {
                document.getElementById('playerModal').classList.add('active');
            }).catch(() => {
                document.getElementById('playerModal').classList.add('active');
            });
        }
        
        function toggleFavorite(id) {
            if (!currentUser) {
                document.getElementById('authModal').classList.add('active');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'toggle_favorite');
            formData.append('movie_id', id);
            
            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const btn = document.getElementById('favoriteBtn');
                    if (data.is_favorite) {
                        btn.classList.add('active');
                        showToast('Добавлено в избранное ❤️');
                    } else {
                        btn.classList.remove('active');
                        showToast('Удалено из избранного 💔');
                    }
                }
            });
        }
        
        function handleLogin() {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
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
                if (data.success) {
                    currentUser = true;
                    document.getElementById('authModal').classList.remove('active');
                    location.reload();
                } else {
                    alert('Неверный email или пароль');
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
        
        document.getElementById('loginBtn')?.addEventListener('click', () => {
            document.getElementById('authModal').classList.add('active');
        });
        
        document.getElementById('closeAuth')?.addEventListener('click', () => {
            document.getElementById('authModal').classList.remove('active');
        });
        
        document.getElementById('showRegister')?.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.href = 'index.php';
        });
        
        document.querySelectorAll('.detail-tab').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.detail-tab').forEach(b => b.classList.remove('active'));
                button.classList.add('active');
                document.querySelectorAll('.tab-pane').forEach(panel => panel.classList.remove('active'));
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        document.getElementById('closePlayer')?.addEventListener('click', () => {
            document.getElementById('playerModal').classList.remove('active');
        });
        
        const video = document.getElementById('movieVideo');
        if (video) {
            document.getElementById('playPauseBtn')?.addEventListener('click', () => {
                if (video.paused) {
                    video.play();
                    document.getElementById('playPauseBtn').innerHTML = '<i class="fas fa-pause"></i>';
                } else {
                    video.pause();
                    document.getElementById('playPauseBtn').innerHTML = '<i class="fas fa-play"></i>';
                }
            });
            
            document.getElementById('rewindBtn')?.addEventListener('click', () => {
                video.currentTime = Math.max(0, video.currentTime - 10);
            });
            
            document.getElementById('forwardBtn')?.addEventListener('click', () => {
                video.currentTime = Math.min(video.duration, video.currentTime + 10);
            });
            
            document.getElementById('volumeBtn')?.addEventListener('click', () => {
                video.muted = !video.muted;
                document.getElementById('volumeBtn').innerHTML = video.muted ? '<i class="fas fa-volume-mute"></i>' : '<i class="fas fa-volume-up"></i>';
            });
            
            document.getElementById('fullscreenBtn')?.addEventListener('click', () => {
                if (video.requestFullscreen) {
                    video.requestFullscreen();
                }
            });
            
            video.addEventListener('timeupdate', () => {
                const current = video.currentTime;
                const duration = video.duration;
                if (duration > 0) {
                    const progress = (current / duration) * 100;
                    const fill = document.getElementById('progressFill');
                    if (fill) fill.style.width = progress + '%';
                    const mins = Math.floor(current / 60);
                    const secs = Math.floor(current % 60);
                    const currentTimeSpan = document.getElementById('currentTime');
                    if (currentTimeSpan) currentTimeSpan.textContent = mins + ':' + (secs < 10 ? '0' : '') + secs;
                }
            });
        }
    </script>
</body>
</html>