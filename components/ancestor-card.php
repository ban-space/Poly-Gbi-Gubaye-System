<li>
    <a href="ancestor.php?id=<?= htmlspecialchars($ancestor['slug']) ?>" class="ancestor-card">
        <img class="ancestor-image" src="<?= htmlspecialchars($basePath . $ancestor['image']) ?>" alt="" loading="lazy">
        <h2><?= htmlspecialchars($ancestor['name']) ?></h2>
        <p class="ancestor-sub"><?= htmlspecialchars($ancestor['description']) ?></p>
        <div class="ancestor-stats">
            <span class="chip"><?= (int) $ancestor['family_count'] ?> ቤተሰቦች</span>
            <span class="members"><?= (int) $ancestor['member_count'] ?> አባላት</span>
        </div>
    </a>
</li>
