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
    <link rel="stylesheet" href="assets/css/footer.css" />
    <script src="assets/js/carousel.js" defer></script>
      <script src="assets/js/header.js" defer></script>
</head>
  <body>
    <?php $activePage = "index.php"; $basePath = ""; include __DIR__ . "/components/header.php"; ?>

    <main id="main-content">
      <section class="home-hero" data-hero-carousel>
        <div class="home-hero__slides">
          <article class="home-hero__slide" data-hero-slide>
            <img
              class="home-hero__image"
              src="https://images.unsplash.com/photo-1608634013625-19c992625141?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1800"
              alt=""
              fetchpriority="high"
            />
            <div class="home-hero__shade"></div>
            <div class="container home-hero__content">
              <div class="home-hero__story">
                <div class="home-hero__meta">
                  <span class="home-hero__tag">በዓላት</span
                  ><time>መስከረም 17, 2017</time>
                </div>
                <h1>የመስቀል ደመራ በዓል በግቢያችን በድምቀት ተከበረ</h1>
                <p>
                  ከ800 በላይ ተማሪዎች በተገኙበት የደመራ ሥነ ሥርዓት በዝማሬና በትምህርተ ወንጌል ታጅቦ
                  ተከብሯል።
                </p>
                <div class="home-hero__actions">
                  <a
                    class="home-hero__button home-hero__button--primary"
                    href="pages/news.php"
                    >ተጨማሪ ያንብቡ <span>→</span></a
                  >
                  <a
                    class="home-hero__button home-hero__button--light"
                    href="pages/courses.php"
                    >ኮርሶችን ይመልከቱ</a
                  >
                </div>
              </div>
            </div>
          </article>

          <article
            class="home-hero__slide"
            data-hero-slide
            hidden
          >
            <img
              class="home-hero__image"
              src="https://images.unsplash.com/photo-1648301033733-44554c74ec50?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
              alt=""
            />
            <div class="home-hero__shade"></div>
            <div class="container home-hero__content">
              <div class="home-hero__story">
                <div class="home-hero__meta">
                  <span class="home-hero__tag">አገልግሎት</span
                  ><time>መስከረም 28, 2017</time>
                </div>
                <h2>ለአዲስ ገቢ ተማሪዎች የአቀባበል መርሐ ግብር ተካሄደ</h2>
                <p>
                  አዲስ ገቢ ተማሪዎች ከግቢ ጉባኤው አገልግሎቶችና ከቤተሰብ አደረጃጀት ጋር የተዋወቁበት ደማቅ
                  ዝግጅት።
                </p>
                <div class="home-hero__actions">
                  <a
                    class="home-hero__button home-hero__button--primary"
                    href="pages/news.php"
                    >ተጨማሪ ያንብቡ <span>→</span></a
                  ><a
                    class="home-hero__button home-hero__button--light"
                    href="pages/courses.php"
                    >ኮርሶችን ይመልከቱ</a
                  >
                </div>
              </div>
            </div>
          </article>

          <article
            class="home-hero__slide"
            data-hero-slide
            hidden
          >
            <img
              class="home-hero__image"
              src="https://images.unsplash.com/photo-1542006383803-533e12bdc13b?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
              alt=""
            />
            <div class="home-hero__shade"></div>
            <div class="container home-hero__content">
              <div class="home-hero__story">
                <div class="home-hero__meta">
                  <span class="home-hero__tag">ጉባኤ</span
                  ><time>ጥቅምት 5, 2017</time>
                </div>
                <h2>ዓመታዊ የጸሎትና የንስሐ ጉባኤ ይካሄዳል</h2>
                <p>
                  በታላላቅ መምህራን የሚሰጡ ትምህርቶች፣ የንስሐ አባቶች አገልግሎትና የቅዳሴ ሥርዓት የሚኖሩበት
                  የሦስት ቀናት ጉባኤ።
                </p>
                <div class="home-hero__actions">
                  <a
                    class="home-hero__button home-hero__button--primary"
                    href="pages/news.php"
                    >ተጨማሪ ያንብቡ <span>→</span></a
                  ><a
                    class="home-hero__button home-hero__button--light"
                    href="pages/courses.php"
                    >ኮርሶችን ይመልከቱ</a
                  >
                </div>
              </div>
            </div>
          </article>

          <article
            class="home-hero__slide"
            data-hero-slide
            hidden
          >
            <img
              class="home-hero__image"
              src="https://images.unsplash.com/photo-1703292227601-d57b5b845c14?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
              alt=""
            />
            <div class="home-hero__shade"></div>
            <div class="container home-hero__content">
              <div class="home-hero__story">
                <div class="home-hero__meta">
                  <span class="home-hero__tag">ትምህርት</span
                  ><time>ጥቅምት 12, 2017</time>
                </div>
                <h2>የግቢ ጉባኤው ቤተ መጻሕፍት ከ500 በላይ አዳዲስ መጻሕፍት ተበረከቱለት</h2>
                <p>
                  በበጎ አድራጊ ምእመናን የተበረከቱ የሃይማኖት፣ የታሪክና የግዕዝ መጻሕፍት ለተማሪዎች ክፍት
                  ሆነዋል።
                </p>
                <div class="home-hero__actions">
                  <a
                    class="home-hero__button home-hero__button--primary"
                    href="pages/news.php"
                    >ተጨማሪ ያንብቡ <span>→</span></a
                  ><a
                    class="home-hero__button home-hero__button--light"
                    href="pages/courses.php"
                    >ኮርሶችን ይመልከቱ</a
                  >
                </div>
              </div>
            </div>
          </article>
        </div>

        <?= getIcon("hero-cross") ?>

        <div class="container home-hero__controls" data-hero-controls hidden>
          <div
            class="home-hero__pagination"
          >
            <button
              class="home-hero__indicator is-active"
              type="button"
              data-hero-go="0"
            ></button>
            <button
              class="home-hero__indicator"
              type="button"
              data-hero-go="1"
            ></button>
            <button
              class="home-hero__indicator"
              type="button"
              data-hero-go="2"
            ></button>
            <button
              class="home-hero__indicator"
              type="button"
              data-hero-go="3"
            ></button>
            <span class="home-hero__count"
              ><span data-hero-current>01</span> / 04</span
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
          <article class="course-card">
            <a
              class="course-card__image-link"
              href="pages/courses.php"
            >
              <img
                src="https://images.unsplash.com/photo-1703292227601-d57b5b845c14?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="course-status course-status--open"
                ><i></i>ምዝገባ ክፍት</span
              >
            </a>
            <div class="course-card__body">
              <h3>የመጽሐፍ ቅዱስ ጥናት</h3>
              <p>ብሉይና ሐዲስ ኪዳንን በአበው ትርጓሜ መሠረት በጥልቀት የሚያጠና ሳምንታዊ ጥናት።</p>
              <div class="course-card__facts">
                <span
                  ><?= getIcon("clock") ?>3 ወራት</span
                ><span
                  ><?= getIcon("calendar") ?>ቅዳሜ እና እሁድ</span
                >
              </div>
              <div class="course-card__enrollment">
                <div>
                  <span
                    ><?= getIcon("users") ?><b>45/60</b> ተማሪዎች</span
                  ><small>75%</small>
                </div>
                <span class="course-progress"><i style="width: 75%"></i></span>
              </div>
              <a class="course-card__button" href="pages/courses.php"
                >ዝርዝር ይመልከቱ <span>→</span></a
              >
            </div>
          </article>

          <article class="course-card">
            <a
              class="course-card__image-link"
              href="pages/courses.php"
            >
              <img
                src="https://images.unsplash.com/photo-1787374813571-cba90abd1705?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="course-status course-status--ongoing"
                ><i></i>በመካሄድ ላይ</span
              >
            </a>
            <div class="course-card__body">
              <h3>የመዝሙር ስልጠና</h3>
              <p>የያሬዳዊ ዜማ መሠረቶችንና የመዝሙር አገልግሎት ሥርዓትን የሚያስተምር ስልጠና።</p>
              <div class="course-card__facts">
                <span
                  ><?= getIcon("clock") ?>4 ወራት</span
                ><span
                  ><?= getIcon("calendar") ?>ማክሰኞ እና ሐሙስ</span
                >
              </div>
              <div class="course-card__enrollment">
                <div>
                  <span
                    ><?= getIcon("users") ?><b>52/55</b> ተማሪዎች</span
                  ><small>95%</small>
                </div>
                <span class="course-progress"
                  ><i
                    class="course-progress__nearly-full"
                    style="width: 95%"
                  ></i
                ></span>
              </div>
              <a class="course-card__button" href="pages/courses.php"
                >ዝርዝር ይመልከቱ <span>→</span></a
              >
            </div>
          </article>

          <article class="course-card">
            <a
              class="course-card__image-link"
              href="pages/courses.php"
            >
              <img
                src="https://images.unsplash.com/photo-1608476268330-4d92ca748034?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="course-status course-status--soon"
                ><i></i>በቅርብ ይጀምራል</span
              >
            </a>
            <div class="course-card__body">
              <h3>የግዕዝ ትምህርት</h3>
              <p>የግዕዝ ቋንቋን ፊደል፣ ሰዋስውና ንባብ ከመሠረቱ ጀምሮ የሚያስተምር ኮርስ።</p>
              <div class="course-card__facts">
                <span
                  ><?= getIcon("clock") ?>6 ወራት</span
                ><span
                  ><?= getIcon("calendar") ?>ረቡዕ እና ዓርብ</span
                >
              </div>
              <div class="course-card__enrollment">
                <div>
                  <span
                    ><?= getIcon("users") ?><b>18/40</b> ተማሪዎች</span
                  ><small>45%</small>
                </div>
                <span class="course-progress"><i style="width: 45%"></i></span>
              </div>
              <a class="course-card__button" href="pages/courses.php"
                >ዝርዝር ይመልከቱ <span>→</span></a
              >
            </div>
          </article>

          <article class="course-card">
            <a
              class="course-card__image-link"
              href="pages/courses.php"
            >
              <img
                src="https://images.unsplash.com/photo-1564101183558-eacfd7e02d4f?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1800"
                alt=""
                loading="lazy"
              />
              <span class="course-status course-status--open"
                ><i></i>ምዝገባ ክፍት</span
              >
            </a>
            <div class="course-card__body">
              <h3>የጥምቀት ስልጠና</h3>
              <p>ለጥምቀተ ባሕር በዓል አገልግሎትና ለሥርዓተ ጥምቀት ዝግጅት የሚሰጥ ስልጠና።</p>
              <div class="course-card__facts">
                <span
                  ><?= getIcon("clock") ?>6 ሳምንታት</span
                ><span
                  ><?= getIcon("calendar") ?>ቅዳሜ</span
                >
              </div>
              <div class="course-card__enrollment">
                <div>
                  <span
                    ><?= getIcon("users") ?><b>31/80</b> ተማሪዎች</span
                  ><small>39%</small>
                </div>
                <span class="course-progress"><i style="width: 39%"></i></span>
              </div>
              <a class="course-card__button" href="pages/courses.php"
                >ዝርዝር ይመልከቱ <span>→</span></a
              >
            </div>
          </article>

          <article class="course-card">
            <a
              class="course-card__image-link"
              href="pages/courses.php"
            >
              <img
                src="https://images.unsplash.com/photo-1768590284565-e9f67a7c4205?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="course-status course-status--closed"
                ><i></i>ምዝገባ ተዘግቷል</span
              >
            </a>
            <div class="course-card__body">
              <h3>በገና ስልጠና</h3>
              <p>የበገና አደራደር፣ አመታትና የበገና መዝሙራትን በተግባር የሚያለማምድ ስልጠና።</p>
              <div class="course-card__facts">
                <span
                  ><?= getIcon("clock") ?>5 ወራት</span
                ><span
                  ><?= getIcon("calendar") ?>ሰኞ እና ረቡዕ</span
                >
              </div>
              <div class="course-card__enrollment">
                <div>
                  <span
                    ><?= getIcon("users") ?><b>25/25</b> ተማሪዎች</span
                  ><small>100%</small>
                </div>
                <span class="course-progress"
                  ><i class="course-progress__closed" style="width: 100%"></i
                ></span>
              </div>
              <a class="course-card__button" href="pages/courses.php"
                >ዝርዝር ይመልከቱ <span>→</span></a
              >
            </div>
          </article>

          <article class="course-card">
            <a
              class="course-card__image-link"
              href="pages/courses.php"
            >
              <img
                src="https://images.unsplash.com/photo-1784708227096-17b95c01dc50?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="course-status course-status--ongoing"
                ><i></i>በመካሄድ ላይ</span
              >
            </a>
            <div class="course-card__body">
              <h3>የቅዳሴ ትምህርት</h3>
              <p>የቅዳሴን ሥርዓት፣ ምሥጢርና ተሳትፎ ለምእመናን በሚገባ ቋንቋ የሚያብራራ ትምህርት።</p>
              <div class="course-card__facts">
                <span
                  ><?= getIcon("clock") ?>3 ወራት</span
                ><span
                  ><?= getIcon("calendar") ?>እሁድ</span
                >
              </div>
              <div class="course-card__enrollment">
                <div>
                  <span
                    ><?= getIcon("users") ?><b>38/50</b> ተማሪዎች</span
                  ><small>76%</small>
                </div>
                <span class="course-progress"><i style="width: 76%"></i></span>
              </div>
              <a class="course-card__button" href="pages/courses.php"
                >ዝርዝር ይመልከቱ <span>→</span></a
              >
            </div>
          </article>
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
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("crown") ?><span>ቤተ ነገስታት</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("prayer") ?><span>ቤተ ቅዱሳን አንስት</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("book-cover") ?><span>ቤተ ሐዋርያት</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("shield-cross") ?><span>ቤተ ሰማዕታት</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("plant") ?><span>ቤተ መላዕክት</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("sun") ?><span>ቤተ ጻድቃን</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("notebook") ?><span>ቤተ ነቢያት</span>
              </a>
              <a
                class="ancestor-tile"
                href="pages/family.php"
              >
                <?= getIcon("music") ?><span>ቤተ ሊቃውንት</span>
              </a>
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
          <article class="news-card">
            <a
              class="news-card__image-link"
              href="pages/news.php"
            >
              <img
                src="https://images.unsplash.com/photo-1648301033733-44554c74ec50?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="news-card__tag">አገልግሎት</span>
            </a>
            <div class="news-card__body">
              <time class="news-card__date">መስከረም 28, 2017</time>
              <h3>ለአዲስ ገቢ ተማሪዎች የአቀባበል መርሐ ግብር ተካሄደ</h3>
              <p>
                አዲስ ገቢ ተማሪዎች ከግቢ ጉባኤው አገልግሎቶችና ከቤተሰብ አደረጃጀት ጋር የተዋወቁበት ደማቅ ዝግጅት።
              </p>
              <a class="news-card__read-more" href="pages/news.php"
                >ተጨማሪ ያንብቡ <span>→</span></a
              >
            </div>
          </article>

          <article class="news-card">
            <a
              class="news-card__image-link"
              href="pages/news.php"
            >
              <img
                src="https://images.unsplash.com/photo-1542006383803-533e12bdc13b?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="news-card__tag">ጉባኤ</span>
            </a>
            <div class="news-card__body">
              <time class="news-card__date">ጥቅምት 5, 2017</time>
              <h3>ዓመታዊ የጸሎትና የንስሐ ጉባኤ ይካሄዳል</h3>
              <p>
                በታላላቅ መምህራን የሚሰጡ ትምህርቶች፣ የንስሐ አባቶች አገልግሎትና የቅዳሴ ሥርዓት የሚኖሩበት የሦስት
                ቀናት ጉባኤ።
              </p>
              <a class="news-card__read-more" href="pages/news.php"
                >ተጨማሪ ያንብቡ <span>→</span></a
              >
            </div>
          </article>

          <article class="news-card">
            <a
              class="news-card__image-link"
              href="pages/news.php"
            >
              <img
                src="https://images.unsplash.com/photo-1703292227601-d57b5b845c14?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=80&amp;w=1200"
                alt=""
                loading="lazy"
              />
              <span class="news-card__tag">ትምህርት</span>
            </a>
            <div class="news-card__body">
              <time class="news-card__date">ጥቅምት 12, 2017</time>
              <h3>የግቢ ጉባኤው ቤተ መጻሕፍት ከ500 በላይ አዳዲስ መጻሕፍት ተበረከቱለት</h3>
              <p>
                በበጎ አድራጊ ምእመናን የተበረከቱ የሃይማኖት፣ የታሪክና የግዕዝ መጻሕፍት ለተማሪዎች ክፍት ሆነዋል።
              </p>
              <a class="news-card__read-more" href="pages/news.php"
                >ተጨማሪ ያንብቡ <span>→</span></a
              >
            </div>
          </article>
        </div>
      </section>
    </main>

    <?php include __DIR__ . "/components/footer.php"; ?>
  </body>
</html>
