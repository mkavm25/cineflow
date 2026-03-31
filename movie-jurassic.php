<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Парк юрского периода — Cineflow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="movie.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="movie-background">
    <img src="images/poster5.jpg" alt="Парк юрского периода">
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
        <h1 class="movie-title">ПАРК ЮРСКОГО ПЕРИОДА</h1>
        <div class="movie-meta">
          <span class="rating-badge">8.5</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">1993</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">Фантастика</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">США</span>
          <span class="meta-divider">-</span>
          <span class="meta-item age">16+</span>
        </div>
        <p class="movie-description">
          Динозавры снова возвращаются — на этот раз без правил. Учёные и исследователи сталкиваются с последствиями создания парка, где древние хищники обрели свободу.
        </p>
        <button class="watch-btn">
          <i class="fas fa-play"></i>
          Смотреть
        </button>
      </div>
    </section>

    <section class="trailer-section">
      <h2 class="section-title">Трейлер</h2>
      <div class="seasons-tabs">
        <button class="season-tab active">Фильм</button>
      </div>
    </section>

    <section class="episodes-section">
      <div class="episode-item current">
        <div class="episode-info">
          <span class="episode-number">1 часть</span>
          <span class="episode-status">Просмотрено</span>
        </div>
        <div class="episode-duration">2 ч 37 мин</div>
      </div>
    </section>

    <section class="details-section">
      <h2 class="section-title">Подробнее</h2>
      
      <div class="details-tabs">
        <button class="detail-tab active" data-tab="description">Описание</button>
        <button class="detail-tab" data-tab="crew">Съемочная группа</button>
        <button class="detail-tab" data-tab="info">Информация</button>
      </div>

      <div class="tab-content">
        <div class="tab-pane active" id="description">
          <p class="movie-full-description">
            Новая глава легендарной саги: учёные пытаются сохранить баланс между наукой и природой, но динозавры уже не подчиняются никому. Кто выживет — человек или древний хищник?
          </p>
        </div>
        <div class="tab-pane" id="crew">
          <p class="movie-full-description">
            <strong>Режиссёр:</strong> Колин Треворроу<br>
            <strong>Сценарист:</strong> Эмили Кармайкл<br>
            <strong>Продюсер:</strong> Стивен Спилберг<br>
            <strong>В главных ролях:</strong> Крис Прэтт, Брайс Даллас Ховард, Лора Дерн
          </p>
        </div>
        <div class="tab-pane" id="info">
          <p class="movie-full-description">
            <strong>Год выпуска:</strong> 1993<br>
            <strong>Страна:</strong> США<br>
            <strong>Жанр:</strong> Фантастика, Боевик<br>
            <strong>Продолжительность:</strong> 2 часа 37 минут<br>
            <strong>Возрастное ограничение:</strong> 16+
          </p>
        </div>
      </div>
    </section>

    <section class="reviews-section">
      <h2 class="section-title">Отзывы</h2>
      <div class="review-item">
        <div class="review-header">
          <div class="review-author">
            <div class="author-avatar">О</div>
            <div class="author-info">
              <h4>Ольга</h4>
              <span class="review-date">8 сентября 2023</span>
            </div>
          </div>
        </div>
        <div class="review-content">
          <p>Визуально — шедевр. Сюжет напряжённый, персонажи живые. Лучшая часть франшизы за последние 10 лет.</p>
          <button class="read-more-btn">Читать дальше</button>
        </div>
      </div>
    </section>
  </main>

  <script>
    document.querySelectorAll('.detail-tab').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.detail-tab').forEach(b => b.classList.remove('active'));
        button.classList.add('active');
        document.querySelectorAll('.tab-pane').forEach(panel => panel.classList.remove('active'));
        const tabId = button.getAttribute('data-tab');
        document.getElementById(tabId).classList.add('active');
      });
    });
  </script>
</body>
</html>