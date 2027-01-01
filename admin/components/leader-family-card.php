<?php
$searchText = mb_strtolower(implode(' ', [
    $family['name'], $family['ancestor_name'],
    $family['father_name'] ?? '', $family['mother_name'] ?? '',
]), 'UTF-8');
$familyLeaders = [
    ['role' => 'አባት', 'name' => $family['father_name'], 'photo' => $family['father_photo']],
    ['role' => 'እናት', 'name' => $family['mother_name'], 'photo' => $family['mother_photo']],
];
?>
<article class="admin-leader-card" data-people-row data-people-name="<?= htmlspecialchars($searchText) ?>">
    <div class="admin-leader-card__heading">
        <div><h2><?= htmlspecialchars($family['name']) ?></h2><small><?= htmlspecialchars($family['ancestor_name']) ?></small></div>
        <span><?= (int) $family['member_count'] ?> አባላት</span>
    </div>
    <div class="admin-leader-card__people">
        <?php foreach ($familyLeaders as $familyLeader): ?>
            <?php if ($familyLeader['name']): ?>
                <?php
                $avatarName = $familyLeader['name'];
                $avatarPhoto = !empty($familyLeader['photo']) ? '../' . ltrim($familyLeader['photo'], '/') : '';
                $avatarSize = 38;
                $avatarClass = 'admin-leader-avatar';
                ?>
                <div class="admin-leader-person">
                    <?php include __DIR__ . '/../../components/avatar.php'; ?>
                    <span><small><?= $familyLeader['role'] ?></small><strong><?= htmlspecialchars($familyLeader['name']) ?></strong></span>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!$family['father_name'] && !$family['mother_name']): ?>
            <p class="admin-leader-unassigned">ለዚህ ቤተሰብ መሪ አልተመደበም።</p>
        <?php endif; ?>
    </div>
</article>
