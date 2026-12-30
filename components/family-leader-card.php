<?php
// The page supplies $leader with role, name, and photo values.
?>
<article class="family-leader">
    <span class="family-leader__avatar">
        <?php if (!empty($leader['photo'])): ?>
            <img src="<?= htmlspecialchars($basePath . $leader['photo']) ?>" alt="">
        <?php else: ?>
            <?= htmlspecialchars(mb_substr($leader['name'] ?: '—', 0, 1, 'UTF-8')) ?>
        <?php endif; ?>
    </span>
    <div>
        <p><?= htmlspecialchars($leader['role']) ?></p>
        <h2><?= htmlspecialchars($leader['name'] ?: 'ስም ያልተሞላ') ?></h2>
        <span>የቤተሰብ መሪ</span>
    </div>
</article>
