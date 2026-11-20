<?php
/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - ራስጌና የማውጫ አሞሌ (Header & Navigation Bar)
 * PolyCampus Gibi Gubaye - Header Template
 *
 * ይህ ፋይል የድረ-ገጹን የ HTML መክፈቻ፣ የቅጥና የፎንት ማገናኛዎች (Google Fonts, Tailwind, Lucide Icons)
 * እንዲሁም ሙሉውን የአማርኛ የማውጫ አሞሌ (Navbar) እና የተጠቃሚ መግቢያ ሁኔታን ያካትታል።
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

// ተለዋዋጮችን ማስተካከል (Handle Page Title & Transparent Nav Variables)
$page_title = isset($page_title) && !empty($page_title)
    ? $page_title . ' — ' . SITE_NAME
    : SITE_FULL_NAME . ' · ' . SITE_SUBTITLE;

$transparent_nav = isset($transparent_nav) && $transparent_nav === true;

// ንቁ ገጽን በ PHP ማወቅ (Determine Active Nav Link)
$current_script = basename($_SERVER['SCRIPT_NAME'] ?? '');
if (!isset($active_nav)) {
    if ($current_script === 'index.php' || $current_script === '') {
        $active_nav = 'home';
    } elseif (strpos($current_script, 'course') !== false) {
        $active_nav = 'courses';
    } elseif (strpos($current_script, 'news') !== false) {
        $active_nav = 'news';
    } elseif (strpos($current_script, 'family') !== false || strpos($current_script, 'leader') !== false) {
        $active_nav = 'family';
    } else {
        $active_nav = '';
    }
}

// የማውጫ ማገናኛዎች (Navigation Links Definition)
$nav_links = [
    [
        'key'   => 'home',
        'label' => 'መነሻ',
        'url'   => BASE_URL . '/index.php',
    ],
    [
        'key'   => 'courses',
        'label' => 'ኮርሶች',
        'url'   => BASE_URL . '/courses.php',
    ],
    [
        'key'   => 'news',
        'label' => 'ዜና',
        'url'   => BASE_URL . '/news.php',
    ],
    [
        'key'   => 'family',
        'label' => 'ቤተሰብ',
        'url'   => BASE_URL . '/family.php',
    ],
];

// የገቡ ተጠቃሚ መረጃ (Current User State)
$is_auth = isLoggedIn();
$current_user = getCurrentUser();
$user_role = getUserRole();
$user_role_label = getUserRoleLabel($user_role);
?>
<!DOCTYPE html>
<html lang="am" dir="ltr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- የፍለጋ መረጃዎች (SEO & Metadata) -->
    <meta name="description" content="የፖሊ ግቢ ጉባኤ - የባሕር ዳር ዩኒቨርሲቲ ፖሊ ካምፓስ የኢትዮጵያ ኦርቶዶክስ ተዋሕዶ ቤተ ክርስቲያን ግቢ ጉባኤ አስተዳደር ሥርዓት">
    <meta name="theme-color" content="#1A237E">

    <!-- 1. ጎግል ፎንትስ (Google Fonts - Noto Sans & Serif Ethiopic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700;800&family=Noto+Serif+Ethiopic:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- 2. ሉሲድ አይኮኖች (Lucide Icons CDN) -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- 3. ቴልዊንድ ሲኤስኤስ (Tailwind CSS CDN with Custom Prototype Configuration) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Noto Sans Ethiopic"', 'Nyala', '"Abyssinica SIL"', 'system-ui', 'sans-serif'],
                        serif: ['"Noto Serif Ethiopic"', 'Nyala', '"Noto Sans Ethiopic"', 'serif'],
                    },
                    colors: {
                        royal: {
                            950: '#0b0f3d',
                            900: '#121863',
                            800: '#1a237e',
                            700: '#283593',
                            600: '#3949ab',
                            100: '#e8eaf6',
                            50: '#f3f4fb',
                        },
                        gold: {
                            700: '#9a7414',
                            600: '#b8901a',
                            500: '#c9a227',
                            400: '#d4b04a',
                            200: '#efdfa8',
                            100: '#f8efd2',
                        },
                        cream: '#fff8e7',
                        'cream-dark': '#f6ecd2',
                        ink: '#1e1e1e',
                        'st-open': '#2e7d32',
                        'st-soon': '#f9a825',
                        'st-ongoing': '#1565c0',
                        'st-closed': '#c62828',
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgb(26 35 126 / 0.04), 0 4px 16px -4px rgb(26 35 126 / 0.08)',
                        lift: '0 2px 4px rgb(26 35 126 / 0.05), 0 18px 40px -12px rgb(26 35 126 / 0.22)',
                    }
                }
            }
        }
    </script>

    <!-- 4. ተጨማሪ የቅጥ ስልቶችና የጀርባ መስቀል ጥለት (Custom Pattern & Animation Styles) -->
    <style>
        body {
            font-family: "Noto Sans Ethiopic", "Nyala", "Abyssinica SIL", system-ui, sans-serif;
            background-color: #fff8e7;
            color: #1e1e1e;
            -webkit-font-smoothing: antialiased;
        }
        ::selection {
            background-color: #efdfa8;
            color: #1a237e;
        }
        .bg-cross-pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 56 56'%3E%3Cg fill='none' stroke='%23C9A227' stroke-opacity='0.16' stroke-width='1.2'%3E%3Cpath d='M28 18v20M18 28h20M24 18h8M24 38h8M18 24v8M38 24v8'/%3E%3Ccircle cx='28' cy='28' r='3'/%3E%3C/g%3E%3C/svg%3E");
        }
        .bg-cross-pattern-light {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 56 56'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-opacity='0.07' stroke-width='1.2'%3E%3Cpath d='M28 18v20M18 28h20M24 18h8M24 38h8M18 24v8M38 24v8'/%3E%3Ccircle cx='28' cy='28' r='3'/%3E%3C/g%3E%3C/svg%3E");
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fade-up 0.25s ease-out both;
        }
    </style>

    <!-- ፕሮጀክቱ ውስጥ ተጨማሪ style.css ካለ ማገናኛ -->
    <link rel="stylesheet" href="<?= CSS_URL ?>/style.css">
