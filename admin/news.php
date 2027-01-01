<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/news-data.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';

$activeAdminPage = 'news';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_news_id'])) {
    $newsId = (int) $_POST['delete_news_id'];
    if (deleteAdminNews($conn, $newsId)) {
        header('Location: news.php?deleted=1');
    } else {
        header('Location: news.php?delete_error=1');
    }
    exit;
}

$news = getNews($conn);
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ዜና | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-news.css">
    <script src="../assets/js/admin.js" defer></script>
    <script src="../assets/js/admin-news.js" defer></script>
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <div class="admin-main">
            <main class="admin-content admin-news-content">
                <button class="admin-menu-button admin-page-menu" type="button" data-admin-menu>
                    <span></span><span></span><span></span>
                </button>

                <?php if (isset($_GET['deleted'])): ?>
                    <p class="admin-news-notice">ዜናው ተሰርዟል።</p>
                <?php elseif (isset($_GET['delete_error'])): ?>
                    <p class="admin-news-error">ዜናውን መሰረዝ አልተቻለም።</p>
                <?php endif; ?>

                <div class="admin-news-heading">
                    <div>
                        <h1>ሁሉም ዜናዎች</h1>
                        <p><?= count($news) ?> ዜናዎች</p>
                    </div>
                    <a class="admin-news-add" href="news-form.php"><?= getIcon('plus') ?><span>አዲስ ዜና ጨምር</span></a>
                </div>

                <section class="admin-news-panel">
                    <div class="admin-news-tools">
                        <label class="admin-news-search">
                            <?= getIcon('search') ?>
                            <input type="search" placeholder="ዜና ፈልግ..." data-news-search>
                        </label>
                    </div>

                    <?php if ($news): ?>
                        <div class="admin-news-table-wrap">
                            <table class="admin-news-table">
                                <thead>
                                    <tr>
                                        <th>ዜና</th>
                                        <th>ቀን</th>
                                        <th>ድርጊቶች</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($news as $item): ?>
                                        <?php include __DIR__ . '/components/news-row.php'; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="admin-news-empty" data-news-empty hidden>ምንም ዜና አልተገኘም።</p>
                    <?php else: ?>
                        <p class="admin-news-empty">ገና ዜና አልተጨመረም።</p>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
