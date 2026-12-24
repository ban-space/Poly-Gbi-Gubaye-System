<?php
// The page supplies $lesson (array), $lessonIndex (0-based), $isCurrent (bool), $isLast (bool).
$isDone = !empty($lesson['is_done']);
$lessonDate = !empty($lesson['lesson_date']) ? formatEthiopianDate($lesson['lesson_date']) : '';
$location = $lesson['location'] ?? 'አዳራሽ 3';
$stateClass = $isDone ? ' is-done' : ($isCurrent ? ' is-current' : '');
?>
<li class="lesson-item<?= $stateClass ?>">
    <?php if (!$isLast): ?>
        <span class="lesson-item__line<?= $isDone ? ' is-done' : '' ?>" aria-hidden="true"></span>
    <?php endif; ?>
    <span class="lesson-item__marker">
        <?php if ($isDone): ?>
            <?= getIcon("check") ?>
        <?php else: ?>
            <?= (int) ($lessonIndex + 1) ?>
        <?php endif; ?>
    </span>
    <div class="lesson-item__body">
        <div class="lesson-item__title-row">
            <span class="lesson-item__title"><?= htmlspecialchars($lesson['title']) ?></span>
            <?php if ($isCurrent): ?>
                <span class="lesson-item__next-badge">ቀጣይ ትምህርት</span>
            <?php endif; ?>
        </div>
        <div class="lesson-item__meta">
            <?php if ($lessonDate !== ''): ?>
                <span><?= getIcon("calendar") ?><?= htmlspecialchars($lessonDate) ?></span>
            <?php endif; ?>
            <span><?= getIcon("map-pin") ?><?= htmlspecialchars($location) ?></span>
        </div>
    </div>
</li>
