<?php
/**
 * Ancestor Detail — Shows 8 families under one ancestor
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/families.php';

$ancestor_id = $_GET['id'] ?? '';
$ancestor = getAncestorById($ancestors, $ancestor_id);

if (!$ancestor) {
    $page_title = 'አያት አልተገኘም';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h3>አያቱ አልተገኘም</h3><a href="family.php" class="btn btn-primary">ወደ ቤተሰብ ዛፍ ተመለስ</a></div></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$ancestor_families = getFamiliesByAncestor($families, $ancestor_id);
$page_title = $ancestor['name'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="family.php">ቤተሰብ</a>
            <i data-lucide="chevron-right" class="icon-xs"></i>
            <span><?php echo $ancestor['name']; ?></span>
        </div>
        <h1 class="page-title font-serif">
            <i data-lucide="<?php echo getAncestorIcon($ancestor['icon']); ?>" class="page-title-icon"></i>
            <?php echo $ancestor['name']; ?>
        </h1>
        <p class="page-subtitle"><?php echo $ancestor['verse']; ?> — <?php echo count($ancestor_families); ?> ቤተሰቦች</p>
    </div>
</section>

<section class="container section-sm">
    <div class="card-grid card-grid-4">
        <?php foreach ($ancestor_families as $family): ?>
        <a href="family-detail.php?ancestor=<?php echo $ancestor_id; ?>&family=<?php echo $family['id']; ?>" class="family-card card">
            <div class="card-image-wrapper card-image-sm">
                <img src="<?php echo $family['photo']; ?>" alt="" class="card-image">
            </div>
            <div class="card-body">
                <h3 class="card-title"><?php echo $family['name']; ?></h3>
                <div class="family-leaders">
                    <div class="family-leader">
                        <span class="family-leader-label">አባት:</span>
                        <span class="family-leader-name"><?php echo $family['father']; ?></span>
                    </div>
                    <div class="family-leader">
                        <span class="family-leader-label">እናት:</span>
                        <span class="family-leader-name"><?php echo $family['mother']; ?></span>
                    </div>
                </div>
                <span class="family-member-count">
                    <i data-lucide="users" class="icon-xs"></i> <?php echo count($family['members']); ?> አባላት
                </span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
