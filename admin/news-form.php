<?php
/**
 * Admin — Add/Edit News Form — ዜና ቅጽ
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/news.php';

$admin_page = 'news-form';
$news_id = $_GET['id'] ?? '';
$article = null;
foreach ($news as $n) { if ($n['id'] === $news_id) { $article = $n; break; } }
$is_edit = $article !== null;
$page_title = $is_edit ? 'ዜና አርም' : 'አዲስ ዜና ጨምር';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Location: news.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="am" dir="ltr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?> አስተዳደር</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>/style.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>/admin.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>/responsive.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="admin-layout">
<?php require_once __DIR__ . '/sidebar.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <button class="sidebar-toggle" id="sidebarToggle"><i data-lucide="menu"></i></button>
        <h1 class="admin-page-title font-serif"><?php echo $page_title; ?></h1>
    </div>
    <div class="admin-card">
        <form method="POST" class="admin-form">
            <div class="form-group"><label class="form-label">ርዕስ *</label>
                <input type="text" name="title" class="form-input" value="<?php echo $article['title'] ?? ''; ?>" required></div>
            <div class="form-group"><label class="form-label">አጭር ማጠቃለያ *</label>
                <textarea name="excerpt" class="form-textarea" rows="2" required><?php echo $article['excerpt'] ?? ''; ?></textarea></div>
            <div class="form-group"><label class="form-label">ሙሉ ጽሑፍ *</label>
                <textarea name="body" class="form-textarea" rows="8" required><?php echo isset($article['body']) ? implode("\n\n", $article['body']) : ''; ?></textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">መለያ *</label>
                    <input type="text" name="tag" class="form-input" value="<?php echo $article['tag'] ?? ''; ?>" placeholder="በዓላት" required></div>
                <div class="form-group"><label class="form-label">ቀን *</label>
                    <input type="text" name="date" class="form-input" value="<?php echo $article['date'] ?? ''; ?>" placeholder="ጥቅምት 5, 2017" required></div>
            </div>
            <div class="form-group"><label class="form-label">የምስል URL</label>
                <input type="url" name="image" class="form-input" value="<?php echo $article['image'] ?? ''; ?>" placeholder="https://..."></div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i data-lucide="save" class="icon-xs"></i> <?php echo $is_edit ? 'ለውጦችን ያስቀምጡ' : 'ዜና ጨምር'; ?></button>
                <a href="news.php" class="btn btn-secondary">ሰርዝ</a>
            </div>
        </form>
    </div>
</main>
<script src="<?php echo JS_URL; ?>/admin.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
