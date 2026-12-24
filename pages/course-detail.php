<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../database/content-data.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';
require_once __DIR__ . '/../utils/icons.php';

$courseId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$course = $courseId > 0 ? getCourseById($conn, $courseId) : null;
$userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;

$toastMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'enroll' && $course) {
    if (!$userId) {
        header('Location: login.php');
        exit;
    }
    $result = enrollUserInCourse($conn, $userId, $courseId);
    $toastMessage = $result['message'];
    $course = getCourseById($conn, $courseId);
}

$isEnrolled = $course && $userId ? isUserEnrolled($conn, $userId, $courseId) : false;
$lessons = $course ? getCourseLessons($conn, $courseId) : [];
$materials = $course ? getCourseMaterials($conn, $courseId) : [];
$announcements = $course ? getCourseAnnouncements($conn, $courseId) : [];
$otherCourses = $course ? getOtherCourses($conn, $courseId, 3) : [];

$pageTitle = $course ? $course['title'] . ' | ፖሊ ግቢ ጉባኤ' : 'ኮርሱ አልተገኘም | ፖሊ ግቢ ጉባኤ';
$activePage = 'courses.php';
$basePath = '../';
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/courses.css">
    <link rel="stylesheet" href="../assets/css/course-detail.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
    <script src="../assets/js/tabs.js" defer></script>
    <script src="../assets/js/modal.js" defer></script>
