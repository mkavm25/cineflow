<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>8 подруг Оушена — Cineflow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="movie.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="movie-background">
    <img src="images/poster2.jpg" alt="8 подруг Оушена">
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
        <h1 class="movie-title">8 ПОДРУГ ОУШЕНА</h1>
        <div class="movie-meta">
          <span class="rating-badge">8.2</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">2018</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">Криминал</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">США</span>
          <span class="meta-divider">-</span>
          <span class="meta-item age">16+</span>
        </div>
        <p class="movie-description">
          Группа женщин решает отомстить за предательство, спланировав дерзкую кражу в одном из самых охраняемых мест Нью-Йорка.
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
            В центре сюжета — восемь женщин с разными профессиями и прошлым, объединённых общей целью: вернуть справедливость. Их план требует точности, храбрости и полного доверия друг другу.
          </p>
        </div>
        <div class="tab-pane" id="crew">
          <p class="movie-full-description">
            <strong>Режиссёр:</strong> Елена Морозова<br>
            <strong>Сценарист:</strong> Дэвид Линч<br>
            <strong>Продюсер:</strong> Сандра Буллок<br>
            <strong>В главных ролях:</strong> Анна Кендрик, Рианна, Хелен Миррен, Сандра Буллок
          </p>
        </div>
        <div class="tab-pane" id="info">
          <p class="movie-full-description">
            <strong>Год выпуска:</strong> 2018<br>
            <strong>Страна:</strong> США<br>
            <strong>Жанр:</strong> Криминал, Драма<br>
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
            <div class="author-avatar">М</div>
            <div class="author-info">
              <h4>Мария</h4>
              <span class="review-date">3 августа 2023</span>
            </div>
          </div>
        </div>
        <div class="review-content">
          <p>Отличная женская драма с элементами экшена. Актёрский состав — на высоте.</p>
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