// Элементы
const watchBtn = document.getElementById('watchBtn');
const playerModal = document.querySelector('.player-modal');
const closePlayer = document.getElementById('closePlayer');
const loginBtn = document.getElementById('loginBtn');
const authModal = document.querySelector('.auth-modal');
const closeAuth = document.getElementById('closeAuth');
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
const prevEpisodeBtn = document.getElementById('prevEpisode');
const nextEpisodeBtn = document.getElementById('nextEpisode');

// Открытие плеера
watchBtn.addEventListener('click', () => {
    playerModal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Устанавливаем видео на весь контейнер
    video.style.width = '100%';
    video.style.height = '100%';
    video.style.objectFit = 'contain';
    
    // Запуск видео
    setTimeout(() => {
        video.play().catch(e => console.log('Автозапуск заблокирован: ' + e.message));
        updatePlayPauseIcon();
        pauseOverlay.style.display = 'none'; // Скрываем инфо при запуске
    }, 300);
});

// Закрытие плеера
closePlayer.addEventListener('click', () => {
    playerModal.classList.remove('active');
    document.body.style.overflow = 'auto';
    video.pause();
    updatePlayPauseIcon();
});

// Авторизация
loginBtn.addEventListener('click', () => {
    authModal.classList.add('active');
    document.body.style.overflow = 'hidden';
});

closeAuth.addEventListener('click', () => {
    authModal.classList.remove('active');
    document.body.style.overflow = 'auto';
});

// Закрытие по клику вне
authModal.addEventListener('click', (e) => {
    if (e.target === authModal) {
        closeAuth.click();
    }
});

// Управление видео
playPauseBtn.addEventListener('click', () => {
    if (video.paused) {
        video.play();
        pauseOverlay.style.display = 'none'; // Скрываем инфо при воспроизведении
    } else {
        video.pause();
        pauseOverlay.style.display = 'flex'; // ПОКАЗЫВАЕМ ИНФО ПРИ ПАУЗЕ
        updatePauseOverlay();
    }
    updatePlayPauseIcon();
});

// Перемотка назад на 10 секунд
rewindBtn.addEventListener('click', () => {
    video.currentTime = Math.max(0, video.currentTime - 10);
    updateProgress();
});

// Перемотка вперед на 10 секунд
forwardBtn.addEventListener('click', () => {
    video.currentTime = Math.min(video.duration, video.currentTime + 10);
    updateProgress();
});

// Обновление иконки Play/Pause
function updatePlayPauseIcon() {
    const icon = playPauseBtn.querySelector('i');
    if (video.paused) {
        icon.className = 'fas fa-play';
    } else {
        icon.className = 'fas fa-pause';
    }
}

// Прогресс бар
video.addEventListener('timeupdate', () => {
    updateProgress();
});

// Загрузка метаданных
video.addEventListener('loadedmetadata', () => {
    totalTimeEl.textContent = formatTime(video.duration);
    updateProgress();
});

// Обновление прогресса
function updateProgress() {
    const current = video.currentTime;
    const duration = video.duration;
    
    if (duration > 0) {
        const progress = (current / duration) * 100;
        progressFill.style.width = `${progress}%`;
        
        // Обновление времени
        currentTimeEl.textContent = formatTime(current);
        
        // Обновление оверлея при паузе
        if (video.paused && pauseOverlay.style.display === 'flex') {
            updatePauseOverlay();
        }
    }
}

// Обновление оверлея при паузе
function updatePauseOverlay() {
    const duration = video.duration;
    if (duration > 0) {
        const progress = (video.currentTime / duration) * 100;
        if (pauseProgress) {
            pauseProgress.textContent = `${Math.round(progress)}%`;
        }
    }
}

// Клик по прогресс бару для перемотки
progressBar.addEventListener('click', (e) => {
    const rect = progressBar.getBoundingClientRect();
    const pos = (e.clientX - rect.left) / rect.width;
    video.currentTime = pos * video.duration;
    updateProgress();
});

// Форматирование времени (минуты:секунды)
function formatTime(seconds) {
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
}

// Громкость
let isMuted = false;
volumeBtn.addEventListener('click', () => {
    isMuted = !isMuted;
    video.muted = isMuted;
    volumeBtn.querySelector('i').className = isMuted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
});

