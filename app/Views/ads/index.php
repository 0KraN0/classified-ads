<?php $pageTitle = 'Все объявления'; require __DIR__ . '/../layouts/header.php'; ?>
<section class="hero">
    <div><p class="eyebrow">Найди то, что нужно</p><h1>Объявления рядом</h1><p>Покупай и продавай вещи просто и удобно.</p></div>
    <a class="button" href="/create">+ Разместить объявление</a>
</section>
<section class="search-section" aria-label="Поиск объявлений">
    <form class="search-form" action="/" method="get" role="search">
        <?php if ($selectedCategory !== null): ?>
            <input type="hidden" name="category" value="<?= (int) $selectedCategory['id'] ?>">
        <?php endif; ?>
        <label class="visually-hidden" for="ad-search">Поиск по названию объявления</label>
        <input id="ad-search" type="search" name="q" maxlength="120" placeholder="Например, велосипед или смартфон" value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>">
        <button class="button" type="submit">Найти</button>
        <?php if ($searchQuery !== ''): ?>
            <a class="search-clear" href="<?= $selectedCategory !== null ? '/?category=' . (int) $selectedCategory['id'] : '/' ?>">Сбросить</a>
        <?php endif; ?>
    </form>
</section>
<section class="category-section" aria-label="Категории объявлений">
    <h2>Категории</h2>
    <div class="category-list">
        <?php $allParams = $searchQuery !== '' ? ['q' => $searchQuery] : []; ?>
        <a class="category-chip<?= $selectedCategory === null ? ' active' : '' ?>" href="<?= $allParams ? '/?' . htmlspecialchars(http_build_query($allParams), ENT_QUOTES, 'UTF-8') : '/' ?>">Все объявления</a>
        <?php foreach ($categories as $category): ?>
            <?php $categoryParams = $allParams + ['category' => (int) $category['id']]; ?>
            <a class="category-chip<?= $selectedCategory && (int) $selectedCategory['id'] === (int) $category['id'] ? ' active' : '' ?>" href="/?<?= htmlspecialchars(http_build_query($categoryParams), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </div>
</section>
<?php if ($searchQuery !== ''): ?>
    <h2>Результаты поиска: «<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>»</h2>
<?php elseif ($selectedCategory !== null): ?>
    <h2>Объявления: <?= htmlspecialchars($selectedCategory['name'], ENT_QUOTES, 'UTF-8') ?></h2>
<?php else: ?>
    <h2>Последние объявления</h2>
<?php endif; ?>
<?php if (!$ads): ?>
    <div class="empty-state">
        <?php if ($searchQuery !== ''): ?>
            <h3>Ничего не найдено</h3><p>Попробуйте изменить поисковый запрос или выбрать другую категорию.</p>
        <?php elseif ($selectedCategory !== null): ?>
            <h3>В этой категории пока нет объявлений</h3><p>Вы можете разместить первое объявление.</p>
        <?php else: ?>
            <h3>Объявлений пока нет</h3><p>Вы можете разместить первое объявление.</p>
        <?php endif; ?>
        <a href="/create">Добавить объявление</a>
    </div>
<?php else: ?>
    <div class="ad-grid">
    <?php foreach ($ads as $ad): ?>
        <article class="ad-card">
            <div class="ad-card-top"><span class="tag"><?= htmlspecialchars($ad['category_name'], ENT_QUOTES, 'UTF-8') ?></span><span class="date"><?= htmlspecialchars($ad['city'], ENT_QUOTES, 'UTF-8') ?></span></div>
            <h3><a href="/ad?id=<?= (int) $ad['id'] ?>"><?= htmlspecialchars($ad['title'], ENT_QUOTES, 'UTF-8') ?></a></h3>
            <p><?= htmlspecialchars(mb_strimwidth($ad['description'], 0, 130, '…'), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="ad-author">Автор: <?= htmlspecialchars($ad['author_name'] ?: 'не указан', ENT_QUOTES, 'UTF-8') ?></p>
            <strong class="price"><?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽</strong>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
