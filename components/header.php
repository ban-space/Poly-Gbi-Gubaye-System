<?php
require_once __DIR__ . '/../utils/auth.php';
$signedIn = !empty($_SESSION['user_id']);
$headerOverHero = $headerOverHero ?? true;
$headerRoleLabel = match ($_SESSION['role'] ?? '') {
    'leader' => 'የቤተሰብ መሪ',
    'admin' => 'አስተዳዳሪ',
    default => 'ተማሪ',
};
?>
<header class="site-header<?= $headerOverHero ? ' site-header--over-hero' : '' ?>">
      <div class="container site-header__inner">
        <a class="site-brand" href="<?= $basePath ?>index.php">
          <img
            class="site-brand__mark"
            src="<?= $basePath ?>assets/images/logo-mark.svg"
            alt=""
            width="40"
            height="40"
          />
          <span class="site-brand__words">
            <span class="site-brand__name">ፖሊ ግቢ ጉባኤ</span>
            <span class="site-brand__subtitle">ኢ.ኦ.ተ.ቤ.ክ · ፖሊ ካምፓስ</span>
          </span>
        </a>

        <nav class="site-navigation">
          <ul class="site-navigation__links">
            <li><a href="<?= $basePath ?>index.php"<?= $activePage === "index.php" ? ' class="is-active"' : "" ?>>መነሻ</a></li>
            <li><a href="<?= $basePath ?>pages/courses.php"<?= $activePage === "courses.php" ? ' class="is-active"' : "" ?>>ኮርሶች</a></li>
            <li><a href="<?= $basePath ?>pages/news.php"<?= $activePage === "news.php" ? ' class="is-active"' : "" ?>>ዜና</a></li>
            <li><a href="<?= $basePath ?>pages/family.php"<?= $activePage === "family.php" ? ' class="is-active"' : "" ?>>ቤተሰብ</a></li>
            <?php if (($_SESSION['role'] ?? '') === 'leader'): ?>
              <li><a href="<?= $basePath ?>pages/leader.php"<?= $activePage === "leader.php" ? ' class="is-active"' : "" ?>>የመሪ ገጽ</a></li>
            <?php endif; ?>
          </ul>
        </nav>

        <div class="site-header__actions">
          <?php if ($signedIn): ?>
            <details class="header-account">
              <summary>
                <?php
                $avatarName = $_SESSION['full_name'] ?? '';
                $avatarPhoto = !empty($_SESSION['photo']) ? $basePath . ltrim($_SESSION['photo'], '/') : '';
                $avatarSize = 36;
                $avatarClass = 'header-account__avatar';
                include __DIR__ . '/avatar.php';
                ?>
                <span class="header-account__identity">
                  <strong><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></strong>
                  <small><?= htmlspecialchars($headerRoleLabel) ?></small>
                </span>
                <span class="header-account__chevron"></span>
              </summary>
              <div class="header-account__menu">
                <a href="<?= $basePath ?>pages/family.php">ቤተሰቦች</a>
                <?php if (($_SESSION['role'] ?? '') === 'leader'): ?>
                  <a href="<?= $basePath ?>pages/leader.php">የመሪ ገጽ</a>
                <?php elseif (($_SESSION['role'] ?? '') === 'admin'): ?>
                  <a href="<?= $basePath ?>admin/index.php">የአስተዳዳሪ ዳሽቦርድ</a>
                <?php endif; ?>
                <form action="<?= $basePath ?>handlers/logout.php" method="post">
                  <button type="submit">ውጣ</button>
                </form>
              </div>
            </details>
          <?php else: ?>
            <a class="header-button header-button--quiet" href="<?= $basePath ?>pages/login.php">ግባ</a>
            <a class="header-button header-button--primary" href="<?= $basePath ?>pages/signup.php">ተመዝገብ</a>
          <?php endif; ?>
        </div>

        <details class="mobile-navigation">
          <summary class="mobile-navigation__button">
            <span></span><span></span><span></span>
          </summary>
          <nav class="mobile-navigation__panel">
            <ul>
              <li><a href="<?= $basePath ?>index.php"<?= $activePage === "index.php" ? ' class="is-active"' : "" ?>>መነሻ</a></li>
              <li><a href="<?= $basePath ?>pages/courses.php"<?= $activePage === "courses.php" ? ' class="is-active"' : "" ?>>ኮርሶች</a></li>
              <li><a href="<?= $basePath ?>pages/news.php"<?= $activePage === "news.php" ? ' class="is-active"' : "" ?>>ዜና</a></li>
              <li><a href="<?= $basePath ?>pages/family.php"<?= $activePage === "family.php" ? ' class="is-active"' : "" ?>>ቤተሰብ</a></li>
              <?php if (($_SESSION['role'] ?? '') === 'leader'): ?>
                <li><a href="<?= $basePath ?>pages/leader.php"<?= $activePage === "leader.php" ? ' class="is-active"' : "" ?>>የመሪ ገጽ</a></li>
              <?php endif; ?>
              <li class="mobile-navigation__actions">
                <?php if ($signedIn): ?>
                  <?php
                  $avatarName = $_SESSION['full_name'] ?? '';
                  $avatarPhoto = !empty($_SESSION['photo']) ? $basePath . ltrim($_SESSION['photo'], '/') : '';
                  $avatarSize = 40;
                  $avatarClass = 'mobile-navigation__avatar';
                  ?>
                  <?php include __DIR__ . '/avatar.php'; ?>
                  <span class="header-user-identity">
                    <strong><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></strong>
                    <small><?= htmlspecialchars($headerRoleLabel) ?></small>
                  </span>
                  <form class="header-signout" action="<?= $basePath ?>handlers/logout.php" method="post">
                    <button class="header-button header-button--primary" type="submit">ውጣ</button>
                  </form>
                <?php else: ?>
                  <a class="header-button header-button--quiet" href="<?= $basePath ?>pages/login.php">ግባ</a>
                  <a class="header-button header-button--primary" href="<?= $basePath ?>pages/signup.php">ተመዝገብ</a>
                <?php endif; ?>
              </li>
            </ul>
          </nav>
        </details>
      </div>
    </header>
