<?php
/**
 * Admin — Student Detail — የተማሪ ዝርዝር መረጃ
 * Shows full profile for a single student member.
 * Expects GET parameters: ?id=<member_id>&family=<family_id>
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/families.php';
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/courses.php';

$admin_page = 'students';
$page_title = 'የተማሪ ዝርዝር';

// ── Get student by ID and family ───────────────────────────────────────────
$student_id   = $_GET['id']     ?? '';
$family_id    = $_GET['family'] ?? '';
$student      = null;
$student_family = null;
$student_ancestor = null;

// Find the family
foreach ($families as $fam) {
    if ($fam['id'] === $family_id) {
        $student_family = $fam;
        // Find the member inside this family
        foreach ($fam['members'] as $member) {
            if ($member['id'] === $student_id) {
                $student = $member;
                break;
            }
        }
        break;
    }
}

// Find the ancestor for this family
if ($student_family) {
    foreach ($ancestors as $anc) {
        if ($anc['id'] === $student_family['ancestorId']) {
            $student_ancestor = $anc;
            break;
        }
    }
}

// If student not found, show error
if (!$student) {
    $page_title = 'ተማሪ አልተገኘም';
}

// Find courses the student is "enrolled" in (mock: pick 2-3 based on name hash)
$enrolled_courses = [];
if ($student) {
    $hash = crc32($student['name']);
    $course_count = ($hash % 3) + 1; // 1-3 courses
    $shuffled = $courses;
    srand($hash);
    shuffle($shuffled);
    $enrolled_courses = array_slice($shuffled, 0, $course_count);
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
    <style>
        /* Student Detail Page Styles */
        .student-profile-header {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
            margin-bottom: 2rem;
        }
        .student-avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--royal-800, #1a237e), var(--royal-600, #3949ab));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .student-name-section h2 {
            margin: 0 0 0.25rem 0;
            font-size: 1.5rem;
            color: var(--ink, #1e1e1e);
        }
        .student-name-section .role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: var(--royal-100, #e8eaf6);
            color: var(--royal-800, #1a237e);
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .detail-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
        }
        .detail-card h3 {
            margin: 0 0 1rem 0;
            font-size: 1rem;
            color: var(--royal-800, #1a237e);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label {
            color: #64748b;
            font-size: 0.875rem;
        }
        .info-value {
            font-weight: 500;
            color: var(--ink, #1e1e1e);
            font-size: 0.875rem;
        }
        .course-list { list-style: none; padding: 0; margin: 0; }
        .course-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .course-list li:last-child { border-bottom: none; }
        .course-icon-mini {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .course-info-mini .course-title { font-weight: 500; font-size: 0.875rem; }
        .course-info-mini .course-status-tag {
            font-size: 0.7rem; padding: 0.15rem 0.5rem;
            border-radius: 999px; font-weight: 600;
        }
        .back-link {
            display: inline-flex; align-items: center; gap: 0.5rem;
            color: var(--royal-800, #1a237e); text-decoration: none;
            font-weight: 500; margin-bottom: 1rem;
        }
        .back-link:hover { text-decoration: underline; }
        .family-breadcrumb {
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.875rem; color: #64748b; margin: 0.5rem 0 0 0;
        }
        .family-breadcrumb a { color: var(--royal-800, #1a237e); text-decoration: none; }
        .family-breadcrumb a:hover { text-decoration: underline; }
        .not-found-message {
            text-align: center; padding: 4rem 2rem; color: #64748b;
        }
        .not-found-message i { margin-bottom: 1rem; color: #cbd5e1; }
        .not-found-message h2 { color: var(--ink, #1e1e1e); margin-bottom: 0.5rem; }

        @media (max-width: 768px) {
            .student-profile-header { flex-direction: column; align-items: center; text-align: center; }
            .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="admin-layout">
<?php require_once __DIR__ . '/sidebar.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <button class="sidebar-toggle" id="sidebarToggle"><i data-lucide="menu"></i></button>
        <h1 class="admin-page-title font-serif"><?php echo $page_title; ?></h1>
    </div>

    <?php if (!$student): ?>
    <!-- ── Student Not Found ──────────────────────────────────────────────── -->
    <div class="admin-card">
        <div class="not-found-message">
            <i data-lucide="user-x" style="width:64px;height:64px;"></i>
            <h2>ተማሪ አልተገኘም</h2>
            <p>የተጠየቀው ተማሪ በስርዓቱ ውስጥ አልተመዘገበም።</p>
            <a href="students.php" class="btn btn-primary" style="margin-top:1rem;">
                <i data-lucide="arrow-right"></i> ወደ ተማሪዎች ዝርዝር ተመለስ
            </a>
        </div>
    </div>

    <?php else: ?>
    <!-- ── Back Link ──────────────────────────────────────────────────────── -->
    <a href="students.php" class="back-link">
        <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
        ወደ ተማሪዎች ዝርዝር
    </a>

    <!-- ── Profile Header ─────────────────────────────────────────────────── -->
    <div class="admin-card">
        <div class="student-profile-header">
            <div class="student-avatar-large">
                <?php echo mb_substr($student['name'], 0, 1); ?>
            </div>
            <div class="student-name-section">
                <h2 class="font-serif"><?php echo $student['name']; ?></h2>
                <span class="role-badge">ተማሪ</span>
                <?php if ($student_ancestor && $student_family): ?>
                <div class="family-breadcrumb">
                    <a href="families.php"><?php echo $student_ancestor['name']; ?></a>
                    <span>›</span>
                    <span><?php echo $student_family['name']; ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── Detail Cards Grid ──────────────────────────────────────────────── -->
    <div class="detail-grid">

        <!-- Personal Info Card -->
        <div class="detail-card">
            <h3><i data-lucide="user" style="width:18px;height:18px;"></i> የግል መረጃ</h3>
            <div class="info-row">
                <span class="info-label">ሙሉ ስም</span>
                <span class="info-value"><?php echo $student['name']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">ጾታ</span>
                <span class="info-value"><?php echo $student['gender']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">ስልክ ቁጥር</span>
                <span class="info-value"><?php echo $student['phone']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">ኢሜይል</span>
                <span class="info-value"><?php echo $student['email'] ?? '—'; ?></span>
            </div>
        </div>

        <!-- Academic Info Card -->
        <div class="detail-card">
            <h3><i data-lucide="graduation-cap" style="width:18px;height:18px;"></i> የትምህርት መረጃ</h3>
            <div class="info-row">
                <span class="info-label">ዲፓርትመንት</span>
                <span class="info-value"><?php echo $student['department']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">ዓመት</span>
                <span class="info-value"><?php echo $student['year']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">የገባ ቀን</span>
                <span class="info-value"><?php echo $student['joined']; ?></span>
            </div>
        </div>

        <!-- Family Info Card -->
        <div class="detail-card">
            <h3><i data-lucide="users" style="width:18px;height:18px;"></i> የቤተሰብ መረጃ</h3>
            <?php if ($student_ancestor): ?>
            <div class="info-row">
                <span class="info-label">አያት (ትልቅ ቤተሰብ)</span>
                <span class="info-value"><?php echo $student_ancestor['name']; ?></span>
            </div>
            <?php endif; ?>
            <?php if ($student_family): ?>
            <div class="info-row">
                <span class="info-label">ቤተሰብ</span>
                <span class="info-value"><?php echo $student_family['name']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">አባት (Father)</span>
                <span class="info-value"><?php echo $student_family['father']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">እናት (Mother)</span>
                <span class="info-value"><?php echo $student_family['mother']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">የቤተሰብ አባላት ብዛት</span>
                <span class="info-value"><?php echo count($student_family['members']); ?> አባላት</span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Enrolled Courses Card -->
        <div class="detail-card">
            <h3><i data-lucide="book-open" style="width:18px;height:18px;"></i> የተመዘገበባቸው ትምህርቶች</h3>
            <?php if (empty($enrolled_courses)): ?>
                <p style="color:#94a3b8;font-size:0.875rem;">ምንም ትምህርት አልተመዘገበም</p>
            <?php else: ?>
            <ul class="course-list">
                <?php foreach ($enrolled_courses as $course): ?>
                <li>
                    <div class="course-icon-mini" style="background:<?php echo $course['color'] ?? '#e8eaf6'; ?>20;">
                        <?php echo $course['icon'] ?? '📖'; ?>
                    </div>
                    <div class="course-info-mini">
                        <div class="course-title"><?php echo $course['title']; ?></div>
                        <span class="course-status-tag" style="background:<?php echo STATUS_COLORS[$course['status']] ?? '#888'; ?>20; color:<?php echo STATUS_COLORS[$course['status']] ?? '#888'; ?>;">
                            <?php echo STATUS_LABELS[$course['status']] ?? $course['status']; ?>
                        </span>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>

    </div><!-- /detail-grid -->

    <!-- ── Action Buttons ─────────────────────────────────────────────────── -->
    <div class="admin-card" style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">
        <a href="students.php" class="btn btn-ghost">
            <i data-lucide="arrow-right" style="width:16px;height:16px;"></i> ወደ ተማሪዎች ዝርዝር
        </a>
        <?php if ($student_family): ?>
        <a href="families.php#family-<?php echo $student_family['id']; ?>" class="btn btn-ghost">
            <i data-lucide="users" style="width:16px;height:16px;"></i> ቤተሰብ ይመልከቱ
        </a>
        <?php endif; ?>
        <!-- TODO: Edit/Delete buttons when real backend is connected -->
        <button class="btn btn-primary" disabled title="ከእውነተኛ ዳታቤዝ ጋር ሲገናኝ ይሰራል">
            <i data-lucide="edit" style="width:16px;height:16px;"></i> አርትዕ
        </button>
    </div>

    <?php endif; ?>
</main>
<script src="<?php echo JS_URL; ?>/admin.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
