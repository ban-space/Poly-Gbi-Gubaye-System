<?php
/**
 * Family Detail Page — Shows father, mother, and all members
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/families.php';

$ancestor_id = $_GET['ancestor'] ?? '';
$family_id = $_GET['family'] ?? '';
$ancestor = getAncestorById($ancestors, $ancestor_id);
$family = getFamilyById($families, $family_id);

if (!$family || !$ancestor) {
    $page_title = 'ቤተሰብ አልተገኘም';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h3>ቤተሰቡ አልተገኘም</h3><a href="family.php" class="btn btn-primary">ወደ ቤተሰብ ዛፍ ተመለስ</a></div></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$page_title = $family['name'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="family.php">ቤተሰብ</a>
            <i data-lucide="chevron-right" class="icon-xs"></i>
            <a href="ancestor.php?id=<?php echo $ancestor_id; ?>"><?php echo $ancestor['name']; ?></a>
            <i data-lucide="chevron-right" class="icon-xs"></i>
            <span><?php echo $family['name']; ?></span>
        </div>
        <h1 class="page-title font-serif"><?php echo $family['name']; ?></h1>
        <p class="page-subtitle"><?php echo $ancestor['name']; ?> · <?php echo count($family['members']); ?> አባላት</p>
    </div>
</section>

<section class="container section-sm">
    <!-- Family Photo -->
    <div class="family-detail-photo">
        <img src="<?php echo $family['photo']; ?>" alt="<?php echo $family['name']; ?>" class="family-photo">
    </div>

    <!-- Father & Mother Cards -->
    <div class="family-leaders-grid">
        <div class="leader-card">
            <div class="leader-card-label">አባት</div>
            <div class="leader-card-name font-serif"><?php echo $family['father']; ?></div>
        </div>
        <div class="leader-card">
            <div class="leader-card-label">እናት</div>
            <div class="leader-card-name font-serif"><?php echo $family['mother']; ?></div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="members-section">
        <h2 class="members-title">
            <i data-lucide="users" class="icon-sm"></i>
            አባላት (<?php echo count($family['members']); ?>)
        </h2>
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ሙሉ ስም</th>
                        <th>ጾታ</th>
                        <th>ዲፓርትመንት</th>
                        <th>ዓመት</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($family['members'] as $member): ?>
                    <tr class="member-row" data-member='<?php echo htmlspecialchars(json_encode($member, JSON_UNESCAPED_UNICODE)); ?>'>
                        <td>
                            <div class="member-name-cell">
                                <div class="avatar avatar-sm"><?php echo mb_substr($member['name'], 0, 1); ?></div>
                                <?php echo $member['name']; ?>
                            </div>
                        </td>
                        <td><?php echo $member['gender']; ?></td>
                        <td><?php echo $member['department']; ?></td>
                        <td><?php echo $member['year']; ?></td>
                        <td><button class="btn btn-ghost btn-sm member-detail-btn">ዝርዝር</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Member Detail Modal -->
<div class="modal-overlay" id="memberModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">የአባል ዝርዝር</h3>
            <button class="modal-close" id="modalClose"><i data-lucide="x"></i></button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Filled by JavaScript -->
        </div>
    </div>
</div>

<script src="<?php echo JS_URL; ?>/modal.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
