// Keep the shared header readable while scrolling or opening the menu.
const header = document.querySelector(".site-header");
const mobileMenu = document.querySelector(".mobile-navigation");

if (header) {
    const updateHeader = () => {
        header.classList.toggle("site-header--scrolled", window.scrollY > 40);
    };

    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });

    mobileMenu?.addEventListener("toggle", () => {
        header.classList.toggle("site-header--menu-open", mobileMenu.open);
    });
}
