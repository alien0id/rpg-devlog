<h1>Категория: <?= htmlspecialchars($category) ?></h1>

<?php if (empty($posts)): ?>
    <p>В этой категории пока нет постов.</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <?php require __DIR__ . '/../partials/post_card.php'; ?>
    <?php endforeach; ?>
<?php endif; ?>
