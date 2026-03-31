<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();

if (!$currentUser) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND active = 1");
$stmt->execute([$currentUser['id']]);
$subscription = $stmt->fetch();

$stmt = $conn->prepare("SELECT * FROM user_stats WHERE user_id = ?");
$stmt->execute([$currentUser['id']]);
$stats = $stmt->fetch();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM watch_history WHERE user_id = ?");
$stmt->execute([$currentUser['id']]);
$watchedCount = $stmt->fetch()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM favorites WHERE user_id = ?");
$stmt->execute([$currentUser['id']]);
$favoritesCount = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль — Cineflow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">
    <style>
        .profile-header a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            transition: opacity 0.2s;
        }
        
        .profile-header a:hover {
            opacity: 0.8;
        }
        
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
        }
        
        .loading.active {
            display: flex;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(124, 77, 255, 0.3);
            border-radius: 50%;
            border-top-color: #7c4dff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .action-btn {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            font-family: 'Karla', sans-serif;
            margin-bottom: 12px;
        }
        
        .action-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .logout {
            background: rgba(255, 71, 87, 0.15);
            border-color: rgba(255, 71, 87, 0.3);
            color: #ff4757;
        }
        
        .admin-btn {
            background: rgba(124, 77, 255, 0.15);
            border-color: rgba(124, 77, 255, 0.3);
            color: #7c4dff;
        }
        
        .avatar {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .user-info h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .email {
            color: #aaa;
            font-size: 16px;
            margin-bottom: 6px;
            text-align: center;
        }
        
        .status {
            background: rgba(124, 77, 255, 0.2);
            color: #7c4dff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
            margin-top: 10px;
            text-align: center;
            width: auto;
            display: block;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 30px 0;
            padding: 20px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #7c4dff;
        }
        
        .stat-label {
            font-size: 14px;
            color: #aaa;
        }
        
        .actions {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        
        .profile-container {
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
            text-align: center;
            padding: 40px 20px;
        }
        
        body {
            background: #000;
            color: #fff;
            font-family: 'Karla', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="loading" id="loading">
    <div class="loading-spinner"></div>
</div>

<div class="profile-container">

    <div class="profile-header">
        <a href="index.php">
            <img src="images/logo.png" alt="Cineflow">
            <span>CINEFLOW</span>
        </a>
    </div>

    <div class="user-info">
        <div class="avatar">
            <img src="<?php echo htmlspecialchars($currentUser['avatar'] ?? 'icons/user.png'); ?>" alt="Аватар">
        </div>
        <h1><?php echo htmlspecialchars($currentUser['name']); ?></h1>
        <p class="email"><?php echo htmlspecialchars($currentUser['email']); ?></p>
        <p class="status">
            <?php if ($subscription && $subscription['active']): ?>
                ✨ Подписка активна до <?php echo date('d F Y', strtotime($subscription['until_date'])); ?>
            <?php else: ?>
                ❌ Подписка неактивна
            <?php endif; ?>
        </p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value"><?php echo $watchedCount; ?></div>
            <div class="stat-label">Просмотрено</div>
        </div>
        <div class="stat-item">
            <div class="stat-value"><?php echo $favoritesCount; ?></div>
            <div class="stat-label">В избранном</div>
        </div>
        <div class="stat-item">
            <div class="stat-value"><?php echo $stats['series'] ?? 0; ?></div>
            <div class="stat-label">Сериалов</div>
        </div>
    </div>

    <div class="actions">
        <button class="action-btn" onclick="window.location.href='edit-profile.php'">✏️ Редактировать профиль</button>
        <button class="action-btn" onclick="window.location.href='history.php'">📜 История просмотров</button>
        <button class="action-btn" onclick="window.location.href='notifications.php'">🔔 Настройки уведомлений</button>
        <?php if (isset($currentUser['is_admin']) && $currentUser['is_admin'] == 1): ?>
            <button class="action-btn admin-btn" onclick="window.location.href='admin.php'">🔧 Админ-панель</button>
        <?php endif; ?>
        <button class="action-btn logout" onclick="logout()">🚪 Выйти из аккаунта</button>
    </div>

</div>

<script>
function showLoading(show) {
    const loading = document.getElementById('loading');
    if (show) {
        loading.classList.add('active');
    } else {
        loading.classList.remove('active');
    }
}

function logout() {
    if (confirm('Вы уверены, что хотите выйти?')) {
        showLoading(true);
        
        const formData = new FormData();
        formData.append('action', 'logout');
        
        fetch('index.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showLoading(false);
            if (data.success) {
                window.location.href = 'index.php';
            }
        })
        .catch(error => {
            showLoading(false);
            window.location.href = 'index.php';
        });
    }
}
</script>

</body>
</html>