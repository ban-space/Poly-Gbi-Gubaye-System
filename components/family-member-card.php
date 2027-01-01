<?php
// The page supplies $member with full_name, department, academic_year, and photo values.
?>
<article class="family-member" data-member-card data-search="<?= htmlspecialchars($member['full_name'] . ' ' . ($member['department'] ?? '')) ?>">
    <?php
    $avatarName = $member['full_name'];
    $avatarPhoto = !empty($member['photo']) ? $basePath . ltrim($member['photo'], '/') : '';
    $avatarSize = 46;
    $avatarClass = 'family-member__avatar';
    include __DIR__ . '/avatar.php';
    ?>
    <div>
        <h3><?= htmlspecialchars($member['full_name']) ?></h3>
        <p><?= htmlspecialchars($member['department'] ?? '') ?></p>
        <span><?= htmlspecialchars($member['academic_year'] ?? '') ?></span>
    </div>
</article>
