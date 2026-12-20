<?php
?>
<header class="site-header site-header--over-hero">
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
          </ul>
        </nav>

        <div class="site-header__actions">
          <a class="header-button header-button--quiet" href="<?= $basePath ?>pages/login.php"
            >ግባ</a
          >
          <a
            class="header-button header-button--primary"
            href="<?= $basePath ?>pages/signup.php"
            >ተመዝገብ</a
          >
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
              <li class="mobile-navigation__actions">
                <a
                  class="header-button header-button--quiet"
                  href="<?= $basePath ?>pages/login.php"
                  >ግባ</a
                >
                <a
                  class="header-button header-button--primary"
                  href="<?= $basePath ?>pages/signup.php"
                  >ተመዝገብ</a
                >
              </li>
            </ul>
          </nav>
        </details>
      </div>
    </header>
