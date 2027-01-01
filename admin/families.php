<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';

$activeAdminPage = 'families';
$families = getAdminFamilyDirectory($conn);
$ancestors = getAdminAncestors($conn);
$familyId = isset($_GET['family_id']) ? (int) $_GET['family_id'] : 0;
$selectedFamily = $familyId > 0 ? getAdminFamilyById($conn, $familyId) : null;
$ancestorId = $selectedFamily
    ? (int) $selectedFamily['ancestor_id']
    : (int) ($_GET['ancestor_id'] ?? 0);
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_family'])) {
    $familyId = (int) ($_POST['family_id'] ?? 0);
    $familyName = trim($_POST['name'] ?? '');
    $fatherUserId = ($_POST['father_user_id'] ?? '') === '' ? null : (int) $_POST['father_user_id'];
    $motherUserId = ($_POST['mother_user_id'] ?? '') === '' ? null : (int) $_POST['mother_user_id'];

    if ($familyName === '' || mb_strlen($familyName, 'UTF-8') > 200) {
        $error = 'የቤተሰቡን ስም በትክክል ያስገቡ።';
    } elseif (!getAdminFamilyById($conn, $familyId)) {
        $error = 'የተመረጠው ቤተሰብ አልተገኘም።';
    } elseif (!updateAdminFamily($conn, $familyId, $familyName, $fatherUserId, $motherUserId)) {
        $error = 'የቤተሰቡን መረጃ ማስቀመጥ አልተቻለም።';
    } else {
        header('Location: families.php?ancestor_id=' . (int) $selectedFamily['ancestor_id'] . '&family_id=' . $familyId . '&saved=1');
        exit;
    }

    $selectedFamily = getAdminFamilyById($conn, $familyId);
    if ($selectedFamily) {
        $selectedFamily['name'] = $familyName;
        $selectedFamily['father_user_id'] = $fatherUserId;
        $selectedFamily['mother_user_id'] = $motherUserId;
    }
}

if (isset($_GET['saved'])) {
    $message = 'የቤተሰቡ መረጃ ተቀምጧል።';
}

$maleLeaders = getAdminFamilyLeaders($conn, 'male');
$femaleLeaders = getAdminFamilyLeaders($conn, 'female');
$members = $selectedFamily ? getAdminFamilyMembers($conn, (int) $selectedFamily['id']) : [];
$ancestorNames = [];
foreach ($ancestors as $ancestor) {
    $ancestorNames[(int) $ancestor['id']] = $ancestor['name'];
}
$ancestorFamilies = array_values(array_filter($families, static fn($family) => (int) $family['ancestor_id'] === $ancestorId));
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ቤተሰቦች | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-families.css">
    <script src="../assets/js/admin.js" defer></script>
    <script src="../assets/js/admin-families.js" defer></script>
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <div class="admin-main">
            <main class="admin-content">
                <button class="admin-menu-button admin-page-menu" type="button" data-admin-menu>
                    <span></span><span></span><span></span>
                </button>

                <div class="admin-families-heading">
                    <div>
                        <h1>ቤተሰቦች</h1>
                        <p><?= count($families) ?> ቤተሰቦች</p>
                    </div>
                </div>

                <?php if ($message !== ''): ?>
                    <p class="admin-families-message"><?= htmlspecialchars($message) ?></p>
                <?php elseif ($error !== ''): ?>
                    <p class="admin-families-error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <div class="admin-families-layout">
                    <?php include __DIR__ . '/components/family-browser.php'; ?>

                    <?php if ($selectedFamily): ?>
                        <div class="admin-family-details">
                            <section class="admin-family-card">
                                <div class="admin-family-banner">
                                    <?php if (!empty($selectedFamily['photo'])): ?>
                                        <img src="../<?= htmlspecialchars(ltrim($selectedFamily['photo'], '/')) ?>">
                                    <?php else: ?>
                                        <div class="admin-family-banner-empty"><?= getIcon('heart') ?></div>
                                    <?php endif; ?>
                                    <div class="admin-family-banner-shade"></div>
                                    <div class="admin-family-banner-text">
                                        <small><?= htmlspecialchars($selectedFamily['ancestor_name']) ?></small>
                                        <h2><?= htmlspecialchars($selectedFamily['name']) ?></h2>
                                    </div>
                                </div>

                                <form class="admin-family-form" method="post">
                                    <input type="hidden" name="family_id" value="<?= (int) $selectedFamily['id'] ?>">
                                    <label class="admin-family-field">
                                        <span>የቤተሰብ ስም</span>
                                        <input type="text" name="name" maxlength="200" required value="<?= htmlspecialchars($selectedFamily['name']) ?>">
                                    </label>
                                    <label class="admin-family-field">
                                        <span>አባት / የቤተሰብ መሪ</span>
                                        <select name="father_user_id">
                                            <option value="">አልተመደበም</option>
                                            <?php foreach ($maleLeaders as $leader): ?>
                                                <option value="<?= (int) $leader['id'] ?>"<?= (int) $selectedFamily['father_user_id'] === (int) $leader['id'] ? ' selected' : '' ?>><?= htmlspecialchars($leader['full_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <label class="admin-family-field">
                                        <span>እናት / የቤተሰብ መሪ</span>
                                        <select name="mother_user_id">
                                            <option value="">አልተመደበም</option>
                                            <?php foreach ($femaleLeaders as $leader): ?>
                                                <option value="<?= (int) $leader['id'] ?>"<?= (int) $selectedFamily['mother_user_id'] === (int) $leader['id'] ? ' selected' : '' ?>><?= htmlspecialchars($leader['full_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <div class="admin-family-save-row">
                                        <button type="submit" name="save_family" value="1"><?= getIcon('save') ?><span>ለውጦችን አስቀምጥ</span></button>
                                    </div>
                                </form>
                            </section>

                            <section class="admin-family-members-panel">
                                <div class="admin-family-members-heading">
                                    <h2>የቤተሰብ አባላት</h2>
                                    <span><?= count($members) ?></span>
                                </div>
                                <?php if ($members): ?>
                                    <div class="admin-family-members-list">
                                        <?php foreach ($members as $member): ?>
                                            <?php include __DIR__ . '/components/family-student-row.php'; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="admin-families-empty">በዚህ ቤተሰብ ውስጥ ተማሪ አልተመደበም።</p>
                                <?php endif; ?>
                            </section>
                        </div>
                    <?php else: ?>
                        <p class="admin-families-empty">ዝርዝሩን ለማየት ቤተሰብ ይምረጡ።</p>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
