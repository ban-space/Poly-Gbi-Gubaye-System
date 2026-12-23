<?php
// The page supplies $course and $basePath.
$courseLink = $basePath . 'pages/course-detail.php?id=' . (int) $course['id'];
$image = $course['image'] ?? '';
$statusLabels = [
    'open' => 'ምዝገባ ክፍት',
    'soon' => 'በቅርብ ይጀምራል',
    'ongoing' => 'በመካሄድ ላይ',
    'closed' => 'ምዝገባ ተዘግቷል',
];
$progress = $course['capacity'] > 0
    ? min(100, round($course['enrolled_count'] / $course['capacity'] * 100))
    : 0;
?>

<article class="course-card" data-status="<?= htmlspecialchars($course['status']) ?>" data-instructor="<?= htmlspecialchars($course['instructor'] ?? '') ?>">
    <a class="course-card__image-link" href="<?= htmlspecialchars($courseLink) ?>">
        <?php if ($image !== ''): ?>
            <img src="<?= htmlspecialchars($image) ?>" alt="" loading="lazy">
        <?php else: ?>
            <span class="course-card__placeholder"><?= getIcon("course-cross") ?></span>
        <?php endif; ?>
        <span class="course-status course-status--<?= htmlspecialchars($course['status']) ?>"><i></i><?= htmlspecialchars($statusLabels[$course['status']]) ?></span>
    </a>
    <div class="course-card__body">
        <h3><?= htmlspecialchars($course['title']) ?></h3>
        <p><?= htmlspecialchars($course['description']) ?></p>
        <div class="course-card__facts">
            <span><?= getIcon("clock") ?><?= htmlspecialchars($course['duration']) ?></span>
            <span><?= getIcon("calendar") ?><?= htmlspecialchars($course['schedule']) ?></span>
        </div>
        <div class="course-card__enrollment">
            <div>
                <span><?= getIcon("users") ?><b><?= (int) $course['enrolled_count'] . '/' . (int) $course['capacity'] ?></b> ተማሪዎች</span>
                <small><?= (int) $progress ?>%</small>
            </div>
            <span class="course-progress"><i<?= $progress >= 90 ? ' class="course-progress__nearly-full"' : '' ?> style="width: <?= (int) $progress ?>%"></i></span>
        </div>
        <a class="course-card__button" href="<?= htmlspecialchars($courseLink) ?>">ዝርዝር ይመልከቱ <span>→</span></a>
    </div>
</article>
