<?php session_start(); ?>
<?php require_once 'db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>На западном фронте... — Cineflow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="movie.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="movie-background">
    <img src="images/poster4.jpg" alt="На западном фронте...">
  </div>
  <div class="background-overlay"></div>

  <header class="movie-header">
    <div class="header-content">
      <div class="movie-logo">
        <img src="images/logo.png" alt="Cineflow">
        <span>CINEFLOW</span>
      </div>
      <nav class="header-nav">
        <a href="subscription.html" class="nav-link trial">7 дней за 0₽</a>
        <a href="promo.html" class="nav-link">Промокод</a>
        <a href="profile.html" class="nav-link profile-btn">
          <img src="icons/user.png" alt="Профиль">
        </a>
      </nav>
    </div>
  </header>

  <main class="movie-container">
    <section class="movie-hero">
      <div class="movie-hero-content">
        <h1 class="movie-title">НА ЗАПАДНОМ ФРОНТЕ...</h1>
        <div class="movie-meta">
          <span class="rating-badge">7.9</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">2022</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">Военный</span>
          <span class="meta-divider">-</span>
          <span class="meta-item">США</span>
          <span class="meta-divider">-</span>
          <span class="meta-item age">16+</span>
        </div>
        <p class="movie-description">
Германская империя, 1917 год. Преисполненные патриотизмом 19-летний Пауль Боймер и его друзья-одноклассники отправляются добровольцами на фронт, где им предстоит испытать на себе ужасы Первой мировой войны.        </p>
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
            На основе одноимённого романа Эриха Марии Ремарка. Фильм показывает войну глазами молодого солдата, для которого идеалы быстро сменяются жестокой реальностью.
          </p>
        </div>
        <div class="tab-pane" id="crew">
          <p class="movie-full-description">
            <strong>Режиссёр:</strong> Эдвард Бергер<br>
            <strong>Сценарист:</strong> Лесли Паттерсон<br>
            <strong>Оператор:</strong> Йоханнес Клаус<br>
            <strong>В главных ролях:</strong> Феликс Каммерер, Албрехт Шух, Даниэль Брюль
          </p>
        </div>
        <div class="tab-pane" id="info">
          <p class="movie-full-description">
            <strong>Год выпуска:</strong> 2022<br>
            <strong>Страна:</strong> Германия, США<br>
            <strong>Жанр:</strong> Военный, Драма<br>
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
            <div class="author-avatar">К</div>
            <div class="author-info">
              <h4>Кирилл</h4>
              <span class="review-date">14 апреля 2021</span>
            </div>
          </div>
        </div>
        <div class="review-content">
          <p>Мощная, трогательная и болезненно правдоподобная картина. Не для слабонервных — но обязательна к просмотру.</p>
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