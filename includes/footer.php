<?php
/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - ግርጌ (Footer Template)
 * PolyCampus Gibi Gubaye - Footer Template matching Layout.tsx
 *
 * ይህ ፋይል የወርቃማው ቅልመት መስመር፣ ባለ 3 አምድ የግርጌ መረጃ (አርማ + ጥቅስ | ፈጣን ማገናኛዎች | አድራሻ)፣
 * ማኅበራዊ ገጾች፣ የመብት ማስጠበቂያ፣ የመስቀል ጥለት እና የጃቫስክሪፕት (main.js) ማካተቻን ይዟል።
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
?>
<!-- ==========================================================================
     የግርጌ ክፍል (Footer)
     ========================================================================== -->
<footer class="relative mt-24 overflow-hidden bg-royal-950 text-white">
    <!-- የጀርባ መስቀል ጥለት (Cross Pattern Background) -->
    <div class="bg-cross-pattern-light absolute inset-0 pointer-events-none"></div>

    <!-- የወርቃማ ቅልመት የላይኛው መስመር (Gold Gradient Top Line) -->
    <div class="h-1 bg-gradient-to-r from-gold-700 via-gold-400 to-gold-700"></div>

    <!-- ባለ 3 አምድ ዋና ይዘት (3-Column Grid) -->
    <div class="relative mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-12 md:px-8">
        
        <!-- አምድ 1፦ አርማ፣ ጥቅስና ማኅበራዊ አውታሮች (Col 1: Logo + Verse + Socials) -->
        <div class="md:col-span-5">
            <!-- ነጭ/ወርቃማ አርማ -->
            <a href="<?= BASE_URL ?>/index.php" class="flex items-center gap-2.5 group inline-flex" aria-label="ፖሊ ግቢ ጉባኤ">
                <?= renderLogoMark('size-10 shrink-0 shadow-sm transition group-hover:scale-105') ?>
                <div class="leading-tight">
                    <div class="font-serif text-[17px] font-bold text-white">
                        <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div class="text-[11px] font-medium tracking-wide text-gold-200/80">
                        <?= htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            </a>

            <!-- የመጽሐፍ ቅዱስ ጥቅስ (Scripture Verse) -->
            <p class="mt-5 max-w-sm font-serif text-lg leading-relaxed text-gold-200/90">
                “ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።”
            </p>
            <p class="mt-1 text-sm text-white/50">መዝሙረ ዳዊት 133፥1</p>

            <!-- ማኅበራዊ ገጾች (Social Icons) -->
            <div class="mt-6 flex gap-2.5">
                <!-- ቴሌግራም -->
                <a href="https://t.me/polygibigubae"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="ቴሌግራም"
                   title="ቴሌግራም"
                   class="flex size-10 items-center justify-center rounded-full bg-white/[0.07] text-white/80 ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-royal-950">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="size-[18px]" aria-hidden="true">
                        <path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.7.8l-4.8-3.6-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.5 13.1l-4.7-1.5c-1-.3-1-1 .2-1.5l18.5-7.1c.9-.3 1.6.2 1.4 1.3Z"/>
                    </svg>
                </a>

                <!-- ፌስቡክ -->
                <a href="https://facebook.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="ፌስቡክ"
                   title="ፌስቡክ"
                   class="flex size-10 items-center justify-center rounded-full bg-white/[0.07] text-white/80 ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-royal-950">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="size-[18px]" aria-hidden="true">
                        <path d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1Z"/>
                    </svg>
                </a>

                <!-- ዩቲዩብ -->
                <a href="https://youtube.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="ዩቲዩብ"
                   title="ዩቲዩብ"
                   class="flex size-10 items-center justify-center rounded-full bg-white/[0.07] text-white/80 ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-royal-950">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="size-[18px]" aria-hidden="true">
                        <path d="M22 8.2c-.2-1.5-.9-2.6-2.4-2.8C17.2 5 12 5 12 5s-5.2 0-7.6.4C2.9 5.6 2.2 6.7 2 8.2 1.8 9.6 1.8 12 1.8 12s0 2.4.2 3.8c.2 1.5.9 2.6 2.4 2.8C6.8 19 12 19 12 19s5.2 0 7.6-.4c1.5-.2 2.2-1.3 2.4-2.8.2-1.4.2-3.8.2-3.8s0-2.4-.2-3.8ZM10 15V9l5.2 3L10 15Z"/>
                    </svg>
                </a>

                <!-- ቲክቶክ -->
                <a href="https://tiktok.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="ቲክቶክ"
                   title="ቲክቶክ"
                   class="flex size-10 items-center justify-center rounded-full bg-white/[0.07] text-white/80 ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-royal-950">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="size-[18px]" aria-hidden="true">
                        <path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.7a5.7 5.7 0 1 0 4.9 5.7V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6Z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- አምድ 2፦ ፈጣን ማገናኛዎች (Col 2: Quick Links) -->
        <div class="md:col-span-3">
            <h4 class="font-semibold text-gold-400 text-base">ፈጣን ማገናኛዎች</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-white/70">
                <li>
                    <a href="<?= BASE_URL ?>/courses.php" class="transition hover:text-gold-200 inline-block py-0.5">
                        ኮርሶች
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/news.php" class="transition hover:text-gold-200 inline-block py-0.5">
                        ዜና
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/family.php" class="transition hover:text-gold-200 inline-block py-0.5">
                        ቤተሰብ
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/design-system.php" class="transition hover:text-gold-200 inline-block py-0.5">
                        የዲዛይን ሥርዓት
                    </a>
                </li>
            </ul>
        </div>

        <!-- አምድ 3፦ አድራሻና ግንኙነት (Col 3: Contact Info with Poly Campus) -->
        <div class="md:col-span-4">
            <h4 class="font-semibold text-gold-400 text-base">አድራሻ</h4>
            <ul class="mt-4 space-y-3 text-sm text-white/70">
                <li class="flex items-start gap-3">
                    <i data-lucide="map-pin" class="size-4 shrink-0 text-gold-500 mt-1"></i>
                    <span>ፖሊ ካምፓስ፣ ባሕር ዳር ዩኒቨርሲቲ፣ ባሕር ዳር</span>
                </li>
                <li class="flex items-center gap-3">
                    <i data-lucide="phone" class="size-4 shrink-0 text-gold-500"></i>
                    <a href="tel:0918000000" class="hover:text-gold-200 transition">0918 000 000</a>
                </li>
                <li class="flex items-center gap-3">
                    <i data-lucide="mail" class="size-4 shrink-0 text-gold-500"></i>
                    <a href="mailto:poly.gibigubae@gmail.com" class="hover:text-gold-200 transition">poly.gibigubae@gmail.com</a>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="shield-check" class="size-4 shrink-0 text-gold-500 mt-1"></i>
                    <span>በማኅበረ ቅዱሳን ግቢ ጉባኤያት ማስተባበሪያ ሥር</span>
                </li>
            </ul>
        </div>

    </div>

    <!-- የታችኛው የመብት ማስጠበቂያ መስመር (Bottom Copyright Bar) -->
    <div class="relative border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-5 text-xs text-white/50 md:flex-row md:px-8">
            <span>© <?= date('Y') ?> ፖሊ ግቢ ጉባኤ። መብቱ በሕግ የተጠበቀ ነው።</span>
            <span class="flex items-center gap-2">
                <?= renderEthiopicCross('size-4 text-gold-500 shrink-0', 2.0) ?>
                ኢትዮጵያ ኦርቶዶክስ ተዋሕዶ ቤተ ክርስቲያን
            </span>
        </div>
    </div>
</footer>

<!-- የጃቫስክሪፕት ፋይሎች (JavaScript Files) -->
<script src="<?= JS_URL ?>/main.js"></script>

<!-- Lucide Icons ጅምር ማስኬጃ (Initialize Lucide Icons) -->
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

</body>
</html>
