<?php require_once __DIR__ . "/../utils/icons.php"; ?>
<footer class="site-footer">

  <div class="container footer-content">
    <section class="footer-about">
      <a class="footer-brand" href="<?= $basePath ?>index.php">
        <img
          class="site-brand__mark"
          src="<?= $basePath ?>assets/images/logo-mark.svg"
          alt=""
          width="40"
          height="40"
        />
        <span class="footer-brand__words">
          <span id="footer-name">ፖሊ ግቢ ጉባኤ</span>
          <span>ኢ.ኦ.ተ.ቤ.ክ · ፖሊ ካምፓስ</span>
        </span>
      </a>
      <blockquote class="footer-verse">
        “ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።”
      </blockquote>
      <p class="footer-verse-source">መዝሙረ ዳዊት 133፥1</p>
      <ul class="footer-socials">
        <li>
          <span
            ><?= getIcon("telegram") ?></span>
        </li>
        <li>
          <span
            ><?= getIcon("facebook") ?></span>
        </li>
        <li>
          <span
            ><?= getIcon("youtube") ?></span>
        </li>
        <li>
          <span
            ><?= getIcon("tiktok") ?></span>
        </li>
      </ul>
    </section>

    <nav class="footer-links">
      <h2>ፈጣን ማገናኛዎች</h2>
      <ul>
        <li><a href="<?= $basePath ?>index.php">መነሻ</a></li>
        <li><a href="<?= $basePath ?>pages/courses.php">ኮርሶች</a></li>
        <li><a href="<?= $basePath ?>pages/news.php">ዜና</a></li>
        <li><a href="<?= $basePath ?>pages/family.php">ቤተሰብ</a></li>
      </ul>
    </nav>

    <section
      class="footer-location"
    >
      <h2 id="footer-location-title">አድራሻ</h2>
      <ul>
        <li>
          <?= getIcon("location") ?><span>ፖሊ ካምፓስ፣ ባሕር ዳር ዩኒቨርሲቲ፣ ባሕር ዳር</span>
        </li>
        <li>
          <?= getIcon("phone") ?><span>0918 000 000</span>
        </li>
        <li>
          <?= getIcon("email") ?><span>poly.gibigubae@gmail.com</span>
        </li>
        <li>
          <?= getIcon("shield") ?><span>በማኅበረ ቅዱሳን ግቢ ጉባኤያት ማስተባበሪያ ሥር</span>
        </li>
      </ul>
    </section>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom__inner">
      <p>
        © <span id="current-year">2026</span> ፖሊ ግቢ ጉባኤ። መብቱ በሕግ የተጠበቀ ነው።
      </p>
      <p class="footer-bottom__church">
        <?= getIcon("church") ?>ኢትዮጵያ ኦርቶዶክስ ተዋሕዶ ቤተ ክርስቲያን
      </p>
    </div>
  </div>
</footer>
