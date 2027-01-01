<?php
// The page supplies $course with its title and enrollment counts.
$capacity = (int) $course['capacity'];
$enrolled = (int) $course['enrolled_count'];
$percent = $capacity > 0 ? min(100, (int) round($enrolled / $capacity * 100)) : 0;
?>
<div class="admin-course-progress">
    <div>
        <strong><?= htmlspecialchars($course['title']) ?></strong>
        <span><?= $enrolled ?> / <?= $capacity ?></span>
    </div>
    <div class="admin-course-progress__track">
        <span style="width: <?= $percent ?>%"></span>
    </div>
</div>
