function showMessage(text, type) {
    const message = document.getElementById('pageMessage');
    if (!message) {
        return;
    }

    message.textContent = text;
    message.className = 'message message--' + type;
}

function clearFormErrors(form) {
    form.querySelectorAll('.form__error').forEach(function (error) {
        error.textContent = '';
    });
    form.querySelectorAll('.form__field').forEach(function (field) {
        field.classList.remove('form__field--error');
    });
}

function setFormErrors(form, errors) {
    Object.keys(errors).forEach(function (name) {
        const error = form.querySelector('[data-error="' + name + '"]');
        const field = form.querySelector('[name="' + name + '"]');

        if (error) {
            error.textContent = errors[name];
        }

        if (field) {
            field.classList.add('form__field--error');
        }
    });
}

function sendFormByAjax(form) {
    clearFormErrors(form);

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (data.ok) {
                showMessage(data.message || 'Готово.', 'success');
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                showMessage(data.message || 'Проверьте данные.', 'error');
                if (data.errors) {
                    setFormErrors(form, data.errors);
                }
            }
        })
        .catch(function () {
            showMessage('Не получилось отправить форму.', 'error');
        });
}

function validateRegisterForm(form) {
    const errors = {};
    const namePattern = /^[А-Яа-яЁё\s-]+$/u;
    const loginPattern = /^[A-Za-z0-9?%]+$/;
    const data = new FormData(form);

    if (!namePattern.test(data.get('name') || '')) {
        errors.name = 'Имя: только кириллица, пробел и тире.';
    }

    if (!namePattern.test(data.get('surname') || '')) {
        errors.surname = 'Фамилия: только кириллица, пробел и тире.';
    }

    if ((data.get('patronymic') || '') !== '' && !namePattern.test(data.get('patronymic'))) {
        errors.patronymic = 'Отчество: только кириллица, пробел и тире.';
    }

    if (!loginPattern.test(data.get('login') || '')) {
        errors.login = 'Логин: латиница, цифры, ? и %.';
    }

    if (!String(data.get('email') || '').includes('@')) {
        errors.email = 'Введите корректный email.';
    }

    if (String(data.get('password') || '').length < 6) {
        errors.password = 'Пароль должен быть не меньше 6 символов.';
    }

    if (data.get('password') !== data.get('password_repeat')) {
        errors.password_repeat = 'Пароли должны совпадать.';
    }

    if (!data.get('rules')) {
        errors.rules = 'Нужно согласиться с правилами регистрации.';
    }

    return errors;
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function (event) {
        event.preventDefault();
        clearFormErrors(registerForm);
        const errors = validateRegisterForm(registerForm);

        if (Object.keys(errors).length > 0) {
            setFormErrors(registerForm, errors);
            showMessage('Исправьте ошибки в форме.', 'error');
            return;
        }

        sendFormByAjax(registerForm);
    });
}

const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', function (event) {
        event.preventDefault();
        sendFormByAjax(loginForm);
    });
}

const orderForm = document.getElementById('orderForm');
if (orderForm) {
    orderForm.addEventListener('submit', function (event) {
        event.preventDefault();
        sendFormByAjax(orderForm);
    });
}

const loginField = document.getElementById('loginField');
if (loginField) {
    loginField.addEventListener('input', function () {
        const login = loginField.value.trim();
        const form = loginField.closest('form');
        const error = form.querySelector('[data-error="login"]');

        if (login.length < 2) {
            return;
        }

        fetch('ajax/check_login.php?login=' + encodeURIComponent(login))
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                if (error) {
                    error.textContent = data.message;
                }
                loginField.classList.toggle('form__field--error', !data.available);
            });
    });
}

function updateCart(productId, action) {
    const data = new FormData();
    data.append('product_id', productId);
    data.append('action', action);

    fetch('ajax/cart.php', {
        method: 'POST',
        body: data,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (answer) {
            showMessage(answer.message, answer.ok ? 'success' : 'error');
            if (answer.ok && (action === 'plus' || action === 'minus' || action === 'remove')) {
                window.location.reload();
            }
        })
        .catch(function () {
            showMessage('Корзина не обновилась.', 'error');
        });
}

document.querySelectorAll('.js-add-cart').forEach(function (button) {
    button.addEventListener('click', function () {
        updateCart(button.dataset.product, 'add');
    });
});

document.querySelectorAll('.js-cart-action').forEach(function (button) {
    button.addEventListener('click', function () {
        updateCart(button.dataset.product, button.dataset.action);
    });
});

const catalogSort = document.getElementById('catalogSort');
const catalogGrid = document.getElementById('catalogGrid');
if (catalogSort && catalogGrid) {
    catalogSort.addEventListener('change', function () {
        const cards = Array.from(catalogGrid.querySelectorAll('.product-card'));
        const sortType = catalogSort.value;

        cards.sort(function (first, second) {
            if (sortType === 'price') {
                return Number(first.dataset.price) - Number(second.dataset.price);
            }
            if (sortType === 'active_time') {
                return Number(second.dataset.active) - Number(first.dataset.active);
            }
            if (sortType === 'display') {
                return first.dataset.display.localeCompare(second.dataset.display);
            }
            return Number(second.dataset.new) - Number(first.dataset.new);
        });

        cards.forEach(function (card) {
            catalogGrid.appendChild(card);
        });
    });
}
