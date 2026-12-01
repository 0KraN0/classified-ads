<?php $pageTitle = 'Мои объявления'; require __DIR__ . '/../layouts/header.php'; ?>
<section class="page-heading">
    <h1>Мои объявления</h1>
    <p class="muted">Здесь можно просматривать и редактировать опубликованные вами объявления.</p>
</section>
<?php if (!$ads): ?>
    <div class="empty-state"><h2>У вас пока нет объявлений</h2><p>Разместите первое объявление, чтобы оно появилось здесь.</p><a href="/create">Разместить объявление</a></div>
<?php else: ?>
    <div class="my-ads-list">
        <?php foreach ($ads as $ad): ?>
            <article class="my-ad-row">
                <div class="my-ad-info">
                    <span class="tag"><?= htmlspecialchars($ad['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h2><a href="/ad?id=<?= (int) $ad['id'] ?>"><?= htmlspecialchars($ad['title'], ENT_QUOTES, 'UTF-8') ?></a></h2>
                    <p class="muted"><?= htmlspecialchars($ad['city'], ENT_QUOTES, 'UTF-8') ?> · <?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽ · <?= htmlspecialchars(date('d.m.Y', strtotime($ad['created_at'])), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="my-ad-actions">
                    <a class="button button-secondary" href="/edit?id=<?= (int) $ad['id'] ?>">Изменить</a>
                    <form action="/delete" method="post" onsubmit="return confirm('Удалить это объявление?');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= (int) $ad['id'] ?>">
                        <button class="button button-danger" type="submit">Удалить</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
