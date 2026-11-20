<?php
/**
 * Admin — Add/Edit Course Form — ኮርስ ቅጽ
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/courses.php';

$admin_page = 'course-form';
$course_id = $_GET['id'] ?? '';
$course = $course_id ? getCourseById($courses, $course_id) : null;
$is_edit = $course !== null;
$page_title = $is_edit ? 'ኮርስ አርም' : 'አዲስ ኮርስ ጨምር';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: Save course to database
    header('Location: courses.php');
    exit;
}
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
        <h1 class="admin-page-title font-serif"><?php echo $page_title; ?></h1>
    </div>
    <div class="admin-card">
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group"><label class="form-label">የኮርስ ስም *</label>
                    <input type="text" name="title" class="form-input" value="<?php echo $course['title'] ?? ''; ?>" required></div>
                <div class="form-group"><label class="form-label">አስተማሪ *</label>
                    <input type="text" name="instructor" class="form-input" value="<?php echo $course['instructor'] ?? ''; ?>" required></div>
            </div>
            <div class="form-group"><label class="form-label">አጭር መግለጫ *</label>
                <textarea name="desc" class="form-textarea" rows="2" required><?php echo $course['desc'] ?? ''; ?></textarea></div>
            <div class="form-group"><label class="form-label">ሙሉ መግለጫ</label>
                <textarea name="longDesc" class="form-textarea" rows="4"><?php echo $course['longDesc'] ?? ''; ?></textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">ሁኔታ *</label>
                    <select name="status" class="form-select" required>
                        <option value="open" <?php echo ($course['status'] ?? '') === 'open' ? 'selected' : ''; ?>>ምዝገባ ክፍት</option>
                        <option value="soon" <?php echo ($course['status'] ?? '') === 'soon' ? 'selected' : ''; ?>>በቅርብ ይጀምራል</option>
                        <option value="ongoing" <?php echo ($course['status'] ?? '') === 'ongoing' ? 'selected' : ''; ?>>በመካሄድ ላይ</option>
                        <option value="closed" <?php echo ($course['status'] ?? '') === 'closed' ? 'selected' : ''; ?>>ምዝገባ ተዘግቷል</option>
                    </select></div>
                <div class="form-group"><label class="form-label">ቆይታ *</label>
                    <input type="text" name="duration" class="form-input" value="<?php echo $course['duration'] ?? ''; ?>" placeholder="3 ወራት" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">መርሐ ግብር *</label>
                    <input type="text" name="schedule" class="form-input" value="<?php echo $course['schedule'] ?? ''; ?>" placeholder="ቅዳሜ እና እሁድ" required></div>
                <div class="form-group"><label class="form-label">አቅም (ተማሪዎች) *</label>
                    <input type="number" name="capacity" class="form-input" value="<?php echo $course['capacity'] ?? 50; ?>" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">የመጀመሪያ ቀን</label>
                    <input type="text" name="startDate" class="form-input" value="<?php echo $course['startDate'] ?? ''; ?>" placeholder="ጥቅምት 10, 2017"></div>
                <div class="form-group"><label class="form-label">የምስል URL</label>
                    <input type="url" name="image" class="form-input" value="<?php echo $course['image'] ?? ''; ?>" placeholder="https://..."></div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i data-lucide="save" class="icon-xs"></i> <?php echo $is_edit ? 'ለውጦችን ያስቀምጡ' : 'ኮርስ ጨምር'; ?></button>
                <a href="courses.php" class="btn btn-secondary">ሰርዝ</a>
            </div>
        </form>
    </div>
</main>
<script src="<?php echo JS_URL; ?>/admin.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
