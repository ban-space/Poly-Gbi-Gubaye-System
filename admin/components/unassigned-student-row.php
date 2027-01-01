<?php
$avatarName = $student['full_name'];
$avatarPhoto = !empty($student['photo']) ? '../' . ltrim($student['photo'], '/') : '';
$avatarSize = 40;
$avatarClass = 'admin-unassigned-student__avatar';
?>
<div class="admin-unassigned-student">
    <?php include __DIR__ . '/../../components/avatar.php'; ?>
    <span class="admin-unassigned-student__info">
        <strong><?= htmlspecialchars($student['full_name']) ?></strong>
        <small><?= htmlspecialchars($student['department'] ?: 'ዲፓርትመንት አልተገለጸም') ?></small>
    </span>
    <span class="admin-unassigned-student__date"><?= htmlspecialchars(formatEthiopianDate($student['created_at'])) ?></span>
</div>
