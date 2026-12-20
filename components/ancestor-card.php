<li>
    <a href="ancestor.php?id=<?= htmlspecialchars($ancestor['id']) ?>" class="ancestor-card">
        <img class="ancestor-image" src="<?= htmlspecialchars($basePath . $ancestor['image']) ?>" alt="" loading="lazy">
        <h2><?= htmlspecialchars($ancestor['name']) ?></h2>
        <p class="ancestor-sub"><?= htmlspecialchars($ancestor['description']) ?></p>
        <div class="ancestor-stats">
            <span class="chip"><?= htmlspecialchars($ancestor['families']) ?></span>
            <span class="members"><?= htmlspecialchars($ancestor['members']) ?></span>
        </div>
    </a>
</li>
