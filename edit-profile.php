<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Редактировать профиль — Cineflow</title>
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
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .edit-container {
      max-width: 480px;
      width: 100%;
      background: rgba(255, 255, 255, 0.03);
      border-radius: 24px;
      padding: 32px;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 32px;
    }

    .header h1 {
      font-size: 28px;
      font-weight: 600;
    }

    .back-btn {
      color: #7c4dff;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 8px;
      transition: background 0.2s;
    }

    .back-btn:hover {
      background: rgba(124, 77, 255, 0.1);
    }

    .avatar-section {
      text-align: center;
      margin-bottom: 32px;
    }

    .avatar-preview {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      margin: 0 auto 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 3px solid #7c4dff;
      overflow: hidden;
    }

    .avatar-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .change-avatar-btn {
      background: none;
      border: 1px solid #7c4dff;
      color: #7c4dff;
      padding: 8px 24px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
    }

    .change-avatar-btn:hover {
      background: #7c4dff;
      color: #fff;
    }

    .form-group {
      margin-bottom: 24px;
    }

    .form-group label {
      display: block;
      color: #aaa;
      font-size: 14px;
      margin-bottom: 8px;
    }

    .form-group input, .form-group select {
      width: 100%;
      padding: 14px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      color: #fff;
      font-size: 16px;
      font-family: 'Karla', sans-serif;
    }

    .form-group input:focus, .form-group select:focus {
      outline: none;
      border-color: #7c4dff;
    }

    .form-group input[readonly] {
      opacity: 0.7;
      cursor: not-allowed;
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

    .cancel-btn {
      width: 100%;
      padding: 16px;
      background: none;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      color: #fff;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: 12px;
    }

    .cancel-btn:hover {
      background: rgba(255, 255, 255, 0.05);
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
    
    #avatarInput {
      display: none;
    }
  </style>
</head>
<body>
  <div class="edit-container">
    <div class="header">
      <h1>Редактировать профиль</h1>
      <a href="profile.php" class="back-btn">← Назад</a>
    </div>
    
    <div class="success-message" id="successMessage">Изменения сохранены!</div>

    <div class="avatar-section">
      <div class="avatar-preview" id="avatarPreview">
        <img src="icons/user.png" alt="Аватар" id="avatarImg">
      </div>
      <input type="file" id="avatarInput" accept="image/*">
      <button class="change-avatar-btn" onclick="document.getElementById('avatarInput').click()">Изменить аватар</button>
    </div>

    <div class="form-group">
      <label>Имя пользователя</label>
      <input type="text" id="userName" value="">
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" id="userEmail" value="" readonly>
    </div>

    <div class="form-group">
      <label>Номер телефона</label>
      <input type="tel" id="userPhone" value="" placeholder="Не указан">
    </div>

    <div class="form-group">
      <label>Дата рождения</label>
      <input type="date" id="userBirthDate" value="">
    </div>

    <div class="form-group">
      <label>Язык интерфейса</label>
      <select id="userLanguage">
        <option value="ru">Русский</option>
        <option value="en">English</option>
        <option value="es">Español</option>
      </select>
    </div>

    <button class="save-btn" onclick="saveChanges()">Сохранить изменения</button>
    <button class="cancel-btn" onclick="window.location.href='profile.html'">Отмена</button>
  </div>

  <script>
    let currentUser = JSON.parse(localStorage.getItem('cineflow_current_user'));
    let users = JSON.parse(localStorage.getItem('cineflow_users')) || [];
    
    if (!currentUser) {
      window.location.href = 'index.html';
    }
    
    document.getElementById('userName').value = currentUser.name || '';
    document.getElementById('userEmail').value = currentUser.email || '';
    document.getElementById('userPhone').value = currentUser.phone || '';
    document.getElementById('userBirthDate').value = currentUser.birthDate || '';
    document.getElementById('userLanguage').value = currentUser.language || 'ru';
    document.getElementById('avatarImg').src = currentUser.avatar || 'icons/user.png';
    
    document.getElementById('avatarInput').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('avatarImg').src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
    
    function saveChanges() {
      const name = document.getElementById('userName').value.trim();
      const phone = document.getElementById('userPhone').value.trim();
      const birthDate = document.getElementById('userBirthDate').value;
      const language = document.getElementById('userLanguage').value;
      const avatar = document.getElementById('avatarImg').src;
      
      if (!name) {
        alert('Введите имя пользователя');
        return;
      }
      
      currentUser.name = name;
      currentUser.phone = phone;
      currentUser.birthDate = birthDate;
      currentUser.language = language;
      currentUser.avatar = avatar;
      
      const userIndex = users.findIndex(u => u.id === currentUser.id);
      if (userIndex !== -1) {
        users[userIndex] = { ...users[userIndex], ...currentUser };
        localStorage.setItem('cineflow_users', JSON.stringify(users));
      }
      
      localStorage.setItem('cineflow_current_user', JSON.stringify(currentUser));
      
      const successMsg = document.getElementById('successMessage');
      successMsg.classList.add('show');
      
      setTimeout(() => {
        successMsg.classList.remove('show');
        window.location.href = 'profile.html';
      }, 1500);
    }
  </script>
</body>
</html>