<?php
$ancestors = require __DIR__ . '/../data/ancestors.php';
$currentId = $_GET['id'] ?? 'negestat';
$ancestor = $ancestors[0];
foreach ($ancestors as $item) {
    if ($item['id'] === $currentId) {
        $ancestor = $item;
        break;
    }
}
$currentId = $ancestor['id'];
$familyData = require __DIR__ . '/../data/families.php';
$families = array_filter($familyData, function ($family) use ($currentId) {
    return $family['ancestor'] === $currentId;
});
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
  <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="family-page ancestor-page">

  <!-- ============ HEADER ============ -->
  <?php $activePage = "ancestor.php"; $basePath = "../"; include __DIR__ . "/../components/header.php"; ?>

  <main id="main-content">
    <!-- ============ PAGE BANNER ============ -->
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb">
          <ol>
            <li><a href="../index.php">መነሻ</a></li>
            <li><a href="family.php">ቤተሰብ</a></li>
            <li><?= htmlspecialchars($ancestor['name']) ?></li>
          </ol>
        </nav>

        <h1 id="page-title"><?= htmlspecialchars($ancestor['name']) ?></h1>
        <p>ቤተሰብ ይምረጡ፤ አባላቱን ይመልከቱ።</p>

        <div class="banner-meta">
          <img class="banner-icon" src="<?= htmlspecialchars($basePath . $ancestor['image']) ?>" alt="">
          <span><?= htmlspecialchars($ancestor['families']) ?></span>
          <span class="dot">•</span>
          <span><?= htmlspecialchars($ancestor['members']) ?></span>
        </div>
      </div>
    </section>

    <!-- ============ ANCESTOR TABS ============ -->
    <nav class="ancestor-tabs">
      <div class="container">
        <div class="tabs-inner">
          <?php foreach ($ancestors as $ancestor): ?>
            <?php
            $filter = [
                'link' => 'ancestor.php?id=' . $ancestor['id'],
                'image' => $ancestor['image'],
                'label' => $ancestor['name'],
                'active' => $ancestor['id'] === $currentId,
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