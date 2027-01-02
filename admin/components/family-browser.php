<aside class="admin-families-list-panel">
    <?php if ($ancestorId > 0): ?>
        <div class="admin-family-list-heading">
            <a class="admin-family-back" href="families.php" title="ወደ አያቶች ይመለሱ"><?= getIcon('arrow-left') ?></a>
            <span><small>የተመረጠው አያት</small><strong><?= htmlspecialchars($ancestorNames[$ancestorId] ?? '') ?></strong></span>
        </div>
        <label class="admin-families-search">
            <?= getIcon('search') ?>
            <input type="search" placeholder="ቤተሰብ ፈልግ..." data-family-search>
        </label>
    <?php else: ?>
        <div class="admin-family-list-heading admin-family-list-heading--ancestors">
            <span><small>የቤተሰብ አደረጃጀት</small><strong>አያት ይምረጡ</strong></span>
        </div>
        <label class="admin-families-search">
            <?= getIcon('search') ?>
            <input type="search" placeholder="አያት ፈልግ..." data-ancestor-search>
        </label>
    <?php endif; ?>
    <div class="admin-families-list">
        <?php if ($ancestorId > 0): ?>
            <?php foreach ($ancestorFamilies as $family): ?>
                <a class="admin-family-list-row admin-family-link<?= (int) $family['id'] === (int) ($selectedFamily['id'] ?? 0) ? ' is-active' : '' ?>"
                   href="families.php?ancestor_id=<?= $ancestorId ?>&family_id=<?= (int) $family['id'] ?>"
                   data-family-link
                   data-family-name="<?= htmlspecialchars(mb_strtolower($family['name'], 'UTF-8')) ?>">
                    <?php if (!empty($family['photo'])): ?>
                        <img class="admin-family-list-row__image" src="../<?= htmlspecialchars(ltrim($family['photo'], '/')) ?>">
                    <?php else: ?>
                        <span class="admin-family-list-row__image admin-family-list-row__image--empty"><?= htmlspecialchars(mb_substr($family['name'], 0, 1, 'UTF-8')) ?></span>
                    <?php endif; ?>
                    <span class="admin-family-list-row__name"><small>ቤተሰብ</small><strong><?= htmlspecialchars($family['name']) ?></strong></span>
                    <small class="admin-family-list-row__count"><?= (int) $family['member_count'] ?> አባላት</small>
                </a>
            <?php endforeach; ?>
            <?php if (!$ancestorFamilies): ?>
                <p class="admin-families-empty">በዚህ አያት ስር ቤተሰብ አልተመዘገበም።</p>
            <?php endif; ?>
        <?php else: ?>
            <?php foreach ($ancestors as $ancestor): ?>
                <?php $ancestorFamilyCount = count(array_filter($families, static fn($family) => (int) $family['ancestor_id'] === (int) $ancestor['id'])); ?>
                <a class="admin-family-list-row" href="families.php?ancestor_id=<?= (int) $ancestor['id'] ?>" data-ancestor-link data-ancestor-name="<?= htmlspecialchars(mb_strtolower($ancestor['name'], 'UTF-8')) ?>">
                    <img class="admin-family-list-row__image" src="../<?= htmlspecialchars(ltrim($ancestor['image'], '/')) ?>">
                    <span class="admin-family-list-row__name"><small>አያት</small><strong><?= htmlspecialchars($ancestor['name']) ?></strong></span>
                    <small class="admin-family-list-row__count"><?= $ancestorFamilyCount ?> ቤተሰቦች</small>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!$families): ?>
            <p class="admin-families-empty">ገና ቤተሰብ አልተመዘገበም።</p>
        <?php endif; ?>
    </div>
</aside>
