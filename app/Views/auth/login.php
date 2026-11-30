<?php $pageTitle = 'Вход'; require __DIR__ . '/../layouts/header.php'; ?>
<a class="back-link" href="/">← К объявлениям</a>
<section class="form-card auth-card">
    <h1>Вход</h1>
    <p class="muted">Войдите, чтобы размещать объявления.</p>
    <?php if (!empty($errors)): ?>
        <div class="error-list"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form action="/login" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <label for="email">Электронная почта</label>
        <input id="email" name="email" type="email" maxlength="190" autocomplete="email" required value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="button" type="submit">Войти</button>
    </form>
    <p class="auth-switch">Ещё нет аккаунта? <a href="/register">Зарегистрироваться</a></p>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
