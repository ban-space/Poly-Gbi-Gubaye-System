<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/course-data.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';

$activeAdminPage = 'courses';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_course_id'])) {
    $courseId = (int) $_POST['delete_course_id'];
    if (deleteAdminCourse($conn, $courseId)) {
        header('Location: courses.php?deleted=1');
    } else {
        header('Location: courses.php?delete_error=1');
    }
    exit;
}

$courses = getCourses($conn);
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ኮርሶች | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-courses.css">
    <script src="../assets/js/admin.js" defer></script>
    <script src="../assets/js/admin-courses.js" defer></script>
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <div class="admin-main">
            <main class="admin-content admin-courses-content">
                <button class="admin-menu-button admin-page-menu" type="button" data-admin-menu>
                    <span></span><span></span><span></span>
                </button>
                <?php if (isset($_GET['deleted'])): ?>
                    <p class="admin-courses-notice">ኮርሱ ተሰርዟል።</p>
                <?php elseif (isset($_GET['delete_error'])): ?>
                    <p class="admin-courses-error">ኮርሱን መሰረዝ አልተቻለም።</p>
                <?php endif; ?>
                <div class="admin-courses-heading">
                    <div>
                        <h2>የኮርስ ዝርዝር</h2>
                        <p><?= count($courses) ?> ኮርሶች</p>
                    </div>
                    <a class="admin-courses-add" href="course-form.php"><?= getIcon('plus') ?><span>አዲስ ኮርስ ጨምር</span></a>
                </div>

                <section class="admin-courses-panel">
                    <div class="admin-courses-tools">
                        <label class="admin-courses-search">
                            <?= getIcon('search') ?>
                            <input type="search" placeholder="ኮርስ ፈልግ..." data-course-search>
                        </label>
                    </div>

                    <?php if ($courses): ?>
                        <div class="admin-courses-table-wrap">
                            <table class="admin-courses-table">
                                <thead>
                                    <tr>
                                        <th>ኮርስ</th>
                                        <th>ሁኔታ</th>
                                        <th>ተማሪዎች</th>
                                        <th>የመጀመሪያ ቀን</th>
                                        <th>ድርጊቶች</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($courses as $course): ?>
                                        <?php include __DIR__ . '/components/course-row.php'; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="admin-courses-empty" data-course-empty hidden>ምንም ኮርስ አልተገኘም።</p>
                    <?php else: ?>
                        <p class="admin-courses-empty">ገና ኮርስ አልተጨመረም።</p>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
