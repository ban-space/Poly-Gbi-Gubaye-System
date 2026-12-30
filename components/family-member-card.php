<?php
// The page supplies $member with full_name, department, academic_year, and photo values.
?>
<article class="family-member" data-member-card data-search="<?= htmlspecialchars($member['full_name'] . ' ' . ($member['department'] ?? '')) ?>">
    <span class="family-member__avatar">
        <?php if (!empty($member['photo'])): ?>
            <img src="<?= htmlspecialchars($basePath . $member['photo']) ?>" alt="">
        <?php else: ?>
            <?= htmlspecialchars(mb_substr($member['full_name'], 0, 1, 'UTF-8')) ?>
        <?php endif; ?>
    </span>
    <div>
        <h3><?= htmlspecialchars($member['full_name']) ?></h3>
        <p><?= htmlspecialchars($member['department'] ?? '') ?></p>
        <span><?= htmlspecialchars($member['academic_year'] ?? '') ?></span>
    </div>
</article>
