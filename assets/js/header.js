// Keep the shared header readable while scrolling or opening the menu.
const header = document.querySelector(".site-header");
const mobileMenu = document.querySelector(".mobile-navigation");
const accountMenu = document.querySelector(".header-account");

if (header) {
    const updateHeader = () => {
        header.classList.toggle("site-header--scrolled", window.scrollY > 40);
    };

    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });

    mobileMenu?.addEventListener("toggle", () => {
        header.classList.toggle("site-header--menu-open", mobileMenu.open || Boolean(accountMenu?.open));
    });

    accountMenu?.addEventListener("toggle", () => {
        header.classList.toggle("site-header--menu-open", accountMenu.open || Boolean(mobileMenu?.open));
    });

    document.addEventListener("click", (event) => {
        if (accountMenu?.open && !accountMenu.contains(event.target)) {
            accountMenu.open = false;
        }
    });
}
