document.addEventListener("DOMContentLoaded", () => {
  const shell = document.querySelector(".admin-shell");
  const menuButton = document.querySelector("[data-admin-menu]");
  const scrim = document.querySelector("[data-admin-close]");

  if (!shell) return;

  const closeMenu = () => {
    shell.classList.remove("is-menu-open");
    if (scrim) scrim.hidden = true;
  };

  shell.querySelectorAll("[data-admin-nav-toggle]").forEach((button) => {
    button.addEventListener("click", () => {
      const submenu = button.nextElementSibling;
      const isOpen = button.dataset.open !== "true";
      button.dataset.open = String(isOpen);
      submenu.hidden = !isOpen;
    });
  });

  if (menuButton && scrim) {
    menuButton.addEventListener("click", () => {
      const isOpen = shell.classList.toggle("is-menu-open");
      scrim.hidden = !isOpen;
    });

    shell.querySelectorAll("[data-admin-nav-link]").forEach((link) => {
      link.addEventListener("click", closeMenu);
    });

    scrim.addEventListener("click", closeMenu);
  }
});
