<?php
// The page supplies $course and $basePath.
$courseLink = $basePath . $course['link'];
$image = $course['image'];
if ($image !== '' && strpos($image, 'https://') !== 0) {
    $image = $basePath . $image;
}
?>

<article class="course-card" data-status="<?= htmlspecialchars($course['status']) ?>" data-instructor="<?= htmlspecialchars($course['instructor']) ?>">
    <a class="course-card__image-link" href="<?= htmlspecialchars($courseLink) ?>">
        <?php if ($image !== ''): ?>
            <img src="<?= htmlspecialchars($image) ?>" alt="" loading="lazy">
        <?php else: ?>
            <span class="course-card__placeholder"><?= getIcon("course-cross") ?></span>
        <?php endif; ?>
        <span class="course-status course-status--<?= htmlspecialchars($course['status']) ?>"><i></i><?= htmlspecialchars($course['statusLabel']) ?></span>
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
                <span><?= getIcon("users") ?><b><?= htmlspecialchars($course['students']) ?></b> ተማሪዎች</span>
                <small><?= (int) $course['progress'] ?>%</small>
            </div>
            <span class="course-progress"><i<?= $course['nearlyFull'] ? ' class="course-progress__nearly-full"' : '' ?> style="width: <?= (int) $course['progress'] ?>%"></i></span>
        </div>
        <a class="course-card__button" href="<?= htmlspecialchars($courseLink) ?>">ዝርዝር ይመልከቱ <span>→</span></a>
    </div>
</article>
