<?php
$adminNavigation = [
    [
        'label' => 'ዳሽቦርድ',
        'page' => 'dashboard',
        'href' => 'index.php',
        'icon' => 'dashboard',
    ],
    [
        'label' => 'ኮርሶች',
        'page' => 'courses',
        'icon' => 'stat-book',
        'items' => [
            ['label' => 'ሁሉም ኮርሶች', 'page' => 'courses', 'href' => 'courses.php'],
            ['label' => 'አዲስ ኮርስ ጨምር', 'page' => 'course-form', 'href' => 'course-form.php'],
        ],
    ],
    [
        'label' => 'ዜና',
        'page' => 'news',
        'icon' => 'newspaper',
        'items' => [
            ['label' => 'ሁሉም ዜናዎች', 'page' => 'news', 'href' => 'news.php'],
            ['label' => 'አዲስ ዜና ጨምር', 'page' => 'news-form', 'href' => 'news-form.php'],
        ],
    ],
    [
        'label' => 'ቤተሰቦች',
        'page' => 'families',
        'icon' => 'heart',
        'items' => [
            ['label' => 'አያቶች', 'page' => 'ancestors', 'href' => 'ancestors.php'],
            ['label' => 'ቤተሰቦች', 'page' => 'families', 'href' => 'families.php'],
        ],
    ],
    [
        'label' => 'ተጠቃሚዎች',
        'page' => 'students',
        'icon' => 'users',
        'items' => [
            ['label' => 'ተማሪዎች', 'page' => 'students', 'href' => 'students.php'],
            ['label' => 'መሪዎች', 'page' => 'leaders', 'href' => 'leaders.php'],
        ],
    ],
    [
        'label' => 'ማስታወቂያዎች',
        'page' => 'announcements',
        'href' => 'announcements.php',
        'icon' => 'megaphone',
    ],
];
?>
<aside class="admin-sidebar" id="admin-sidebar">
    <a class="admin-brand" href="index.php">
        <img src="../assets/images/logo-mark.svg" width="40" height="40">
        <span>
            <strong>ፖሊ ግቢ ጉባኤ</strong>
            <small>አስተዳደር</small>
        </span>
    </a>

    <nav class="admin-navigation">
        <div class="admin-sidebar__label">ዋና ምናሌ</div>
        <?php foreach ($adminNavigation as $item): ?>
            <?php
            $hasChildren = isset($item['items']);
            $childPages = $hasChildren ? array_column($item['items'], 'page') : [];
            $isActive = $activeAdminPage === $item['page'] || in_array($activeAdminPage, $childPages, true);
            $isOpen = $hasChildren && $isActive;
            ?>
            <div class="admin-navigation__group<?= $isActive ? ' is-current' : '' ?>">
                <?php if ($hasChildren): ?>
                    <button
                        class="admin-navigation__toggle<?= $isActive ? ' is-active' : '' ?>"
                        type="button"
                        data-admin-nav-toggle
                        data-open="<?= $isOpen ? 'true' : 'false' ?>"
                    >
                        <?= getIcon($item['icon']) ?>
                        <span><?= htmlspecialchars($item['label']) ?></span>
                        <span class="admin-navigation__chevron"></span>
                    </button>
                    <div class="admin-navigation__submenu"<?= $isOpen ? '' : ' hidden' ?>>
                        <?php foreach ($item['items'] as $child): ?>
                            <a
                                href="<?= htmlspecialchars($child['href']) ?>"
                                data-admin-nav-link
                                <?= $activeAdminPage === $child['page'] ? 'class="is-active"' : '' ?>
                            ><?= htmlspecialchars($child['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <a
                        class="admin-navigation__link<?= $isActive ? ' is-active' : '' ?>"
                        href="<?= htmlspecialchars($item['href']) ?>"
                        data-admin-nav-link
                    >
                        <?= getIcon($item['icon']) ?>
                        <span><?= htmlspecialchars($item['label']) ?></span>
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </nav>

    <a class="admin-sidebar__site-link" href="../index.php">ድረ ገጹን ይመልከቱ</a>

    <?php
    $avatarName = $_SESSION['full_name'] ?? '';
    $avatarPhoto = !empty($_SESSION['photo']) ? '../' . ltrim($_SESSION['photo'], '/') : '';
    $avatarSize = 40;
    $avatarClass = 'admin-sidebar__avatar';
    ?>
    <div class="admin-sidebar__account">
        <div class="admin-sidebar__identity">
            <span class="admin-sidebar__avatar-wrap">
                <?php include __DIR__ . '/../../components/avatar.php'; ?>
            </span>
            <span class="admin-sidebar__account-name">
                <strong><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></strong>
                <small>አስተዳዳሪ</small>
            </span>
        </div>
        <form action="../handlers/logout.php" method="post">
            <button type="submit" title="ውጣ"><?= getIcon('logout') ?></button>
        </form>
    </div>
</aside>
