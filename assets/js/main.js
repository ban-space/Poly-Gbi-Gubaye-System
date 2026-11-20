/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - ዋና የጃቫስክሪፕት ፋይል (Main Client Script)
 * PolyCampus Gibi Gubaye - Main Interactive Script
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. ሉሲድ አይኮኖችን ማዘጋጀት (Initialize Lucide Icons)
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. የማውጫ አሞሌ የቁልቁለት ዝውውር መቆጣጠሪያ (Transparent Navbar Scroll Handler)
    const siteHeader = document.getElementById('site-header');
    if (siteHeader) {
        const isTransparentNav = siteHeader.getAttribute('data-transparent') === 'true';

        const updateNavbarOnScroll = () => {
            if (!isTransparentNav) return;

            const isScrolled = window.scrollY > 40;
            const logoTitle = siteHeader.querySelector('.logo-title');
            const logoSubtitle = siteHeader.querySelector('.logo-subtitle');
            const navLinks = siteHeader.querySelectorAll('.nav-link');
            const hamburgerBtn = document.getElementById('mobile-nav-toggle');
            const loginBtn = document.getElementById('nav-login-btn');
            const userName = siteHeader.querySelector('.user-name');
            const userRole = siteHeader.querySelector('.user-role');

            if (isScrolled) {
                siteHeader.classList.remove('bg-transparent', 'text-white', 'is-transparent');
                siteHeader.classList.add('bg-white/95', 'shadow-[0_1px_0_rgb(26_35_126/0.06),0_8px_24px_-16px_rgb(26_35_126/0.25)]', 'backdrop-blur-xl', 'is-solid');

                if (logoTitle) {
                    logoTitle.classList.remove('text-white');
                    logoTitle.classList.add('text-royal-800');
                }
                if (logoSubtitle) {
                    logoSubtitle.classList.remove('text-gold-200/80');
                    logoSubtitle.classList.add('text-gold-700');
                }
                if (hamburgerBtn) {
                    hamburgerBtn.classList.remove('text-white');
                    hamburgerBtn.classList.add('text-royal-800');
                }
                if (loginBtn) {
                    loginBtn.classList.remove('text-white', 'ring-1', 'ring-white/30', 'hover:bg-white/10');
                    loginBtn.classList.add('text-royal-800', 'hover:bg-royal-50');
                }
                if (userName) {
                    userName.classList.remove('text-white');
                    userName.classList.add('text-ink');
                }
                if (userRole) {
                    userRole.classList.remove('text-gold-200');
                    userRole.classList.add('text-gold-700');
                }
                navLinks.forEach(link => {
                    if (!link.querySelector('.nav-active-pill')) {
                        link.classList.remove('text-white/80', 'hover:text-white');
                        link.classList.add('text-ink/75', 'hover:text-royal-800');
                    } else {
                        link.classList.remove('text-white');
                        link.classList.add('text-royal-800');
                    }
                });
            } else {
                siteHeader.classList.add('bg-transparent', 'is-transparent');
                siteHeader.classList.remove('bg-white/95', 'shadow-[0_1px_0_rgb(26_35_126/0.06),0_8px_24px_-16px_rgb(26_35_126/0.25)]', 'backdrop-blur-xl', 'is-solid');

                if (logoTitle) {
                    logoTitle.classList.add('text-white');
                    logoTitle.classList.remove('text-royal-800');
                }
                if (logoSubtitle) {
                    logoSubtitle.classList.add('text-gold-200/80');
                    logoSubtitle.classList.remove('text-gold-700');
                }
                if (hamburgerBtn) {
                    hamburgerBtn.classList.add('text-white');
                    hamburgerBtn.classList.remove('text-royal-800');
                }
                if (loginBtn) {
                    loginBtn.classList.add('text-white', 'ring-1', 'ring-white/30', 'hover:bg-white/10');
                    loginBtn.classList.remove('text-royal-800', 'hover:bg-royal-50');
                }
                if (userName) {
                    userName.classList.add('text-white');
                    userName.classList.remove('text-ink');
                }
                if (userRole) {
                    userRole.classList.add('text-gold-200');
                    userRole.classList.remove('text-gold-700');
                }
                navLinks.forEach(link => {
                    if (!link.querySelector('.nav-active-pill')) {
                        link.classList.add('text-white/80', 'hover:text-white');
                        link.classList.remove('text-ink/75', 'hover:text-royal-800');
                    } else {
                        link.classList.add('text-white');
                        link.classList.remove('text-royal-800');
                    }
                });
            }
        };

        window.addEventListener('scroll', updateNavbarOnScroll);
        updateNavbarOnScroll();
    }

    // 3. የሞባይል ምናሌ መክፈቻና መዝጊያ (Mobile Navigation Toggle)
    const mobileNavToggle = document.getElementById('mobile-nav-toggle');
    const mobileNavMenu = document.getElementById('mobile-nav-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');

    if (mobileNavToggle && mobileNavMenu) {
        mobileNavToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isExpanded = mobileNavToggle.getAttribute('aria-expanded') === 'true';
            const willExpand = !isExpanded;

            mobileNavToggle.setAttribute('aria-expanded', String(willExpand));

            if (willExpand) {
                mobileNavMenu.classList.remove('hidden');
                if (hamburgerIcon) hamburgerIcon.classList.add('hidden');
                if (closeIcon) closeIcon.classList.remove('hidden');
            } else {
                mobileNavMenu.classList.add('hidden');
                if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
            }
        });

        // ከምናሌው ውጭ ሲነካ መዝጋት
        document.addEventListener('click', (e) => {
            if (!mobileNavMenu.contains(e.target) && !mobileNavToggle.contains(e.target)) {
                mobileNavMenu.classList.add('hidden');
                mobileNavToggle.setAttribute('aria-expanded', 'false');
                if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
            }
        });
    }

    // 4. የተጠቃሚ መለያ ተቆልቋይ ዝርዝር (User Profile Dropdown Toggle)
    const userMenuButton = document.getElementById('user-menu-button');
    const userDropdownPanel = document.getElementById('user-dropdown-panel');
    const userMenuChevron = document.getElementById('user-menu-chevron');

    if (userMenuButton && userDropdownPanel) {
        userMenuButton.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !userDropdownPanel.classList.contains('hidden');

            if (isOpen) {
                userDropdownPanel.classList.add('hidden');
                userMenuButton.setAttribute('aria-expanded', 'false');
                if (userMenuChevron) userMenuChevron.classList.remove('rotate-180');
            } else {
                userDropdownPanel.classList.remove('hidden');
                userMenuButton.setAttribute('aria-expanded', 'true');
                if (userMenuChevron) userMenuChevron.classList.add('rotate-180');
            }
        });

        // ከተቆልቋዩ ውጭ ሲነካ መዝጋት
        document.addEventListener('click', (e) => {
            if (!userDropdownPanel.contains(e.target) && !userMenuButton.contains(e.target)) {
                userDropdownPanel.classList.add('hidden');
                userMenuButton.setAttribute('aria-expanded', 'false');
                if (userMenuChevron) userMenuChevron.classList.remove('rotate-180');
            }
        });
    }
});
