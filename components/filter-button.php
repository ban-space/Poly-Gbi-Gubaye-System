<?php if (isset($filter['link'])): ?>
    <a href="<?= htmlspecialchars($filter['link']) ?>" class="tab<?= $filter['active'] ? ' active' : '' ?>">
        <img class="tab-image" src="<?= htmlspecialchars($basePath . $filter['image']) ?>" alt="">
        <?= htmlspecialchars($filter['label']) ?>
    </a>
<?php else: ?>
    <button type="button" class="filter-tab<?= $filter['active'] ? ' is-active' : '' ?>" data-filter="<?= htmlspecialchars($filter['value']) ?>">
        <?php if ($filter['value'] !== 'all'): ?>
            <span class="dot dot--<?= htmlspecialchars($filter['value']) ?>"></span>
        <?php endif; ?>
        <?= htmlspecialchars($filter['label']) ?>
        <span class="filter-tab__count" data-count="<?= htmlspecialchars($filter['value']) ?>"><?= $filter['count'] ?></span>
    </button>
<?php endif; ?>
