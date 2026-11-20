<?php
/**
 * News Detail Page — የዜና ዝርዝር
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/news.php';

$news_id = $_GET['id'] ?? '';
$article = null;
foreach ($news as $n) { if ($n['id'] === $news_id) { $article = $n; break; } }

if (!$article) {
    $page_title = 'ዜና አልተገኘም';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h3>ዜናው አልተገኘም</h3><a href="news.php" class="btn btn-primary">ወደ ዜናዎች ተመለስ</a></div></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$page_title = $article['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="news-detail-hero">
    <img src="<?php echo $article['image']; ?>" alt="" class="news-detail-image">
    <div class="news-detail-overlay"></div>
</section>

<article class="container section news-detail-article">
    <a href="news.php" class="back-link"><i data-lucide="arrow-left" class="icon-sm"></i> ወደ ዜናዎች ተመለስ</a>
    <div class="news-detail-meta">
        <span class="badge badge-gold"><?php echo $article['tag']; ?></span>
        <span class="news-date"><?php echo $article['date']; ?></span>
    </div>
    <h1 class="news-detail-title font-serif"><?php echo $article['title']; ?></h1>
    <div class="news-detail-body">
        <?php foreach ($article['body'] as $paragraph): ?>
        <p><?php echo $paragraph; ?></p>
        <?php endforeach; ?>
    </div>
</article>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
