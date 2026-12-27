<?php
require_once __DIR__ . '/../database/content-data.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';
require_once __DIR__ . '/../utils/icons.php';

$newsId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$news = null;
if ($newsId) {
    $statement = mysqli_prepare($conn, 'SELECT * FROM news WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($statement, 'i', $newsId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $news = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($statement);
}

if (!$news) {
    http_response_code(404);
}

$articleBody = trim($news['body'] ?? '') ?: ($news['summary'] ?? '');

$relatedNews = $news ? getNews($conn, 4) : [];
$relatedNews = array_values(array_filter($relatedNews, static fn($item) => (int) $item['id'] !== (int) $news['id']));
$relatedNews = array_slice($relatedNews, 0, 3);
$basePath = '../';
?>
<!doctype html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($news['summary'] ?? 'የግቢ ጉባኤ ዜና', ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#1A237E">
    <title><?= htmlspecialchars($news['title'] ?? 'ዜና አልተገኘም', ENT_QUOTES, 'UTF-8') ?> | ዜና</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <link rel="stylesheet" href="../assets/css/news-card.css">
    <link rel="stylesheet" href="../assets/css/news-detail.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="news-detail-page">
<?php $activePage = 'news.php'; include __DIR__ . '/../components/header.php'; ?>
<main class="article-page">
    <?php if (!$news): ?>
        <section class="article-not-found container">
            <h1>ዜናው አልተገኘም</h1>
            <p>የጠየቁት ዜና የለም ወይም ከዚህ በፊት ተወግዷል።</p>
            <a class="article-back" href="news.php">← ወደ ዜና ይመለሱ</a>
        </section>
    <?php else: ?>
        <article class="article container">
            <nav class="article-nav" aria-label="nav">
                <a href="../index.php">መነሻ</a><span aria-hidden="true">›</span>
                <a href="news.php">ዜና</a><span aria-hidden="true">›</span>
                <span><?= htmlspecialchars($news['category'] ?? 'ዜና', ENT_QUOTES, 'UTF-8') ?></span>
            </nav>
            <header class="article-header">
                <span class="article-category"><?= htmlspecialchars($news['category'] ?? 'ዜና', ENT_QUOTES, 'UTF-8') ?></span>
                <span class="article-date"><?= htmlspecialchars(formatEthiopianDate($news['published_date']), ENT_QUOTES, 'UTF-8') ?></span>
                <h1><?= htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="article-summary"><?= htmlspecialchars($news['summary'], ENT_QUOTES, 'UTF-8') ?></p>
            </header>
            <?php if (!empty($news['image'])): ?>
                <figure class="article-figure">
                    <img src="<?= htmlspecialchars($news['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($news['alt_text'] ?? $news['title'], ENT_QUOTES, 'UTF-8') ?>">
                </figure>
            <?php endif; ?>
            <div class="article-body">
                <?php foreach (preg_split('/\R\s*\R/', trim($articleBody)) as $paragraph): ?>
                    <?php if (trim($paragraph) !== ''): ?><p><?= nl2br(htmlspecialchars(trim($paragraph), ENT_QUOTES, 'UTF-8')) ?></p><?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="article-footer"><a class="article-back" href="news.php">← ወደ ዜና ይመለሱ</a></div>
        </article>
        <?php if ($relatedNews): ?>
            <section class="article-related container" aria-labelledby="related-title">
                <h2 id="related-title">ተዛማጅ ዜናዎች</h2>
                <div class="article-related-grid">
                    <?php $newsStyle = 'listing'; foreach ($relatedNews as $news): include __DIR__ . '/../components/news-card.php'; endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
