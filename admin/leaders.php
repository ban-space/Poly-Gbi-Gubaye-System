<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';

$activeAdminPage = 'leaders';
$families = getAdminFamilyDirectory($conn);
$leaderCount = count(array_filter($families, static fn($family) => !empty($family['father_name'])))
    + count(array_filter($families, static fn($family) => !empty($family['mother_name'])));
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>መሪዎች | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-people.css">
    <script src="../assets/js/admin.js" defer></script>
    <script src="../assets/js/admin-people.js" defer></script>
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>
        <div class="admin-main">
            <main class="admin-content">
                <button class="admin-menu-button admin-page-menu" type="button" data-admin-menu><span></span><span></span><span></span></button>
                <div class="admin-people-heading">
                    <div><h1>መሪዎች</h1><p><?= $leaderCount ?> የቤተሰብ አባቶችና እናቶች</p></div>
                </div>
                <label class="admin-people-search admin-leaders-search">
                    <?= getIcon('search') ?>
                    <input type="search" placeholder="መሪ ወይም ቤተሰብ ፈልግ..." data-people-search>
                </label>

                <?php if ($families): ?>
                    <div class="admin-leader-grid">
                        <?php foreach ($families as $family): ?>
                            <?php include __DIR__ . '/components/leader-family-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <p class="admin-people-empty" data-people-empty hidden>ምንም መሪ አልተገኘም።</p>
                <?php else: ?>
                    <p class="admin-people-empty">ገና ቤተሰብ አልተመዘገበም።</p>
                <?php endif; ?>
            </main>
        </div>
    </div>
</body>
</html>
