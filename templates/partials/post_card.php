<article>
    <h2>
        <a href="/post/<?= $post['slug'] ?>">
            <?= htmlspecialchars($post['title']) ?>
        </a>
    </h2>
    <small><?= htmlspecialchars($post['date']) ?> | <a href="/category/<?= $post['category'] ?>"><?= htmlspecialchars($post['category']) ?></a></small>
    <p><?= nl2br(htmlspecialchars(mb_substr($post['content'], 0, 150))) ?>...</p>
</article>