<?php
/**
 * Admin Dashboard — ዳሽቦርድ
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/courses.php';
require_once __DIR__ . '/../data/families.php';
require_once __DIR__ . '/../data/news.php';

$admin_page = 'dashboard';
$page_title = 'ዳሽቦርድ';

$total_students = 0;
foreach ($families as $f) { $total_students += count($f['members']); }
$active_courses = 0;
foreach ($courses as $c) { if ($c['status'] !== 'closed') $active_courses++; }
?>
<!DOCTYPE html>
<html lang="am" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?> አስተዳደር</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700;800&family=Noto+Serif+Ethiopic:wght@500;600;700;800&display=swap" rel="stylesheet">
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
        <h1 class="admin-page-title font-serif">ዳሽቦርድ</h1>
    </div>

    <!-- Stat Cards -->
    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-icon bg-blue"><i data-lucide="users"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value"><?php echo $total_students; ?></div>
                <div class="admin-stat-label">ጠቅላላ ተማሪዎች</div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon bg-green"><i data-lucide="book-open"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value"><?php echo $active_courses; ?></div>
                <div class="admin-stat-label">ንቁ ኮርሶች</div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon bg-gold"><i data-lucide="heart"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value"><?php echo count($families); ?></div>
                <div class="admin-stat-label">ጠቅላላ ቤተሰቦች</div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon bg-purple"><i data-lucide="user-plus"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">24</div>
                <div class="admin-stat-label">አዲስ ምዝገባዎች</div>
            </div>
        </div>
    </div>

    <!-- Recent Courses Table -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">ኮርሶች</h2>
            <a href="courses.php" class="btn btn-ghost btn-sm">ሁሉንም ይመልከቱ</a>
        </div>
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead><tr><th>ስም</th><th>ሁኔታ</th><th>ተማሪዎች</th><th>የመጀመሪያ ቀን</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($courses, 0, 5) as $c): ?>
                <tr>
                    <td class="font-medium"><?php echo $c['title']; ?></td>
                    <td><span class="badge badge-<?php echo $c['status']; ?>"><?php echo getStatusLabel($c['status']); ?></span></td>
                    <td><?php echo $c['enrolled']; ?>/<?php echo $c['capacity']; ?></td>
                    <td><?php echo $c['startDate']; ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent News -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">የቅርብ ጊዜ ዜናዎች</h2>
            <a href="news.php" class="btn btn-ghost btn-sm">ሁሉንም ይመልከቱ</a>
        </div>
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead><tr><th>ርዕስ</th><th>መለያ</th><th>ቀን</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($news, 0, 5) as $n): ?>
                <tr>
                    <td class="font-medium"><?php echo $n['title']; ?></td>
                    <td><span class="badge badge-gold"><?php echo $n['tag']; ?></span></td>
                    <td><?php echo $n['date']; ?></td>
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
