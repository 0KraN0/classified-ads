<?php $pageTitle = 'Регистрация'; require __DIR__ . '/../layouts/header.php'; ?>
<a class="back-link" href="/">← К объявлениям</a>
<section class="form-card auth-card">
    <h1>Регистрация</h1>
    <p class="muted">Создайте аккаунт, чтобы размещать объявления.</p>
    <?php if (!empty($errors)): ?>
        <div class="error-list"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form action="/register" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <label for="name">Имя</label>
        <input id="name" name="name" maxlength="80" autocomplete="name" required value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <label for="email">Электронная почта</label>
        <input id="email" name="email" type="email" maxlength="190" autocomplete="email" required value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <label for="password_confirmation">Повторите пароль</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <button class="button" type="submit">Зарегистрироваться</button>
    </form>
    <p class="auth-switch">Уже есть аккаунт? <a href="/login">Войти</a></p>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
