<?php
// The page or card supplies $progressValue (0-100).
// Optional: $progressDark (bool, for dark backgrounds).
$pct = max(0, min(100, (int) ($progressValue ?? 0)));
$isDark = $progressDark ?? false;
?>
<span class="course-progress<?= $isDark ? ' course-progress--dark' : '' ?>">
    <i<?= $pct >= 90 ? ' class="course-progress__nearly-full"' : '' ?> style="width: <?= $pct ?>%"></i>
</span>
