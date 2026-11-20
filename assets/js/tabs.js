/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ)
 * Accessible Tabs System
 * - Switches tabs and tab panes with smooth animation
 * - Accessible ARIA attributes (role="tab", role="tabpanel", aria-selected, aria-controls)
 * - Keyboard navigation (Left, Right, Home, End arrows)
 * - Deep linking support via URL hash
 * - Multiple independent tab groups support
 */

(function () {
  "use strict";

  window.PolyCampus = window.PolyCampus || {};

  class Tabs {
    /**
     * @param {HTMLElement | string} container
     */
    constructor(container) {
      this.container = typeof container === "string" ? document.querySelector(container) : container;
      if (!this.container) return;

      this.tabs = Array.from(this.container.querySelectorAll('[role="tab"], .tab-btn, [data-tab-target], [data-tab]'));
      if (this.tabs.length === 0) return;

      this.init();
    }

    init() {
      this.tabs.forEach((tab, index) => {
        // Accessibility setup
        tab.setAttribute("role", "tab");
        const targetId = this.getTargetId(tab);
        if (targetId) {
          tab.setAttribute("aria-controls", targetId);
          const panel = document.getElementById(targetId);
          if (panel) {
            panel.setAttribute("role", "tabpanel");
            panel.setAttribute("aria-labelledby", tab.id || `tab-${index}`);
          }
        }

        // Click Handler
        tab.addEventListener("click", (e) => {
          e.preventDefault();
          this.activateTab(tab);
        });

        // Keyboard Handler
        tab.addEventListener("keydown", (e) => {
          this.handleKeydown(e, index);
        });
      });

      // Check URL hash for initial tab
      this.checkUrlHash();
    }

    getTargetId(tab) {
      const targetAttr = tab.getAttribute("data-tab-target") || tab.getAttribute("data-tab") || tab.getAttribute("href");
      if (!targetAttr) return null;
      return targetAttr.startsWith("#") ? targetAttr.substring(1) : targetAttr;
    }

    activateTab(selectedTab) {
      const targetId = this.getTargetId(selectedTab);
      if (!targetId) return;

      // Deactivate all sibling tabs in this group
      this.tabs.forEach((tab) => {
        const isCurrent = tab === selectedTab;
        tab.classList.toggle("active", isCurrent);
        tab.classList.toggle("tab-btn-active", isCurrent);
        tab.setAttribute("aria-selected", isCurrent ? "true" : "false");
        tab.setAttribute("tabindex", isCurrent ? "0" : "-1");

        const pid = this.getTargetId(tab);
        const panel = document.getElementById(pid);
        if (panel) {
          panel.classList.toggle("active", isCurrent);
          if (isCurrent) {
            panel.style.display = "block";
            panel.classList.remove("animate-fade-up");
            void panel.offsetWidth;
            panel.classList.add("animate-fade-up");
          } else {
            panel.style.display = "none";
          }
        }
      });

      // Update URL hash without scrolling
      if (history.replaceState) {
        history.replaceState(null, null, `#${targetId}`);
      }
    }

    handleKeydown(e, currentIndex) {
      let targetIndex = null;
      const count = this.tabs.length;

      if (e.key === "ArrowRight") {
        targetIndex = (currentIndex + 1) % count;
      } else if (e.key === "ArrowLeft") {
        targetIndex = (currentIndex - 1 + count) % count;
      } else if (e.key === "Home") {
        targetIndex = 0;
      } else if (e.key === "End") {
        targetIndex = count - 1;
      }

      if (targetIndex !== null) {
        e.preventDefault();
        const nextTab = this.tabs[targetIndex];
        nextTab.focus();
        this.activateTab(nextTab);
      }
    }

    checkUrlHash() {
      const hash = window.location.hash ? window.location.hash.substring(1) : "";
      if (hash) {
        const matchedTab = this.tabs.find((t) => this.getTargetId(t) === hash);
        if (matchedTab) {
          this.activateTab(matchedTab);
          return;
        }
      }

      // Default to the first active tab or first tab
      const initiallyActive = this.tabs.find((t) => t.classList.contains("active") || t.classList.contains("tab-btn-active")) || this.tabs[0];
      if (initiallyActive) {
        this.activateTab(initiallyActive);
      }
    }
  }

  // Export
  window.Tabs = Tabs;
  window.PolyCampus.Tabs = Tabs;

  // Auto-init on DOM ready
  document.addEventListener("DOMContentLoaded", function () {
    const tabContainers = document.querySelectorAll('.tabs-nav, [data-tabs], [role="tablist"]');
    tabContainers.forEach((container) => new Tabs(container));
  });
})();
