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
    <form class="admin-unassigned-student__assign" method="post">
        <input type="hidden" name="student_id" value="<?= (int) $student['id'] ?>">
        <select name="family_id" required>
            <option value="">ቤተሰብ ይምረጡ</option>
            <?php foreach ($families as $family): ?>
                <option value="<?= (int) $family['id'] ?>"><?= htmlspecialchars($family['name'] . ' — ' . $family['ancestor_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="assign_student" value="1">መድብ</button>
    </form>
</div>
