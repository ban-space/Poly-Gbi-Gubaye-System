<?php
/**
 * All Courses Page — ሁሉም ኮርሶች
 * Filter bar + search + course cards grid
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/courses.php';

$page_title = 'ኮርሶች';
$current_filter = $_GET['status'] ?? 'all';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title font-serif">ሁሉም ኮርሶች</h1>
        <p class="page-subtitle">በግቢ ጉባኤያችን የሚሰጡ መንፈሳዊ ትምህርቶችና ስልጠናዎች</p>
    </div>
</section>

<!-- Filter & Search Bar -->
<section class="container">
    <div class="filter-bar">
        <div class="filter-buttons" id="filterButtons">
            <button class="filter-btn <?php echo $current_filter === 'all' ? 'active' : ''; ?>" data-status="all">ሁሉም</button>
            <button class="filter-btn <?php echo $current_filter === 'open' ? 'active' : ''; ?>" data-status="open">ምዝገባ ክፍት</button>
            <button class="filter-btn <?php echo $current_filter === 'soon' ? 'active' : ''; ?>" data-status="soon">በቅርብ ይጀምራል</button>
            <button class="filter-btn <?php echo $current_filter === 'ongoing' ? 'active' : ''; ?>" data-status="ongoing">በመካሄድ ላይ</button>
            <button class="filter-btn <?php echo $current_filter === 'closed' ? 'active' : ''; ?>" data-status="closed">ምዝገባ ተዘግቷል</button>
        </div>
        <div class="search-wrapper">
            <i data-lucide="search" class="search-icon"></i>
            <input type="text" id="courseSearch" class="search-input" placeholder="ኮርስ ፈልግ...">
        </div>
    </div>
</section>

<!-- Course Cards Grid -->
<section class="container section-sm">
    <div class="card-grid card-grid-3" id="courseGrid">
        <?php foreach ($courses as $course): ?>
        <div class="course-card card" data-status="<?php echo $course['status']; ?>" data-title="<?php echo $course['title']; ?>">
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
                <a href="course-detail.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary btn-block">ዝርዝር ይመልከቱ</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <div class="empty-state" id="emptyState" style="display:none;">
        <i data-lucide="search-x" class="empty-icon"></i>
        <h3>ምንም ኮርስ አልተገኘም</h3>
        <p>የፍለጋ ቃልዎን ወይም ማጣሪያዎን ይቀይሩ</p>
    </div>
</section>

<script src="<?php echo JS_URL; ?>/filter.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
