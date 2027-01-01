<?php
$avatarName = $member['full_name'];
$avatarPhoto = !empty($member['photo']) ? '../' . ltrim($member['photo'], '/') : '';
$avatarSize = 42;
$avatarClass = 'admin-family-student-avatar';
?>
<div class="admin-family-student-row">
    <?php include __DIR__ . '/../../components/avatar.php'; ?>
    <span class="admin-family-student-info">
        <strong><?= htmlspecialchars($member['full_name']) ?></strong>
        <small><?= htmlspecialchars(($member['department'] ?: 'ዲፓርትመንት ያልተገለጸ') . ' · ' . ($member['academic_year'] ?: 'ዓመት ያልተገለጸ')) ?></small>
    </span>
</div>
