// Получаем элементы DOM
const profileBtn = document.getElementById('profileBtn');
const authModal = document.getElementById('authModal');
const closeModal = document.getElementById('closeModal');

// Формы
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const forgotForm = document.getElementById('forgotForm');

// Ссылки для переключения
const showRegister = document.getElementById('showRegister');
const showLogin = document.getElementById('showLogin');
const forgotPassword = document.querySelector('.forgot-password');
const showLoginFromForgot = document.getElementById('showLoginFromForgot');

// Открытие модального окна при клике на профиль
profileBtn.addEventListener('click', (e) => {
  e.preventDefault();
  authModal.classList.add('active');
  document.body.style.overflow = 'hidden';
  // Показываем форму входа по умолчанию
  switchForm(loginForm);
  console.log('Модальное окно открыто');
});

// Закрытие модального окна
closeModal.addEventListener('click', () => {
  closeAuthModal();
});

// Закрытие по клику вне модального окна
authModal.addEventListener('click', (e) => {
  if (e.target === authModal) {
    closeAuthModal();
  }
});

// Функция для закрытия модального окна
function closeAuthModal() {
  authModal.classList.remove('active');
  document.body.style.overflow = 'auto';
  // Сбрасываем формы
  resetForms();
}

// Закрытие по нажатию Escape
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && authModal.classList.contains('active')) {
    closeAuthModal();
  }
});

// Переключение между формами
showRegister.addEventListener('click', (e) => {
  e.preventDefault();
  switchForm(registerForm);
});

showLogin.addEventListener('click', (e) => {
  e.preventDefault();
  switchForm(loginForm);
});

forgotPassword.addEventListener('click', (e) => {
  e.preventDefault();
  switchForm(forgotForm);
});

showLoginFromForgot.addEventListener('click', (e) => {
  e.preventDefault();
  switchForm(loginForm);
});

// Функция для переключения форм
function switchForm(formToShow) {
  // Скрываем все формы
  [loginForm, registerForm, forgotForm].forEach(form => {
    form.classList.remove('active');
  });
  
  // Показываем нужную форму
  formToShow.classList.add('active');
  
  // Фокус на первое поле ввода
  const firstInput = formToShow.querySelector('input');
  if (firstInput) {
    setTimeout(() => {
      firstInput.focus();
    }, 300);
  }
}

// Функция для сброса форм
function resetForms() {
  // Скрываем все формы кроме входа
  [loginForm, registerForm, forgotForm].forEach(form => {
    form.classList.remove('active');
  });
  loginForm.classList.add('active');
  
  // Очищаем поля ввода
  document.querySelectorAll('.auth-form input').forEach(input => {
    input.value = '';
  });
}

// Обработка формы входа
loginForm.querySelector('form').addEventListener('submit', (e) => {
  e.preventDefault();
  const email = document.getElementById('email').value;
  const password = document.getElementById('password').value;
  
  // Валидация
  if (!email || !password) {
    showStatus('error', 'Заполните все поля');
    return;
  }
  
  // Здесь будет логика авторизации
  console.log('Вход:', { email, password });
  
  // Симуляция успешного входа
  showStatus('success', 'Вход выполнен успешно!');
  
  // Закрываем модальное окно через 1.5 секунды
  setTimeout(() => {
    closeAuthModal();
  }, 1500);
});

// Обработка формы регистрации
registerForm.querySelector('form').addEventListener('submit', (e) => {
  e.preventDefault();
  const email = document.getElementById('regEmail').value;
  const password = document.getElementById('regPassword').value;
  const confirmPassword = document.getElementById('confirmPassword').value;
  
  // Валидация
  if (!email || !password || !confirmPassword) {
    showStatus('error', 'Заполните все поля');
    return;
  }
  
  if (password !== confirmPassword) {
    showStatus('error', 'Пароли не совпадают');
    return;
  }
  
  if (password.length < 6) {
    showStatus('error', 'Пароль должен содержать минимум 6 символов');
    return;
  }
  
  // Здесь будет логика регистрации
  console.log('Регистрация:', { email, password });
  
  // Симуляция успешной регистрации
  showStatus('success', 'Регистрация прошла успешно!');
  
  // Переключаемся на форму входа через 1.5 секунды
  setTimeout(() => {
    switchForm(loginForm);
  }, 1500);
});

// Обработка формы восстановления пароля
forgotForm.querySelector('form').addEventListener('submit', (e) => {
  e.preventDefault();
  const email = document.getElementById('forgotEmail').value;
  
  // Валидация
  if (!email) {
    showStatus('error', 'Введите email');
    return;
  }
  
  // Проверка формата email
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    showStatus('error', 'Введите корректный email');
    return;
  }
  
  // Здесь будет логика восстановления пароля
  console.log('Восстановление пароля для:', email);
  
  // Симуляция отправки письма
  showStatus('success', `Инструкция отправлена на ${email}`);
  
  // Очищаем поле
  document.getElementById('forgotEmail').value = '';
  
  // Переключаемся на форму входа через 2 секунды
  setTimeout(() => {
    switchForm(loginForm);
  }, 2000);
});

// Функция для показа статусных сообщений
function showStatus(type, message) {
  // Удаляем старые статусы
  const oldStatus = document.querySelector('.auth-status');
  if (oldStatus) {
    oldStatus.remove();
  }
  
  // Создаем новый статус
  const statusEl = document.createElement('div');
  statusEl.className = `auth-status ${type}`;
  statusEl.textContent = message;
  
  // Вставляем после заголовка
  const activeForm = document.querySelector('.auth-form.active');
  const formContent = activeForm.querySelector('.auth-form-content');
  formContent.insertBefore(statusEl, formContent.firstChild);
  
  // Автоудаление через 3 секунды
  setTimeout(() => {
    if (statusEl.parentNode) {
      statusEl.remove();
    }
  }, 3000);
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
  console.log('Система авторизации Cineflow загружена');
  
  // Добавляем обработчики для всех форм
  const forms = document.querySelectorAll('.auth-form form');
  forms.forEach(form => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      // Базовый обработчик предотвращает перезагрузку страницы
    });
  });
});