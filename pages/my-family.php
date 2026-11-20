<?php
/**
 * My Family — የእኔ ቤተሰብ (Requires Login)
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/families.php';

requireLogin();

$user = getCurrentUser();
$my_family = getFamilyById($families, $user['familyId'] ?? 'melaekt-2');
$my_ancestor = $my_family ? getAncestorById($ancestors, $my_family['ancestorId']) : null;

$page_title = 'የእኔ ቤተሰብ';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title font-serif">የእኔ ቤተሰብ</h1>
        <?php if ($my_family && $my_ancestor): ?>
        <p class="page-subtitle"><?php echo $my_ancestor['name']; ?> › <?php echo $my_family['name']; ?></p>
        <?php endif; ?>
    </div>
</section>

<?php if ($my_family): ?>
<section class="container section-sm">
    <!-- My Family Highlight Card -->
    <div class="my-family-card">
        <div class="my-family-card-header">
            <div class="my-family-ancestor">
                <i data-lucide="<?php echo getAncestorIcon($my_ancestor['icon'] ?? 'cross'); ?>"></i>
                <span><?php echo $my_ancestor['name'] ?? ''; ?></span>
            </div>
            <h2 class="my-family-name font-serif"><?php echo $my_family['name']; ?></h2>
        </div>
        <div class="my-family-photo">
            <img src="<?php echo $my_family['photo']; ?>" alt="">
        </div>
    </div>

    <!-- Father & Mother -->
    <div class="family-leaders-grid">
        <div class="leader-card">
            <div class="leader-card-label">አባት</div>
            <div class="leader-card-name font-serif"><?php echo $my_family['father']; ?></div>
        </div>
        <div class="leader-card">
            <div class="leader-card-label">እናት</div>
            <div class="leader-card-name font-serif"><?php echo $my_family['mother']; ?></div>
        </div>
    </div>

    <!-- Siblings (Fellow Members) -->
    <div class="members-section">
        <h2 class="members-title"><i data-lucide="heart" class="icon-sm"></i> ወንድሞችና እህቶች (<?php echo count($my_family['members']); ?>)</h2>
        <div class="member-card-grid">
            <?php foreach ($my_family['members'] as $member): ?>
            <div class="member-card <?php echo ($member['id'] === ($user['id'] ?? '')) ? 'member-card-me' : ''; ?>">
                <div class="avatar"><?php echo mb_substr($member['name'], 0, 1); ?></div>
                <div class="member-card-info">
                    <div class="member-card-name"><?php echo $member['name']; ?></div>
                    <div class="member-card-dept"><?php echo $member['department']; ?> · <?php echo $member['year']; ?></div>
                </div>
                <?php if ($member['id'] === ($user['id'] ?? '')): ?>
                <span class="badge badge-gold">እኔ</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php else: ?>
<section class="container section">
    <div class="empty-state">
        <h3>ቤተሰብ አልተመደቡም</h3>
        <p>እስካሁን ወደ ቤተሰብ አልተመደቡም። አስተዳዳሪውን ያግኙ።</p>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
