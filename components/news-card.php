<?php require_once __DIR__ . "/../utils/ethiopian-date.php"; ?>
<?php
// The page supplies $news, $basePath and $newsStyle.
$image = $news['image'] ?? '';
$link = $newsStyle === 'home' ? $basePath . 'pages/news.php'
    : $basePath . 'pages/news-detail.php?id=' . (int) $news['id'];
?>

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
