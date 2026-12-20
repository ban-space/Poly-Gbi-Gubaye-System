<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ሁሉም ኮርሶች | ፖሊ ግቢ ጉባኤ</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/courses.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="courses-page">

    <!-- ===== HEADER (paths adjusted because this file is inside /pages) ===== -->
    <?php $activePage = "courses.php"; $basePath = "../"; include __DIR__ . "/../components/header.php"; ?>

    <main>
        <!-- ===== PAGE BANNER ===== -->
        <section class="page-hero">
            <div class="page-hero__inner">
                <nav class="breadcrumb" aria-label="የገጽ መንገድ">
                    <ol>
                        <li><a href="../index.php">መነሻ</a></li>
                        <li aria-current="page">ኮርሶች</li>
                    </ol>
                </nav>
                <h1>ሁሉም ኮርሶች</h1>
                <p>ለመንፈሳዊ ዕድገትዎ የተዘጋጁ ትምህርቶችንና ስልጠናዎችን ያስሱ፣ ያጣሩና ይመዝገቡ።</p>
            </div>
        </section>

        <!-- ===== FILTER BAR ===== -->
        <div class="filter-bar">
            <div class="filter-bar__inner">
                <div class="filter-tabs" role="group" aria-label="በሁኔታ አጣራ">
                    <button type="button" class="filter-tab is-active" data-filter="all" aria-pressed="true">
                        ሁሉም <span class="filter-tab__count" data-count="all">9</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="open" aria-pressed="false">
                        <span class="dot dot--open"></span>ምዝገባ ክፍት <span class="filter-tab__count" data-count="open">3</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="soon" aria-pressed="false">
                        <span class="dot dot--soon"></span>በቅርብ ይጀምራል <span class="filter-tab__count" data-count="soon">2</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="ongoing" aria-pressed="false">
                        <span class="dot dot--ongoing"></span>በመካሄድ ላይ <span class="filter-tab__count" data-count="ongoing">2</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="closed" aria-pressed="false">
                        <span class="dot dot--closed"></span>ምዝገባ ተዘግቷል <span class="filter-tab__count" data-count="closed">2</span>
                    </button>
                </div>

                <div class="search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <label class="visually-hidden" for="course-search">ኮርስ ፈልግ</label>
                    <input id="course-search" type="search" placeholder="ኮርስ ፈልግ..." autocomplete="off">
                </div>
            </div>
        </div>

        <!-- ===== COURSE LIST ===== -->
        <section class="courses-section">
            <p class="results-count" id="results-count" aria-live="polite">9 ኮርሶች ተገኝተዋል</p>

            <div class="course-grid" id="course-grid">

                <article class="course-card" data-status="open" data-instructor="መምህር ዳዊት ተስፋዬ">
                    <a class="course-card__image-link" href="course-detail.php?id=1" aria-label="ሃይማኖተ አበው መግቢያ ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-1.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--open"><i></i>ምዝገባ ክፍት</span>
                    </a>
                    <div class="course-card__body">
                        <h3>ሃይማኖተ አበው መግቢያ</h3>
                        <p>የቤተ ክርስቲያናችንን መሠረተ እምነት ከአበው ትምህርት ጋር በማያያዝ የሚያስተምር መሠረታዊ ኮርስ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>8 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ቅዳሜ ከሰዓት</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>45/60</b> ተማሪዎች</span><small>75%</small>
                            </div>
                            <span class="course-progress"><i style="width: 75%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=1">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="ongoing" data-instructor="መምህር ሰላማዊት ገብሩ">
                    <a class="course-card__image-link" href="course-detail.php?id=2" aria-label="ቅዱሳት መጻሕፍት ጥናት፦ የማቴዎስ ወንጌል ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-2.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--ongoing"><i></i>በመካሄድ ላይ</span>
                    </a>
                    <div class="course-card__body">
                        <h3>ቅዱሳት መጻሕፍት ጥናት፦ የማቴዎስ ወንጌል</h3>
                        <p>የማቴዎስ ወንጌልን ምዕራፍ በምዕራፍ ከትርጓሜ ጋር የምንማርበት ሳምንታዊ ጥናት።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>10 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>እሑድ ጠዋት</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>38/50</b> ተማሪዎች</span><small>76%</small>
                            </div>
                            <span class="course-progress"><i style="width: 76%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=2">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="soon" data-instructor="መምህር ቴዎድሮስ አየለ">
                    <a class="course-card__image-link" href="course-detail.php?id=3" aria-label="የቤተ ክርስቲያን ታሪክ ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-3.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--soon"><i></i>በቅርብ ይጀምራል</span>
                    </a>
                    <div class="course-card__body">
                        <h3>የቤተ ክርስቲያን ታሪክ</h3>
                        <p>ከሐዋርያት ዘመን እስከ ኢትዮጵያ ክርስትና መስፋፋት ድረስ ያለውን ታሪክ በአጭሩ የሚቃኝ ኮርስ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>6 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ረቡዕ ማታ</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>18/40</b> ተማሪዎች</span><small>45%</small>
                            </div>
                            <span class="course-progress"><i style="width: 45%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=3">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="open" data-instructor="መምህር ሄኖክ አስማረ">
                    <a class="course-card__image-link" href="course-detail.php?id=4" aria-label="የግዕዝ ቋንቋ መሠረታዊ ትምህርት ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-4.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--open"><i></i>ምዝገባ ክፍት</span>
                    </a>
                    <div class="course-card__body">
                        <h3>የግዕዝ ቋንቋ መሠረታዊ ትምህርት</h3>
                        <p>ፊደል ከመቁጠር ጀምሮ ቀላል ዐረፍተ ነገሮችን እስከ ማንበብና መጻፍ ድረስ ደረጃ በደረጃ ይማራሉ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>12 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ቅዳሜ ጠዋት</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>31/80</b> ተማሪዎች</span><small>39%</small>
                            </div>
                            <span class="course-progress"><i style="width: 39%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=4">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="closed" data-instructor="መምህር ሜሮን አባተ">
                    <a class="course-card__image-link" href="course-detail.php?id=5" aria-label="ሥነ ምግባርና ክርስቲያናዊ ሕይወት ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-5.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--closed"><i></i>ምዝገባ ተዘግቷል</span>
                    </a>
                    <div class="course-card__body">
                        <h3>ሥነ ምግባርና ክርስቲያናዊ ሕይወት</h3>
                        <p>በተማሪ ሕይወት ውስጥ ክርስቲያናዊ ምግባርን እንዴት መኖር እንደሚቻል የሚያስተምር ኮርስ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>6 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ሰኞ ማታ</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>25/25</b> ተማሪዎች</span><small>100%</small>
                            </div>
                            <span class="course-progress"><i class="course-progress__closed" style="width: 100%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=5">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="ongoing" data-instructor="መምህር ዮሐንስ በላይ">
                    <a class="course-card__image-link" href="course-detail.php?id=6" aria-label="ዘወትር ጸሎትና ሥርዓተ ኪዳን ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-6.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--ongoing"><i></i>በመካሄድ ላይ</span>
                    </a>
                    <div class="course-card__body">
                        <h3>ዘወትር ጸሎትና ሥርዓተ ኪዳን</h3>
                        <p>የዕለት ጸሎት አደራረስንና የኪዳን ሥርዓትን ትርጉም በመረዳት የምንማርበት ኮርስ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>14 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ዘወትር ማለዳ</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>52/55</b> ተማሪዎች</span><small>95%</small>
                            </div>
                            <span class="course-progress"><i class="course-progress__nearly-full" style="width: 95%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=6">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="soon" data-instructor="መምህር ገብረ መስቀል ደሴ">
                    <a class="course-card__image-link" href="course-detail.php?id=7" aria-label="የአብነት ትምህርት መግቢያ ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-7.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--soon"><i></i>በቅርብ ይጀምራል</span>
                    </a>
                    <div class="course-card__body">
                        <h3>የአብነት ትምህርት መግቢያ</h3>
                        <p>የቤተ ክርስቲያን የአብነት ትምህርት ቤቶችን አወቃቀርና የትምህርት ዘርፎችን የሚያስተዋውቅ ኮርስ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>9 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ዓርብ ከሰዓት</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>12/60</b> ተማሪዎች</span><small>20%</small>
                            </div>
                            <span class="course-progress"><i style="width: 20%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=7">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="closed" data-instructor="መምህር ዳዊት ተስፋዬ">
                    <a class="course-card__image-link" href="course-detail.php?id=8" aria-label="የአገልግሎት አመራር ሥልጠና ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-8.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--closed"><i></i>ምዝገባ ተዘግቷል</span>
                    </a>
                    <div class="course-card__body">
                        <h3>የአገልግሎት አመራር ሥልጠና</h3>
                        <p>በግቢ ጉባኤ አገልግሎት ለሚሳተፉ ወንድሞችና እህቶች የአመራርና የቡድን ሥራ ክህሎት ሥልጠና።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>4 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ቅዳሜ ማታ</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>70/70</b> ተማሪዎች</span><small>100%</small>
                            </div>
                            <span class="course-progress"><i class="course-progress__closed" style="width: 100%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=8">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>

                <article class="course-card" data-status="open" data-instructor="መዘምራን ኤልሳቤጥ ታደሰ">
                    <a class="course-card__image-link" href="course-detail.php?id=9" aria-label="የመዝሙርና ዜማ ሥልጠና ኮርስ ይመልከቱ">
                        <!-- Placeholder. To add a picture, replace the span with:
                             <img src="../assets/images/course-9.jpg" alt="" loading="lazy"> -->
                        <span class="course-card__placeholder"><svg class="course-card__placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M8 6h8M8 18h8M6 8v8M18 8v8" /></svg></span>
                        <span class="course-status course-status--open"><i></i>ምዝገባ ክፍት</span>
                    </a>
                    <div class="course-card__body">
                        <h3>የመዝሙርና ዜማ ሥልጠና</h3>
                        <p>የዜማ መሠረታዊ ምልክቶችን፣ የመዝሙር አቀራረብንና የመዘምራን ሥነ ሥርዓትን ይማሩ።</p>
                        <div class="course-card__facts">
                            <span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>8 ሳምንታት</span><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>ሐሙስ ማታ</span>
                        </div>
                        <div class="course-card__enrollment">
                            <div>
                                <span><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="10" cy="7" r="4" /><path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg><b>22/35</b> ተማሪዎች</span><small>63%</small>
                            </div>
                            <span class="course-progress"><i style="width: 63%"></i></span>
                        </div>
                        <a class="course-card__button" href="course-detail.php?id=9">ዝርዝር ይመልከቱ <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            </div>

            <!-- Empty state (shown by filter.js when nothing matches) -->
            <div class="empty-state" id="empty-state" hidden>
                <h2>ምንም ኮርስ አልተገኘም</h2>
                <p>በፍለጋዎ ወይም በመረጡት ማጣሪያ የሚዛመድ ኮርስ የለም። ሌላ ቃል ይሞክሩ ወይም ማጣሪያውን ያጽዱ።</p>
                <button type="button" class="btn btn--secondary" id="clear-filters">ማጣሪያውን አጽዳ</button>
            </div>

            <!-- Load more -->
            <div class="load-more" id="load-more-wrap">
                <button type="button" class="btn btn--secondary btn--lg" id="load-more">ተጨማሪ ጫን</button>
                <span class="load-more__done" id="all-shown" hidden>ሁሉም ኮርሶች ታይተዋል</span>
                <span class="load-more__progress" id="progress"></span>
            </div>
        </section>
    </main>

    <!-- ===== FOOTER (paths adjusted because this file is inside /pages) ===== -->
    <?php include __DIR__ . "/../components/footer.php"; ?>

    <script src="../assets/js/filter.js"></script>
</body>
</html>
