<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>На грани — Cineflow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 40px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo img {
      height: 28px;
    }

    .logo-text {
      font-size: 20px;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 30px;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
    }

    .back-link {
      color: #7c4dff !important;
    }

    .movie-container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .movie-header {
      display: grid;
      grid-template-columns: 300px 1fr;
      gap: 40px;
      margin-bottom: 40px;
    }

    .movie-poster {
      width: 100%;
      border-radius: 16px;
      overflow: hidden;
    }

    .movie-poster img {
      width: 100%;
      height: auto;
      display: block;
    }

    .movie-info h1 {
      font-size: 48px;
      margin-bottom: 20px;
    }

    .movie-meta {
      display: flex;
      gap: 20px;
      color: #aaa;
      margin-bottom: 20px;
    }

    .movie-rating {
      display: inline-block;
      padding: 4px 12px;
      background: #7c4dff;
      border-radius: 20px;
      color: #fff;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .movie-description {
      font-size: 18px;
      line-height: 1.6;
      color: #ddd;
      margin-bottom: 30px;
    }

    .movie-details {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin-bottom: 30px;
    }

    .detail-item {
      padding: 16px;
      background: rgba(255, 255, 255, 0.03);
      border-radius: 12px;
    }

    .detail-label {
      color: #aaa;
      font-size: 14px;
      margin-bottom: 4px;
    }

    .detail-value {
      font-size: 18px;
      font-weight: 600;
    }

    .movie-buttons {
      display: flex;
      gap: 16px;
    }

    .watch-btn {
      padding: 16px 40px;
      background: #7c4dff;
      border: none;
      border-radius: 12px;
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }

    .watch-btn:hover {
      background: #6a3be0;
    }

    .favorite-btn {
      padding: 16px 24px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .favorite-btn img {
      width: 20px;
      height: 20px;
      filter: invert(1);
    }

    .favorite-btn.active {
      background: rgba(255, 71, 87, 0.15);
      border-color: #ff4757;
      color: #ff4757;
    }

    .favorite-btn.active img {
      filter: invert(0.5) sepia(1) saturate(5) hue-rotate(315deg);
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

    @media (max-width: 768px) {
      .movie-header {
        grid-template-columns: 1fr;
      }
      
      .movie-poster {
        max-width: 300px;
        margin: 0 auto;
      }
      
      .movie-info h1 {
        font-size: 36px;
      }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="logo">
      <img src="images/logo.png" alt="Cineflow">
      <span class="logo-text">CINEFLOW</span>
    </div>
    <div class="nav-links">
      <a href="index.php" class="back-link">← На главную</a>
    </div>
  </header>

  <div class="movie-container">
    <div class="movie-header">
      <div class="movie-poster">
        <img src="images/poster1.jpg" alt="На грани">
      </div>
      <div class="movie-info">
        <h1>На грани</h1>
        <div class="movie-meta">
          <span>2025</span>
          <span>Триллер</span>
          <span>США</span>
          <span>16+</span>
        </div>
        <div class="movie-rating">8.9</div>
        <p class="movie-description">
          Спецагент Джон Блэк оказывается на грани между законом и моралью, 
          когда его семью берут в заложники. Чтобы спасти их, он должен выполнить 
          невозможное задание, которое изменит всё.
        </p>
        
        <div class="movie-details">
          <div class="detail-item">
            <div class="detail-label">Режиссер</div>
            <div class="detail-value">Майкл Бэй</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">В ролях</div>
            <div class="detail-value">Джейсон Стэтхэм, Скарлетт Йоханссон</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Длительность</div>
            <div class="detail-value">2 ч 37 мин</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Страна</div>
            <div class="detail-value">США</div>
          </div>
        </div>
        
        <div class="movie-buttons">
          <button class="watch-btn" onclick="startWatching()">Смотреть</button>
          <button class="favorite-btn" id="favoriteBtn" onclick="toggleFavorite()">
            <img src="icons/heart.png" alt="">
            <span>В избранное</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    let currentUser = JSON.parse(localStorage.getItem('cineflow_current_user'));
    let users = JSON.parse(localStorage.getItem('cineflow_users')) || [];
    
    function checkAuth() {
      if (!currentUser) {
        window.location.href = 'index.html';
        return false;
      }
      return true;
    }
    
    function addToHistory() {
      if (!checkAuth()) return;
      
      const movie = {
        id: 1,
        title: 'На грани',
        year: '2025',
        genre: 'Триллер',
        age: '16+',
        progress: 0,
        date: new Date().toISOString(),
        poster: 'images/poster1.jpg',
        link: 'movie-granitsa.html',
        duration: 157
      };
      
      if (!currentUser.history) {
        currentUser.history = [];
      }
      
      const existingIndex = currentUser.history.findIndex(item => item.id === movie.id);
      if (existingIndex !== -1) {
        currentUser.history[existingIndex].date = new Date().toISOString();
      } else {
        currentUser.history.unshift(movie);
        
        if (currentUser.stats) {
          currentUser.stats.watched = (currentUser.stats.watched || 0) + 1;
        }
      }
      
      const userIndex = users.findIndex(u => u.id === currentUser.id);
      if (userIndex !== -1) {
        users[userIndex] = { ...users[userIndex], ...currentUser };
        localStorage.setItem('cineflow_users', JSON.stringify(users));
      }
      
      localStorage.setItem('cineflow_current_user', JSON.stringify(currentUser));
    }
    
    function startWatching() {
      if (!checkAuth()) return;
      
      addToHistory();
      
      setTimeout(() => {
        const userIndex = users.findIndex(u => u.id === currentUser.id);
        if (userIndex !== -1) {
          const movieIndex = users[userIndex].history.findIndex(item => item.id === 1);
          if (movieIndex !== -1) {
            users[userIndex].history[movieIndex].progress = 10;
            currentUser.history[movieIndex].progress = 10;
            localStorage.setItem('cineflow_users', JSON.stringify(users));
            localStorage.setItem('cineflow_current_user', JSON.stringify(currentUser));
          }
        }
      }, 5000);
      
      showToast('Плеер запущен. Приятного просмотра!');
    }
    
    function toggleFavorite() {
      if (!checkAuth()) return;
      
      const btn = document.getElementById('favoriteBtn');
      const isActive = btn.classList.contains('active');
      
      if (isActive) {
        btn.classList.remove('active');
        btn.querySelector('span').textContent = 'В избранное';
        
        if (currentUser.stats) {
          currentUser.stats.favorites = Math.max(0, (currentUser.stats.favorites || 1) - 1);
        }
        
        showToast('Удалено из избранного');
      } else {
        btn.classList.add('active');
        btn.querySelector('span').textContent = 'В избранном';
        
        if (currentUser.stats) {
          currentUser.stats.favorites = (currentUser.stats.favorites || 0) + 1;
        }
        
        showToast('Добавлено в избранное');
      }
      
      const userIndex = users.findIndex(u => u.id === currentUser.id);
      if (userIndex !== -1) {
        users[userIndex].stats = currentUser.stats;
        localStorage.setItem('cineflow_users', JSON.stringify(users));
      }
      
      localStorage.setItem('cineflow_current_user', JSON.stringify(currentUser));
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
    
    checkAuth();
  </script>
</body>
</html>