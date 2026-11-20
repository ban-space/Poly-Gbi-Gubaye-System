<?php
/**
 * Leader Dashboard — የመሪ ገጽ (Requires Leader Login)
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/ancestors.php';
require_once __DIR__ . '/../data/families.php';

requireLogin();
$user = getCurrentUser();
$role = getUserRole();

// Leaders see their family; redirect students
if ($role !== 'leader' && $role !== 'admin') {
    header('Location: my-family.php');
    exit;
}

$my_family = getFamilyById($families, $user['familyId'] ?? 'melaekt-2');
$my_ancestor = $my_family ? getAncestorById($ancestors, $my_family['ancestorId']) : null;

$page_title = 'የመሪ ገጽ';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title font-serif">የመሪ ገጽ</h1>
        <?php if ($my_family): ?>
        <p class="page-subtitle"><?php echo $my_ancestor['name'] ?? ''; ?> › <?php echo $my_family['name']; ?> · <?php echo count($my_family['members']); ?> አባላት</p>
        <?php endif; ?>
    </div>
</section>

<?php if ($my_family): ?>
<section class="container section-sm">
    <!-- Family Summary Stats -->
    <div class="leader-stats">
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="users"></i></div>
            <div class="stat-info">
                <div class="stat-value font-serif"><?php echo count($my_family['members']); ?></div>
                <div class="stat-label">ጠቅላላ አባላት</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="user"></i></div>
            <div class="stat-info">
                <?php
                $males = 0; $females = 0;
                foreach ($my_family['members'] as $m) {
                    if ($m['gender'] === 'ወንድ') $males++; else $females++;
                }
                ?>
                <div class="stat-value font-serif"><?php echo $males; ?> / <?php echo $females; ?></div>
                <div class="stat-label">ወንድ / ሴት</div>
            </div>
        </div>
    </div>

    <!-- Full Member Table with Details -->
    <div class="members-section">
        <h2 class="members-title"><i data-lucide="list" class="icon-sm"></i> የአባላት ዝርዝር</h2>
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ሙሉ ስም</th>
                        <th>ጾታ</th>
                        <th>ስልክ</th>
                        <th>ዲፓርትመንት</th>
                        <th>ዓመት</th>
                        <th>የገባ ቀን</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($my_family['members'] as $member): ?>
                    <tr class="member-row" data-member='<?php echo htmlspecialchars(json_encode($member, JSON_UNESCAPED_UNICODE)); ?>'>
                        <td>
                            <div class="member-name-cell">
                                <div class="avatar avatar-sm"><?php echo mb_substr($member['name'], 0, 1); ?></div>
                                <?php echo $member['name']; ?>
                            </div>
                        </td>
                        <td><?php echo $member['gender']; ?></td>
                        <td><?php echo $member['phone']; ?></td>
                        <td><?php echo $member['department']; ?></td>
                        <td><?php echo $member['year']; ?></td>
                        <td><?php echo $member['joined']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Member Detail Modal -->
<div class="modal-overlay" id="memberModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">የአባል ዝርዝር</h3>
            <button class="modal-close" id="modalClose"><i data-lucide="x"></i></button>
        </div>
        <div class="modal-body" id="modalBody"></div>
    </div>
</div>

<script src="<?php echo JS_URL; ?>/modal.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
