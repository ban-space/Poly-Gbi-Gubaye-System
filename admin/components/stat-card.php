<?php
// The page supplies $stat with label, value, and note values.
?>
<article class="admin-stat-card">
    <strong><?= htmlspecialchars((string) $stat['value']) ?></strong>
    <span class="admin-stat-card__label"><?= htmlspecialchars($stat['label']) ?></span>
    <small><?= htmlspecialchars($stat['note']) ?></small>
</article>
