<?php
// The page supplies $news, $basePath and the $newsStyle and optionally $featured.
$image = $news['image'];
if (strpos($image, 'https://') !== 0) {
    $image = $basePath . $image;
}
$link = $newsStyle === 'home' ? $basePath . 'pages/news.php' : ($news['link'] === '' ? '' : $basePath . $news['link']);
?>

<?php if (!empty($featured)): ?>
    <article class="featured-card">
        <a href="<?= htmlspecialchars($link) ?>" class="featured-image image-link">
            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($news['alt']) ?>">
            <span class="category"><?= htmlspecialchars($news['category']) ?></span>
        </a>
        <div class="featured-content">
            <div class="date"><?= htmlspecialchars($news['date']) ?></div>
            <h2><?= htmlspecialchars($news['title']) ?></h2>
            <p><?= htmlspecialchars($news['summary']) ?></p>
        </div>
    </article>
<?php elseif ($newsStyle === 'home'): ?>
    <article class="news-card">
        <a class="news-card__image-link" href="<?= htmlspecialchars($link) ?>">
            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($news['alt']) ?>" loading="lazy">
            <span class="news-card__tag"><?= htmlspecialchars($news['category']) ?></span>
        </a>
        <div class="news-card__body">
            <time class="news-card__date"><?= htmlspecialchars($news['date']) ?></time>
            <h3><?= htmlspecialchars($news['title']) ?></h3>
            <p><?= htmlspecialchars($news['summary']) ?></p>
            <a class="news-card__read-more" href="<?= htmlspecialchars($link) ?>">ተጨማሪ ያንብቡ <span>→</span></a>
        </div>
    </article>
<?php else: ?>
    <article class="news-card">
        <a class="card-image image-link" href="<?= htmlspecialchars($link) ?>">
            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($news['alt']) ?>">
            <span class="category"><?= htmlspecialchars($news['category']) ?></span>
        </a>
        <div class="card-content">
            <div class="date"><?= htmlspecialchars($news['date']) ?></div>
            <h3><?= htmlspecialchars($news['title']) ?></h3>
            <p><?= htmlspecialchars($news['summary']) ?></p>
        </div>
    </article>
<?php endif; ?>
