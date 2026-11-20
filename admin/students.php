<?php
/**
 * Admin — Students List — ተማሪዎች ዝርዝር
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/families.php';
require_once __DIR__ . '/../data/ancestors.php';

$admin_page = 'students';
$page_title = 'ተማሪዎች';

// Collect all members from all families
$all_students = [];
foreach ($families as $fam) {
    foreach ($fam['members'] as $member) {
        $member['familyName'] = $fam['name'];
        $member['ancestorId'] = $fam['ancestorId'];
        $all_students[] = $member;
    }
}

// Filter by family if specified
$filter_family = $_GET['family'] ?? '';
if ($filter_family) {
    $all_students = array_filter($all_students, function($s) use ($filter_family) {
        return $s['familyId'] === $filter_family;
    });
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
        <h1 class="admin-page-title font-serif">ተማሪዎች</h1>
        <span class="admin-header-info"><?php echo count($all_students); ?> ተማሪዎች</span>
    </div>

    <!-- Search & Filter -->
    <div class="admin-card">
        <div class="admin-filter-bar">
            <div class="search-wrapper">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" id="studentSearch" class="search-input" placeholder="በስም ፈልግ...">
            </div>
        </div>
        <div class="data-table-wrapper">
            <table class="data-table" id="studentsTable">
                <thead>
                    <tr>
                        <th>ሙሉ ስም</th>
                        <th>ጾታ</th>
                        <th>ስልክ</th>
                        <th>ዲፓርትመንት</th>
                        <th>ዓመት</th>
                        <th>ቤተሰብ</th>
                        <th>የገባ ቀን</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (array_slice($all_students, 0, 50) as $student): ?>
                <tr>
                    <td>
                        <div class="member-name-cell">
                            <div class="avatar avatar-sm"><?php echo mb_substr($student['name'], 0, 1); ?></div>
                            <span class="font-medium"><?php echo $student['name']; ?></span>
                        </div>
                    </td>
                    <td><?php echo $student['gender']; ?></td>
                    <td><?php echo $student['phone']; ?></td>
                    <td><?php echo $student['department']; ?></td>
                    <td><?php echo $student['year']; ?></td>
                    <td><?php echo $student['familyName']; ?></td>
                    <td><?php echo $student['joined']; ?></td>
                    <td><a href="student-detail.php?id=<?php echo $student['id']; ?>&family=<?php echo $student['familyId']; ?>" class="btn btn-ghost btn-sm">ዝርዝር</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<script src="<?php echo JS_URL; ?>/admin.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
