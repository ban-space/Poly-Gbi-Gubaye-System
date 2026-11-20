<?php
/**
 * Course Detail Page — የኮርስ ዝርዝር
 * Shows course info, registration button, and enrolled content tabs
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/courses.php';
require_once __DIR__ . '/../data/announcements.php';

$course_id = $_GET['id'] ?? '';
$course = getCourseById($courses, $course_id);

if (!$course) {
    $page_title = 'ኮርስ አልተገኘም';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h3>ኮርሱ አልተገኘም</h3><p>የፈለጉት ኮርስ የለም።</p><a href="courses.php" class="btn btn-primary">ወደ ኮርሶች ተመለስ</a></div></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$is_enrolled = isLoggedIn() && in_array($course['id'], $_SESSION['enrolled'] ?? []);
$can_register = $course['status'] === 'open' || $course['status'] === 'soon';
$page_title = $course['title'];

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll']) && isLoggedIn()) {
    if (!isset($_SESSION['enrolled'])) $_SESSION['enrolled'] = [];
    if (!in_array($course['id'], $_SESSION['enrolled'])) {
        $_SESSION['enrolled'][] = $course['id'];
        $is_enrolled = true;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Course Hero Banner -->
<section class="course-hero">
    <img src="<?php echo $course['image']; ?>" alt="" class="course-hero-image">
    <div class="course-hero-overlay"></div>
    <div class="course-hero-content container">
        <div class="breadcrumb">
            <a href="courses.php">ኮርሶች</a>
            <i data-lucide="chevron-left" class="icon-xs"></i>
            <span><?php echo $course['title']; ?></span>
        </div>
        <span class="badge badge-<?php echo $course['status']; ?> badge-lg"><?php echo getStatusLabel($course['status']); ?></span>
        <h1 class="course-hero-title font-serif"><?php echo $course['title']; ?></h1>
    </div>
</section>

<section class="container section">
    <div class="course-detail-layout">
        <!-- Main Content -->
        <div class="course-detail-main">
            <!-- Info Grid -->
            <div class="course-info-grid">
                <div class="course-info-item">
                    <i data-lucide="clock" class="course-info-icon"></i>
                    <div><div class="course-info-label">ቆይታ</div><div class="course-info-value"><?php echo $course['duration']; ?></div></div>
                </div>
                <div class="course-info-item">
                    <i data-lucide="calendar" class="course-info-icon"></i>
                    <div><div class="course-info-label">መርሐ ግብር</div><div class="course-info-value"><?php echo $course['schedule']; ?></div></div>
                </div>
                <div class="course-info-item">
                    <i data-lucide="user" class="course-info-icon"></i>
                    <div><div class="course-info-label">አስተማሪ</div><div class="course-info-value"><?php echo $course['instructor']; ?></div></div>
                </div>
                <div class="course-info-item">
                    <i data-lucide="users" class="course-info-icon"></i>
                    <div>
                        <div class="course-info-label">ተማሪዎች</div>
                        <div class="course-info-value"><?php echo $course['enrolled']; ?>/<?php echo $course['capacity']; ?></div>
                        <div class="progress-bar progress-bar-sm"><div class="progress-fill" style="width:<?php echo round(($course['enrolled']/$course['capacity'])*100); ?>%"></div></div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="course-description">
                <h2>ስለ ኮርሱ</h2>
                <p><?php echo $course['longDesc']; ?></p>
            </div>

            <!-- Registration Button (if not enrolled) -->
            <?php if (!$is_enrolled): ?>
                <?php if (isLoggedIn()): ?>
                    <?php if ($can_register): ?>
                    <form method="POST" class="course-register-form">
                        <button type="submit" name="enroll" class="btn btn-primary btn-lg btn-block">
                            <i data-lucide="edit-3" class="icon-sm"></i> ለዚህ ኮርስ ይመዝገቡ
                        </button>
                    </form>
                    <?php else: ?>
                    <button class="btn btn-disabled btn-lg btn-block" disabled>
                        <i data-lucide="x-circle" class="icon-sm"></i> ምዝገባ ተዘግቷል
                    </button>
                    <?php endif; ?>
                <?php else: ?>
                <div class="course-login-prompt">
                    <p>ለዚህ ኮርስ ለመመዝገብ መጀመሪያ ይግቡ</p>
                    <a href="login.php" class="btn btn-primary btn-lg">ግባ</a>
                    <a href="signup.php" class="btn btn-secondary btn-lg">ተመዝገብ</a>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Enrolled Content (Tabs) — visible only to enrolled students -->
            <?php if ($is_enrolled): ?>
            <div class="enrolled-badge">
                <i data-lucide="check-circle-2" class="icon-sm"></i> ተመዝግበዋል
            </div>

            <div class="tabs" id="courseTabs">
                <div class="tab-list">
                    <button class="tab active" data-tab="lessons">የትምህርት መርሃ ግብር</button>
                    <button class="tab" data-tab="materials">ቅሳቅሶች / ፋይሎች</button>
                    <button class="tab" data-tab="announcements">ማስታወቂያዎች</button>
                </div>

                <!-- Tab: Lessons / Syllabus -->
                <div class="tab-content active" id="tab-lessons">
                    <div class="lesson-list">
                        <?php foreach ($course['lessons'] as $lesson): ?>
                        <div class="lesson-item <?php echo !empty($lesson['done']) ? 'done' : ''; ?>">
                            <div class="lesson-status">
                                <?php if (!empty($lesson['done'])): ?>
                                    <i data-lucide="check-circle-2" class="lesson-check"></i>
                                <?php else: ?>
                                    <div class="lesson-circle"></div>
                                <?php endif; ?>
                            </div>
                            <div class="lesson-info">
                                <div class="lesson-title"><?php echo $lesson['title']; ?></div>
                                <div class="lesson-date"><?php echo $lesson['date']; ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tab: Materials / Files -->
                <div class="tab-content" id="tab-materials">
                    <div class="material-list">
                        <?php foreach ($course['materials'] as $mat): ?>
                        <div class="material-item">
                            <div class="material-icon">
                                <i data-lucide="<?php echo $mat['kind'] === 'pdf' ? 'file-text' : ($mat['kind'] === 'audio' ? 'headphones' : 'file'); ?>"></i>
                            </div>
                            <div class="material-info">
                                <div class="material-name"><?php echo $mat['name']; ?></div>
                                <div class="material-size"><?php echo $mat['size']; ?></div>
                            </div>
                            <button class="btn btn-ghost btn-sm"><i data-lucide="download" class="icon-xs"></i> አውርድ</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tab: Announcements -->
                <div class="tab-content" id="tab-announcements">
                    <?php foreach ($announcements as $ann): ?>
                    <div class="announcement-item">
                        <div class="announcement-date"><?php echo $ann['date']; ?></div>
                        <h4 class="announcement-title"><?php echo $ann['title']; ?></h4>
                        <p class="announcement-body"><?php echo $ann['body']; ?></p>
                        <span class="announcement-audience"><?php echo $ann['audience']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script src="<?php echo JS_URL; ?>/tabs.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
