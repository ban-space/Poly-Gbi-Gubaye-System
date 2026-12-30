<li>
    <a href="family-detail.php?id=<?= htmlspecialchars($family['slug']) ?>" class="family-card">
        <div class="family-photo">
            <?php if ($family['photo']): ?>
                <img src="<?= htmlspecialchars($basePath . $family['photo']) ?>" alt="" loading="lazy">
            <?php endif; ?>
            <h2><?= htmlspecialchars($family['name']) ?></h2>
        </div>
        <div class="family-body">
            <p class="parent">
                <span class="avatar"><?= htmlspecialchars(mb_substr($family['father_name'] ?? '—', 0, 1, 'UTF-8')) ?></span>
                <span><span class="role">አባት፦ </span><?= htmlspecialchars(($family['father_name'] ?? 'ስም ያልተሞላ')) ?></span>
            </p>
            <p class="parent">
                <span class="avatar"><?= htmlspecialchars(mb_substr($family['mother_name'] ?? '—', 0, 1, 'UTF-8')) ?></span>
                <span><span class="role">እናት፦ </span><?= htmlspecialchars(($family['mother_name'] ?? 'ስም ያልተሞላ')) ?></span>
            </p>
            <div class="family-foot">
                <span class="mini-avatars">
                    <?php foreach ($family['members'] as $member): ?>
                        <span class="m c2"><?= htmlspecialchars(mb_substr($member['full_name'], 0, 2, 'UTF-8')) ?></span>
                    <?php endforeach; ?>
                </span>
                <span class="count"><?= getIcon("members") ?> <?= (int) $family['member_count'] . ' አባላት' ?></span>
            </div>
        </div>
    </a>
</li>
