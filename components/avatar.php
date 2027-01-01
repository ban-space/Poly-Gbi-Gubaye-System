<?php
$avatarName = $avatarName ?? '';
$avatarPhoto = $avatarPhoto ?? '';
$avatarSize = max(24, (int) ($avatarSize ?? 40));
$avatarClass = $avatarClass ?? '';
$avatarInitial = mb_substr($avatarName !== '' ? $avatarName : '—', 0, 1, 'UTF-8');
?>
<span class="profile-avatar <?= htmlspecialchars($avatarClass) ?>" style="--avatar-size: <?= $avatarSize ?>px">
    <?php if ($avatarPhoto !== ''): ?>
        <img src="<?= htmlspecialchars($avatarPhoto) ?>">
    <?php else: ?>
        <?= htmlspecialchars($avatarInitial) ?>
    <?php endif; ?>
</span>
