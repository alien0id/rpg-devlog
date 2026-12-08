<?php
$posts = get_all_posts();
?>

<h1>Главная страница</h1>

<?php if (empty($posts)): ?>
    <p>Постов пока нет.</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <?php require __DIR__ . '/../partials/post_card.php'; ?>
    <?php endforeach; ?>
<?php endif; ?>
