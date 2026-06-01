/**
 * Портал "Корочки.есть" — Основной JavaScript
 */

document.addEventListener("DOMContentLoaded", function () {
  // Маска ввода телефона: 8(XXX)XXX-XX-XX
  const phoneInput = document.getElementById("phone");
  if (phoneInput) {
    phoneInput.addEventListener("input", function (e) {
      let value = e.target.value.replace(/\D/g, "");

      // Убираем лишние цифры
      if (value.length > 11) {
        value = value.slice(0, 11);
      }

      let formatted = "";
      if (value.length > 0) {
        formatted = "8";
        if (value.length > 1) {
          formatted += "(" + value.slice(1, 4);
        }
        if (value.length >= 4) {
          formatted += ")" + value.slice(4, 7);
        }
        if (value.length >= 7) {
          formatted += "-" + value.slice(7, 9);
        }
        if (value.length >= 9) {
          formatted += "-" + value.slice(9, 11);
        }
      }

      e.target.value = formatted;
    });
  }

  // Авто-скрытие уведомлений через 5 секунд
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = "opacity 0.5s";
      alert.style.opacity = "0";
      setTimeout(function () {
        alert.remove();
      }, 500);
    }, 5000);
  });

  // Валидация формы регистрации на клиенте
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", function (e) {
      const login = document.getElementById("login").value.trim();
      const password = document.getElementById("password").value;
      const fullName = document.getElementById("full_name").value.trim();
      const phone = document.getElementById("phone").value.trim();
      const email = document.getElementById("email").value.trim();

      let errors = [];

      if (!/^[a-zA-Z0-9]{6,}$/.test(login)) {
        errors.push(
          "Логин должен содержать минимум 6 символов (латиница и цифры)",
        );
      }

      if (password.length < 8) {
        errors.push("Пароль должен содержать минимум 8 символов");
      }

      if (!/^[А-Яа-яЁё\s]+$/.test(fullName)) {
        errors.push("ФИО должно содержать только кириллицу и пробелы");
      }

      if (!/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(phone)) {
        errors.push("Телефон должен быть в формате: 8(XXX)XXX-XX-XX");
      }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.push("Введите корректный адрес электронной почты");
      }

      if (errors.length > 0) {
        e.preventDefault();
        alert(errors.join("\n"));
      }
    });
  }
});
