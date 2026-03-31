<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Оформление подписки — Cineflow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="subscription.css">
</head>
<body>

<div class="subscription-container">

  <div class="header">
    <img src="images/logo.png" alt="Cineflow">
    <span>CINEFLOW</span>
  </div>

  <h1>ОФОРМЛЕНИЕ ПОДПИСКИ</h1>

  <div class="plan">
    <div class="plan-title">7 дней за 0₽</div>
    <div class="plan-desc">затем — 399₽ в мес.</div>
  </div>

  <div class="payment">
    <h2>способ оплаты</h2>
    <div class="payment-options">
      <button class="payment-btn">
        <img src="icons/Credit card.png" alt="Карта">
        <span>новая карта</span>
      </button>
      <button class="payment-btn">
        <img src="icons/Система быстрых платежей [sbp].png" alt="СБП">
        <span>сбп</span>
      </button>
    </div>
  </div>

  <button class="start-btn">начать за 0₽</button>

</div>

</body>
</html>