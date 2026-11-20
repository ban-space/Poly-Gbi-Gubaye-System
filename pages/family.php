<?php
/**
 * Family Tree Overview — የቤተሰብ ዛፍ
 * Shows 8 ancestor cards
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/families.php';

$page_title = 'ቤተሰብ';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title font-serif">የቤተሰብ ዛፍ</h1>
        <p class="page-subtitle">8 አያቶች × 8 ቤተሰቦች = 64 መንፈሳዊ ቤተሰቦች</p>
    </div>
</section>

<section class="container section-sm">
    <div class="card-grid card-grid-4">
        <?php foreach ($ancestors as $ancestor): ?>
        <?php
        $family_count = 0;
        foreach ($families as $f) { if ($f['ancestorId'] === $ancestor['id']) $family_count++; }
        ?>
        <a href="ancestor.php?id=<?php echo $ancestor['id']; ?>" class="ancestor-card card">
            <div class="ancestor-card-icon">
                <i data-lucide="<?php echo getAncestorIcon($ancestor['icon']); ?>"></i>
            </div>
            <h3 class="ancestor-card-name font-serif"><?php echo $ancestor['name']; ?></h3>
            <p class="ancestor-card-verse"><?php echo $ancestor['verse']; ?></p>
            <span class="ancestor-card-count"><?php echo $family_count; ?> ቤተሰቦች</span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
