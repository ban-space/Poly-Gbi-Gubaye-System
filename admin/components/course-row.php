<?php
$capacity = (int) $course['capacity'];
$enrolled = (int) $course['enrolled_count'];
$enrollmentPercent = $capacity > 0 ? min(100, (int) round($enrolled / $capacity * 100)) : 0;
$status = $course['status'];
?>
<tr data-course-row data-course-title="<?= htmlspecialchars(mb_strtolower($course['title'], 'UTF-8')) ?>">
    <td>
        <div class="admin-course-name">
            <?php if (!empty($course['image'])): ?>
                <img src="../<?= htmlspecialchars(ltrim($course['image'], '/')) ?>">
            <?php else: ?>
                <span class="admin-course-placeholder"><?= getIcon('stat-book') ?></span>
            <?php endif; ?>
            <span>
                <strong><?= htmlspecialchars($course['title']) ?></strong>
                <small><?= htmlspecialchars($course['instructor'] ?: 'መምህር አልተመደበም') ?></small>
            </span>
        </div>
    </td>
    <td>
        <?php include __DIR__ . '/../../components/status-badge.php'; ?>
    </td>
    <td>
        <div class="admin-course-enrollment">
            <strong><?= $enrolled ?> / <?= $capacity ?></strong>
            <span><i style="width: <?= $enrollmentPercent ?>%"></i></span>
        </div>
    </td>
    <td><?= !empty($course['start_date']) ? htmlspecialchars(formatEthiopianDate($course['start_date'])) : '—' ?></td>
    <td>
        <div class="admin-course-actions">
            <a class="admin-course-action" href="../pages/course-detail.php?id=<?= (int) $course['id'] ?>" title="መመልከት"><?= getIcon('eye') ?></a>
            <a class="admin-course-action" href="course-form.php?id=<?= (int) $course['id'] ?>" title="ማስተካከል"><?= getIcon('edit') ?></a>
            <form method="post" data-course-delete>
                <input type="hidden" name="delete_course_id" value="<?= (int) $course['id'] ?>">
                <button class="admin-course-action admin-course-action--delete" type="submit" title="ሰርዝ"><?= getIcon('trash') ?></button>
            </form>
        </div>
    </td>
</tr>
