<?php $courseData = require __DIR__ . "/../data/courses.php"; ?>
<?php require_once __DIR__ . "/../utils/icons.php"; ?>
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
                <nav class="breadcrumb">
                    <ol>
                        <li><a href="../index.php">መነሻ</a></li>
                        <li>ኮርሶች</li>
                    </ol>
                </nav>
                <h1>ሁሉም ኮርሶች</h1>
                <p>ለመንፈሳዊ ዕድገትዎ የተዘጋጁ ትምህርቶችንና ስልጠናዎችን ያስሱ፣ ያጣሩና ይመዝገቡ።</p>
            </div>
        </section>

        <!-- ===== FILTER BAR ===== -->
        <div class="filter-bar">
            <div class="filter-bar__inner">
                <div class="filter-tabs">
                    <button type="button" class="filter-tab is-active" data-filter="all">
                        ሁሉም <span class="filter-tab__count" data-count="all">9</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="open">
                        <span class="dot dot--open"></span>ምዝገባ ክፍት <span class="filter-tab__count" data-count="open">3</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="soon">
                        <span class="dot dot--soon"></span>በቅርብ ይጀምራል <span class="filter-tab__count" data-count="soon">2</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="ongoing">
                        <span class="dot dot--ongoing"></span>በመካሄድ ላይ <span class="filter-tab__count" data-count="ongoing">2</span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="closed">
                        <span class="dot dot--closed"></span>ምዝገባ ተዘግቷል <span class="filter-tab__count" data-count="closed">2</span>
                    </button>
                </div>

                <div class="search">
                    <?= getIcon("search") ?>
                    <label class="visually-hidden" for="course-search">ኮርስ ፈልግ</label>
                    <input id="course-search" type="search" placeholder="ኮርስ ፈልግ..." autocomplete="off">
                </div>
            </div>
        </div>

        <!-- ===== COURSE LIST ===== -->
        <section class="courses-section">
            <p class="results-count" id="results-count">9 ኮርሶች ተገኝተዋል</p>

            <div class="course-grid" id="course-grid">

                <?php foreach ($courseData['courses'] as $course): ?>
                <?php include __DIR__ . "/../components/course-card.php"; ?>
            <?php endforeach; ?>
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
