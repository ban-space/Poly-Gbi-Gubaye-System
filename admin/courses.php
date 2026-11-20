<?php
/**
 * Admin — Manage Courses — ኮርሶች አስተዳደር
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/courses.php';

$admin_page = 'courses';
$page_title = 'ኮርሶች';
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
        <h1 class="admin-page-title font-serif">ኮርሶች አስተዳደር</h1>
        <a href="course-form.php" class="btn btn-primary btn-sm"><i data-lucide="plus" class="icon-xs"></i> አዲስ ኮርስ ጨምር</a>
    </div>
    <div class="admin-card">
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead><tr><th>ስም</th><th>ሁኔታ</th><th>ተማሪዎች</th><th>ቆይታ</th><th>የመጀመሪያ ቀን</th><th>ድርጊቶች</th></tr></thead>
                <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td class="font-medium"><?php echo $c['title']; ?></td>
                    <td><span class="badge badge-<?php echo $c['status']; ?>"><?php echo getStatusLabel($c['status']); ?></span></td>
                    <td><?php echo $c['enrolled']; ?>/<?php echo $c['capacity']; ?></td>
                    <td><?php echo $c['duration']; ?></td>
                    <td><?php echo $c['startDate']; ?></td>
                    <td class="table-actions">
                        <a href="course-form.php?id=<?php echo $c['id']; ?>" class="btn btn-ghost btn-sm"><i data-lucide="edit-2" class="icon-xs"></i> አርም</a>
                        <button class="btn btn-ghost btn-sm btn-danger" onclick="confirmDelete('<?php echo $c['title']; ?>')"><i data-lucide="trash-2" class="icon-xs"></i> ሰርዝ</button>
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
