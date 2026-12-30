<?php
require_once __DIR__ . '/../utils/auth.php';
require_once __DIR__ . '/../database/family-data.php';
$familySlug = $_GET['id'] ?? '';
$family = getFamilyBySlug($conn, $familySlug);

if (!$family) {
    http_response_code(404);
    exit('Family not found.');
}

$members = getFamilyMembers($conn, (int) $family['id']);
$activePage = 'family.php';
$basePath = '../';
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($family['name']) ?> | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/family.css">
    <link rel="stylesheet" href="../assets/css/family-detail.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
    <script src="../assets/js/family-members.js" defer></script>
</head>
<body class="family-page family-detail-page">
    <?php include __DIR__ . '/../components/header.php'; ?>

    <main>
        <section class="family-detail-hero">
            <?php if (!empty($family['photo'])): ?>
                <img class="family-detail-hero__image" src="<?= htmlspecialchars($basePath . $family['photo']) ?>" alt="">
            <?php endif; ?>
            <div class="family-detail-hero__shade"></div>
            <div class="container family-detail-hero__content">
                <nav class="breadcrumb">
                    <ol>
                        <li><a href="../index.php">መነሻ</a></li>
                        <li><a href="ancestor.php?id=<?= htmlspecialchars($family['ancestor_slug']) ?>"><?= htmlspecialchars($family['ancestor_name']) ?></a></li>
                        <li><?= htmlspecialchars($family['name']) ?></li>
                    </ol>
                </nav>
                <h1><?= htmlspecialchars($family['name']) ?></h1>
                <p><?= htmlspecialchars($family['ancestor_name']) ?></p>
            </div>
        </section>

        <section class="family-detail-content container">
            <div class="family-leaders">
                <?php
                $leaders = [
                    ['role' => 'የመንፈስ አባት', 'name' => $family['father_name'] ?? '', 'photo' => $family['father_photo'] ?? ''],
                    ['role' => 'የመንፈስ እናት', 'name' => $family['mother_name'] ?? '', 'photo' => $family['mother_photo'] ?? ''],
                ];
                foreach ($leaders as $leader) {
                    include __DIR__ . '/../components/family-leader-card.php';
                }
                ?>
            </div>

            <section class="family-members">
                <div class="family-members__heading">
                    <div>
                        <h2>የቤተሰቡ አባላት</h2>
                        <p><?= count($members) ?> አባላት</p>
                    </div>
                    <input id="member-search" type="search" placeholder="አባል ፈልግ...">
                </div>
                <div class="family-member-grid" id="family-member-grid">
                    <?php foreach ($members as $member): ?>
                        <?php include __DIR__ . '/../components/family-member-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <p class="family-members__empty" id="member-empty"<?= $members ? ' hidden' : '' ?>><?= $members ? 'በፍለጋዎ የሚዛመድ አባል የለም።' : 'ለዚህ ቤተሰብ አባላት ገና አልተመዘገቡም።' ?></p>
            </section>
        </section>
    </main>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
