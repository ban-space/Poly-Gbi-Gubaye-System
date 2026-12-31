<?php
// The page supplies the student and the matching modal ID.
?>
<tr class="leader-student-card" data-modal-open="<?= htmlspecialchars($modalId) ?>">
    <td class="leader-student-card__name" data-label="ሙሉ ስም">
        <span class="leader-student-card__avatar">
            <?php if (!empty($member['photo'])): ?>
                <img src="<?= htmlspecialchars($basePath . $member['photo']) ?>">
            <?php else: ?>
                <?= htmlspecialchars(mb_substr($member['full_name'], 0, 1, 'UTF-8')) ?>
            <?php endif; ?>
        </span>
        <span class="leader-student-card__info">
            <strong><?= htmlspecialchars($member['full_name']) ?></strong>
            <small><?= $member['gender'] === 'male' ? 'ወንድ' : 'ሴት' ?></small>
        </span>
    </td>
    <td data-label="ስልክ"><?= htmlspecialchars($member['phone']) ?></td>
    <td data-label="ዲፓርትመንት"><?= htmlspecialchars($member['department'] ?: '—') ?></td>
    <td data-label="ዓመት"><span class="leader-student-card__year"><?= htmlspecialchars($member['academic_year'] ?: '—') ?></span></td>
    <td data-label="የገባ ቀን"><?= htmlspecialchars(formatEthiopianDate($member['created_at'])) ?></td>
</tr>
