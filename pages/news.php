<?php
/**
 * News List Page — ዜናዎች
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/news.php';

$page_title = 'ዜናዎች';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title font-serif">ዜናዎች</h1>
        <p class="page-subtitle">የግቢ ጉባኤያችን ወቅታዊ ዜናዎች፣ ዝግጅቶችና ማስታወቂያዎች</p>
    </div>
</section>

<section class="container section-sm">
    <div class="card-grid card-grid-3">
        <?php foreach ($news as $article): ?>
        <a href="news-detail.php?id=<?php echo $article['id']; ?>" class="news-card card">
            <div class="card-image-wrapper">
                <img src="<?php echo $article['image']; ?>" alt="" class="card-image">
            </div>
            <div class="card-body">
                <div class="card-meta">
                    <span class="badge badge-gold"><?php echo $article['tag']; ?></span>
                    <span class="news-date"><?php echo $article['date']; ?></span>
                </div>
                <h3 class="card-title"><?php echo $article['title']; ?></h3>
                <p class="card-desc"><?php echo truncateText($article['excerpt'], 100); ?></p>
                <span class="card-link">ተጨማሪ ያንብቡ <i data-lucide="arrow-right" class="icon-xs"></i></span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
