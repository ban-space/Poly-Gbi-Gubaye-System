<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../database/course-data.php';
require_once __DIR__ . '/../utils/icons.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';

$activeAdminPage = 'announcements';
$courses = getCourses($conn);
$ethiopianMonths = ['መስከረም', 'ጥቅምት', 'ኅዳር', 'ታኅሣሥ', 'ጥር', 'የካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜ'];
$defaultDate = formatEthiopianDate(date('Y-m-d'));
preg_match('/^(.+) (\d+), (\d+)$/u', $defaultDate, $dateParts);
$defaultMonth = array_search($dateParts[1] ?? '', $ethiopianMonths, true);
$ethiopianDate = [
    'day' => $dateParts[2] ?? '',
    'month' => $defaultMonth === false ? '' : (string) ($defaultMonth + 1),
    'year' => $dateParts[3] ?? '',
];
$title = '';
$body = '';
$courseId = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_announcement_id'])) {
    $announcementId = (int) $_POST['delete_announcement_id'];
    header('Location: announcements.php?' . (deleteAdminAnnouncement($conn, $announcementId) ? 'deleted=1' : 'delete_error=1'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_announcement'])) {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $courseId = trim($_POST['course_id'] ?? '');
    foreach ($ethiopianDate as $part => $value) {
        $ethiopianDate[$part] = trim($_POST['ethiopian_' . $part] ?? '');
    }

    if ($title === '' || mb_strlen($title, 'UTF-8') > 255) {
        $error = 'የማስታወቂያውን ርዕስ በትክክል ያስገቡ።';
    } elseif ($body === '') {
        $error = 'የማስታወቂያውን መልእክት ያስገቡ።';
    }

    $publishedDate = null;
    if ($error === '') {
        if (in_array('', $ethiopianDate, true)) {
            $error = 'የኢትዮጵያን ቀን ይምረጡ።';
        } else {
            try {
                $publishedDate = toGregorianDate((int) $ethiopianDate['year'], (int) $ethiopianDate['month'], (int) $ethiopianDate['day']);
            } catch (InvalidArgumentException $exception) {
                $error = 'የኢትዮጵያ ቀኑ ትክክል አይደለም።';
            }
        }
    }

    $selectedCourse = null;
    if ($error === '' && $courseId !== '') {
        $selectedCourse = getCourseById($conn, (int) $courseId);
        if (!$selectedCourse) {
            $error = 'የተመረጠው ኮርስ አልተገኘም።';
        }
    }

    if ($error === '') {
        $announcement = [
            'course_id' => $selectedCourse ? (int) $selectedCourse['id'] : null,
            'title' => $title,
            'body' => $body,
            'published_date' => $publishedDate,
            'audience' => $selectedCourse ? 'የኮርስ ተማሪዎች' : 'ሁሉም ተማሪዎች',
        ];
        if (saveAdminAnnouncement($conn, $announcement)) {
            header('Location: announcements.php?saved=1');
            exit;
        }
        $error = 'ማስታወቂያውን ማስቀመጥ አልተቻለም።';
    }
}

$announcements = getAdminAnnouncements($conn);
$currentEthiopianYear = (int) ($dateParts[3] ?? 2019);
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ማስታወቂያዎች | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-announcements.css">
    <script src="../assets/js/admin.js" defer></script>
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>
        <div class="admin-main">
            <main class="admin-content">
                <button class="admin-menu-button admin-page-menu" type="button" data-admin-menu><span></span><span></span><span></span></button>
                <div class="admin-announcements-heading">
                    <div><h1>ማስታወቂያዎች</h1><p>ለተማሪዎችና ለኮርስ ተሳታፊዎች ማስታወቂያ ይለጥፉ</p></div>
                </div>
                <?php if (isset($_GET['saved'])): ?><p class="admin-announcements-notice">ማስታወቂያው ተለጥፏል።</p><?php endif; ?>
                <?php if (isset($_GET['deleted'])): ?><p class="admin-announcements-notice">ማስታወቂያው ተሰርዟል።</p><?php endif; ?>
                <?php if (isset($_GET['delete_error'])): ?><p class="admin-announcements-error">ማስታወቂያውን መሰረዝ አልተቻለም።</p><?php endif; ?>
                <?php if ($error !== ''): ?><p class="admin-announcements-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

                <div class="admin-announcements-layout">
                    <form class="admin-announcement-form" method="post">
                        <h2>አዲስ ማስታወቂያ</h2>
                        <label class="admin-announcement-field"><span>ርዕስ</span><input type="text" name="title" maxlength="255" required value="<?= htmlspecialchars($title) ?>" placeholder="የማስታወቂያው ርዕስ"></label>
                        <label class="admin-announcement-field"><span>መልእክት</span><textarea name="body" rows="6" required placeholder="ዝርዝር መልእክት..."><?= htmlspecialchars($body) ?></textarea></label>
                        <label class="admin-announcement-field"><span>ለማን</span><select name="course_id"><option value="">ሁሉም ተማሪዎች</option><?php foreach ($courses as $course): ?><option value="<?= (int) $course['id'] ?>"<?= $courseId === (string) $course['id'] ? ' selected' : '' ?>><?= htmlspecialchars($course['title']) ?> ተማሪዎች</option><?php endforeach; ?></select></label>
                        <fieldset class="admin-announcement-field"><legend>የሚታተምበት ቀን (ኢትዮጵያ)</legend><div class="admin-announcement-date">
                            <select name="ethiopian_day" required><option value="">ቀን</option><?php for ($day = 1; $day <= 30; $day++): ?><option value="<?= $day ?>"<?= $ethiopianDate['day'] === (string) $day ? ' selected' : '' ?>><?= $day ?></option><?php endfor; ?></select>
                            <select name="ethiopian_month" required><option value="">ወር</option><?php foreach ($ethiopianMonths as $index => $month): ?><option value="<?= $index + 1 ?>"<?= $ethiopianDate['month'] === (string) ($index + 1) ? ' selected' : '' ?>><?= htmlspecialchars($month) ?></option><?php endforeach; ?></select>
                            <select name="ethiopian_year" required><option value="">ዓመት</option><?php for ($year = 2019; $year <= $currentEthiopianYear + 10; $year++): ?><option value="<?= $year ?>"<?= $ethiopianDate['year'] === (string) $year ? ' selected' : '' ?>><?= $year ?></option><?php endfor; ?></select>
                        </div></fieldset>
                        <button type="submit" name="save_announcement" value="1"><?= getIcon('bell') ?><span>ለጥፍ</span></button>
                    </form>

                    <section class="admin-announcements-list">
                        <?php if ($announcements): ?>
                            <?php foreach ($announcements as $announcement): ?>
                                <?php include __DIR__ . '/components/announcement-card.php'; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="admin-announcements-empty">ምንም ማስታወቂያ የለም።</p>
                        <?php endif; ?>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
