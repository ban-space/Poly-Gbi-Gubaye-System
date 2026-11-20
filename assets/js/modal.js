/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ)
 * Modal Dialog System
 * - Open/close modal via triggers and programmatic API
 * - Click outside (backdrop click) to dismiss
 * - ESC key to dismiss
 * - Prevents background page scrolling while modal is active
 * - Accessible focus management and ARIA attributes
 */

(function () {
  "use strict";

  window.PolyCampus = window.PolyCampus || {};

  let activeModal = null;
  let previousActiveElement = null;

  /**
   * Open a modal by ID or element
   * @param {string | HTMLElement} modalRef
   */
  function openModal(modalRef) {
    const modal = typeof modalRef === "string" ? document.getElementById(modalRef.replace(/^#/, "")) : modalRef;
    if (!modal) return;

    // Save previous active element for focus restoration
    previousActiveElement = document.activeElement;

    // Set accessibility attributes
    modal.setAttribute("role", "dialog");
    modal.setAttribute("aria-modal", "true");

    // Add open class to backdrop & show
    modal.classList.add("open");
    modal.style.display = "flex";

    // Prevent body scrolling
    document.body.style.overflow = "hidden";
    document.body.classList.add("modal-open");

    activeModal = modal;

    // Focus first focusable element or close button
    const focusable = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    if (focusable.length > 0) {
      setTimeout(() => focusable[0].focus(), 50);
    }

    // Trigger custom event
    modal.dispatchEvent(new CustomEvent("modal:open", { detail: { modal } }));
  }

  /**
   * Close a modal by ID or element
   * @param {string | HTMLElement} modalRef
   */
  function closeModal(modalRef) {
    const modal = typeof modalRef === "string" ? document.getElementById(modalRef.replace(/^#/, "")) : modalRef;
    if (!modal) return;

    modal.classList.remove("open");

    // Allow CSS transition to finish before hiding display
    setTimeout(() => {
      if (!modal.classList.contains("open")) {
        modal.style.display = "none";
      }
    }, 300);

    // Restore body scroll if no other modals are open
    const openModals = document.querySelectorAll(".modal-backdrop.open");
    if (openModals.length <= 1) {
      document.body.style.overflow = "";
      document.body.classList.remove("modal-open");
      activeModal = null;
    } else {
      activeModal = openModals[openModals.length - 1];
    }

    // Restore focus
    if (previousActiveElement && typeof previousActiveElement.focus === "function") {
      previousActiveElement.focus();
    }

    // Trigger custom event
    modal.dispatchEvent(new CustomEvent("modal:close", { detail: { modal } }));
  }

  /**
   * Close all active modals
   */
  function closeAllModals() {
    const openModals = document.querySelectorAll(".modal-backdrop.open");
    openModals.forEach((m) => closeModal(m));
  }

  // Global Keydown Handler (ESC key)
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && activeModal) {
      closeModal(activeModal);
    }
  });

  // Global Click Delegations
  document.addEventListener("click", function (e) {
    // 1. Open triggers: [data-modal-target], [data-open-modal]
    const openTrigger = e.target.closest("[data-modal-target], [data-open-modal]");
    if (openTrigger) {
      e.preventDefault();
      const target = openTrigger.getAttribute("data-modal-target") || openTrigger.getAttribute("data-open-modal");
      if (target) {
        openModal(target);
      }
      return;
    }

    // 2. Close triggers: [data-modal-close], [data-close-modal], .modal-close
    const closeTrigger = e.target.closest("[data-modal-close], [data-close-modal], .modal-close");
    if (closeTrigger) {
      e.preventDefault();
      const modal = closeTrigger.closest(".modal-backdrop");
      if (modal) {
        closeModal(modal);
      }
      return;
    }

    // 3. Outside click (clicking the backdrop outside .modal-dialog)
    if (e.target.classList.contains("modal-backdrop")) {
      closeModal(e.target);
    }
  });

  // Export functions globally
  window.openModal = openModal;
  window.closeModal = closeModal;
  window.closeAllModals = closeAllModals;
  window.PolyCampus.openModal = openModal;
  window.PolyCampus.closeModal = closeModal;
  window.PolyCampus.closeAllModals = closeAllModals;
})();
