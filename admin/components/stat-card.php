<?php
// The page supplies $stat with label, value, note, icon, and tone values.
?>
<article class="admin-stat-card">
    <span class="admin-stat-card__icon admin-stat-card__icon--<?= htmlspecialchars($stat['tone']) ?>">
        <?= getIcon($stat['icon']) ?>
    </span>
    <strong><?= htmlspecialchars((string) $stat['value']) ?></strong>
    <span class="admin-stat-card__label"><?= htmlspecialchars($stat['label']) ?></span>
    <small><?= htmlspecialchars($stat['note']) ?></small>
</article>
