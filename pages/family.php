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
          <li>
            <a href="ancestor.php?id=negestat" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("family-crown") ?>
              </span>
              <h2>ቤተ ነገስታት</h2>
              <p class="ancestor-sub">ቅዱሳን ነገሥታት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">90 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 2. ቤተ ቅዱሳን እንስት -->
          <li>
            <a href="ancestor.php?id=kidusan-enist" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("target") ?>
              </span>
              <h2>ቤተ ቅዱሳን እንስት</h2>
              <p class="ancestor-sub">ቅዱሳት እንስት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">96 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 3. ቤተ ሐዋርያት -->
          <li>
            <a href="ancestor.php?id=hawaryat" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("open-book") ?>
              </span>
              <h2>ቤተ ሐዋርያት</h2>
              <p class="ancestor-sub">ቅዱሳን ሐዋርያት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">96 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 4. ቤተ ሰማዕታት -->
          <li>
            <a href="ancestor.php?id=semaetat" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("shield-outline") ?>
              </span>
              <h2>ቤተ ሰማዕታት</h2>
              <p class="ancestor-sub">ቅዱሳን ሰማዕታት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">94 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 5. ቤተ መላዕክት -->
          <li>
            <a href="ancestor.php?id=melaekt" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("scroll") ?>
              </span>
              <h2>ቤተ መላዕክት</h2>
              <p class="ancestor-sub">ቅዱሳን መላዕክት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">95 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 6. ቤተ ጻድቃን -->
          <li>
            <a href="ancestor.php?id=tsadkan" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("sun-outline") ?>
              </span>
              <h2>ቤተ ጻድቃን</h2>
              <p class="ancestor-sub">ቅዱሳን ጻድቃን</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">93 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 7. ቤተ ነቢያት -->
          <li>
            <a href="ancestor.php?id=nebiyat" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("scroll-book") ?>
              </span>
              <h2>ቤተ ነቢያት</h2>
              <p class="ancestor-sub">ቅዱሳን ነቢያት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">92 አባላት</span>
              </div>
            </a>
          </li>

          <!-- 8. ቤተ ሊቃውንት -->
          <li>
            <a href="ancestor.php?id=likawunt" class="ancestor-card">
              <span class="ancestor-icon">
                <?= getIcon("music-notes") ?>
              </span>
              <h2>ቤተ ሊቃውንት</h2>
              <p class="ancestor-sub">ቅዱሳን ሊቃውንት</p>
              <div class="ancestor-stats">
                <span class="chip">8 ቤተሰቦች</span>
                <span class="members">92 አባላት</span>
              </div>
            </a>
          </li>

        </ul>
      </div>
    </section>
  </main>

  <!-- ============ FOOTER ============ -->
  <?php include __DIR__ . "/../components/footer.php"; ?>

</body>
</html>