<?php
// The page supplies $breadcrumbItems = [['label' => '...', 'href' => '...'], ...].
// Optional: $breadcrumbLight (bool, default true), $breadcrumbClass (string).
$isLight = $breadcrumbLight ?? true;
$extraClass = $breadcrumbClass ?? '';
?>
<nav class="breadcrumb<?= $isLight ? ' breadcrumb--light' : '' ?><?= $extraClass ? ' ' . htmlspecialchars($extraClass) : '' ?>" aria-label="Breadcrumb">
    <ol>
        <?php foreach ($breadcrumbItems as $item): ?>
            <li>
                <?php if (!empty($item['href'])): ?>
                    <a href="<?= htmlspecialchars($item['href']) ?>"><?= htmlspecialchars($item['label']) ?></a>
                <?php else: ?>
                    <span><?= htmlspecialchars($item['label']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