// Полноэкранный режим - ТОЛЬКО ДЛЯ ВИДЕО
fullscreenBtn.addEventListener('click', () => {
    const videoContainer = document.querySelector('.video-wrapper');
    
    if (!document.fullscreenElement) {
        // Входим в полноэкранный режим
        if (videoContainer.requestFullscreen) {
            videoContainer.requestFullscreen();
        } else if (videoContainer.webkitRequestFullscreen) {
            videoContainer.webkitRequestFullscreen();
        } else if (videoContainer.mozRequestFullScreen) {
            videoContainer.mozRequestFullScreen();
        } else if (videoContainer.msRequestFullscreen) {
            videoContainer.msRequestFullscreen();
        }
    } else {
        // Выходим из полноэкранного режима
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
    }
});

// Переключение эпизодов
prevEpisodeBtn.addEventListener('click', () => {
    alert('Переход к предыдущей серии');
    // Здесь можно добавить логику переключения
});

nextEpisodeBtn.addEventListener('click', () => {
    alert('Переход к следующей серии');
    // Здесь можно добавить логику переключения
});

// Закрытие по Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        if (playerModal.classList.contains('active')) {
            // Если в полноэкранном режиме - сначала выходим
            if (document.fullscreenElement) {
                if (document.exitFullscreen) document.exitFullscreen();
            } else {
                closePlayer.click();
            }
        }
        if (authModal.classList.contains('active')) {
            closeAuth.click();
        }
    }
    
    // Управление пробелом (Play/Pause)
    if (e.key === ' ' && playerModal.classList.contains('active')) {
        e.preventDefault();
        playPauseBtn.click();
    }
    
    // Стрелки для перемотки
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

// Автоматическое скрытие контролов
let controlsTimeout;
const customControls = document.querySelector('.custom-controls');
const videoWrapper = document.querySelector('.video-wrapper');

// Показываем контролы при наведении
if (videoWrapper && customControls) {
    videoWrapper.addEventListener('mousemove', () => {
        customControls.style.opacity = '1';
        clearTimeout(controlsTimeout);
        
        // Скрываем через 3 секунды если видео играет
        if (!video.paused) {
            controlsTimeout = setTimeout(() => {
                customControls.style.opacity = '0';
            }, 3000);
        }
    });
    
    // Показываем контролы при паузе
    video.addEventListener('pause', () => {
        customControls.style.opacity = '1';
        clearTimeout(controlsTimeout);
    });
    
    // Показываем контролы при начале
    videoWrapper.addEventListener('mouseenter', () => {
        customControls.style.opacity = '1';
    });
}

// Обработка полноэкранного режима
document.addEventListener('fullscreenchange', updateFullscreenButton);
document.addEventListener('webkitfullscreenchange', updateFullscreenButton);
document.addEventListener('mozfullscreenchange', updateFullscreenButton);
document.addEventListener('MSFullscreenChange', updateFullscreenButton);

function updateFullscreenButton() {
    const icon = fullscreenBtn.querySelector('i');
    if (document.fullscreenElement) {
        icon.className = 'fas fa-compress'; // Иконка "свернуть"
    } else {
        icon.className = 'fas fa-expand'; // Иконка "развернуть"
    }
}

// Инициализация
document.addEventListener('DOMContentLoaded', () => {
    console.log('Плеер загружен');
    
    if (video) {
        video.volume = 0.7;
        video.controls = false; // Отключаем стандартные контролы
        
        // Устанавливаем начальное время
        setTimeout(() => {
            if (video.duration) {
                totalTimeEl.textContent = formatTime(video.duration);
            }
        }, 500);
    }
    
    // Инициализируем оверлей паузы
    pauseOverlay.style.display = 'none';
    
    // Инициализируем громкость
    const volumeIcon = volumeBtn.querySelector('i');
    volumeIcon.className = video.muted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
});
document.addEventListener('DOMContentLoaded', function() {
    // Ждем загрузки видео
    setTimeout(function() {
        const customControls = document.querySelector('.custom-controls');
        if (customControls) {
            // Прижимаем к самому низу
            customControls.style.bottom = '0';
            customControls.style.paddingBottom = '15px';
            
            // Делаем видео выше
            const videoWrapper = document.querySelector('.video-wrapper');
            if (videoWrapper) {
                videoWrapper.style.height = 'calc(100vh - 150px)';
            }
        }
    }, 100);
});

// Также добавляем при открытии плеера
watchBtn.addEventListener('click', function() {
    setTimeout(function() {
        const customControls = document.querySelector('.custom-controls');
        if (customControls) {
            customControls.style.bottom = '0';
            customControls.style.paddingBottom = '20px';
        }
        
        // Растягиваем видео на максимум
        const video = document.getElementById('movieVideo');
        if (video) {
            video.style.height = 'calc(100vh - 180px)';
            video.style.objectFit = 'cover';
        }
    }, 50);
});