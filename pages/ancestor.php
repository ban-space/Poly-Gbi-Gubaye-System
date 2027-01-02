<?php
require_once __DIR__ . '/../utils/auth.php';
require_once __DIR__ . '/../database/family-data.php';
$ancestors = getAncestors($conn);
$currentId = $_GET['id'] ?? 'negestat';
$ancestor = null;
foreach ($ancestors as $item) {
    if ($item['slug'] === $currentId) {
        $ancestor = $item;
        break;
    }
}
if ($ancestor === null) {
    http_response_code(404);
    exit("Ancestor not found.");
}
$families = getFamilies($conn, $currentId);
?>
<?php require_once __DIR__ . "/../utils/icons.php"; ?>
<!DOCTYPE html>
<html lang="am">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="በቤተ ነገስታት ሥር የሚገኙ መንፈሳዊ ቤተሰቦች — ፖሊ ግቢ ጉባኤ።">
  <meta name="theme-color" content="#1A237E">
  <title>ቤተ ነገስታት | ፖሊ ግቢ ጉባኤ</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- Shared styles + page styles (same stack as family.php) -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/header.css">
  <link rel="stylesheet" href="../assets/css/family.css">
  <link rel="stylesheet" href="../assets/css/page-banner.css">
  <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="family-page ancestor-page">

  <!-- ============ HEADER ============ -->
  <?php $activePage = "ancestor.php"; $basePath = "../"; include __DIR__ . "/../components/header.php"; ?>

  <main id="main-content">
    <?php
    $pageBannerTitle = $ancestor['name'];
    $pageBannerDescription = 'ቤተሰብ ይምረጡ፤ አባላቱን ይመልከቱ።';
    $pageBannerClass = 'page-banner--ancestor';
    $pageBannerBreadcrumbs = [
        ['label' => 'መነሻ', 'href' => '../index.php'],
        ['label' => 'ቤተሰብ', 'href' => 'family.php'],
        ['label' => $ancestor['name']],
    ];
    $pageBannerMeta = [
        'image' => $basePath . $ancestor['image'],
        'items' => [
            (int) $ancestor['family_count'] . ' ቤተሰቦች',
            (int) $ancestor['member_count'] . ' አባላት',
        ],
    ];
    include __DIR__ . '/../components/page-banner.php';
    unset($pageBannerClass, $pageBannerMeta);
    ?>

    <!-- ============ ANCESTOR TABS ============ -->
    <nav class="ancestor-tabs">
      <div class="container">
        <div class="tabs-inner">
          <?php foreach ($ancestors as $ancestor): ?>
            <?php
            $filter = [
                'link' => 'ancestor.php?id=' . $ancestor['slug'],
                'image' => $ancestor['image'],
                'label' => $ancestor['name'],
                'active' => $ancestor['slug'] === $currentId,
            ];
            include __DIR__ . '/../components/filter-button.php';
            ?>
          <?php endforeach; ?>
        </div>
      </div>
    </nav>

    <!-- ============ FAMILIES UNDER THIS ANCESTOR ============ -->
    <section class="families-section">
      <div class="container">
        <ul class="family-grid">

          <?php foreach ($families as $family): ?>
          <?php include __DIR__ . '/../components/family-card.php'; ?>
          <?php endforeach; ?>

        </ul>
      </div>
    </section>
  </main>

  <!-- ============ FOOTER ============ -->
  <?php include __DIR__ . "/../components/footer.php"; ?>

</body>
</html>
