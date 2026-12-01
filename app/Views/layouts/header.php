<?php $currentUser = $_SESSION['user'] ?? null; ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Объявления', ENT_QUOTES, 'UTF-8') ?> — Объявления</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="/">Объявления</a>
        <nav>
            <a href="/">Все объявления</a>
            <?php if ($currentUser): ?>
                <a href="/my-ads">Мои объявления</a>
                <span class="user-greeting"><?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <a class="nav-button" href="/create">Разместить объявление</a>
                <form class="logout-form" action="/logout" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="nav-link-button" type="submit">Выйти</button>
                </form>
            <?php else: ?>
                <a href="/login">Войти</a>
                <a href="/register">Регистрация</a>
                <a class="nav-button" href="/create">Разместить объявление</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
