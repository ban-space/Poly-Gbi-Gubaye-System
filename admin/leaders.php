<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';

$activeAdminPage = 'leaders';
$leaders = getAdminLeaders($conn);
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
                    <div><h1>መሪዎች</h1><p><?= count($leaders) ?> መሪዎች</p></div>
                </div>
                <section class="admin-people-panel">
                    <label class="admin-people-search">
                        <?= getIcon('search') ?>
                        <input type="search" placeholder="መሪ ፈልግ..." data-people-search>
                    </label>
                    <?php if ($leaders): ?>
                        <div class="admin-people-table-wrap">
                            <table class="admin-people-table">
                                <thead><tr><th>መሪ</th><th>ፆታ</th><th>የትምህርት መረጃ</th><th>የቤተሰብ መሪነት</th><th>ስልክ</th></tr></thead>
                                <tbody>
                                    <?php foreach ($leaders as $leader): ?>
                                        <?php
                                        $avatarName = $leader['full_name'];
                                        $avatarPhoto = !empty($leader['photo']) ? '../' . ltrim($leader['photo'], '/') : '';
                                        $avatarSize = 42;
                                        $avatarClass = 'admin-people-avatar';
                                        ?>
                                        <tr data-people-row data-people-name="<?= htmlspecialchars(mb_strtolower($leader['full_name'] . ' ' . $leader['phone'] . ' ' . ($leader['family_names'] ?? ''), 'UTF-8')) ?>">
                                            <td><div class="admin-people-person"><?php include __DIR__ . '/../components/avatar.php'; ?><strong><?= htmlspecialchars($leader['full_name']) ?></strong></div></td>
                                            <td><?= $leader['gender'] === 'female' ? 'ሴት' : 'ወንድ' ?></td>
                                            <td><strong><?= htmlspecialchars($leader['department'] ?: 'ዲፓርትመንት አልተገለጸም') ?></strong><small><?= htmlspecialchars($leader['academic_year'] ?: 'ዓመት አልተገለጸም') ?></small></td>
                                            <td><?= htmlspecialchars($leader['family_names'] ?: 'አልተመደበም') ?></td>
                                            <td><?= htmlspecialchars($leader['phone']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="admin-people-empty" data-people-empty hidden>ምንም መሪ አልተገኘም።</p>
                    <?php else: ?>
                        <p class="admin-people-empty">ገና መሪ አልተመዘገበም።</p>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
