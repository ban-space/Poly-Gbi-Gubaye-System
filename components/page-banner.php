<?php
$pageBannerClass = $pageBannerClass ?? '';
$pageBannerMeta = $pageBannerMeta ?? null;
?>
<section class="page-banner<?= $pageBannerClass !== '' ? ' ' . htmlspecialchars($pageBannerClass) : '' ?>">
    <div class="container">
        <nav class="breadcrumb">
            <ol>
                <?php foreach ($pageBannerBreadcrumbs as $crumb): ?>
                    <li>
                        <?php if (!empty($crumb['href'])): ?>
                            <a href="<?= htmlspecialchars($crumb['href']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
                        <?php else: ?>
                            <?= htmlspecialchars($crumb['label']) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
        <h1><?= htmlspecialchars($pageBannerTitle) ?></h1>
        <p><?= htmlspecialchars($pageBannerDescription) ?></p>
        <?php if ($pageBannerMeta): ?>
            <div class="page-banner__meta">
                <?php if (!empty($pageBannerMeta['image'])): ?>
                    <img src="<?= htmlspecialchars($pageBannerMeta['image']) ?>">
                <?php endif; ?>
                <?php foreach ($pageBannerMeta['items'] as $index => $item): ?>
                    <?php if ($index > 0): ?><span class="page-banner__dot">•</span><?php endif; ?>
                    <span><?= htmlspecialchars($item) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
