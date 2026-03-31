<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riverdale - Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="movie.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="movie-background">
        <img src="images/riverdale.jpg" alt="Riverdale">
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
                <a href="profile.php" class="nav-link profile-btn">
                    <img src="icons/user.png" alt="Профиль">
                </a>
            </nav>
        </div>
    </header>

    <main class="movie-container">
        <section class="movie-hero">
            <div class="movie-hero-content">
                <h1 class="movie-title">RIVERDALE</h1>
                
                <div class="movie-meta">
                    <span class="rating-badge">7.9</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">2025</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">Детектив</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item">США</span>
                    <span class="meta-divider">-</span>
                    <span class="meta-item age">16+</span>
                </div>
                
                <p class="movie-description">
                    Сериал расскажет о жизни и приключениях жизнерадостного и никогда не унывающего подростка Арчи Эндрюса, а также Бэтти Купер, Вероники Лодж и их друзей из Ривердэйла. Действие разворачивается в современном мире, а главные герои решают исследовать сокрытую от посторонних сторону жизни маленького мирного городка со всеми его странностями и тёмными тайнами, прячущимися за праздничным фасадом.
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
                    <span class="episode-status">Не просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
            
            <div class="episode-item">
                <div class="episode-info">
                    <span class="episode-number">2 серия</span>
                    <span class="episode-status">Не просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
            
            <div class="episode-item">
                <div class="episode-info">
                    <span class="episode-number">3 серия</span>
                    <span class="episode-status">Не просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
            
            <div class="episode-item">
                <div class="episode-info">
                    <span class="episode-number">4 серия</span>
                    <span class="episode-status">Не просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
            </div>
            
            <div class="episode-item">
                <div class="episode-info">
                    <span class="episode-number">5 серия</span>
                    <span class="episode-status">Не просмотрено</span>
                </div>
                <div class="episode-duration">43:54</div>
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
                        Riverdale — это современная интерпретация классических комиксов Арчи. Действие разворачивается в маленьком городке Ривердейл, который кажется идеальным местом для жизни. Но после загадочной смерти местного подростка Джейсона Блоссома, спокойная жизнь города рушится. Арчи Эндрюс, Джагхед Джонс, Вероника Лодж и Бетти Купер пытаются раскрыть тайну убийства, которое потрясло весь город. По мере расследования они узнают, что Ривердейл хранит множество мрачных секретов, а их дружба и любовь будут подвергнуты серьезным испытаниям.
                    </p>
                </div>
                <div class="tab-pane" id="crew">
                    <p class="movie-full-description">
                        <strong>Режиссёр:</strong> Роберто Агирре-Сакаса<br>
                        <strong>Сценарист:</strong> Роберто Агирре-Сакаса, Грег Берланти<br>
                        <strong>Продюсер:</strong> Джон Голдуотер<br>
                        <strong>В главных ролях:</strong> Кей Джей Апа, Лили Рейнхарт, Камила Мендес, Коул Спроус, Мэдхен Амик, Люк Перри
                    </p>
                </div>
                <div class="tab-pane" id="info">
                    <p class="movie-full-description">
                        <strong>Год выпуска:</strong> 2017-2023<br>
                        <strong>Страна:</strong> США<br>
                        <strong>Жанр:</strong> Детектив, Драма, Триллер<br>
                        <strong>Количество сезонов:</strong> 7<br>
                        <strong>Количество серий:</strong> 137<br>
                        <strong>Возрастное ограничение:</strong> 16+<br>
                        <strong>Слоган:</strong> «В Ривердейле все не так, как кажется»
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
                            <span class="review-date">15 марта 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Лучший сериал, который я смотрела! Атмосфера, актеры, сюжет — всё на высоте. Особенно понравилась игра Коула Спроуса в роли Джагхеда. Очень жаль, что сериал закончился.</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">М</div>
                        <div class="author-info">
                            <h4>Максим</h4>
                            <span class="review-date">10 марта 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Сериал начался как типичная подростковая драма, но с каждым сезоном становился всё мрачнее и интереснее. Первые сезоны — это шедевр. Рекомендую всем фанатам детективов!</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
            
            <div class="review-item">
                <div class="review-header">
                    <div class="review-author">
                        <div class="author-avatar">Е</div>
                        <div class="author-info">
                            <h4>Екатерина</h4>
                            <span class="review-date">5 марта 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="review-content">
                    <p>Химия между Арчи и Вероникой, Бетти и Джагхедом — это невероятно! Сценаристы проделали огромную работу. Один из лучших сериалов последних лет. Обязательно к просмотру!</p>
                    <button class="read-more-btn">Читать дальше</button>
                </div>
            </div>
        </section>
    </main>

    <div class="player-modal" id="playerModal">
        <div class="player-container">
            <div class="player-header">
                <button class="player-back-btn" id="closePlayer">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <span class="player-title">Riverdale - 1 сезон 1 серия</span>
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
                            <img src="images/riverdale.jpg" alt="Постер">
                        </div>
                        <div class="pause-info">
                            <h3>RIVERDALE</h3>
                            <p class="pause-meta">2025 • Детектив • США • 16+</p>
                            <p class="pause-description">1 сезон 1 серия • Прогресс: <span id="pauseProgress">0%</span></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="player-info">
                <h3 class="episode-title">1 сезон • 1 серия • Река тайн</h3>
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
    <script>
        const watchBtn = document.getElementById('watchBtn');
        const playerModal = document.getElementById('playerModal');
        const closePlayer = document.getElementById('closePlayer');
        const video = document.getElementById('movieVideo');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const rewindBtn = document.getElementById('rewindBtn');
        const forwardBtn = document.getElementById('forwardBtn');
        const progressBar = document.getElementById('progressBar');
        const progressFill = document.getElementById('progressFill');
        const currentTimeEl = document.getElementById('currentTime');
        const totalTimeEl = document.getElementById('totalTime');
        const pauseOverlay = document.getElementById('pauseOverlay');
        const pauseProgress = document.getElementById('pauseProgress');
        const volumeBtn = document.getElementById('volumeBtn');
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        
        watchBtn.addEventListener('click', () => {
            playerModal.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                video.play().catch(e => console.log('Автозапуск заблокирован'));
                updatePlayPauseIcon();
                pauseOverlay.style.display = 'none';
            }, 300);
        });
        
        closePlayer.addEventListener('click', () => {
            playerModal.classList.remove('active');
            document.body.style.overflow = 'auto';
            video.pause();
            updatePlayPauseIcon();
        });
        
        playPauseBtn.addEventListener('click', () => {
            if (video.paused) {
                video.play();
                pauseOverlay.style.display = 'none';
            } else {
                video.pause();
                pauseOverlay.style.display = 'flex';
                updatePauseOverlay();
            }
            updatePlayPauseIcon();
        });
        
        rewindBtn.addEventListener('click', () => {
            video.currentTime = Math.max(0, video.currentTime - 10);
            updateProgress();
        });
        
        forwardBtn.addEventListener('click', () => {
            video.currentTime = Math.min(video.duration, video.currentTime + 10);
            updateProgress();
        });
        
        function updatePlayPauseIcon() {
            const icon = playPauseBtn.querySelector('i');
            if (video.paused) {
                icon.className = 'fas fa-play';
            } else {
                icon.className = 'fas fa-pause';
            }
        }
        
        video.addEventListener('timeupdate', () => {
            updateProgress();
        });
        
        video.addEventListener('loadedmetadata', () => {
            totalTimeEl.textContent = formatTime(video.duration);
            updateProgress();
        });
        
        function updateProgress() {
            const current = video.currentTime;
            const duration = video.duration;
            
            if (duration > 0) {
                const progress = (current / duration) * 100;
                progressFill.style.width = `${progress}%`;
                currentTimeEl.textContent = formatTime(current);
                
                if (video.paused && pauseOverlay.style.display === 'flex') {
                    updatePauseOverlay();
                }
            }
        }
        
        function updatePauseOverlay() {
            const duration = video.duration;
            if (duration > 0) {
                const progress = (video.currentTime / duration) * 100;
                if (pauseProgress) {
                    pauseProgress.textContent = `${Math.round(progress)}%`;
                }
            }
        }
        
        progressBar.addEventListener('click', (e) => {
            const rect = progressBar.getBoundingClientRect();
            const pos = (e.clientX - rect.left) / rect.width;
            video.currentTime = pos * video.duration;
            updateProgress();
        });
        
        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }
        
        let isMuted = false;
        volumeBtn.addEventListener('click', () => {
            isMuted = !isMuted;
            video.muted = isMuted;
            volumeBtn.querySelector('i').className = isMuted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
        });
        
        fullscreenBtn.addEventListener('click', () => {
            const videoContainer = document.querySelector('.video-wrapper');
            if (!document.fullscreenElement) {
                if (videoContainer.requestFullscreen) {
                    videoContainer.requestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        });
        
        document.getElementById('prevEpisode')?.addEventListener('click', () => {
            alert('Предыдущая серия');
        });
        
        document.getElementById('nextEpisode')?.addEventListener('click', () => {
            alert('Следующая серия');
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (playerModal.classList.contains('active')) {
                    if (document.fullscreenElement) {
                        if (document.exitFullscreen) document.exitFullscreen();
                    } else {
                        closePlayer.click();
                    }
                }
            }
            if (e.key === ' ' && playerModal.classList.contains('active')) {
                e.preventDefault();
                playPauseBtn.click();
            }
            if (playerModal.classList.contains('active')) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    video.currentTime = Math.max(0, video.currentTime - 10);
                }
                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    video.currentTime = Math.min(video.duration, video.currentTime + 10);
                }
            }
        });
        
        let controlsTimeout;
        const customControls = document.querySelector('.custom-controls');
        const videoWrapper = document.querySelector('.video-wrapper');
        
        if (videoWrapper && customControls) {
            videoWrapper.addEventListener('mousemove', () => {
                customControls.style.opacity = '1';
                clearTimeout(controlsTimeout);
                if (!video.paused) {
                    controlsTimeout = setTimeout(() => {
                        customControls.style.opacity = '0';
                    }, 3000);
                }
            });
            
            video.addEventListener('pause', () => {
                customControls.style.opacity = '1';
                clearTimeout(controlsTimeout);
            });
            
            videoWrapper.addEventListener('mouseenter', () => {
                customControls.style.opacity = '1';
            });
        }
        
        document.addEventListener('fullscreenchange', updateFullscreenButton);
        document.addEventListener('webkitfullscreenchange', updateFullscreenButton);
        
        function updateFullscreenButton() {
            const icon = fullscreenBtn.querySelector('i');
            if (document.fullscreenElement) {
                icon.className = 'fas fa-compress';
            } else {
                icon.className = 'fas fa-expand';
            }
        }
        
        if (video) {
            video.volume = 0.7;
            video.controls = false;
        }
        
        pauseOverlay.style.display = 'none';
    </script>
</body>
</html>