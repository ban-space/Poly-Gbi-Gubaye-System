<?php
require_once __DIR__ . '/../utils/auth.php';
require_once __DIR__ . '/../database/content-data.php';
$newsData = getNews($conn);
?>
<?php require_once __DIR__ . "/../utils/icons.php"; ?>
<!-- Build the news listing page with article cards and links to full stories. -->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="የፖሊ ግቢ ጉባኤ የትምህርት፣ የዜና እና የቤተሰብ መረጃ።" />
    <meta name="theme-color" content="#1A237E" />
    <title>ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="../assets/css/header.css" />
    <link rel="stylesheet" href="../assets/css/news-card.css" />
    <link rel="stylesheet" href="../assets/css/footer.css" />
    <link rel="stylesheet" href="../assets/css/news.css" />
    <script src="../assets/js/carousel.js" defer></script>
      <script src="../assets/js/header.js" defer></script>
</head>
  <body>
    <?php $activePage = "news.php"; $basePath = "../"; include __DIR__ . "/../components/header.php"; ?>
    <section class="page-banner">
      <?= getIcon("decorative-cross") ?>
      <div class="container">
        <div class="top-nav">
          <a href="../index.php">መነሻ</a><span>></span><span>ዜና</span>
        </div>
        <h1>ዜና</h1>
        <p>ከግቢ ጉባኤያችን የሚወጡ ወቅታዊ ዜናዎች፣ የበዓላት ዘገባዎችና የአገልግሎት መረጃዎች።</p>
      </div>
    </section>
    <main id="news" class="news-area">
      <div class="container">
        <?php if ($newsData): $newsStyle = 'listing'; $news = $newsData[0]; $featured = true; ?>
        <?php include __DIR__ . '/../components/news-card.php'; ?>
        <?php $featured = false; endif; ?>
        <section class="news-grid">
          <?php foreach (array_slice($newsData, 1) as $news): ?>
            <?php include __DIR__ . '/../components/news-card.php'; ?>
          <?php endforeach; ?>
        </section>
      </div>
    </main>
    <?php include __DIR__ . "/../components/footer.php"; ?>
  </body>
</html>
