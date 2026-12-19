(() => {
    const required = {
        login: 'Введите логин.',
        fio: 'Введите ФИО.',
        phone: 'Введите телефон.',
        email: 'Введите электронную почту.',
        password: 'Введите пароль.',
        password_confirmation: 'Повторите пароль.',
    };

    const registrationRules = {
        login: (field) => /^[A-Za-z0-9]{6,}$/.test(field.value.trim())
            ? '' : 'Логин должен содержать не менее 6 латинских букв или цифр.',
        fio: (field) => /^[А-Яа-яЁё ]+$/.test(field.value.trim())
            ? '' : 'Введите ФИО кириллицей, через пробелы.',
        phone: (field) => /^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(field.value.trim())
            ? '' : 'Введите телефон в формате 8(XXX)XXX-XX-XX.',
        email: (field) => field.validity.typeMismatch
            ? 'Введите корректный адрес электронной почты.' : '',
        password: (field) => Array.from(field.value).length < 8
            ? 'Пароль должен содержать не менее 8 символов.' : '',
        password_confirmation: (field, form) => field.value === form.elements.password.value
            ? '' : 'Пароли должны совпадать.',
    };

    for (const form of document.querySelectorAll('form[data-validate]')) {
        const fields = [...form.querySelectorAll('input[required]')];
        const rules = form.dataset.validate === 'register' ? registrationRules : {};

        function validate(field) {
            const value = field.type === 'password' ? field.value : field.value.trim();
            const message = value ? (rules[field.name]?.(field, form) ?? '') : required[field.name];
            const output = document.getElementById(`${field.id}-client`);
            output.textContent = message;
            output.hidden = !message;

            if (message || field.hasAttribute('data-server-invalid')) {
                field.setAttribute('aria-invalid', 'true');
            } else {
                field.removeAttribute('aria-invalid');
            }

            return !message;
        }

        form.addEventListener('submit', (event) => {
            const invalid = fields.filter((field) => !validate(field));
            if (invalid.length) {
                event.preventDefault();
                invalid[0].focus();
            }
        });

        form.addEventListener('input', (event) => {
            const field = event.target;
            if (!fields.includes(field)) return;
            field.removeAttribute('data-server-invalid');
            document.getElementById(`${field.id}-server`).hidden = true;
            if (field.hasAttribute('aria-invalid')) validate(field);

            const confirmation = form.elements.password_confirmation;
            if (field.name === 'password' && confirmation && confirmation.value) {
                validate(confirmation);
            }
        });

        form.noValidate = true;
    }

    function checkOnSubmit(field, message, relatedFields, isInvalid) {
        function validate() {
            const invalid = isInvalid();
            message.hidden = !invalid;
            if (invalid) {
                field.setAttribute('aria-invalid', 'true');
            } else {
                field.removeAttribute('aria-invalid');
            }
            return !invalid;
        }

        field.form.addEventListener('submit', (event) => {
            if (!validate()) {
                event.preventDefault();
                field.focus();
            }
        });

        for (const related of relatedFields) {
            related.addEventListener('input', () => {
                if (!message.hidden) validate();
            });
        }
    }

    const checkoutError = document.getElementById('check-out-client-error');
    if (checkoutError) {
        const checkIn = document.getElementById('check_in');
        const checkOut = document.getElementById('check_out');
        checkOnSubmit(checkOut, checkoutError, [checkIn, checkOut],
            () => checkOut.valueAsNumber <= checkIn.valueAsNumber);
    }

    const reviewError = document.getElementById('text-client-error');
    if (reviewError) {
        const review = document.getElementById('text');
        checkOnSubmit(review, reviewError, [review],
            () => Array.from(review.value.trim()).length < review.minLength);
    }
})();
