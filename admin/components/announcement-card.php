<article class="admin-announcement-card">
    <span class="admin-announcement-card__icon"><?= getIcon('bell') ?></span>
    <div class="admin-announcement-card__content">
        <div class="admin-announcement-card__top">
            <h2><?= htmlspecialchars($announcement['title']) ?></h2>
            <time><?= htmlspecialchars(formatEthiopianDate($announcement['published_date'])) ?></time>
        </div>
        <p><?= nl2br(htmlspecialchars($announcement['body'])) ?></p>
        <span class="admin-announcement-card__audience"><?= htmlspecialchars($announcement['audience']) ?></span>
    </div>
    <form method="post" onsubmit="return confirm('ይህን ማስታወቂያ መሰረዝ ይፈልጋሉ?')">
        <input type="hidden" name="delete_announcement_id" value="<?= (int) $announcement['id'] ?>">
        <button class="admin-announcement-delete" type="submit" title="ሰርዝ"><?= getIcon('trash') ?></button>
    </form>
</article>
