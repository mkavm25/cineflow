<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Промокод — Cineflow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="promo.css">
</head>
<body>

<div class="promo-container">

  <a href="index.php" class="back-btn">
    <img src="icons/short_left.png" alt="Назад">
  </a>

  <div class="promo-header">
    <div class="logo">
      <img src="images/logo.png" alt="Cineflow">
      <span>CINEFLOW</span>
    </div>
    <p>Активируйте промокод с помощью камеры на устройстве</p>
  </div>

  <div class="promo-code-placeholder">
    <img src="images/qr-code-placeholder.png" alt="QR-код промокода" class="code-image">
  </div>

  <div class="promo-actions">
    <input type="text" placeholder="Введите промокод" aria-label="Промокод">
    <button>Активировать</button>
  </div>

</div>

</body>
</html>