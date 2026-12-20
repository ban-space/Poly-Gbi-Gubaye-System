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
    <section class="page-banner" aria-labelledby="page-title">
      <div class="container">
        <nav class="breadcrumb" aria-label="የገጽ መንገድ">
          <ol>
            <li><a href="../index.php">መነሻ</a></li>
            <li aria-current="page">ቤተሰብ</li>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 16.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 1 1 4.5 4.5 4.5 4.5 0 1 1-4.5 4.5"/><path d="M12 7.5V9M7.5 12H9m7.5 0H15m-3 7.5V15"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.67 19a2 2 0 0 0 1.416-.588l6.154-6.172a6 6 0 0 0-8.49-8.49L5.586 9.914A2 2 0 0 0 5 11.328V18a1 1 0 0 0 1 1z"/><path d="M16 8 2 22"/><path d="M17.5 15H9"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/></svg>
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
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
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