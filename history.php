<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>История просмотров — Cineflow</title>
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
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 32px;
      padding: 20px 0;
    }

    .header h1 {
      font-size: 32px;
      font-weight: 600;
    }

    .back-btn {
      color: #7c4dff;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 8px;
    }

    .back-btn:hover {
      background: rgba(124, 77, 255, 0.1);
    }

    .stats-summary {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-bottom: 40px;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 16px;
      padding: 20px;
      text-align: center;
    }

    .stat-card .value {
      font-size: 36px;
      font-weight: 700;
      color: #7c4dff;
      margin-bottom: 8px;
    }

    .stat-card .label {
      color: #aaa;
      font-size: 14px;
    }

    .history-list {
      background: rgba(255, 255, 255, 0.02);
      border-radius: 24px;
      overflow: hidden;
    }

    .history-item {
      display: flex;
      align-items: center;
      padding: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      transition: background 0.2s;
      cursor: pointer;
    }

    .history-item:hover {
      background: rgba(255, 255, 255, 0.05);
    }

    .history-poster {
      width: 80px;
      height: 100px;
      background: linear-gradient(135deg, #333, #111);
      border-radius: 8px;
      margin-right: 20px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .history-poster img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .history-info {
      flex: 1;
    }

    .history-info h3 {
      font-size: 18px;
      margin-bottom: 6px;
    }

    .history-meta {
      display: flex;
      gap: 20px;
      color: #aaa;
      font-size: 14px;
    }

    .progress {
      width: 120px;
      height: 4px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 2px;
      margin-top: 8px;
    }

    .progress-fill {
      height: 100%;
      background: #7c4dff;
      border-radius: 2px;
    }

    .history-date {
      color: #666;
      font-size: 14px;
      margin-left: 20px;
    }

    .clear-btn {
      background: rgba(255, 71, 87, 0.15);
      border: 1px solid rgba(255, 71, 87, 0.3);
      color: #ff4757;
      padding: 12px 24px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      margin-top: 30px;
      width: 100%;
      transition: background 0.2s;
    }

    .clear-btn:hover {
      background: rgba(255, 71, 87, 0.25);
    }

    .filters {
      display: flex;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .filter-btn {
      padding: 8px 20px;
      background: none;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      color: #fff;
      cursor: pointer;
      transition: all 0.2s;
    }

    .filter-btn.active {
      background: #7c4dff;
      border-color: #7c4dff;
    }

    .filter-btn:hover {
      background: rgba(124, 77, 255, 0.3);
    }

    .empty-history {
      text-align: center;
      padding: 60px 20px;
      color: #aaa;
    }

    .empty-history img {
      width: 80px;
      height: 80px;
      opacity: 0.5;
      margin-bottom: 20px;
    }

    .empty-history h3 {
      font-size: 24px;
      margin-bottom: 10px;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>История просмотров</h1>
      <a href="profile.php" class="back-btn">← Назад</a>
    </div>

    <div class="stats-summary" id="statsSummary">
      <div class="stat-card">
        <div class="value" id="totalWatched">0</div>
        <div class="label">Всего просмотров</div>
      </div>
      <div class="stat-card">
        <div class="value" id="totalMovies">0</div>
        <div class="label">Фильмов</div>
      </div>
      <div class="stat-card">
        <div class="value" id="totalHours">0</div>
        <div class="label">Часов</div>
      </div>
    </div>

    <div class="filters" id="filters">
      <button class="filter-btn active" onclick="filterHistory('all')">Все</button>
      <button class="filter-btn" onclick="filterHistory('movies')">Фильмы</button>
      <button class="filter-btn" onclick="filterHistory('series')">Сериалы</button>
      <button class="filter-btn" onclick="filterHistory('month')">Этот месяц</button>
    </div>

    <div class="history-list" id="historyList">
    </div>

    <button class="clear-btn" onclick="clearHistory()">Очистить историю</button>
  </div>

  <script>
    let currentUser = JSON.parse(localStorage.getItem('cineflow_current_user'));
    let users = JSON.parse(localStorage.getItem('cineflow_users')) || [];
    let currentFilter = 'all';
    
    if (!currentUser) {
      window.location.href = 'index.html';
    }
    
    function formatDate(dateString) {
      const date = new Date(dateString);
      const now = new Date();
      const diff = now - date;
      const dayInMs = 24 * 60 * 60 * 1000;
      
      if (diff < dayInMs) {
        return 'Сегодня, ' + date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
      } else if (diff < 2 * dayInMs) {
        return 'Вчера, ' + date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
      } else {
        return date.toLocaleDateString('ru-RU', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
      }
    }
    
    function updateStats() {
      const history = currentUser.history || [];
      const totalWatched = history.length;
      const moviesCount = history.filter(item => !item.isSeries).length;
      const seriesCount = history.filter(item => item.isSeries).length;
      
      const totalHours = Math.round(history.reduce((acc, item) => acc + (item.duration || 2), 0) / 60);
      
      document.getElementById('totalWatched').textContent = totalWatched;
      document.getElementById('totalMovies').textContent = moviesCount;
      document.getElementById('totalHours').textContent = totalHours;
    }
    
    function renderHistory() {
      const historyList = document.getElementById('historyList');
      let history = currentUser.history || [];
      
      if (currentFilter === 'movies') {
        history = history.filter(item => !item.isSeries);
      } else if (currentFilter === 'series') {
        history = history.filter(item => item.isSeries);
      } else if (currentFilter === 'month') {
        const now = new Date();
        const monthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
        history = history.filter(item => new Date(item.date) > monthAgo);
      }
      
      if (history.length === 0) {
        historyList.innerHTML = `
          <div class="empty-history">
            <img src="icons/movie.png" alt="Нет истории">
            <h3>История пуста</h3>
            <p>Начните смотреть фильмы, чтобы они появились здесь</p>
          </div>
        `;
        return;
      }
      
      historyList.innerHTML = history.map(item => `
        <div class="history-item" onclick="window.location.href='${item.link || 'movie.html'}'">
          <div class="history-poster">
            <img src="${item.poster || 'images/poster-placeholder.jpg'}" alt="${item.title}">
          </div>
          <div class="history-info">
            <h3>${item.title}</h3>
            <div class="history-meta">
              <span>${item.year || '2025'} • ${item.genre || 'Фильм'}</span>
              <span>${item.age || '16+'}</span>
            </div>
            <div class="progress">
              <div class="progress-fill" style="width: ${item.progress || 0}%"></div>
            </div>
          </div>
          <div class="history-date">${formatDate(item.date)}</div>
        </div>
      `).join('');
    }
    
    window.filterHistory = function(filter) {
      currentFilter = filter;
      
      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
      
      renderHistory();
    };
    
    window.clearHistory = function() {
      if (confirm('Вы уверены, что хотите очистить всю историю просмотров?')) {
        currentUser.history = [];
        
        const userIndex = users.findIndex(u => u.id === currentUser.id);
        if (userIndex !== -1) {
          users[userIndex].history = [];
          localStorage.setItem('cineflow_users', JSON.stringify(users));
        }
        
        localStorage.setItem('cineflow_current_user', JSON.stringify(currentUser));
        
        updateStats();
        renderHistory();
      }
    };
    
    // Инициализация
    updateStats();
    renderHistory();
  </script>
</body>
</html>