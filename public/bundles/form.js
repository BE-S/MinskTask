document.addEventListener('DOMContentLoaded', () => {
    const formsFetch = document.querySelectorAll('form.form-fetch');
    const formsGet = document.querySelectorAll('form.form-get');
    const csrf = document.querySelector("meta[name='csrf_token']");

    // Инициализация модальных окон
    const documentModalSuccess = document.querySelector("#success-alert-modal");
    const bootstrapModalSuccess = documentModalSuccess ? new bootstrap.Modal(documentModalSuccess) : null;

    const documentModalDanger = document.querySelector("#danger-alert-modal");
    const bootstrapModalDanger = documentModalDanger ? new bootstrap.Modal(documentModalDanger) : null;

    const buttons = document.querySelectorAll("button[data-bs-target][data-bs-toggle]");

    var fieldsOfCurrentCard = [];

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            const modalId = button.getAttribute('data-bs-target');

            if (modalId) {
                const modal = document.querySelector(modalId);

                const card = button.closest(".card");

                const formFields = modal.querySelectorAll("form .form-control");
                const dataInputs = [];

                if (card) {
                    (card.querySelectorAll("[data-input-name]")).forEach((field) => {
                        var key = field.getAttribute("data-input-name");
                        var text = field.innerHTML;

                        dataInputs[key] = text;

                        fieldsOfCurrentCard[key] = field;
                    });

                    formFields.forEach(field => {
                        var key = field.name;
                        var text = dataInputs[key];

                        console.log(field);


                        field.value = text;
                    });
                }
            }
        });
    });

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    function validatePhoneRU(phone) {
        const cleanPhone = phone.replace(/\D/g, '');
        if (cleanPhone.length !== 11) return false;
        if (!['7', '8'].includes(cleanPhone[0])) return false;
        return true;
    }

    // Функция показа ошибки в специальном поле
    function showFieldError(input, message) {
        const formField = input.closest('.form-field');
        if (!formField) return;

        formField.classList.add('error');

        const errorMessage = formField.querySelector(".error-message");
        if (errorMessage) {
            errorMessage.innerHTML = message;
        }
    }

    // Функция очистки всех ошибок
    function clearErrors(form) {
        form.querySelectorAll('.form-field.error').forEach(el => el.classList.remove('error'));
        form.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    }

    function validateDate(dateValue, input) {
        if (!dateValue) return true;

        const date = new Date(dateValue);
        if (isNaN(date.getTime())) return false;

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        // Проверка: дата не в прошлом
        if (input.classList.contains('no-past')) {
            if (date < today) return false;
        }

        // Проверка: дата не в будущем
        if (input.classList.contains('no-future')) {
            if (date > today) return false;
        }

        // Проверка: минимальная дата
        const minDate = input.getAttribute('data-min-date');
        if (minDate) {
            const min = new Date(minDate);
            if (date < min) return false;
        }

        // Проверка: максимальная дата
        const maxDate = input.getAttribute('data-max-date');
        if (maxDate) {
            const max = new Date(maxDate);
            if (date > max) return false;
        }

        return true;
    }

    function validateForm(form) {
        clearErrors(form);

        let isValid = true;
        const inputs = form.querySelectorAll('input, select, textarea');
        let firstInvalidElement = null;
        let password = "";
        let passwordConfirmation = null;

        inputs.forEach(input => {
            if (input.type === 'submit' || input.type === 'hidden') return;

            const value = input.value.trim();
            const type = input.type.toLowerCase();
            const name = input.name || '';

            const isRequired = input.classList.contains('required');

            // 1. Проверка на обязательное поле
            if (isRequired && (value === '' || (type === "checkbox" && !input.checked))) {
                isValid = false;
                showFieldError(input, 'Это поле обязательно для заполнения');
                if (!firstInvalidElement) firstInvalidElement = input;
                return;
            }

            if (value === '') return;

            // 2. Проверка Email
            if (type === 'email' || name.includes('email')) {
                if (!validateEmail(value)) {
                    isValid = false;
                    showFieldError(input, 'Введите корректный email адрес');
                    if (!firstInvalidElement) firstInvalidElement = input;
                }
            }

            // 3. Проверка телефона РФ
            if (type === 'tel' || name.includes('phone') || name.includes('tel')) {
                if (!validatePhoneRU(value)) {
                    isValid = false;
                    showFieldError(input, 'Введите телефон в формате +7 (999) 000-00-00');
                    if (!firstInvalidElement) firstInvalidElement = input;
                }
            }

            // 4. Проверка Даты
            if (type === 'date' || name.includes('date')) {
                if (!validateDate(value, input)) {
                    isValid = false;
                    const minDate = input.getAttribute('data-min-date');
                    const maxDate = input.getAttribute('data-max-date');

                    if (input.classList.contains('no-past')) {
                        showFieldError(input, 'Дата не может быть в прошлом');
                    } else if (minDate && new Date(value) < new Date(minDate)) {
                        showFieldError(input, `Минимальная дата: ${minDate}`);
                    } else if (maxDate && new Date(value) > new Date(maxDate)) {
                        showFieldError(input, `Максимальная дата: ${maxDate}`);
                    } else {
                        showFieldError(input, 'Введите корректную дату');
                    }

                    if (!firstInvalidElement) firstInvalidElement = input;
                }
            }

            // 5. Проверка Пароля
            if (type === "password") {
                if (name === "password") {
                    password = value;
                } else if (name === "password_confirmation") {
                    passwordConfirmation = input;
                }
            }
        });

        // Проверка совпадения паролей (после цикла, чтобы найти оба поля)
        if (passwordConfirmation && password !== passwordConfirmation.value.trim()) {
            isValid = false;
            showFieldError(passwordConfirmation, "Пароли не совпадают");
            if (!firstInvalidElement) firstInvalidElement = passwordConfirmation;
        }

        // Скролл к первой ошибке
        if (!isValid && firstInvalidElement) {
            firstInvalidElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalidElement.focus();
        }

        return isValid;
    }

    // --- ОСНОВНАЯ ЛОГИКА ФОРМ ---

    formsGet.forEach(form => {
        form.addEventListener("submit", function(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const urlParams = new URL(window.location.href).searchParams;

            // 1. Собираем все уникальные имена полей
            const fieldNames = [...new Set(formData.keys())];

            for (const fieldName of fieldNames) {
                const values = formData.getAll(fieldName); // Возвращает массив значений

                // Фильтруем пустые значения
                const nonEmptyValues = values.filter(v => v !== "" && v !== null);

                if (nonEmptyValues.length === 0) {
                    // Если все значения пустые — удаляем параметр
                    urlParams.delete(fieldName);
                } else if (nonEmptyValues.length === 1) {
                    // Одно значение — используем set()
                    urlParams.set(fieldName, nonEmptyValues[0]);
                } else {
                    // Несколько значений — удаляем старое и добавляем через append()
                    urlParams.delete(fieldName); // Чистим, чтобы не дублировать
                    nonEmptyValues.forEach(value => {
                        urlParams.append(fieldName, value);
                    });
                }
            }

            const finalUrl = `${window.location.pathname}?${urlParams.toString()}`;
            window.location.href = finalUrl;
        });
    });

    formsFetch.forEach(form => {
        // Отключаем стандартную валидацию браузера
        form.setAttribute('novalidate', 'novalidate');

        // Удаляем ошибки при вводе данных (улучшение UX)
        form.addEventListener('input', (e) => {
            if (e.target.closest('.form-field')) {
                e.target.closest('.form-field').classList.remove('error');
                const msg = e.target.closest('.form-field').querySelector('.error-message');
                if (msg) msg.textContent = '';
            }
        });

        if (form.hasAttribute('action') && form.getAttribute('action') !== '') {
            form.addEventListener('submit', async function(event) {
                event.preventDefault();

                // Запуск валидации
                if (!validateForm(form)) {
                    return;
                }

                const url = form.action;

                const method = (form.getAttribute("method") || 'POST').toUpperCase();
                const formData = new FormData(form);

                // Блокировка кнопки
                const submitButton = form.querySelector('button[type="submit"]');
                const originalButtonText = submitButton ? submitButton.innerText : 'Отправить';

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerText = 'Отправка...';
                }

                try {
                    let fetchOptions = {
                        method: method,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-Token': csrf ? csrf.content : ''
                        }
                    };

                    if (method === 'GET') {
                        const queryString = new URLSearchParams(formData).toString();
                        const separator = url.includes('?') ? '&' : '?';
                        fetchOptions.url = url + separator + queryString;
                    } else {
                        fetchOptions.body = formData;
                        fetchOptions.url = url;
                    }

                    const response = await fetch(fetchOptions.url, {
                        method: fetchOptions.method,
                        body: fetchOptions.body,
                        headers: fetchOptions.headers,
                    });

                    if (response.ok) {
                        let message = "Форма успешно отправлена";
                        let isSuccess = true;

                        try {
                            const responseData = await response.json();
                            if (responseData.message) {
                                message = responseData.message;
                            }
                            else if (responseData.success === false) {
                                isSuccess = false;
                            }
                        } catch (e) {}

                        const modalContainer = isSuccess ? documentModalSuccess : documentModalDanger;
                        const modalWindow = isSuccess ? bootstrapModalSuccess : bootstrapModalDanger;

                        if (modalContainer) {
                            const msgContainer = modalContainer.querySelector(".message");
                            if (msgContainer) {
                                msgContainer.innerHTML = message;
                            }
                            if (modalWindow) modalWindow.show();

                            for (let [key, value] of formData.entries()) {
                                const domElement = fieldsOfCurrentCard[key] ?? null;

                                if (domElement) {
                                    domElement.innerHTML = value;
                                }
                            }
                        } else {
                            alert(message);
                        }

                        if (isSuccess) {
                            if (!fieldsOfCurrentCard) {
                                form.reset();
                            }
                            clearErrors(form);
                        }

                        fieldsOfCurrentCard = [];
                    }
                    // 2. Обработка ошибок валидации (422)
                    else if (response.status === 422) {
                        try {
                            const errData = await response.json();
                            if (errData.errors) {
                                // Расставляем ошибки по полям
                                for (const [field, messages] of Object.entries(errData.errors)) {
                                    const input = form.querySelector(`[name="${field}"]`);

                                    console.log(input, field, messages);

                                    if (input) {
                                        // Берем первое сообщение из массива ошибок
                                        showFieldError(input, messages[0]);
                                    }
                                }
                            } else if (errData.message) {
                                // Если нет привязки к полям, показываем общее сообщение
                                if (bootstrapModalDanger) {
                                    const msgContainer = documentModalDanger.querySelector(".message");
                                    if (msgContainer) msgContainer.innerHTML = errData.message;
                                    bootstrapModalDanger.show();
                                } else {
                                    alert(errData.message);
                                }
                            }
                        } catch (e) {
                            alert('Ошибка валидации данных');
                        }
                    }
                    // 3. Обработка истечения сессии (419)
                    else if (response.status === 419) {
                        alert('Ваша сессия истекла. Страница будет перезагружена.');
                        window.location.reload();
                    }
                    else {
                        let errorMessage = 'Произошла ошибка при отправке.';
                        try {
                            const errData = await response.json();
                            if (errData.message) errorMessage = errData.message;
                        } catch (e) {}

                        if (bootstrapModalDanger) {
                            const msgContainer = documentModalDanger.querySelector(".message");
                            if (msgContainer) msgContainer.innerHTML = errorMessage;
                            bootstrapModalDanger.show();
                        } else {
                            alert(errorMessage);
                        }
                    }

                } catch (error) {
                    console.error('Ошибка сети:', error);
                    if (bootstrapModalDanger) {
                        const msgContainer = documentModalDanger.querySelector(".message");
                        if (msgContainer) msgContainer.innerHTML = 'Ошибка соединения с сервером';
                        bootstrapModalDanger.show();
                    } else {
                        alert('Ошибка соединения с сервером');
                    }
                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.innerText = originalButtonText;
                    }
                }
            });
        }
    });
});
