document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('application-form');
    const formContent = document.getElementById('form-content');
    const errorEl = document.getElementById('error-message');
    const successEl = document.getElementById('success-message');
    const submitBtn = form.querySelector('.form-submit');
    const defaultBtnText = submitBtn.textContent;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        hideMessage(errorEl);
        hideMessage(successEl);

        const payload = {
            name: form.name.value.trim(),
            email: form.email.value.trim(),
            phone: form.phone.value.trim(),
        };

        setLoading(true);

        try {
            const response = await fetch('api/submit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify(payload),
            });

            let data;

            try {
                data = await response.json();
            } catch {
                showMessage(errorEl, 'Сервер вернул некорректный ответ. Проверьте, что PHP запущен через php -S localhost:8000.');
                return;
            }

            if (data.success) {
                formContent.hidden = true;
                showMessage(successEl, data.message || 'Заявка успешно отправлена!');
                return;
            }

            showMessage(errorEl, data.message || 'Не удалось отправить заявку.');
        } catch {
            showMessage(errorEl, 'Не удалось связаться с сервером. Запустите: php -S localhost:8000');
        } finally {
            setLoading(false);
        }
    });

    function setLoading(isLoading) {
        submitBtn.disabled = isLoading;
        submitBtn.textContent = isLoading ? 'Отправка...' : defaultBtnText;
    }

    function showMessage(element, text) {
        element.textContent = text;
        element.hidden = false;
    }

    function hideMessage(element) {
        element.hidden = true;
        element.textContent = '';
    }
});
