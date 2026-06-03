<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявка</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="page">
        <section class="form-card">
            <h1 class="form-card__title">Оставить заявку</h1>
            <div id="error-message" class="message message--error" hidden></div>
            <div id="success-message" class="message message--success" hidden></div>

            <div id="form-content">
            <p class="form-card__subtitle">Заполните форму, и мы свяжемся с вами</p>

            <form id="application-form" class="application-form" novalidate>
                <div class="form-field">
                    <label class="form-field__label" for="name">Имя</label>
                    <input
                        class="form-field__input"
                        type="text"
                        id="name"
                        name="name"
                        autocomplete="name"
                        placeholder="Иван Иванов"
                        required
                    >
                </div>

                <div class="form-field">
                    <label class="form-field__label" for="email">Email</label>
                    <input
                        class="form-field__input"
                        type="email"
                        id="email"
                        name="email"
                        autocomplete="email"
                        placeholder="example@mail.ru"
                        required
                    >
                </div>

                <div class="form-field">
                    <label class="form-field__label" for="phone">Телефон</label>
                    <input
                        class="form-field__input"
                        type="tel"
                        id="phone"
                        name="phone"
                        autocomplete="tel"
                        placeholder="+7 (999) 123-45-67"
                        required
                    >
                </div>

                <button class="form-submit" type="submit">Отправить</button>
            </form>
            </div>
        </section>
    </main>
    <script src="assets/form.js" defer></script>
</body>
</html>
