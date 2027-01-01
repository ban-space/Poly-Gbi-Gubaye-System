<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';

$activeAdminPage = 'students';
$students = getAdminStudents($conn);
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ተማሪዎች | ፖሊ ግቢ ጉባኤ</title>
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
                    <div><h1>ተማሪዎች</h1><p><?= count($students) ?> ተማሪዎች</p></div>
                </div>
                <section class="admin-people-panel">
                    <label class="admin-people-search">
                        <?= getIcon('search') ?>
                        <input type="search" placeholder="ተማሪ ፈልግ..." data-people-search>
                    </label>
                    <?php if ($students): ?>
                        <div class="admin-people-table-wrap">
                            <table class="admin-people-table">
                                <thead><tr><th>ተማሪ</th><th>የትምህርት መረጃ</th><th>ቤተሰብ</th><th>ስልክ</th></tr></thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <?php
                                        $avatarName = $student['full_name'];
                                        $avatarPhoto = !empty($student['photo']) ? '../' . ltrim($student['photo'], '/') : '';
                                        $avatarSize = 42;
                                        $avatarClass = 'admin-people-avatar';
                                        ?>
                                        <tr data-people-row data-people-name="<?= htmlspecialchars(mb_strtolower($student['full_name'] . ' ' . $student['phone'] . ' ' . ($student['family_name'] ?? ''), 'UTF-8')) ?>">
                                            <td><div class="admin-people-person"><?php include __DIR__ . '/../components/avatar.php'; ?><strong><?= htmlspecialchars($student['full_name']) ?></strong></div></td>
                                            <td><strong><?= htmlspecialchars($student['department'] ?: 'ዲፓርትመንት አልተገለጸም') ?></strong><small><?= htmlspecialchars($student['academic_year'] ?: 'ዓመት አልተገለጸም') ?></small></td>
                                            <td><?= htmlspecialchars($student['family_name'] ?: 'ቤተሰብ አልተመደበም') ?></td>
                                            <td><?= htmlspecialchars($student['phone']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="admin-people-empty" data-people-empty hidden>ምንም ተማሪ አልተገኘም።</p>
                    <?php else: ?>
                        <p class="admin-people-empty">ገና ተማሪ አልተመዘገበም።</p>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
