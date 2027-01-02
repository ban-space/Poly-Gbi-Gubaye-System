<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_student'])) {
    $studentId = (int) ($_POST['student_id'] ?? 0);
    $familyId = (int) ($_POST['family_id'] ?? 0);
    if ($studentId > 0 && $familyId > 0 && assignAdminStudentToFamily($conn, $studentId, $familyId)) {
        header('Location: index.php?assigned=1');
    } else {
        header('Location: index.php?assigned=0');
    }
    exit;
}

$activeAdminPage = 'dashboard';
$overview = getAdminOverview($conn);
$families = getAdminFamilyDirectory($conn);
$counts = $overview['counts'];
$quickActions = [
    ['label' => 'ሁሉም ኮርሶች', 'href' => 'courses.php', 'icon' => 'stat-book'],
    ['label' => 'አዲስ ኮርስ', 'href' => 'course-form.php', 'icon' => 'stat-book'],
    ['label' => 'ሁሉም ዜናዎች', 'href' => 'news.php', 'icon' => 'newspaper'],
    ['label' => 'አዲስ ዜና', 'href' => 'news-form.php', 'icon' => 'newspaper'],
];

$stats = [
    [
        'label' => 'ጠቅላላ ተማሪዎች',
        'value' => $counts['student_count'],
        'note' => 'የተመዘገቡ ተማሪዎች',
    ],
    [
        'label' => 'ንቁ ኮርሶች',
        'value' => $counts['active_course_count'],
        'note' => 'ክፍት ወይም በመካሄድ ላይ',
    ],
    [
        'label' => 'ጠቅላላ ቤተሰቦች',
        'value' => $counts['family_count'],
        'note' => 'በቤተሰብ ዝርዝሩ ውስጥ',
    ],
    [
        'label' => 'ቤተሰብ ያልተመደቡ',
        'value' => $counts['unassigned_student_count'],
        'note' => 'ቤተሰብ የሚጠብቁ ተማሪዎች',
    ],
];
?>
<!DOCTYPE html>
<html lang="am">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ዳሽቦርድ | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <script src="../assets/js/admin.js" defer></script>
</head>

<body class="admin-page admin-dashboard-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <div class="admin-main">
            <main class="admin-content">
                <button class="admin-menu-button admin-dashboard-menu" type="button" data-admin-menu>
                    <span></span><span></span><span></span>
                </button>
                <section class="admin-stats">
                    <?php foreach ($stats as $stat): ?>
                        <?php include __DIR__ . '/components/stat-card.php'; ?>
                    <?php endforeach; ?>
                </section>

                <?php if (isset($_GET['assigned'])): ?>
                    <p class="admin-assignment-message<?= $_GET['assigned'] === '1' ? ' is-success' : ' is-error' ?>">
                        <?= $_GET['assigned'] === '1' ? 'ተማሪው ወደ ቤተሰቡ ተመድቧል።' : 'ተማሪውን መመደብ አልተቻለም፤ እባክዎ ዳግም ይሞክሩ።' ?>
                    </p>
                <?php endif; ?>

                <div class="admin-dashboard-grid">
                    <section class="admin-panel admin-unassigned-panel">
                        <div class="admin-panel__heading">
                            <div>
                                <h2>ቤተሰብ ያልተመደቡ ተማሪዎች</h2>
                                <p>ቤተሰብ የሚጠብቁ ተማሪዎች</p>
                            </div>
                        </div>

                        <?php if ($overview['unassigned_students']): ?>
                            <div class="admin-unassigned-list">
                                <?php foreach ($overview['unassigned_students'] as $student): ?>
                                    <?php include __DIR__ . '/components/unassigned-student-row.php'; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="admin-empty">ቤተሰብ ያልተመደበ ተማሪ የለም።</p>
                        <?php endif; ?>
                    </section>

                    <div class="admin-dashboard-side">
                        <section class="admin-panel admin-quick-actions">
                            <div class="admin-panel__heading">
                                <div>
                                    <h2>ፈጣን ድርጊቶች</h2>
                                    <p>በአስተዳደር ገጾች ይቀጥሉ</p>
                                </div>
                            </div>
                            <div class="admin-quick-actions__links">
                                <?php foreach ($quickActions as $action): ?>
                                    <?php include __DIR__ . '/components/quick-action.php'; ?>
                                <?php endforeach; ?>
                            </div>
                        </section>

                        <section class="admin-panel admin-course-panel">
                            <div class="admin-panel__heading">
                                <div>
                                    <h2>የኮርሶች ሙሌት</h2>
                                    <p>የተመዘገቡ ተማሪዎች ከቦታ ጋር</p>
                                </div>
                                <a href="courses.php">ኮርሶች</a>
                            </div>
                            <?php if ($overview['courses']): ?>
                                <div class="admin-course-progress-list">
                                    <?php foreach ($overview['courses'] as $course): ?>
                                        <?php include __DIR__ . '/components/course-progress.php'; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="admin-empty">ኮርስ አልተጨመረም።</p>
                            <?php endif; ?>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

</html>
