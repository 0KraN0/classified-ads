<?php $pageTitle = 'Все объявления'; require __DIR__ . '/../layouts/header.php'; ?>
<section class="hero">
    <div><p class="eyebrow">Найди то, что нужно</p><h1>Объявления рядом</h1><p>Покупай и продавай вещи просто и удобно.</p></div>
    <a class="button" href="/create">+ Разместить объявление</a>
</section>
<section class="category-section" aria-label="Категории объявлений">
    <h2>Категории</h2>
    <div class="category-list">
        <a class="category-chip<?= $selectedCategory === null ? ' active' : '' ?>" href="/">Все объявления</a>
        <?php foreach ($categories as $category): ?>
            <a class="category-chip<?= $selectedCategory && (int) $selectedCategory['id'] === (int) $category['id'] ? ' active' : '' ?>" href="/?category=<?= (int) $category['id'] ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </div>
</section>
<h2><?= $selectedCategory ? 'Объявления: ' . htmlspecialchars($selectedCategory['name'], ENT_QUOTES, 'UTF-8') : 'Последние объявления' ?></h2>
<?php if (!$ads): ?>
    <div class="empty-state"><h3>В этой категории пока нет объявлений</h3><p>Вы можете разместить первое объявление.</p><a href="/create">Добавить объявление</a></div>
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
