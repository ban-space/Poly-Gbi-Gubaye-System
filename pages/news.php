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
    <link rel="stylesheet" href="../assets/css/home.css" />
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
        <article class="featured-card">
          <a href="" class="featured-image image-link">
            <img src="../assets/images/meskel.webp" alt="መስቀል" />
            <span class="category">በዓላት</span>
          </a>
          <div class="featured-content">
            <div class="date">መስከረም 17, 2019</div>
            <h2>የመስቀል ደመራ በዓል በግቢያችን በድምቀት ተከበረ</h2>
            <p>
              ከ800 በላይ ተማሪዎች በተገኙበት የደመራ ሥነ ሥርዓት በዝማሬና በትምህርተ ወንጌል ታጅቦ ተከብሯል።
            </p>
          </div>
        </article>
        <section class="news-grid">
          <article class="news-card">
            <a class="card-image image-link" href="">
              <img src="../assets/images/beteseb.webp" alt="አገልግሎት" />
              <span class="category">አገልግሎት</span>
            </a>
            <div class="card-content">
              <div class="date">መስከረም 28, 2019</div>
              <h3>ለአዲስ ገቢ ተማሪዎች የአቀባበል መርሐ ግብር ተካሄደ</h3>
              <p>
                አዲስ ገቢ ተማሪዎች ከግቢ ጉባኤው አገልግሎቶችና ከቤተሰብ አደረጃጀት ጋር የተዋወቁበት ደማቅ ዝግጅት።
              </p>
            </div>
          </article>
          <article class="news-card">
            <a class="card-image image-link" href="">
              <img src="../assets/images/prayer.webp" alt="ጉባኤ" />
              <span class="category">ጉባኤ</span>
            </a>
            <div class="card-content">
              <div class="date">ጥቅምት 5, 2019</div>
              <h3>ዓመታዊ የጸሎትና የንስሐ ጉባኤ ይካሄዳል</h3>
              <p>
                በታላላቅ መምህራን የሚሰጡ ትምህርቶች፣ የንስሐ አባቶች አገልግሎትና የቅዳሴ ሥርዓት የሚኖሩበት የሦስት
                ቀናት ጉባኤ።
              </p>
            </div>
          </article>
          <article class="news-card">
            <a class="card-image image-link" href="">
              <img src="../assets/images/books.webp" alt="ትምህርት" />
              <span class="category">ትምህርት</span>
            </a>
            <div class="card-content">
              <div class="date">ጥቅምት 12, 2019</div>
              <h3>የግቢ ጉባኤው ቤተ መጻሕፍት ከ500 በላይ አዳዲስ መጻሕፍት ተበረከቱለት</h3>
              <p>
                በበጎ አድራጊ ምእመናን የተበረከቱ የሃይማኖት፣ የታሪክና የግዕዝ መጻሕፍት ለተማሪዎች ክፍት ሆነዋል።
              </p>
            </div>
          </article>
          <article class="news-card">
            <a class="card-image image-link" href="">
              <img src="../assets/images/tools.webp" alt="በጎ አድራጎት" />
              <span class="category">በጎ አድራጎት</span>
            </a>
            <div class="card-content">
              <div class="date">ጥቅምት 19, 2019</div>
              <h3>የበጎ አድራጎት ክፍሉ ለ120 ተማሪዎች የትምህርት ቁሳቁስ ድጋፍ አደረገ</h3>
              <p>
                በአባላት መዋጮ የተሰበሰበው ገንዘብ ለችግረኛ ተማሪዎች የመማሪያ ቁሳቁስና የምግብ ድጋፍ ውሏል።
              </p>
            </div>
          </article>
          <article class="news-card">
            <a class="card-image image-link" href="">
              <img src="../assets/images/lalibela.jpg" alt="ላሊበላ" />
              <span class="category">ጉዞ</span>
            </a>
            <div class="card-content">
              <div class="date">ኅዳር 3, 201</div>
              <h3>የግቢ ጉባኤው አባላት የላሊበላ መንፈሳዊ ጉዞ አደረጉ</h3>
              <p>
                ከ60 በላይ አባላት በቅዱስ ላሊበላ አብያተ ክርስቲያናት ተገኝተው የጸሎትና የትምህርት ጊዜ
                አሳልፈዋል።
              </p>
            </div>
          </article>
        </section>
      </div>
    </main>
    <?php include __DIR__ . "/../components/footer.php"; ?>
  </body>
</html>
