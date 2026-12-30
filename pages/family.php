<?php
require_once __DIR__ . '/../utils/auth.php';
require_once __DIR__ . '/../database/family-data.php';
$ancestors = getAncestors($conn);
?>
<?php require_once __DIR__ . "/../utils/icons.php"; ?>
<!DOCTYPE html>
<html lang="am">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="የፖሊ ግቢ ጉባኤ የቤተሰብ ዛፍ — 8 አያቶች እና 64 መንፈሳዊ ቤተሰቦች።">
  <meta name="theme-color" content="#1A237E">
  <title>የቤተሰብ ዛፍ | ፖሊ ግቢ ጉባኤ</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- Shared styles -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/header.css">
  <link rel="stylesheet" href="../assets/css/family.css">
  <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="family-page">

  <!-- ============ HEADER ============ -->
  <?php $activePage = "family.php"; $basePath = "../"; include __DIR__ . "/../components/header.php"; ?>

  <main id="main-content">
    <!-- ============ PAGE BANNER ============ -->
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb">
          <ol>
            <li><a href="../index.php">መነሻ</a></li>
            <li>ቤተሰብ</li>
          </ol>
        </nav>
        <h1 id="page-title">የቤተሰብ ዛፍ</h1>
        <p>ግቢ ጉባኤያችን በስምንት አያቶች ሥር በተደራጁ 64 መንፈሳዊ ቤተሰቦች የተዋቀረ ነው። አያት ይምረጡ፤ ቤተሰቦችን ይቃኙ።</p>
      </div>
    </section>

    <!-- ============ FAMILY TREE ============ -->
    <section class="tree-section">
      <div class="container">

        <!-- Root of the tree -->
        <div class="tree-root">
          <img src="../assets/images/logo-mark.svg" alt="" width="36" height="36">
          <div>
            <strong>ፖ. ግቢ ጉባኤ</strong>
            <span>8 አያቶች · 64 ቤተሰቦች</span>
          </div>
        </div>

        <!-- 8 ancestors -->
        <ul class="ancestor-grid">

          <!-- 1. ቤተ ነገስታት -->
          <?php foreach ($ancestors as $ancestor): ?>
          <?php include __DIR__ . '/../components/ancestor-card.php'; ?>
          <?php endforeach; ?>

        </ul>
      </div>
    </section>
  </main>

  <!-- ============ FOOTER ============ -->
  <?php include __DIR__ . "/../components/footer.php"; ?>

</body>
</html>