<?php $pageTitle = $ad['title']; require __DIR__ . '/../layouts/header.php'; ?>
<a class="back-link" href="/">← К объявлениям</a>
<article class="detail-card">
    <div class="ad-card-top"><span class="tag"><?= htmlspecialchars($ad['category_name'], ENT_QUOTES, 'UTF-8') ?></span><span class="date"><?= htmlspecialchars($ad['city'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars(date('d.m.Y', strtotime($ad['created_at'])), ENT_QUOTES, 'UTF-8') ?></span></div>
    <h1><?= htmlspecialchars($ad['title'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="ad-author">Автор: <?= htmlspecialchars($ad['author_name'] ?: 'не указан', ENT_QUOTES, 'UTF-8') ?></p>
    <div class="detail-price"><?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽</div>
    <h2>Описание</h2>
    <p class="description"><?= nl2br(htmlspecialchars($ad['description'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php if (!empty($_SESSION['user']) && (int) $_SESSION['user']['id'] === (int) $ad['user_id']): ?>
        <div class="owner-actions"><a class="button button-secondary" href="/edit?id=<?= (int) $ad['id'] ?>">Редактировать</a><a class="back-link" href="/my-ads">Мои объявления</a></div>
    <?php endif; ?>
    <p><a class="back-link" href="/?category=<?= (int) $ad['category_id'] ?>">Все объявления категории «<?= htmlspecialchars($ad['category_name'], ENT_QUOTES, 'UTF-8') ?>»</a></p>
</article>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
