<?php $pageTitle = $ad['title']; require __DIR__ . '/../layouts/header.php'; ?>
<a class="back-link" href="/">← К объявлениям</a>
<article class="detail-card">
    <div class="ad-card-top"><span class="tag"><?= htmlspecialchars($ad['city'], ENT_QUOTES, 'UTF-8') ?></span><span class="date">Опубликовано <?= htmlspecialchars(date('d.m.Y', strtotime($ad['created_at'])), ENT_QUOTES, 'UTF-8') ?></span></div>
    <h1><?= htmlspecialchars($ad['title'], ENT_QUOTES, 'UTF-8') ?></h1>
    <div class="detail-price"><?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽</div>
    <h2>Описание</h2>
    <p class="description"><?= nl2br(htmlspecialchars($ad['description'], ENT_QUOTES, 'UTF-8')) ?></p>
</article>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
