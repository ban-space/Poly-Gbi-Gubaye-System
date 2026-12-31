<?php
require_once __DIR__ . '/../utils/auth.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'leader') {
    http_response_code(403);
    exit('This page is only for family leaders.');
}

require_once __DIR__ . '/../database/family-data.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';
require_once __DIR__ . '/../utils/icons.php';

$family = getLeaderFamily($conn, (int) $_SESSION['user_id']);
$members = $family ? getLeaderFamilyMembers($conn, (int) $family['id']) : [];
$maleCount = 0;
$femaleCount = 0;

foreach ($members as $member) {
    if ($member['gender'] === 'male') {
        $maleCount++;
    }

    if ($member['gender'] === 'female') {
        $femaleCount++;
    }

}

$activePage = 'leader.php';
$basePath = '../';
$headerOverHero = false;
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>የመሪ ገጽ | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/leader.css">
    <link rel="stylesheet" href="../assets/css/modal.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
    <script src="../assets/js/modal.js" defer></script>
</head>
<body class="leader-page">
    <?php include __DIR__ . '/../components/header.php'; ?>

    <main class="leader-content container">
        <?php if (!$family): ?>
            <section class="leader-empty">
                <h1>ቤተሰብ አልተመደበልዎትም</h1>
                <p>አስተዳዳሪው ቤተሰብ እስኪመድብልዎት ድረስ የቤተሰብ ዝርዝር ማየት አይችሉም።</p>
            </section>
        <?php else: ?>
            <section class="leader-overview">
                <div class="leader-overview__top">
                    <div class="leader-overview__copy">
                        <span class="leader-label">የመሪ ገጽ</span>
                        <p class="leader-ancestor"><?= htmlspecialchars($family['ancestor_name']) ?></p>
                        <h1><?= htmlspecialchars($family['name']) ?></h1>
                        <p class="leader-parents">
                            አባት፦ <?= htmlspecialchars($family['father_name'] ?: 'ስም ያልተሞላ') ?>
                            <span>·</span>
                            እናት፦ <?= htmlspecialchars($family['mother_name'] ?: 'ስም ያልተሞላ') ?>
                        </p>
                    </div>
                    <?php if (!empty($family['photo'])): ?>
                        <img class="leader-overview__photo" src="<?= htmlspecialchars($basePath . $family['photo']) ?>">
                    <?php endif; ?>
                </div>

                <div class="leader-stats">
                    <article class="leader-stat">
                        <span>ጠቅላላ ተማሪዎች</span>
                        <strong><?= count($members) ?></strong>
                    </article>
                    <article class="leader-stat">
                        <span>ወንድ</span>
                        <strong><?= $maleCount ?></strong>
                    </article>
                    <article class="leader-stat">
                        <span>ሴት</span>
                        <strong><?= $femaleCount ?></strong>
                    </article>
                </div>
            </section>

            <section class="leader-members">
                <div class="leader-members__heading">
                    <div>
                        <h2>የተማሪዎች ዝርዝር</h2>
                        <p><?= count($members) ?> ተማሪዎች</p>
                    </div>
                </div>

                <?php if ($members): ?>
                    <div class="leader-student-list">
                        <table class="leader-student-table">
                            <thead>
                                <tr>
                                    <th>ሙሉ ስም</th>
                                    <th>ስልክ</th>
                                    <th>ዲፓርትመንት</th>
                                    <th>ዓመት</th>
                                    <th>የገባ ቀን</th>
                                </tr>
                            </thead>
                            <tbody>
                        <?php foreach ($members as $member): ?>
                            <?php
                            $modalId = 'leader-student-' . $member['id'];
                            include __DIR__ . '/../components/leader-student-card.php';
                            ?>
                        <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php foreach ($members as $member): ?>
                        <?php
                        $modalId = 'leader-student-' . $member['id'];
                        include __DIR__ . '/../components/leader-student-modal.php';
                        ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="leader-empty leader-empty--members">ለዚህ ቤተሰብ የተመዘገቡ ተማሪዎች የሉም።</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