</head>
<body class="min-h-screen flex flex-col bg-cream text-ink">

<!-- ==========================================================================
     የማውጫ አሞሌ (Navbar matching Layout.tsx)
     ========================================================================== -->
<header id="site-header"
        class="sticky top-0 z-50 transition-all duration-300 <?= $transparent_nav ? 'bg-transparent -mb-[72px] is-transparent' : 'bg-white/90 shadow-[0_1px_0_rgb(26_35_126/0.06),0_8px_24px_-16px_rgb(26_35_126/0.25)] backdrop-blur-xl is-solid' ?>"
        data-transparent="<?= $transparent_nav ? 'true' : 'false' ?>">
    <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-4 px-5 md:px-8">
        
        <!-- አርማና ስያሜ (Logo & Branding) -->
        <a href="<?= BASE_URL ?>/index.php" class="flex items-center gap-2.5 group focus:outline-none" aria-label="ወደ መነሻ ገጽ ተመለስ">
            <?= renderLogoMark('size-10 shrink-0 shadow-sm transition group-hover:scale-105') ?>
            <div class="leading-tight">
                <div class="logo-title font-serif text-[17px] font-bold transition <?= $transparent_nav ? 'text-white' : 'text-royal-800' ?>">
                    <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div class="logo-subtitle text-[11px] font-medium tracking-wide transition <?= $transparent_nav ? 'text-gold-200/80' : 'text-gold-700' ?>">
                    <?= htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
        </a>

        <!-- የዴስክቶፕ ማውጫ ማገናኛዎች (Desktop Nav Links) -->
        <nav class="hidden items-center gap-1 md:flex" aria-label="ዋና ማውጫ">
            <?php foreach ($nav_links as $link): ?>
                <?php
                $is_active = ($active_nav === $link['key']);
                if ($transparent_nav) {
                    $link_class = $is_active ? 'text-white font-semibold' : 'text-white/80 hover:text-white';
                } else {
                    $link_class = $is_active ? 'text-royal-800 font-semibold' : 'text-ink/75 hover:text-royal-800';
                }
                ?>
                <a href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"
                   class="nav-link relative rounded-lg px-4 py-2 text-[15px] font-medium transition <?= $link_class ?>">
                    <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($is_active): ?>
                        <span class="nav-active-pill absolute right-4 -bottom-0.5 left-4 h-[2px] rounded-full bg-gold-500"></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- የተጠቃሚ መለያና የመግቢያ አዝራሮች (Auth Buttons / User Dropdown) -->
        <div class="hidden items-center gap-2 md:flex">
            <?php if ($is_auth && $current_user): ?>
                <!-- የገባ ተጠቃሚ Dropdown -->
                <div class="relative" id="user-menu-container">
                    <button type="button"
                            id="user-menu-button"
                            class="flex items-center gap-2 rounded-full py-1 pr-3 pl-1 transition focus:outline-none <?= $transparent_nav ? 'hover:bg-white/10 text-white' : 'hover:bg-royal-50 text-ink' ?>"
                            aria-expanded="false"
                            aria-haspopup="true">
                        <!-- የተጠቃሚ አምሳል (Avatar) -->
                        <div class="size-9 rounded-full bg-royal-800 text-gold-200 ring-2 ring-gold-500/30 flex items-center justify-center font-bold text-sm shadow-sm">
                            <?= mb_substr($current_user['name'] ?? 'ተ', 0, 1, 'UTF-8') ?>
                        </div>
                        <div class="text-left leading-tight">
                            <div class="user-name text-sm font-semibold truncate max-w-[130px] <?= $transparent_nav ? 'text-white' : 'text-ink' ?>">
                                <?= htmlspecialchars($current_user['name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <div class="user-role text-[11px] font-medium <?= $transparent_nav ? 'text-gold-200' : 'text-gold-700' ?>">
                                <?= htmlspecialchars($user_role_label, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                        <i data-lucide="chevron-down" class="size-4 opacity-70 transition-transform duration-200" id="user-menu-chevron"></i>
                    </button>

                    <!-- የተጠቃሚ ተቆልቋይ ዝርዝር (Dropdown Panel) -->
                    <div id="user-dropdown-panel"
                         class="animate-fade-up absolute right-0 mt-2 w-60 overflow-hidden rounded-xl bg-white p-1.5 shadow-lift ring-1 ring-royal-800/10 hidden z-50"
                         role="menu">
                        <a href="<?= BASE_URL ?>/my-family.php"
                           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-ink/80 hover:bg-royal-50 hover:text-royal-800 transition"
                           role="menuitem">
                            <i data-lucide="heart" class="size-4 text-gold-600"></i>
                            የእኔ ቤተሰብ
                        </a>

                        <?php if ($user_role === ROLE_LEADER): ?>
                            <a href="<?= BASE_URL ?>/leader.php"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-ink/80 hover:bg-royal-50 hover:text-royal-800 transition"
                               role="menuitem">
                                <i data-lucide="users" class="size-4 text-gold-600"></i>
                                የመሪ ገጽ
                            </a>
                        <?php endif; ?>

                        <?php if ($user_role === ROLE_ADMIN): ?>
                            <a href="<?= BASE_URL ?>/admin.php"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-ink/80 hover:bg-royal-50 hover:text-royal-800 transition"
                               role="menuitem">
                                <i data-lucide="layout-dashboard" class="size-4 text-gold-600"></i>
                                የአስተዳዳሪ ዳሽቦርድ
                            </a>
                        <?php endif; ?>

                        <div class="my-1 border-t border-neutral-100"></div>

                        <a href="<?= BASE_URL ?>/logout.php"
                           class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-st-closed hover:bg-red-50 transition"
                           role="menuitem">
                            <i data-lucide="log-out" class="size-4"></i>
                            ውጣ
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- እንግዳ ተጠቃሚ (Login & Signup Buttons) -->
                <a href="<?= BASE_URL ?>/login.php"
                   id="nav-login-btn"
                   class="inline-flex items-center justify-center rounded-[10px] h-9 px-4 text-sm font-semibold transition <?= $transparent_nav ? 'text-white hover:bg-white/10 ring-1 ring-inset ring-white/30' : 'text-royal-800 hover:bg-royal-50' ?>">
                    ግባ
                </a>
                <a href="<?= BASE_URL ?>/signup.php"
                   class="inline-flex items-center justify-center rounded-[10px] h-9 px-4 text-sm font-semibold bg-gold-500 text-royal-950 hover:bg-gold-400 shadow-[0_4px_12px_-4px_rgb(201_162_39/0.7)] transition active:scale-[0.98]">
                    ተመዝገብ
                </a>
            <?php endif; ?>
        </div>

        <!-- የሞባይል ምናሌ መክፈቻ ቁልፍ (Mobile Hamburger Button) -->
        <button type="button"
                id="mobile-nav-toggle"
                class="rounded-lg p-2 md:hidden transition <?= $transparent_nav ? 'text-white' : 'text-royal-800' ?>"
                aria-label="ዋና ማውጫን ክፈት"
                aria-expanded="false">
            <i data-lucide="menu" id="hamburger-icon" class="size-6"></i>
            <i data-lucide="x" id="close-icon" class="size-6 hidden"></i>
        </button>
    </div>

    <!-- የሞባይል ተቆልቋይ ምናሌ (Mobile Navigation Drawer) -->
    <div id="mobile-nav-menu" class="hidden border-t border-neutral-100 bg-white shadow-lift md:hidden">
        <nav class="flex flex-col p-4 space-y-1">
            <?php foreach ($nav_links as $link): ?>
                <?php $is_active = ($active_nav === $link['key']); ?>
                <a href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>"
                   class="flex items-center justify-between rounded-lg px-3 py-3 text-base font-medium transition <?= $is_active ? 'bg-royal-50 text-royal-800 font-semibold' : 'text-ink/80 hover:bg-neutral-50' ?>">
                    <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($is_active): ?>
                        <span class="size-2 rounded-full bg-gold-500"></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <div class="my-3 border-t border-neutral-100"></div>

            <?php if ($is_auth && $current_user): ?>
                <div class="flex items-center gap-3 px-3 pb-3 pt-1">
                    <div class="size-10 rounded-full bg-royal-800 text-gold-200 flex items-center justify-center font-bold text-base shadow-sm">
                        <?= mb_substr($current_user['name'] ?? 'ተ', 0, 1, 'UTF-8') ?>
                    </div>
                    <div>
                        <div class="font-semibold text-ink"><?= htmlspecialchars($current_user['name'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="text-xs text-gold-700 font-medium"><?= htmlspecialchars($user_role_label, ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                </div>

                <a href="<?= BASE_URL ?>/my-family.php"
                   class="flex items-center gap-3 rounded-lg px-3 py-3 text-ink/80 hover:bg-royal-50 hover:text-royal-800 transition font-medium">
                    <i data-lucide="heart" class="size-4 text-gold-600"></i>
                    የእኔ ቤተሰብ
                </a>

                <?php if ($user_role === ROLE_LEADER): ?>
                    <a href="<?= BASE_URL ?>/leader.php"
                       class="flex items-center gap-3 rounded-lg px-3 py-3 text-ink/80 hover:bg-royal-50 hover:text-royal-800 transition font-medium">
                        <i data-lucide="users" class="size-4 text-gold-600"></i>
                        የመሪ ገጽ
                    </a>
                <?php endif; ?>

                <?php if ($user_role === ROLE_ADMIN): ?>
                    <a href="<?= BASE_URL ?>/admin.php"
                       class="flex items-center gap-3 rounded-lg px-3 py-3 text-ink/80 hover:bg-royal-50 hover:text-royal-800 transition font-medium">
                        <i data-lucide="layout-dashboard" class="size-4 text-gold-600"></i>
                        የአስተዳዳሪ ዳሽቦርድ
                    </a>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>/logout.php"
                   class="flex items-center gap-3 rounded-lg px-3 py-3 text-st-closed hover:bg-red-50 transition font-medium">
                    <i data-lucide="log-out" class="size-4"></i>
                    ውጣ
                </a>
            <?php else: ?>
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="<?= BASE_URL ?>/login.php"
                       class="flex items-center justify-center rounded-[10px] h-11 text-sm font-semibold text-royal-800 ring-1 ring-inset ring-royal-800/40 hover:bg-royal-50 transition">
                        ግባ
                    </a>
                    <a href="<?= BASE_URL ?>/signup.php"
                       class="flex items-center justify-center rounded-[10px] h-11 text-sm font-semibold bg-gold-500 text-royal-950 hover:bg-gold-400 shadow-sm transition">
                        ተመዝገብ
                    </a>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>
