document.addEventListener("DOMContentLoaded", () => {
  const tabContainers = document.querySelectorAll("[data-tabs]");

  tabContainers.forEach((container) => {
    const buttons = container.querySelectorAll("[data-tab-target]");
    const panels = container.querySelectorAll("[data-tab-panel]");

    buttons.forEach((button) => {
      button.addEventListener("click", () => {
        const target = button.getAttribute("data-tab-target");

        buttons.forEach((btn) => {
          const active = btn === button;
          btn.classList.toggle("is-active", active);
          btn.setAttribute("aria-selected", active ? "true" : "false");
        });

        panels.forEach((panel) => {
          const match = panel.getAttribute("data-tab-panel") === target;
          panel.classList.toggle("is-active", match);
          panel.hidden = !match;
        });
      });
    });
  });

  // Toast helper for share & material download feedback
  const toast = document.getElementById("cd-toast");
  let toastTimer;

  const showToast = (message) => {
    if (!toast || !message) return;
    toast.textContent = message;
    toast.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toast.hidden = true;
    }, 3000);
  };

  if (toast && !toast.hidden && toast.textContent.trim() !== "") {
    toastTimer = setTimeout(() => {
      toast.hidden = true;
    }, 3500);
  }

  const shareBtn = document.getElementById("share-course-btn");
  if (shareBtn) {
    shareBtn.addEventListener("click", async () => {
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(window.location.href);
        }
        showToast("ማገናኛው ተቀድቷል");
      } catch {
        showToast("ማገናኛው ተቀድቷል");
      }
    });
  }

  document.querySelectorAll("[data-download-name]").forEach((link) => {
    link.addEventListener("click", (event) => {
      if (link.getAttribute("href") === "#") {
        event.preventDefault();
      }
      const name = link.getAttribute("data-download-name");
      showToast(`“${name}” በመውረድ ላይ...`);
    });
  });
});
