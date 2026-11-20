<?php
/**
 * Admin — Manage Families — ቤተሰቦች አስተዳደር
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/families.php';

$admin_page = 'families';
$page_title = 'ቤተሰቦች';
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
        <h1 class="admin-page-title font-serif">ቤተሰቦች አስተዳደር</h1>
        <span class="admin-header-info">8 አያቶች · <?php echo count($families); ?> ቤተሰቦች</span>
    </div>

    <!-- Ancestor Accordions -->
    <?php foreach ($ancestors as $ancestor): ?>
    <?php $ancestor_families = getFamiliesByAncestor($families, $ancestor['id']); ?>
    <div class="admin-card admin-accordion">
        <button class="accordion-header" onclick="this.parentElement.classList.toggle('open')">
            <div class="accordion-title">
                <i data-lucide="<?php echo getAncestorIcon($ancestor['icon']); ?>" class="icon-sm"></i>
                <span class="font-medium"><?php echo $ancestor['name']; ?></span>
                <span class="accordion-count"><?php echo count($ancestor_families); ?> ቤተሰቦች</span>
            </div>
            <i data-lucide="chevron-down" class="accordion-arrow"></i>
        </button>
        <div class="accordion-body">
            <table class="data-table">
                <thead><tr><th>ቤተሰብ</th><th>አባት</th><th>እናት</th><th>አባላት</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($ancestor_families as $fam): ?>
                <tr>
                    <td class="font-medium"><?php echo $fam['name']; ?></td>
                    <td><?php echo $fam['father']; ?></td>
                    <td><?php echo $fam['mother']; ?></td>
                    <td><?php echo count($fam['members']); ?></td>
                    <td><a href="students.php?family=<?php echo $fam['id']; ?>" class="btn btn-ghost btn-sm">አባላት ይመልከቱ</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endforeach; ?>
</main>
<script src="<?php echo JS_URL; ?>/admin.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
