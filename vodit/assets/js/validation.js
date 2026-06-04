/* Клиентская валидация форм + подсказки рядом с полями */
(function () {
  const form = document.getElementById('registerForm');
  if (form) {
    const rules = {
      login: v => /^[A-Za-z0-9]{6,}$/.test(v) || 'Логин: латиница и цифры, минимум 6 символов',
      password: v => v.length >= 8 || 'Пароль: минимум 8 символов',
      full_name: v => v.trim().length >= 3 || 'Укажите ФИО',
      birth_date: v => v !== '' || 'Укажите дату рождения',
      phone: v => v.replace(/\D/g, '').length >= 10 || 'Некорректный номер телефона',
      email: v => /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v) || 'Некорректный e-mail',
    };

    function check(field) {
      const input = form.elements[field];
      const errBox = form.querySelector(`[data-err="${field}"]`);
      const res = rules[field](input.value);
      if (res === true) {
        input.classList.remove('invalid');
        if (errBox) errBox.textContent = '';
        return true;
      } else {
        input.classList.add('invalid');
        if (errBox) errBox.textContent = res;
        return false;
      }
    }

    Object.keys(rules).forEach(f => {
      if (form.elements[f]) {
        form.elements[f].addEventListener('blur', () => check(f));
        form.elements[f].addEventListener('input', () => {
          if (form.elements[f].classList.contains('invalid')) check(f);
        });
      }
    });

    form.addEventListener('submit', e => {
      let ok = true;
      Object.keys(rules).forEach(f => { if (!check(f)) ok = false; });
      if (!ok) e.preventDefault();
    });
  }

})();
