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
<body class="family-page">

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
            <li>ቤተ ነገስታት</li>
          </ol>
        </nav>

        <h1 id="page-title">ቤተ ነገስታት</h1>
        <p>በቤተ ነገስታት ሥር የሚገኙ 8 መንፈሳዊ ቤተሰቦች። ቤተሰብ ይምረጡ፤ አባላቱን ይመልከቱ።</p>

        <div class="banner-meta">
          <span class="banner-icon">
            <?= getIcon("family-crown") ?>
          </span>
          <span>8 ቤተሰቦች</span>
          <span class="dot">•</span>
          <span>90 አባላት</span>
        </div>
      </div>
    </section>

    <!-- ============ ANCESTOR TABS ============ -->
    <nav class="ancestor-tabs">
      <div class="container">
        <div class="tabs-inner">
          <a href="ancestor.php?id=negestat" class="tab active">
            <?= getIcon("family-crown") ?>
            ቤተ ነገስታት
          </a>
          <a href="ancestor.php?id=kidusan-enist" class="tab">
            <?= getIcon("target") ?>
            ቤተ ቅዱሳን እንስት
          </a>
          <a href="ancestor.php?id=hawaryat" class="tab">
            <?= getIcon("open-book") ?>
            ቤተ ሐዋርያት
          </a>
          <a href="ancestor.php?id=semaetat" class="tab">
            <?= getIcon("shield-outline") ?>
            ቤተ ሰማዕታት
          </a>
          <a href="ancestor.php?id=melaekt" class="tab">
            <?= getIcon("scroll") ?>
            ቤተ መላዕክት
          </a>
          <a href="ancestor.php?id=tsadkan" class="tab">
            <?= getIcon("sun-outline") ?>
            ቤተ ጻድቃን
          </a>
          <a href="ancestor.php?id=nebiyat" class="tab">
            <?= getIcon("scroll-book") ?>
            ቤተ ነቢያት
          </a>
          <a href="ancestor.php?id=likawunt" class="tab">
            <?= getIcon("music-notes") ?>
            ቤተ ሊቃውንት
          </a>
        </div>
      </div>
    </nav>

    <!-- ============ FAMILIES UNDER THIS ANCESTOR ============ -->
    <section class="families-section">
      <div class="container">
        <ul class="family-grid">

          <li>
            <a href="family-detail.php?id=lalibela" class="family-card">
              <div class="family-photo photo-1"><h2>ቤተ ቅዱስ ላሊበላ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ሳ</span><span class="role">አባት፦</span> ሳሙኤል ኃይሉ</p>
                <p class="parent"><span class="avatar">ሣ</span><span class="role">እናት፦</span> ሣራ አለሙ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c1">ሰላ</span><span class="m c2">ቤት</span><span class="m c3">ዮና</span><span class="m c4">ዮሴ</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    13 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <li>
            <a href="family-detail.php?id=atse-kaleb" class="family-card">
              <div class="family-photo photo-2"><h2>ቤተ አፄ ካሌብ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">አ</span><span class="role">አባት፦</span> አማኑኤል ሙሉጌታ</p>
                <p class="parent"><span class="avatar">ዐ</span><span class="role">እናት፦</span> ዐጋ ሽፈራው</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c2">ሕይ</span><span class="m c3">ሊዲ</span><span class="m c1">ኪዳ</span><span class="m c4">ሩት</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    8 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <li>
            <a href="family-detail.php?id=gebre-meskel" class="family-card">
              <div class="family-photo photo-3"><h2>ቤተ ቅዱስ ገብረ መስቀል</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ዮ</span><span class="role">አባት፦</span> ዮናስ ወልደ ማርያም</p>
                <p class="parent"><span class="avatar">ሊ</span><span class="role">እናት፦</span> ሊዲያ ታደሰ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c3">አበ</span><span class="m c1">ሜሮ</span><span class="m c4">ናት</span><span class="m c2">ሐና</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    10 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <li>
            <a href="family-detail.php?id=abreha-we-atsbeha" class="family-card">
              <div class="family-photo photo-4"><h2>ቤተ አብርሃ ወአጽብሐ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ይ</span><span class="role">አባት፦</span> ይስሐቅ ብርሃኑ</p>
                <p class="parent"><span class="avatar">ብ</span><span class="role">እናት፦</span> ብሊን ከበደ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c4">ዳዊ</span><span class="m c2">ኤደ</span><span class="m c1">ቃል</span><span class="m c3">ማር</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    12 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <!-- ===== PLACEHOLDER families 5-8 ===== -->
          <li>
            <a href="family-detail.php?id=family-5" class="family-card">
              <div class="family-photo photo-1"><h2>ቤተ አፄ ናዖድ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ስ</span><span class="role">አባት፦</span> ስም ያልተሞላ</p>
                <p class="parent"><span class="avatar">ስ</span><span class="role">እናት፦</span> ስም ያልተሞላ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c1">ሰላ</span><span class="m c3">ቤት</span><span class="m c2">ዮና</span><span class="m c4">ዮሴ</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    12 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <li>
            <a href="family-detail.php?id=family-6" class="family-card">
              <div class="family-photo photo-2"><h2>ቤተ አፄ ገላውዴዎስ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ስ</span><span class="role">አባት፦</span> ስም ያልተሞላ</p>
                <p class="parent"><span class="avatar">ስ</span><span class="role">እናት፦</span> ስም ያልተሞላ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c2">ሕይ</span><span class="m c1">ሊዲ</span><span class="m c4">ኪዳ</span><span class="m c3">ሩት</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    13 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <li>
            <a href="family-detail.php?id=family-7" class="family-card">
              <div class="family-photo photo-3"><h2>ቤተ አፄ ዘርዓ ያዕቆብ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ስ</span><span class="role">አባት፦</span> ስም ያልተሞላ</p>
                <p class="parent"><span class="avatar">ስ</span><span class="role">እናት፦</span> ስም ያልተሞላ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c3">አበ</span><span class="m c4">ሜሮ</span><span class="m c2">ናት</span><span class="m c1">ሐና</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    11 አባላት
                  </span>
                </div>
              </div>
            </a>
          </li>

          <li>
            <a href="family-detail.php?id=family-8" class="family-card">
              <div class="family-photo photo-4"><h2>ቤተ ንግሥት ሳባ</h2></div>
              <div class="family-body">
                <p class="parent"><span class="avatar">ስ</span><span class="role">አባት፦</span> ስም ያልተሞላ</p>
                <p class="parent"><span class="avatar">ስ</span><span class="role">እናት፦</span> ስም ያልተሞላ</p>
                <div class="family-foot">
                  <span class="mini-avatars">
                    <span class="m c4">ዳዊ</span><span class="m c1">ኤደ</span><span class="m c3">ቃል</span><span class="m c2">ማር</span>
                  </span>
                  <span class="count">
                    <?= getIcon("members") ?>
                    11 አባላት
                  </span>
                </div>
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