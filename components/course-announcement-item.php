<?php
// The page supplies $announcement (array with title, body, published_date).
$announcementDate = !empty($announcement['published_date'])
    ? formatEthiopianDate($announcement['published_date'])
    : '';
?>
<li class="announcement-item">
    <div class="announcement-item__header">
        <h4><?= htmlspecialchars($announcement['title']) ?></h4>
        <?php if ($announcementDate !== ''): ?>
            <time><?= htmlspecialchars($announcementDate) ?></time>
        <?php endif; ?>
    </div>
    <p><?= htmlspecialchars($announcement['body']) ?></p>
</li>
