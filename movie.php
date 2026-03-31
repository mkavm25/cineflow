<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аватар: Легенда об Аанге - Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="movie.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="movie-background">
        <img src="images/avatar-poster.jpg" alt="Аватар: Легенда об Аанге">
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
                <button class="nav-link login-btn" id="loginBtn">Войти</button>
            </nav>
        </div>
    </header>

    <main class="movie-container">
        <section class="movie-hero">
            <div class="movie-hero-content">
                <h1 class="movie-title">АВАТАР: ЛЕГЕНДА ОБ ААНГЕ</h1>
                
                <div class="movie-meta">
                    <span class="rating-badge">7.9</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">2024</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">Фэнтези</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">США</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item age">16+</span>
                </div>
                
                <p class="movie-description">
                    Чтобы спасти мир от разрушительной войны, мальчик по имени Аанг должен справиться с четырьмя стихиями и вступить в схватку с безжалостным противником, который пытается его остановить.
                </p>
                
                <button class="watch-btn" id="watchBtn">
                    <i class="fas fa-play"></i>
                    Смотреть
                </button>
            </div>
        </section>

        <section class="trailer-section">
            <h2 class="section-title">Трейлер</h2>
            <div class="seasons-tabs">
                <button class="season-tab active">1 сезон</button>
                <button class="season-tab">2 сезон</button>
                <button class="season-tab">3 сезон</button>
                <button class="season-tab">4 сезон</button>
            </div>
        </section>

        <section class="episodes-section">
            <div class="episode-item">
                <div class="episode-info">
                    <span class="episode-number">1 серия</span>
                    <span class="episode-status">Просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
            
            <div class="episode-item">
                <div class="episode-info">
                    <span class="episode-number">2 серия</span>
                    <span class="episode-status">Просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
            
            <div class="episode-item current">
                <div class="episode-info">
                    <span class="episode-number">3 серия</span>
                    <span class="episode-status">Просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
        </section>

        <section class="details-section">
            <h2 class="section-title">Описание</h2>
            
            <div class="details-tabs">
                <button class="detail-tab active">Описание</button>
                <button class="detail-tab">Съемочная группа</button>
                <button class="detail-tab">Информация</button>
            </div>
            
            <div class="details-content">
                <p class="movie-full-description">
                    Прекрасная планета Пандорра по-прежнему похожа на рай, где нашел себе приют бывший солдат Салли. Подрастают дети его нового народа, они играют на морских рифах и в подводных цирксах. Кроме подростков на Пандорре растет и земной ребенок Джек Чемплоон. Воскресают те, кто умер в былых сражениях: героиня Сигурии Уилвер и эволюции поклонник. Наконец, и земные корпорации снова предъявляют свои права на богатства Пандорры. Независимость фантастического первобытного рая придется отстаивать всем, кто ее населяет.
                </p>
            </div>
        </section>

        <section class="reviews-section">
            <h2 class="section-title">Отзывы</h2>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">Н</div>
                        <div class="author-info">
                            <h4>Николай</h4>
                            <span class="review-date">10 Мая 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Как по мне, обсуждать качество сериала довольно глупо. Субъективно для меня – оно очевидно плохого уровня.</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">Н</div>
                        <div class="author-info">
                            <h4>Николай</h4>
                            <span class="review-date">10 Мая 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Как по мне, обсуждать качество сериала довольно глупо. Субъективно для меня – оно очевидно плохого уровня.</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">Н</div>
                        <div class="author-info">
                            <h4>Николай</h4>
                            <span class="review-date">10 Мая 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Как по мне, обсуждать качество сериала довольно глупо. Субъективно для меня – оно очевидно плохого уровня.</p>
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
                
                <form class="auth-form-content">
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
                    
                    <button type="submit" class="auth-btn">Войти</button>
                    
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
                <span class="player-title">Аватар: Легенда об Аанге</span>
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
                                <i class="fas fa-pause"></i>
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
                                <span id="totalTime">43:54</span>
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
                
                <div class="pause-overlay" id="pauseOverlay">
                    <div class="pause-content">
                        <div class="pause-poster">
                            <img src="images/avatar-poster.jpg" alt="Постер">
                        </div>
                        <div class="pause-info">
                            <h3>АВАТАР: ЛЕГЕНДА ОБ ААНГЕ</h3>
                            <p class="pause-meta">2024 • Фэнтези • США • 16+</p>
                            <p class="pause-description">Эпизод 1 • Прогресс: <span id="pauseProgress">45%</span></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="player-info">
                <h3 class="episode-title">1 серия • Мальчик в айсберге</h3>
                <div class="player-actions">
                    <button class="player-action-btn" id="prevEpisode">
                        <i class="fas fa-step-backward"></i>
                        Предыдущая
                    </button>
                    <button class="player-action-btn" id="nextEpisode">
                        Следующая
                        <i class="fas fa-step-forward"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="movie.js"></script>
</body>
</html>