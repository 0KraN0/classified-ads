<?php $pageTitle = 'Редактирование объявления'; $formData = $data ?? $ad; require __DIR__ . '/../layouts/header.php'; ?>
<a class="back-link" href="/my-ads">← К моим объявлениям</a>
<section class="form-card">
    <h1>Редактирование объявления</h1>
    <?php if (!empty($errors)): ?><div class="error-list"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form action="/edit?id=<?= (int) $ad['id'] ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <label for="title">Название</label><input id="title" name="title" maxlength="120" required value="<?= htmlspecialchars((string) ($formData['title']), ENT_QUOTES, 'UTF-8') ?>">
        <label for="description">Описание</label><textarea id="description" name="description" rows="6" required><?= htmlspecialchars((string) ($formData['description']), ENT_QUOTES, 'UTF-8') ?></textarea>
        <label for="category_id">Категория</label>
        <select id="category_id" name="category_id" required>
            <option value="">Выберите категорию</option>
            <?php foreach ($categories as $category): $selectedCategoryId = $formData['category_id']; ?>
                <option value="<?= (int) $category['id'] ?>"<?= (string) $selectedCategoryId === (string) $category['id'] ? ' selected' : '' ?>><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
        <div class="form-row"><div><label for="price">Цена, ₽</label><input id="price" name="price" type="number" min="0" step="0.01" required value="<?= htmlspecialchars((string) ($formData['price']), ENT_QUOTES, 'UTF-8') ?>"></div><div><label for="city">Город</label><input id="city" name="city" maxlength="80" required value="<?= htmlspecialchars((string) ($formData['city']), ENT_QUOTES, 'UTF-8') ?>"></div></div>
        <button class="button" type="submit">Сохранить изменения</button>
    </form>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
