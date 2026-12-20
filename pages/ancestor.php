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
    <section class="page-banner" aria-labelledby="page-title">
      <div class="container">
        <nav class="breadcrumb" aria-label="የገጽ መንገድ">
          <ol>
            <li><a href="../index.php">መነሻ</a></li>
            <li><a href="family.php">ቤተሰብ</a></li>
            <li aria-current="page">ቤተ ነገስታት</li>
          </ol>
        </nav>

        <h1 id="page-title">ቤተ ነገስታት</h1>
        <p>በቤተ ነገስታት ሥር የሚገኙ 8 መንፈሳዊ ቤተሰቦች። ቤተሰብ ይምረጡ፤ አባላቱን ይመልከቱ።</p>

        <div class="banner-meta">
          <span class="banner-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
          </span>
          <span>8 ቤተሰቦች</span>
          <span class="dot" aria-hidden="true">•</span>
          <span>90 አባላት</span>
        </div>
      </div>
    </section>

    <!-- ============ ANCESTOR TABS ============ -->
    <nav class="ancestor-tabs" aria-label="አያቶች">
      <div class="container">
        <div class="tabs-inner">
          <a href="ancestor.php?id=negestat" class="tab active" aria-current="page">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
            ቤተ ነገስታት
          </a>
          <a href="ancestor.php?id=kidusan-enist" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 16.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 1 1 4.5 4.5 4.5 4.5 0 1 1-4.5 4.5"/><path d="M12 7.5V9M7.5 12H9m7.5 0H15m-3 7.5V15"/></svg>
            ቤተ ቅዱሳን እንስት
          </a>
          <a href="ancestor.php?id=hawaryat" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
            ቤተ ሐዋርያት
          </a>
          <a href="ancestor.php?id=semaetat" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
            ቤተ ሰማዕታት
          </a>
          <a href="ancestor.php?id=melaekt" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.67 19a2 2 0 0 0 1.416-.588l6.154-6.172a6 6 0 0 0-8.49-8.49L5.586 9.914A2 2 0 0 0 5 11.328V18a1 1 0 0 0 1 1z"/><path d="M16 8 2 22"/><path d="M17.5 15H9"/></svg>
            ቤተ መላዕክት
          </a>
          <a href="ancestor.php?id=tsadkan" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            ቤተ ጻድቃን
          </a>
          <a href="ancestor.php?id=nebiyat" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/></svg>
            ቤተ ነቢያት
          </a>
          <a href="ancestor.php?id=likawunt" class="tab">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c1">ሰላ</span><span class="m c2">ቤት</span><span class="m c3">ዮና</span><span class="m c4">ዮሴ</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c2">ሕይ</span><span class="m c3">ሊዲ</span><span class="m c1">ኪዳ</span><span class="m c4">ሩት</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c3">አበ</span><span class="m c1">ሜሮ</span><span class="m c4">ናት</span><span class="m c2">ሐና</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c4">ዳዊ</span><span class="m c2">ኤደ</span><span class="m c1">ቃል</span><span class="m c3">ማር</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c1">ሰላ</span><span class="m c3">ቤት</span><span class="m c2">ዮና</span><span class="m c4">ዮሴ</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c2">ሕይ</span><span class="m c1">ሊዲ</span><span class="m c4">ኪዳ</span><span class="m c3">ሩት</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c3">አበ</span><span class="m c4">ሜሮ</span><span class="m c2">ናት</span><span class="m c1">ሐና</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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
                  <span class="mini-avatars" aria-hidden="true">
                    <span class="m c4">ዳዊ</span><span class="m c1">ኤደ</span><span class="m c3">ቃል</span><span class="m c2">ማር</span>
                  </span>
                  <span class="count">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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