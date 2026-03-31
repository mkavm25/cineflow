<?php session_start(); ?>
<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Моё прекрасное несчастье - Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="movie.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="movie-background">
        <img src="images/top1-bg.jpg" alt="Моё прекрасное несчастье">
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
                <h1 class="movie-title">МОЁ ПРЕКРАСНОЕ НЕСЧАСТЬЕ</h1>
                
                <div class="movie-meta">
                    <span class="rating-badge">8.4</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">2024</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">Мелодрама</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">США</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item age">16+</span>
                </div>
                
                <p class="movie-description">
                    Элли и Крейг влюбляются друг в друга с первого взгляда. Но их идиллия рушится, когда семейные тайны и прошлое начинают влиять на их будущее. Смогут ли они сохранить любовь, несмотря на все преграды?
                </p>
                
                <button class="watch-btn" id="watchBtn" onclick="startWatching(10)">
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
                <div class="episode-duration">1 ч 56 мин</div>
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
                        Элли — девушка из богатой семьи, привыкшая к роскоши и идеальной жизни. Крейг — простой парень, который работает в автомастерской. Их встреча случайна, но искра между ними вспыхивает мгновенно. Они начинают встречаться, но вскоре выясняется, что у каждого есть свои секреты. Элли скрывает, что её семья на грани банкротства, а Крейг — что он на самом деле наследник многомиллионной компании. Когда правда выходит наружу, их отношения проходят проверку на прочность. Смогут ли они быть вместе, когда всё, что их объединяло, оказывается ложью?
                    </p>
                </div>
                <div class="tab-pane" id="crew">
                    <p class="movie-full-description">
                        <strong>Режиссёр:</strong> Джейсон Мур<br>
                        <strong>Сценарист:</strong> Эмили Халперн<br>
                        <strong>Продюсер:</strong> Джон Бек<br>
                        <strong>В главных ролях:</strong> Джозефина Лэнгфорд, Хиро Файнс-Тиффин, Луиза Ломбард
                    </p>
                </div>
                <div class="tab-pane" id="info">
                    <p class="movie-full-description">
                        <strong>Год выпуска:</strong> 2024<br>
                        <strong>Страна:</strong> США<br>
                        <strong>Жанр:</strong> Мелодрама, Драма<br>
                        <strong>Продолжительность:</strong> 1 час 56 минут<br>
                        <strong>Возрастное ограничение:</strong> 16+<br>
                        <strong>Слоган:</strong> «Любовь не знает границ»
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
                            <h4>Анна</h4>
                            <span class="review-date">15 февраля 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Очень трогательная история любви! Джозефина и Хиро невероятно красивая пара. Фильм заставил меня плакать и смеяться одновременно. Обязательно к просмотру!</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">Д</div>
                        <div class="author-info">
                            <h4>Дмитрий</h4>
                            <span class="review-date">10 февраля 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Неожиданно глубокий фильм для мелодрамы. Хорошая игра актеров, красивые съемки. Советую всем любителям романтических историй.</p>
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
                <span class="player-title">Моё прекрасное несчастье</span>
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
                                <span id="totalTime">1:56:00</span>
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