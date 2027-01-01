<tr data-news-row data-news-title="<?= htmlspecialchars(mb_strtolower($item['title'], 'UTF-8')) ?>">
    <td>
        <div class="admin-news-name">
            <?php if (!empty($item['image'])): ?>
                <img src="../<?= htmlspecialchars(ltrim($item['image'], '/')) ?>">
            <?php else: ?>
                <span class="admin-news-placeholder"><?= getIcon('newspaper') ?></span>
            <?php endif; ?>
            <span>
                <strong><?= htmlspecialchars($item['title']) ?></strong>
                <small><?= htmlspecialchars($item['category'] ?: 'ያልተመደበ ምድብ') ?></small>
            </span>
        </div>
    </td>
    <td><?= htmlspecialchars(formatEthiopianDate($item['published_date'])) ?></td>
    <td>
        <div class="admin-news-actions">
            <a class="admin-news-action" href="../pages/news-detail.php?id=<?= (int) $item['id'] ?>" title="መመልከት"><?= getIcon('eye') ?></a>
            <a class="admin-news-action" href="news-form.php?id=<?= (int) $item['id'] ?>" title="ማስተካከል"><?= getIcon('edit') ?></a>
            <form method="post" data-news-delete>
                <input type="hidden" name="delete_news_id" value="<?= (int) $item['id'] ?>">
                <button class="admin-news-action admin-news-action--delete" type="submit" title="ሰርዝ"><?= getIcon('trash') ?></button>
            </form>
        </div>
    </td>
</tr>
