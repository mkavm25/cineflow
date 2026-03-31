<?php session_start(); ?>
<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Джон Уик 4 - Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="movie.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="movie-background">
        <img src="images/top3-bg.jpg" alt="Джон Уик 4">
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
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="nav-link profile-btn">
                        <img src="icons/user.png" alt="Профиль">
                    </a>
                <?php else: ?>
                    <button class="nav-link login-btn" id="loginBtn">Войти</button>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="movie-container">
        <section class="movie-hero">
            <div class="movie-hero-content">
                <h1 class="movie-title">ДЖОН УИК 4</h1>
                
                <div class="movie-meta">
                    <span class="rating-badge">9.2</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">2023</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">Боевик</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">США</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item age">18+</span>
                </div>
                
                <p class="movie-description">
                    Джон Уик продолжает свою войну против Правления Клана. На кону его жизнь и свобода. Новые враги, новые союзники и эпическая битва, которая решит всё.
                </p>
                
                <button class="watch-btn" id="watchBtn" onclick="startWatching(12)">
                    <i class="fas fa-play"></i>
                    Смотреть
                </button>
            </div>
        </section>

        <section class="trailer-section">
            <h2 class="section-title">Трейлер</h2>
            <div class="seasons-tabs">
                <button class="season-tab active">Фильм</button>
            </div>
        </section>

        <section class="episodes-section">
            <div class="episode-item current">
                <div class="episode-info">
                    <span class="episode-number">1 часть</span>
                    <span class="episode-status" id="watchStatus">Не просмотрено</span>
                </div>
                <div class="episode-duration">2 ч 49 мин</div>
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
                        Джон Уик объявлен вне закона. За его голову назначена огромная награда, и каждый убийца в мире охотится на него. Но Джон не собирается сдаваться. Он отправляется в Нью-Йорк, чтобы найти способ уничтожить Правление Клана раз и навсегда. На его пути встают новые могущественные враги, но и появляются неожиданные союзники. Эпическая битва на ступенях Сакре-Кёр в Париже станет финальной точкой в этой войне. Кто выживет? И какой ценой Джон Уик заплатит за свою свободу?
                    </p>
                </div>
                <div class="tab-pane" id="crew">
                    <p class="movie-full-description">
                        <strong>Режиссёр:</strong> Чад Стахелски<br>
                        <strong>Сценарист:</strong> Шэй Хаттен, Майкл Финч<br>
                        <strong>Продюсер:</strong> Бэзил Иваник, Эрика Ли<br>
                        <strong>В главных ролях:</strong> Киану Ривз, Донни Йен, Билл Скарсгард, Лоренс Фишберн, Хироюки Санада
                    </p>
                </div>
                <div class="tab-pane" id="info">
                    <p class="movie-full-description">
                        <strong>Год выпуска:</strong> 2023<br>
                        <strong>Страна:</strong> США<br>
                        <strong>Жанр:</strong> Боевик, Триллер, Криминал<br>
                        <strong>Продолжительность:</strong> 2 часа 49 минут<br>
                        <strong>Возрастное ограничение:</strong> 18+<br>
                        <strong>Бюджет:</strong> $100 млн
                    </p>
                </div>
            </div>
        </section>

        <section class="reviews-section">
            <h2 class="section-title">Отзывы</h2>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">А</div>
                        <div class="author-info">
                            <h4>Алексей</h4>
                            <span class="review-date">25 марта 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Лучший боевик десятилетия! Киану Ривз снова в ударе. Экшн-сцены невероятные, особенно битва в Париже. Донни Йен — просто бог. Обязательно к просмотру на большом экране!</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">С</div>
                        <div class="author-info">
                            <h4>Сергей</h4>
                            <span class="review-date">20 марта 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Это шедевр. Каждая сцена продумана до мелочей. Хореография боев на высшем уровне. Финал заставил меня прослезиться. Джон Уик — легенда. Спасибо Киану!</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">М</div>
                        <div class="author-info">
                            <h4>Мария</h4>
                            <span class="review-date">18 марта 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Даже если вы не фанат боевиков — посмотрите! Это киноискусство. Визуал, музыка, актерская игра — всё на высоте. Донни Йен и Хироюки Санада украли фильм.</p>
                    <button class="read-more-btn">Читать дальше</button>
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
                <span class="player-title">Джон Уик 4</span>
                <button class="player-menu-btn">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <div class="video-player">
                <div class="video-wrapper">
                    <video id="movieVideo" controls>
                        <source src="<iframe src='https://my.mail.ru/video/embed/8171544768086540605' width='626' height='367' frameborder='0' scrolling='no' webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>" type="video/mp4">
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
                                <span id="totalTime">2:49:00</span>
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

    <script src="movie.js"></script>
    <script>
        let currentUser = <?php echo json_encode(isset($_SESSION['user_id']) ? true : false); ?>;
        
        function startWatching(movieId) {
            if (!currentUser) {
                document.getElementById('authModal').classList.add('active');
                return;
            }
            document.getElementById('watchStatus').textContent = 'Просмотрено';
            document.getElementById('watchStatus').style.color = '#4CAF50';
            document.getElementById('playerModal').classList.add('active');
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
    </script>
</body>
</html>