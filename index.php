<?php
/**
 * Landing Page — መነሻ ገጽ
 * Hero news carousel → Stats bar → Courses → Family banner → Recent News → Footer
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/data/courses.php';
require_once __DIR__ . '/data/news.php';
require_once __DIR__ . '/data/ancestors.php';
require_once __DIR__ . '/data/families.php';

$page_title = 'መነሻ';
$transparent_nav = true;
require_once __DIR__ . '/includes/header.php';

// Prepare data
$hero_news = array_slice($news, 0, 4);
$featured_courses = array_slice($courses, 0, 6);
$recent_news = array_slice($news, 1, 3);
$total_members = 0;
foreach ($families as $f) { $total_members += count($f['members']); }
$active_courses = 0;
foreach ($courses as $c) { if ($c['status'] !== 'closed') $active_courses++; }
?>

<!-- ============================================================= -->
<!-- HERO SECTION — News Carousel                                  -->
<!-- ============================================================= -->
<section class="hero" id="heroCarousel">
    <?php foreach ($hero_news as $i => $slide): ?>
    <div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>">
        <img src="<?php echo $slide['image']; ?>" alt="" class="hero-slide-image">
        <div class="hero-overlay"></div>
        <div class="hero-overlay-gradient"></div>
        <div class="hero-content container">
            <div class="hero-text">
                <div class="hero-meta">
                    <span class="badge badge-gold"><?php echo $slide['tag']; ?></span>
                    <span class="hero-date"><?php echo $slide['date']; ?></span>
                </div>
                <h1 class="hero-title font-serif"><?php echo $slide['title']; ?></h1>
                <p class="hero-excerpt"><?php echo $slide['excerpt']; ?></p>
                <div class="hero-actions">
                    <a href="pages/news-detail.php?id=<?php echo $slide['id']; ?>" class="btn btn-primary btn-lg">
                        ተጨማሪ ያንብቡ <i data-lucide="arrow-right" class="icon-sm"></i>
                    </a>
                    <a href="pages/courses.php" class="btn btn-light btn-lg">
                        ኮርሶችን ይመልከቱ
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Carousel Controls -->
    <div class="hero-controls container">
        <div class="hero-dots">
            <?php foreach ($hero_news as $i => $slide): ?>
            <button class="hero-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
                    data-index="<?php echo $i; ?>" 
                    aria-label="ስላይድ <?php echo $i + 1; ?>"></button>
            <?php endforeach; ?>
            <span class="hero-counter font-serif">
                <span id="currentSlide">01</span> / <?php echo str_pad(count($hero_news), 2, '0', STR_PAD_LEFT); ?>
            </span>
        </div>
        <div class="hero-arrows">
            <button class="hero-arrow" id="heroPrev" aria-label="ቀዳሚ">
                <i data-lucide="chevron-left"></i>
            </button>
            <button class="hero-arrow" id="heroNext" aria-label="ቀጣይ">
                <i data-lucide="chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- ============================================================= -->
<!-- STATS BAR — Floating stats cards                              -->
<!-- ============================================================= -->
<section class="stats-bar container">
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="users"></i></div>
            <div class="stat-info">
                <div class="stat-value font-serif"><?php echo $total_members; ?>+</div>
                <div class="stat-label">ንቁ አባላት</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="book-open"></i></div>
            <div class="stat-info">
                <div class="stat-value font-serif"><?php echo $active_courses; ?></div>
                <div class="stat-label">ንቁ ኮርሶች</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="heart"></i></div>
            <div class="stat-info">
                <div class="stat-value font-serif"><?php echo count($families); ?></div>
                <div class="stat-label">መንፈሳዊ ቤተሰቦች</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="cross"></i></div>
            <div class="stat-info">
                <div class="stat-value font-serif">8</div>
                <div class="stat-label">አያቶች</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================= -->
<!-- COURSES SECTION — Featured courses grid                       -->
<!-- ============================================================= -->
<section class="section container">
    <div class="section-header">
        <div>
            <h2 class="section-title">ትምህርቶች</h2>
            <p class="section-subtitle">በግቢ ጉባኤያችን የሚሰጡ መንፈሳዊ ትምህርቶችና ስልጠናዎች። ለሚመችዎ ኮርስ ይመዝገቡ፤ በእምነትና በዕውቀት ይደጉ።</p>
        </div>
        <a href="pages/courses.php" class="section-link hidden-mobile">
            ሁሉንም ኮርሶች ይመልከቱ <i data-lucide="arrow-right" class="icon-sm"></i>
        </a>
    </div>
    <div class="card-grid card-grid-3">
        <?php foreach ($featured_courses as $course): ?>
        <?php $is_enrolled = isLoggedIn() && in_array($course['id'], $_SESSION['enrolled'] ?? []); ?>
        <div class="course-card card">
            <div class="card-image-wrapper">
                <img src="<?php echo $course['image']; ?>" alt="<?php echo $course['title']; ?>" class="card-image">
                <span class="badge badge-<?php echo $course['status']; ?>"><?php echo getStatusLabel($course['status']); ?></span>
            </div>
            <div class="card-body">
                <h3 class="card-title"><?php echo $course['title']; ?></h3>
                <p class="card-desc"><?php echo truncateText($course['desc'], 80); ?></p>
                <div class="card-meta">
                    <span><i data-lucide="clock" class="icon-xs"></i> <?php echo $course['duration']; ?></span>
                    <span><i data-lucide="calendar" class="icon-xs"></i> <?php echo $course['schedule']; ?></span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo round(($course['enrolled'] / $course['capacity']) * 100); ?>%"></div>
                </div>
                <div class="card-capacity"><?php echo $course['enrolled']; ?>/<?php echo $course['capacity']; ?> ተማሪዎች</div>
                <a href="pages/course-detail.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary btn-block">
                    ዝርዝር ይመልከቱ
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="section-footer">
        <a href="pages/courses.php" class="btn btn-secondary btn-lg">
            ሁሉንም ኮርሶች ይመልከቱ <i data-lucide="arrow-right" class="icon-sm"></i>
        </a>
    </div>
</section>

<!-- ============================================================= -->
<!-- FAMILY BANNER — Dark blue section with ancestor cards          -->
<!-- ============================================================= -->
<section class="family-banner">
    <div class="cross-pattern-light"></div>
    <div class="family-banner-glow"></div>
    <div class="family-banner-content container">
        <div class="family-banner-grid">
            <div class="family-banner-text">
                <span class="family-banner-label">የቤተሰብ አደረጃጀት</span>
                <h2 class="family-banner-title font-serif">በስምንት አያቶች ሥር፣ 64 መንፈሳዊ ቤተሰቦች</h2>
                <p class="family-banner-desc">እያንዳንዱ ተማሪ የመንፈስ አባትና እናት፣ ወንድሞችና እህቶች ያሉት ቤተሰብ አለው። የቤተሰብ ዛፋችንን ይቃኙ፤ የራስዎን ቤተሰብ ያግኙ።</p>
                <a href="pages/family.php" class="btn btn-primary btn-lg">
                    የቤተሰብ ዛፉን ይቃኙ <i data-lucide="arrow-right" class="icon-sm"></i>
                </a>
            </div>
            <div class="ancestor-mini-grid">
                <?php foreach ($ancestors as $a): ?>
                <a href="pages/ancestor.php?id=<?php echo $a['id']; ?>" class="ancestor-mini-card">
                    <i data-lucide="<?php echo getAncestorIcon($a['icon']); ?>" class="ancestor-mini-icon"></i>
                    <span class="ancestor-mini-name"><?php echo $a['name']; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================= -->
<!-- RECENT NEWS SECTION                                            -->
<!-- ============================================================= -->
<section class="section container">
    <div class="section-header">
        <h2 class="section-title">የቅርብ ጊዜ ዜናዎች</h2>
        <a href="pages/news.php" class="section-link">
            ሁሉም ዜናዎች <i data-lucide="arrow-right" class="icon-sm"></i>
        </a>
    </div>
    <div class="card-grid card-grid-3">
        <?php foreach ($recent_news as $article): ?>
        <a href="pages/news-detail.php?id=<?php echo $article['id']; ?>" class="news-card card">
            <div class="card-image-wrapper">
                <img src="<?php echo $article['image']; ?>" alt="" class="card-image">
            </div>
            <div class="card-body">
                <div class="card-meta">
                    <span class="badge badge-gold"><?php echo $article['tag']; ?></span>
                    <span class="news-date"><?php echo $article['date']; ?></span>
                </div>
                <h3 class="card-title"><?php echo $article['title']; ?></h3>
                <p class="card-desc"><?php echo truncateText($article['excerpt'], 100); ?></p>
                <span class="card-link">ተጨማሪ ያንብቡ <i data-lucide="arrow-right" class="icon-xs"></i></span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<script src="<?php echo JS_URL; ?>/carousel.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
