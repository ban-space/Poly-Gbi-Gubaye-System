<?php require_once __DIR__ . "/../utils/ethiopian-date.php"; ?>
<?php
// The page supplies $news, $basePath and the $newsStyle and optionally $featured.
$image = $news['image'] ?? '';
$link = $newsStyle === 'home' ? $basePath . 'pages/news.php'
    : $basePath . 'pages/news-detail.php?id=' . (int) $news['id'];
?>

<?php if (!empty($featured)): ?>
    <article class="featured-card">
        <a href="<?= htmlspecialchars($link) ?>" class="featured-image image-link">
            <img src="<?= htmlspecialchars($basePath . $image) ?>" alt="<?= htmlspecialchars(($news['alt_text'] ?? '')) ?>">
            <span class="category"><?= htmlspecialchars(($news['category'] ?? '')) ?></span>
        </a>
        <div class="featured-content">
            <div class="date"><?= htmlspecialchars(formatEthiopianDate($news['published_date'])) ?></div>
            <h2><?= htmlspecialchars($news['title']) ?></h2>
            <p><?= htmlspecialchars($news['summary']) ?></p>
            <a class="news-card__read-more" href="<?= htmlspecialchars($link) ?>">ተጨማሪ ያንብቡ <span>→</span></a>
        </div>
    </article>
<?php else: ?>
    <article class="news-card">
        <a class="news-card__image-link" href="<?= htmlspecialchars($link) ?>">
            <img src="<?= htmlspecialchars($basePath . $image) ?>" alt="<?= htmlspecialchars(($news['alt_text'] ?? '')) ?>" loading="lazy">
            <span class="news-card__tag"><?= htmlspecialchars(($news['category'] ?? '')) ?></span>
        </a>
        <div class="news-card__body">
            <time class="news-card__date"><?= htmlspecialchars(formatEthiopianDate($news['published_date'])) ?></time>
            <h3><?= htmlspecialchars($news['title']) ?></h3>
            <p><?= htmlspecialchars($news['summary']) ?></p>
            <a class="news-card__read-more" href="<?= htmlspecialchars($link) ?>">ተጨማሪ ያንብቡ <span>→</span></a>
        </div>
    </article>
<?php endif; ?>
