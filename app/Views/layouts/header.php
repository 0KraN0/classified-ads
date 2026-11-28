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
        <nav><a href="/">Все объявления</a><a class="nav-button" href="/create">Разместить объявление</a></nav>
    </div>
</header>
<main class="container">
