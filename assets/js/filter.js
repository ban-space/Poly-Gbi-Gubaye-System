/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ)
 * Course Filter & Search System
 * - Filter by status: "all", "open", "soon", "ongoing", "closed"
 * - Search by title, description, and instructor (Amharic & English support)
 * - Animated show/hide with fade-in effect
 * - Empty state toggle when 0 results match
 * - Real-time count update for results and filter badges
 * - Clear button integration
 */

(function () {
  "use strict";

  window.PolyCampus = window.PolyCampus || {};

  class CourseFilter {
    /**
     * @param {Object} options
     */
    constructor(options = {}) {
      this.options = Object.assign(
        {
          containerSelector: "#courses-grid, .courses-grid, [data-course-grid]",
          itemSelector: ".course-card, [data-course-card]",
          filterBtnSelector: "[data-filter]",
          searchInputSelector: "#course-search, [data-course-search]",
          searchClearSelector: "#course-search-clear, .search-bar-clear",
          resultsCountSelector: "#courses-count, [data-courses-count]",
          emptyStateSelector: "#courses-empty, .courses-empty-state",
          resetBtnSelector: "#courses-reset, [data-courses-reset]",
        },
        options
      );

      this.container = document.querySelector(this.options.containerSelector);
      this.items = this.container ? Array.from(this.container.querySelectorAll(this.options.itemSelector)) : [];
      this.filterBtns = Array.from(document.querySelectorAll(this.options.filterBtnSelector));
      this.searchInput = document.querySelector(this.options.searchInputSelector);
      this.searchClear = document.querySelector(this.options.searchClearSelector);
      this.resultsCount = document.querySelector(this.options.resultsCountSelector);
      this.emptyState = document.querySelector(this.options.emptyStateSelector);
      this.resetBtn = document.querySelector(this.options.resetBtnSelector);

      this.currentFilter = "all";
      this.searchQuery = "";

      if (this.container && this.items.length > 0) {
        this.init();
      }
    }

    init() {
      this.bindFilterButtons();
      this.bindSearchInput();
      this.bindReset();
      this.updateFilterCounts();
      this.applyFilter();
    }

    bindFilterButtons() {
      this.filterBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
          const filterValue = btn.getAttribute("data-filter") || "all";
          this.setFilter(filterValue);
        });
      });
    }

    setFilter(filterValue) {
      this.currentFilter = filterValue;

      // Update button active states
      this.filterBtns.forEach((btn) => {
        const val = btn.getAttribute("data-filter") || "all";
        const isActive = val === filterValue;
        btn.classList.toggle("active", isActive);
        btn.classList.toggle("tab-btn-active", isActive);
        btn.setAttribute("aria-selected", isActive ? "true" : "false");
      });

      this.applyFilter();
    }

    bindSearchInput() {
      if (!this.searchInput) return;

      this.searchInput.addEventListener("input", (e) => {
        this.searchQuery = e.target.value.trim().toLowerCase();

        // Toggle clear button visibility
        if (this.searchClear) {
          this.searchClear.classList.toggle("visible", this.searchQuery.length > 0);
          this.searchClear.style.display = this.searchQuery.length > 0 ? "flex" : "none";
        }

        this.applyFilter();
      });

      if (this.searchClear) {
        this.searchClear.addEventListener("click", () => {
          this.searchInput.value = "";
          this.searchQuery = "";
          this.searchClear.classList.remove("visible");
          this.searchClear.style.display = "none";
          this.searchInput.focus();
          this.applyFilter();
        });
      }
    }

    bindReset() {
      const resetAction = () => {
        if (this.searchInput) {
          this.searchInput.value = "";
          this.searchQuery = "";
          if (this.searchClear) {
            this.searchClear.classList.remove("visible");
            this.searchClear.style.display = "none";
          }
        }
        this.setFilter("all");
      };

      if (this.resetBtn) {
        this.resetBtn.addEventListener("click", resetAction);
      }

      // Also support any reset trigger within empty state
      if (this.emptyState) {
        const innerReset = this.emptyState.querySelector("button, [data-action='reset']");
        if (innerReset) {
          innerReset.addEventListener("click", resetAction);
        }
      }
    }

    applyFilter() {
      let matchedCount = 0;

      this.items.forEach((item) => {
        const status = (item.getAttribute("data-status") || "").toLowerCase();
        const title = (item.getAttribute("data-title") || item.querySelector("h3")?.textContent || "").toLowerCase();
        const desc = (item.getAttribute("data-desc") || item.querySelector(".course-card-desc, p")?.textContent || "").toLowerCase();
        const instructor = (item.getAttribute("data-instructor") || "").toLowerCase();

        // Status match
        const matchesStatus = this.currentFilter === "all" || status === this.currentFilter;

        // Search text match
        const matchesSearch =
          !this.searchQuery ||
          title.includes(this.searchQuery) ||
          desc.includes(this.searchQuery) ||
          instructor.includes(this.searchQuery);

        if (matchesStatus && matchesSearch) {
          matchedCount++;
          item.style.display = "";
          item.classList.remove("animate-fade-up");
          void item.offsetWidth; // force reflow for animation
          item.classList.add("animate-fade-up");
        } else {
          item.style.display = "none";
        }
      });

      // Update Results Counter
      if (this.resultsCount) {
        this.resultsCount.textContent = `${matchedCount} ኮርሶች ተገኝተዋል`;
        this.resultsCount.style.display = matchedCount > 0 ? "block" : "none";
      }

      // Toggle Empty State
      if (this.emptyState) {
        this.emptyState.style.display = matchedCount === 0 ? "flex" : "none";
      }
    }

    updateFilterCounts() {
      const counts = { all: this.items.length, open: 0, soon: 0, ongoing: 0, closed: 0 };

      this.items.forEach((item) => {
        const st = (item.getAttribute("data-status") || "").toLowerCase();
        if (counts[st] !== undefined) {
          counts[st]++;
        }
      });

      this.filterBtns.forEach((btn) => {
        const val = btn.getAttribute("data-filter") || "all";
        const badge = btn.querySelector(".tab-badge, [data-filter-count]");
        if (badge && counts[val] !== undefined) {
          badge.textContent = counts[val];
        }
      });
    }
  }

  // Export
  window.CourseFilter = CourseFilter;
  window.PolyCampus.CourseFilter = CourseFilter;

  // Auto-init on DOM ready if course elements are present
  document.addEventListener("DOMContentLoaded", function () {
    if (document.querySelector("#courses-grid, .courses-grid, [data-course-grid]")) {
      new CourseFilter();
    }
  });
})();
