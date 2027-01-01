<?php
// The page supplies $leader with role, name, and photo values.
?>
<article class="family-leader">
    <?php
    $avatarName = $leader['name'] ?: '—';
    $avatarPhoto = !empty($leader['photo']) ? $basePath . ltrim($leader['photo'], '/') : '';
    $avatarSize = 72;
    $avatarClass = 'family-leader__avatar';
    include __DIR__ . '/avatar.php';
    ?>
    <div>
        <p><?= htmlspecialchars($leader['role']) ?></p>
        <h2><?= htmlspecialchars($leader['name'] ?: 'ስም ያልተሞላ') ?></h2>
        <span>የቤተሰብ መሪ</span>
    </div>
</article>
