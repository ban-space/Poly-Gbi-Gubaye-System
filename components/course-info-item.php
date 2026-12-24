<?php
// The page supplies $infoIcon (icon name), $infoLabel, $infoValue.
?>
<div class="course-info-item">
    <span class="course-info-item__icon"><?= getIcon($infoIcon) ?></span>
    <div class="course-info-item__label"><?= htmlspecialchars($infoLabel) ?></div>
    <div class="course-info-item__value"><?= htmlspecialchars($infoValue) ?></div>
</div>
