<?php
/**
 * Admin — Manage News — ዜና አስተዳደር
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/news.php';

$admin_page = 'news';
$page_title = 'ዜና';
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
        <h1 class="admin-page-title font-serif">ዜና አስተዳደር</h1>
        <a href="news-form.php" class="btn btn-primary btn-sm"><i data-lucide="plus" class="icon-xs"></i> አዲስ ዜና ጨምር</a>
    </div>
    <div class="admin-card">
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead><tr><th>ርዕስ</th><th>መለያ</th><th>ቀን</th><th>ድርጊቶች</th></tr></thead>
                <tbody>
                <?php foreach ($news as $n): ?>
                <tr>
                    <td class="font-medium"><?php echo $n['title']; ?></td>
                    <td><span class="badge badge-gold"><?php echo $n['tag']; ?></span></td>
                    <td><?php echo $n['date']; ?></td>
                    <td class="table-actions">
                        <a href="news-form.php?id=<?php echo $n['id']; ?>" class="btn btn-ghost btn-sm"><i data-lucide="edit-2" class="icon-xs"></i> አርም</a>
                        <button class="btn btn-ghost btn-sm btn-danger" onclick="confirmDelete('<?php echo $n['title']; ?>')"><i data-lucide="trash-2" class="icon-xs"></i> ሰርዝ</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<script src="<?php echo JS_URL; ?>/admin.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
