<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Настройки уведомлений — Cineflow</title>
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
      max-width: 600px;
      margin: 0 auto;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 40px;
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

    .settings-section {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 24px;
      padding: 24px;
      margin-bottom: 24px;
    }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 20px;
      color: #7c4dff;
    }

    .setting-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .setting-item:last-child {
      border-bottom: none;
    }

    .setting-info h3 {
      font-size: 16px;
      margin-bottom: 4px;
    }

    .setting-info p {
      color: #aaa;
      font-size: 14px;
    }

    /* Toggle Switch */
    .switch {
      position: relative;
      display: inline-block;
      width: 52px;
      height: 28px;
    }

    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(255, 255, 255, 0.2);
      transition: .3s;
      border-radius: 34px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 22px;
      width: 22px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .3s;
      border-radius: 50%;
    }

    input:checked + .slider {
      background-color: #7c4dff;
    }

    input:checked + .slider:before {
      transform: translateX(24px);
    }

    .select-input {
      width: 200px;
      padding: 10px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 8px;
      color: #fff;
      font-family: 'Karla', sans-serif;
    }

    .time-input {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .time-input input {
      width: 80px;
      padding: 8px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 8px;
      color: #fff;
    }

    .time-input input:disabled {
      opacity: 0.5;
    }

    .save-btn {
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
      margin-top: 16px;
    }

    .save-btn:hover {
      background: #6a3be0;
    }

    .success-message {
      background: rgba(76, 175, 80, 0.15);
      border: 1px solid rgba(76, 175, 80, 0.3);
      color: #4caf50;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      display: none;
    }
    
    .success-message.show {
      display: block;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Настройки уведомлений</h1>
      <a href="profile.php" class="back-btn">← Назад</a>
    </div>
    
    <div class="success-message" id="successMessage">Настройки сохранены!</div>

    <div class="settings-section">
      <div class="section-title">Push-уведомления</div>
      
      <div class="setting-item">
        <div class="setting-info">
          <h3>Новинки и рекомендации</h3>
          <p>Уведомления о новых фильмах и персонализированных подборках</p>
        </div>
        <label class="switch">
          <input type="checkbox" id="notifyRecommendations">
          <span class="slider"></span>
        </label>
      </div>

      <div class="setting-item">
        <div class="setting-info">
          <h3>Продолжение просмотра</h3>
          <p>Напоминания о фильмах, которые вы не досмотрели</p>
        </div>
        <label class="switch">
          <input type="checkbox" id="notifyContinue">
          <span class="slider"></span>
        </label>
      </div>

      <div class="setting-item">
        <div class="setting-info">
          <h3>Акции и спецпредложения</h3>
          <p>Информация о скидках и промокодах</p>
        </div>
        <label class="switch">
          <input type="checkbox" id="notifyPromos">
          <span class="slider"></span>
        </label>
      </div>
    </div>

    <div class="settings-section">
      <div class="section-title">Email-уведомления</div>
      
      <div class="setting-item">
        <div class="setting-info">
          <h3>Еженедельная рассылка</h3>
          <p>Подборка лучших новинок за неделю</p>
        </div>
        <label class="switch">
          <input type="checkbox" id="notifyWeekly">
          <span class="slider"></span>
        </label>
      </div>

      <div class="setting-item">
        <div class="setting-info">
          <h3>Уведомления о подписке</h3>
          <p>Информация о списаниях и окончании подписки</p>
        </div>
        <label class="switch">
          <input type="checkbox" id="notifySubscription">
          <span class="slider"></span>
        </label>
      </div>
    </div>

    <div class="settings-section">
      <div class="section-title">Дополнительные настройки</div>
      
      <div class="setting-item">
        <div class="setting-info">
          <h3>Тихий режим</h3>
          <p>Не присылать уведомления в указанное время</p>
        </div>
        <label class="switch">
          <input type="checkbox" id="quietMode">
          <span class="slider"></span>
        </label>
      </div>

      <div class="setting-item">
        <div class="setting-info">
          <h3>Время тихого режима</h3>
          <p>Не беспокоить в этот период</p>
        </div>
        <div class="time-input">
          <input type="time" id="quietStart" value="23:00" disabled>
          <span>-</span>
          <input type="time" id="quietEnd" value="08:00" disabled>
        </div>
      </div>

      <div class="setting-item">
        <div class="setting-info">
          <h3>Частота уведомлений</h3>
        </div>
        <select class="select-input" id="notificationFrequency">
          <option value="instant">Мгновенно</option>
          <option value="hourly">Раз в час</option>
          <option value="daily">Раз в день</option>
          <option value="important">Только важное</option>
        </select>
      </div>
    </div>

    <button class="save-btn" onclick="saveNotifications()">Сохранить настройки</button>
  </div>

  <script>
    let currentUser = JSON.parse(localStorage.getItem('cineflow_current_user'));
    let users = JSON.parse(localStorage.getItem('cineflow_users')) || [];
    
    if (!currentUser) {
      window.location.href = 'index.html';
    }
    
    // Загрузка настроек
    function loadSettings() {
      const notifications = currentUser.notifications || {
        recommendations: true,
        continue: true,
        promos: false,
        weekly: true,
        subscription: true,
        quietMode: false,
        quietStart: '23:00',
        quietEnd: '08:00',
        frequency: 'hourly'
      };
      
      document.getElementById('notifyRecommendations').checked = notifications.recommendations;
      document.getElementById('notifyContinue').checked = notifications.continue;
      document.getElementById('notifyPromos').checked = notifications.promos;
      document.getElementById('notifyWeekly').checked = notifications.weekly;
      document.getElementById('notifySubscription').checked = notifications.subscription;
      document.getElementById('quietMode').checked = notifications.quietMode;
      document.getElementById('quietStart').value = notifications.quietStart;
      document.getElementById('quietEnd').value = notifications.quietEnd;
      document.getElementById('notificationFrequency').value = notifications.frequency;
      
      // Управление полями времени
      toggleQuietModeFields();
    }
    
    // Управление полями времени тихого режима
    function toggleQuietModeFields() {
      const quietMode = document.getElementById('quietMode').checked;
      document.getElementById('quietStart').disabled = !quietMode;
      document.getElementById('quietEnd').disabled = !quietMode;
    }
    
    document.getElementById('quietMode').addEventListener('change', toggleQuietModeFields);
    
    // Сохранение настроек
    window.saveNotifications = function() {
      const notifications = {
        recommendations: document.getElementById('notifyRecommendations').checked,
        continue: document.getElementById('notifyContinue').checked,
        promos: document.getElementById('notifyPromos').checked,
        weekly: document.getElementById('notifyWeekly').checked,
        subscription: document.getElementById('notifySubscription').checked,
        quietMode: document.getElementById('quietMode').checked,
        quietStart: document.getElementById('quietStart').value,
        quietEnd: document.getElementById('quietEnd').value,
        frequency: document.getElementById('notificationFrequency').value
      };
      
      // Обновляем текущего пользователя
      currentUser.notifications = notifications;
      
      // Обновляем в массиве users
      const userIndex = users.findIndex(u => u.id === currentUser.id);
      if (userIndex !== -1) {
        users[userIndex].notifications = notifications;
        localStorage.setItem('cineflow_users', JSON.stringify(users));
      }
      
      // Сохраняем текущего пользователя
      localStorage.setItem('cineflow_current_user', JSON.stringify(currentUser));
      
      // Показываем сообщение об успехе
      const successMsg = document.getElementById('successMessage');
      successMsg.classList.add('show');
      
      setTimeout(() => {
        successMsg.classList.remove('show');
      }, 2000);
    };
    
    // Инициализация
    loadSettings();
  </script>
</body>
</html>