</head>
<body class="course-detail-page">

    <?php include __DIR__ . '/../components/header.php'; ?>

    <main>
        <?php if (!$course): ?>
            <section class="course-not-found">
                <div class="course-not-found__card">
                    <span class="course-not-found__icon"><?= getIcon("course-cross") ?></span>
                    <h1>ኮርሱ አልተገኘም</h1>
                    <p>የፈለጉት ኮርስ ተሰርዟል ወይም አይገኝም።</p>
                    <a class="cd-btn cd-btn--primary" href="courses.php">ወደ ኮርሶች ተመለስ</a>
                </div>
            </section>
        <?php else:
            $enrolledCount = (int) $course['enrolled_count'];
            $capacity = (int) $course['capacity'];
            $isClosed = $course['status'] === 'closed' || ($capacity > 0 && $enrolledCount >= $capacity);
            $progress = $capacity > 0 ? min(100, (int) round(($enrolledCount / $capacity) * 100)) : 0;
            $remaining = max(0, $capacity - $enrolledCount);
            $startDateText = !empty($course['start_date']) ? formatEthiopianDate($course['start_date']) : '';
            $longDescription = !empty($course['long_description']) ? $course['long_description'] : $course['description'];

            $nextLessonDate = '';
            foreach ($lessons as $lesson) {
                if (empty($lesson['is_done']) && !empty($lesson['lesson_date'])) {
                    $nextLessonDate = formatEthiopianDate($lesson['lesson_date']);
                    break;
                }
            }

            $infoItems = [
                ['icon' => 'clock', 'label' => 'የቆይታ ጊዜ', 'value' => $course['duration']],
                ['icon' => 'calendar', 'label' => 'መርሐ ግብር', 'value' => $course['schedule']],
                ['icon' => 'user', 'label' => 'መምህር', 'value' => $course['instructor']],
                ['icon' => 'users', 'label' => 'የተማሪዎች ብዛት', 'value' => $enrolledCount . '/' . $capacity . ' ተማሪዎች ተመዝግበዋል'],
            ];

            $highlights = [
                'በአበው ትውፊት ላይ የተመሠረተ ትምህርት',
                'ልምድ ባላቸው መምህራን የሚሰጥ',
                'የማጠናቀቂያ ምስክር ወረቀት',
                'የቡድን ውይይትና የጸሎት ጊዜ',
            ];
        ?>
            <!-- ===== HERO ===== -->
            <section class="course-hero">
                <?php if (!empty($course['image'])): ?>
                    <img class="course-hero__image" src="<?= htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['title']) ?>">
                <?php else: ?>
                    <div class="course-hero__placeholder"><?= getIcon("course-cross") ?></div>
                <?php endif; ?>
                <div class="course-hero__overlay"></div>

                <div class="course-hero__content">
                    <div class="course-hero__inner">
                        <?php
                        $breadcrumbItems = [
                            ['label' => 'መነሻ', 'href' => '../index.php'],
                            ['label' => 'ኮርሶች', 'href' => 'courses.php'],
                            ['label' => $course['title']],
                        ];
                        $breadcrumbLight = true;
                        include __DIR__ . '/../components/breadcrumb.php';
                        ?>

                        <div class="course-hero__meta">
                            <?php
                            $status = $course['status'];
                            $statusClass = 'course-status--inline';
                            include __DIR__ . '/../components/status-badge.php';
                            ?>
                            <?php if ($startDateText !== ''): ?>
                                <span class="course-hero__start-date">
                                    <?= getIcon("calendar") ?>
                                    የሚጀምረው <?= htmlspecialchars($startDateText) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1><?= htmlspecialchars($course['title']) ?></h1>
                    </div>
                </div>
            </section>

            <!-- ===== MAIN CONTENT + SIDEBAR ===== -->
            <div class="course-detail-layout">
                <div class="course-detail-main">
                    <!-- 4-card Info Grid -->
                    <div class="course-info-grid">
                        <?php foreach ($infoItems as $item):
                            $infoIcon = $item['icon'];
                            $infoLabel = $item['label'];
                            $infoValue = $item['value'];
                            include __DIR__ . '/../components/course-info-item.php';
                        endforeach; ?>
                    </div>

                    <!-- About Course -->
                    <section class="course-about-card">
                        <h2>ስለ ኮርሱ</h2>
                        <p class="course-about-card__description"><?= nl2br(htmlspecialchars($longDescription)) ?></p>

                        <div class="course-highlights">
                            <?php foreach ($highlights as $highlight): ?>
                                <div class="course-highlights__item">
                                    <span class="course-highlights__check"><?= getIcon("check") ?></span>
                                    <span><?= htmlspecialchars($highlight) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- Enrolled Tabs OR Locked Notice -->
                    <?php if ($isEnrolled): ?>
                        <section class="course-tabs-card" data-tabs>
                            <div class="course-tabs-nav" role="tablist">
                                <button type="button" class="course-tab-btn is-active" role="tab" aria-selected="true" data-tab-target="syllabus">
                                    <?= getIcon("calendar") ?>
                                    <span>የትምህርት መርሐ ግብር</span>
                                </button>
                                <button type="button" class="course-tab-btn" role="tab" aria-selected="false" data-tab-target="files">
                                    <?= getIcon("file-text") ?>
                                    <span>ቁሳቁሶች/ፋይሎች</span>
                                </button>
                                <button type="button" class="course-tab-btn" role="tab" aria-selected="false" data-tab-target="news">
                                    <?= getIcon("bell") ?>
                                    <span>ማስታወቂያዎች</span>
                                    <span class="course-tab-btn__badge"><?= count($announcements) ?></span>
                                </button>
                            </div>

                            <div class="course-tabs-panels">
                                <div class="course-tab-panel is-active" role="tabpanel" data-tab-panel="syllabus">
                                    <?php if (empty($lessons)): ?>
                                        <p class="course-empty-tab">ለዚህ ኮርስ የትምህርት መርሐ ግብር ገና አልተጨመረም።</p>
                                    <?php else: ?>
                                        <ol class="lesson-list">
                                            <?php
                                            $foundCurrent = false;
                                            $totalLessons = count($lessons);
                                            foreach ($lessons as $lessonIndex => $lesson):
                                                $isDone = !empty($lesson['is_done']);
                                                $isCurrent = false;
                                                if (!$isDone && !$foundCurrent) {
                                                    $isCurrent = true;
                                                    $foundCurrent = true;
                                                }
                                                $isLast = ($lessonIndex === $totalLessons - 1);
                                                include __DIR__ . '/../components/course-lesson-item.php';
                                            endforeach;
                                            ?>
                                        </ol>
                                    <?php endif; ?>
                                </div>

                                <div class="course-tab-panel" role="tabpanel" data-tab-panel="files" hidden>
                                    <?php if (empty($materials)): ?>
                                        <p class="course-empty-tab">ለዚህ ኮርስ ፋይሎች ገና አልተጫኑም።</p>
                                    <?php else: ?>
                                        <ul class="material-list">
                                            <?php foreach ($materials as $material):
                                                include __DIR__ . '/../components/course-material-item.php';
                                            endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>

                                <div class="course-tab-panel" role="tabpanel" data-tab-panel="news" hidden>
                                    <?php if (empty($announcements)): ?>
                                        <p class="course-empty-tab">ለዚህ ኮርስ ማስታወቂያ የለም።</p>
                                    <?php else: ?>
                                        <ul class="announcement-list">
                                            <?php foreach ($announcements as $announcement):
                                                include __DIR__ . '/../components/course-announcement-item.php';
                                            endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </section>
                    <?php else: ?>
                        <div class="course-locked-notice">
                            <span class="course-locked-notice__icon"><?= getIcon("lock") ?></span>
                            <div>
                                <div class="course-locked-notice__title">የትምህርት መርሐ ግብር፣ ፋይሎችና ማስታወቂያዎች</div>
                                <p class="course-locked-notice__desc">እነዚህ ይዘቶች ለተመዘገቡ ተማሪዎች ብቻ ይታያሉ።</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sticky Sidebar -->
                <aside class="course-detail-sidebar">
                    <div class="enroll-card">
                        <div class="enroll-card__header">
                            <div class="enroll-card__eyebrow">የምዝገባ ሁኔታ</div>
                            <div class="enroll-card__count">
                                <strong><?= $enrolledCount ?></strong>
                                <span>/ <?= $capacity ?> ቦታዎች</span>
                            </div>
                            <?php $progressValue = $progress; $progressDark = true; include __DIR__ . '/../components/progress-bar.php'; ?>
                            <div class="enroll-card__status-text">
                                <?php if ($isClosed): ?>
                                    ሁሉም ቦታዎች ተይዘዋል
                                <?php else: ?>
                                    <?= $remaining ?> ቦታዎች ቀርተዋል · <?= $progress ?>% ተሞልቷል
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="enroll-card__actions">
                            <?php if ($isEnrolled): ?>
                                <button type="button" class="cd-btn cd-btn--success cd-btn--lg cd-btn--block" disabled>
                                    <?= getIcon("check-circle") ?>
                                    <span>ተመዝግበዋል ✓</span>
                                </button>
                            <?php elseif ($isClosed): ?>
                                <button type="button" class="cd-btn cd-btn--disabled cd-btn--lg cd-btn--block" disabled>
                                    <?= getIcon("lock") ?>
                                    <span>ምዝገባ ተዘግቷል</span>
                                </button>
                            <?php elseif (!$userId): ?>
                                <a class="cd-btn cd-btn--primary cd-btn--lg cd-btn--block" href="login.php" data-require-login>
                                    ለዚህ ኮርስ ይመዝገቡ
                                </a>
                            <?php else: ?>
                                <button type="button" class="cd-btn cd-btn--primary cd-btn--lg cd-btn--block" data-modal-open="enroll-confirm-modal">
                                    ለዚህ ኮርስ ይመዝገቡ
                                </button>
                            <?php endif; ?>

                            <button type="button" class="cd-btn cd-btn--secondary cd-btn--block" id="share-course-btn">
                                <?= getIcon("share") ?>
                                <span>አጋራ</span>
                            </button>

                            <?php if (!$userId && !$isClosed): ?>
                                <p class="enroll-card__note">ለመመዝገብ መለያ ያስፈልግዎታል</p>
                            <?php elseif ($isEnrolled && $nextLessonDate !== ''): ?>
                                <p class="enroll-card__note">ቀጣዩ ትምህርት፦ <?= htmlspecialchars($nextLessonDate) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- ===== OTHER COURSES ===== -->
            <?php if (!empty($otherCourses)): ?>
                <section class="other-courses">
                    <h2>ሌሎች ኮርሶች</h2>
                    <div class="course-grid">
                        <?php foreach ($otherCourses as $courseItem):
                            $course = $courseItem;
                            include __DIR__ . '/../components/course-card.php';
                        endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- ===== ENROLL CONFIRM MODAL ===== -->
            <?php
            ob_start();
            ?>
            <div class="enroll-modal__summary">
                <?php if (!empty($course['image'])): ?>
                    <img class="enroll-modal__thumb" src="<?= htmlspecialchars($course['image']) ?>" alt="">
                <?php endif; ?>
                <div>
                    <div class="enroll-modal__title"><?= htmlspecialchars($course['title']) ?></div>
                    <div class="enroll-modal__meta"><?= htmlspecialchars($course['schedule']) ?> · <?= htmlspecialchars($course['duration']) ?></div>
                    <?php if ($startDateText !== ''): ?>
                        <div class="enroll-modal__meta">የሚጀምረው <?= htmlspecialchars($startDateText) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <p class="enroll-modal__pledge">
                በዚህ ኮርስ ለመመዝገብ ሲያረጋግጡ በመርሐ ግብሩ መሠረት በመደበኛነት ለመገኘት ቃል ይገባሉ።
            </p>
            <form method="post" action="course-detail.php?id=<?= (int) $courseId ?>" class="enroll-modal__actions">
                <input type="hidden" name="action" value="enroll">
                <button type="button" class="cd-btn cd-btn--ghost" data-modal-close>ተመለስ</button>
                <button type="submit" class="cd-btn cd-btn--primary">አረጋግጥ</button>
            </form>
            <?php
            $modalId = 'enroll-confirm-modal';
            $modalTitle = 'ምዝገባን ያረጋግጡ';
            $modalBodyHtml = ob_get_clean();
            include __DIR__ . '/../components/modal.php';
            ?>
        <?php endif; ?>
    </main>

    <div class="cd-toast" id="cd-toast" role="status" aria-live="polite"<?= $toastMessage !== '' ? '' : ' hidden' ?>>
        <?= htmlspecialchars($toastMessage) ?>
    </div>

    <?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>
