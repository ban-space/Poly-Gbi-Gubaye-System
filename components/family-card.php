<li>
    <a href="family-detail.php?id=<?= htmlspecialchars($family['id']) ?>" class="family-card">
        <div class="family-photo">
            <img src="<?= htmlspecialchars($basePath . $family['photo']) ?>" alt="" loading="lazy">
            <h2><?= htmlspecialchars($family['name']) ?></h2>
        </div>
        <div class="family-body">
            <p class="parent">
                <span class="avatar"><?= htmlspecialchars($family['fatherInitial']) ?></span>
                <span><span class="role">አባት፦ </span><?= htmlspecialchars($family['father']) ?></span>
            </p>
            <p class="parent">
                <span class="avatar"><?= htmlspecialchars($family['motherInitial']) ?></span>
                <span><span class="role">እናት፦ </span><?= htmlspecialchars($family['mother']) ?></span>
            </p>
            <div class="family-foot">
                <span class="mini-avatars">
                    <?php foreach ($family['avatars'] as $avatar): ?>
                        <span class="m <?= htmlspecialchars($avatar[0]) ?>"><?= htmlspecialchars($avatar[1]) ?></span>
                    <?php endforeach; ?>
                </span>
                <span class="count"><?= getIcon("members") ?> <?= htmlspecialchars($family['count']) ?></span>
            </div>
        </div>
    </a>
</li>
