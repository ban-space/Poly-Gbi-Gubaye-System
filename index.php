<?php require_once __DIR__ . '/utils/auth.php'; ?>
<?php require_once __DIR__ . '/utils/ethiopian-date.php'; ?>
<?php
require_once __DIR__ . '/database/family-data.php';
$ancestors = getAncestors($conn);
?>
<?php
require_once __DIR__ . '/database/news-data.php';
require_once __DIR__ . '/database/course-data.php';
$newsData = getNews($conn, 4);
$courseData = getCourses($conn);
?>
<?php require_once __DIR__ . "/utils/icons.php"; ?>
<!doctype html>
<html lang="am">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="የፖሊ ግቢ ጉባኤ የትምህርት፣ የዜና እና የቤተሰብ መረጃ።" />
    <meta name="theme-color" content="#1A237E" />
    <title>ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/header.css" />
    <link rel="stylesheet" href="assets/css/home.css" />
    <link rel="stylesheet" href="assets/css/news-card.css" />
    <link rel="stylesheet" href="assets/css/footer.css" />
    <script src="assets/js/carousel.js" defer></script>
      <script src="assets/js/header.js" defer></script>
</head>
  <body>
    <?php $activePage = "index.php"; $basePath = ""; include __DIR__ . "/components/header.php"; ?>

    <main id="main-content">
      <section class="home-hero" data-hero-carousel>
        <div class="home-hero__slides">
          <?php foreach ($newsData as $index => $story): ?>
            <article class="home-hero__slide" data-hero-slide <?= $index ? 'hidden' : '' ?>>
              <img class="home-hero__image" src="<?= htmlspecialchars($basePath . ($story['image'] ?? '')) ?>" alt="">
              <div class="home-hero__shade"></div>
              <div class="container home-hero__content">
                <div class="home-hero__story">
                  <div class="home-hero__meta">
                    <span class="home-hero__tag"><?= htmlspecialchars($story['category'] ?? '') ?></span>
                    <time><?= htmlspecialchars(formatEthiopianDate($story['published_date'])) ?></time>
                  </div>
                  <?php if ($index === 0): ?>
                    <h1><?= htmlspecialchars($story['title']) ?></h1>
                  <?php else: ?>
                    <h2><?= htmlspecialchars($story['title']) ?></h2>
                  <?php endif; ?>
                  <p><?= htmlspecialchars($story['summary']) ?></p>
                  <div class="home-hero__actions">
                    <a class="home-hero__button home-hero__button--primary" href="pages/news.php">ተጨማሪ ያንብቡ <span>→</span></a>
                    <a class="home-hero__button home-hero__button--light" href="pages/courses.php">ኮርሶችን ይመልከቱ</a>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?= getIcon("hero-cross") ?>

        <div class="container home-hero__controls" data-hero-controls hidden>
          <div
            class="home-hero__pagination"
          >
            <?php foreach ($newsData as $index => $story): ?>
              <button class="home-hero__indicator<?= $index === 0 ? ' is-active' : '' ?>" type="button" data-hero-go="<?= $index ?>"></button>
            <?php endforeach; ?>
            <span class="home-hero__count"
              ><span data-hero-current>01</span> / <?= str_pad(count($newsData), 2, "0", STR_PAD_LEFT) ?></span
            >
          </div>
          <div class="home-hero__arrows">
            <button type="button" data-hero-previous>
              ‹
            </button>
            <button type="button" data-hero-next>›</button>
          </div>
        </div>
      </section>

      <section class="home-stats">
        <div class="home-stats__list">
          <article class="home-stat">
            <span class="home-stat__icon"
              ><?= getIcon("stat-users") ?></span>
            <span class="home-stat__details"
              ><strong>747+</strong><span>ንቁ አባላት</span></span
            >
          </article>
          <article class="home-stat">
            <span class="home-stat__icon"
              ><?= getIcon("stat-book") ?></span>
            <span class="home-stat__details"
              ><strong>7</strong><span>ንቁ ኮርሶች</span></span
            >
          </article>
          <article class="home-stat">
            <span class="home-stat__icon"
              ><?= getIcon("heart") ?></span>
            <span class="home-stat__details"
              ><strong>64</strong><span>መንፈሳዊ ቤተሰቦች</span></span
            >
          </article>
          <article class="home-stat">
            <span class="home-stat__icon"
              ><?= getIcon("small-cross") ?></span>
            <span class="home-stat__details"
              ><strong>8</strong><span>አያቶች</span></span
            >
          </article>
        </div>
      </section>

      <section
        class="featured-courses"
      >
        <div class="featured-courses__heading">
          <div>
            <h2 id="featured-courses-title">ትምህርቶች</h2>
            <div class="section-ornament">
              <span></span
              ><?= getIcon("cross") ?><span></span>
            </div>
            <p>
              በግቢ ጉባኤያችን የሚሰጡ መንፈሳዊ ትምህርቶችና ስልጠናዎች። ለሚመችዎ ኮርስ ይመዝገቡ፤ በእምነትና
              በዕውቀት ይደጉ።
            </p>
          </div>
          <a class="featured-courses__all-link" href="pages/courses.php"
            >ሁሉንም ኮርሶች ይመልከቱ <span>→</span></a
          >
        </div>

        <div class="course-grid">
          <?php foreach (array_slice($courseData, 0, 6) as $course): ?>
                <?php include __DIR__ . "/components/course-card.php"; ?>
            <?php endforeach; ?>
        </div>

        <div class="featured-courses__footer">
          <a href="pages/courses.php"
            >ሁሉንም ኮርሶች ይመልከቱ <span>→</span></a
          >
        </div>
      </section>

      <section class="family-overview">
        <div class="family-overview__panel">
          <div class="family-overview__pattern"></div>
          <div class="family-overview__glow"></div>
          <div class="family-overview__content">
            <div class="family-overview__introduction">
              <span class="family-overview__eyebrow">የቤተሰብ አደረጃጀት</span>
              <h2 id="family-overview-title">በስምንት አያቶች ሥር፣ 64 መንፈሳዊ ቤተሰቦች</h2>
              <p>
                እያንዳንዱ ተማሪ የመንፈስ አባትና እናት፣ ወንድሞችና እህቶች ያሉት ቤተሰብ አለው። የቤተሰብ ዛፋችንን
                ይቃኙ፤ የራስዎን ቤተሰብ ያግኙ።
              </p>
              <a class="family-overview__button" href="pages/family.php"
                >የቤተሰብ ዛፉን ይቃኙ <span>→</span></a
              >
            </div>

            <nav class="ancestor-grid">
              <?php foreach ($ancestors as $ancestor): ?>
                <a class="ancestor-tile" href="pages/ancestor.php?id=<?= htmlspecialchars($ancestor['slug']) ?>">
                  <img src="<?= htmlspecialchars($basePath . $ancestor['image']) ?>" alt="" loading="lazy">
                  <span><?= htmlspecialchars($ancestor['name']) ?></span>
                </a>
              <?php endforeach; ?>
            </nav>
          </div>
        </div>
      </section>

      <section class="recent-news">
        <div class="recent-news__heading">
          <div>
            <h2 id="recent-news-title">የቅርብ ጊዜ ዜናዎች</h2>
            <div class="section-ornament">
              <span></span
              ><?= getIcon("cross") ?><span></span>
            </div>
          </div>
          <a class="recent-news__all-link" href="pages/news.php"
            >ሁሉም ዜናዎች <span>→</span></a
          >
        </div>

        <div class="news-grid">
          <?php $newsStyle = 'home'; foreach (array_slice($newsData, 0, 3) as $news): ?>
            <?php include __DIR__ . '/components/news-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
    </main>

    <?php include __DIR__ . "/components/footer.php"; ?>
  </body>
</html>
