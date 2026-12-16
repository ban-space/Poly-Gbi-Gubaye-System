/* ==========================================================
   filter.js - filter, search and "load more" for courses.html
   Works by showing/hiding the cards that are already in the HTML.
   ========================================================== */

(function () {
    "use strict";

    var PAGE_SIZE = 6;

    var cards = Array.prototype.slice.call(document.querySelectorAll(".course-card"));
    var tabs = Array.prototype.slice.call(document.querySelectorAll(".filter-tab"));
    var searchInput = document.getElementById("course-search");
    var resultsCount = document.getElementById("results-count");
    var emptyState = document.getElementById("empty-state");
    var clearBtn = document.getElementById("clear-filters");
    var loadMoreWrap = document.getElementById("load-more-wrap");
    var loadMoreBtn = document.getElementById("load-more");
    var allShown = document.getElementById("all-shown");
    var progress = document.getElementById("progress");
    var grid = document.getElementById("course-grid");

    var currentFilter = "all";
    var query = "";
    var shown = PAGE_SIZE;

    /* Text searched: title + description + instructor (data-instructor) of each card */
    cards.forEach(function (card) {
        var parts = [".course-card__body h3", ".course-card__body > p"];
        card.searchText = parts
            .map(function (sel) {
                var el = card.querySelector(sel);
                return el ? el.textContent : "";
            })
            .concat(card.dataset.instructor || "")
            .join(" ")
            .toLowerCase();
    });

    /* Cards that match the current filter and search */
    function getMatches() {
        return cards.filter(function (card) {
            var statusOk = currentFilter === "all" || card.dataset.status === currentFilter;
            var searchOk = !query || card.searchText.indexOf(query) !== -1;
            return statusOk && searchOk;
        });
    }

    /* Update the numbers on the tabs */
    function updateCounts() {
        tabs.forEach(function (tab) {
            var f = tab.dataset.filter;
            var n = f === "all"
                ? cards.length
                : cards.filter(function (c) { return c.dataset.status === f; }).length;
            var badge = tab.querySelector("[data-count]");
            if (badge) badge.textContent = n;
        });
    }

    /* Redraw the list */
    function render() {
        var matches = getMatches();
        var visible = Math.min(shown, matches.length);

        cards.forEach(function (card) {
            card.hidden = true;
        });
        matches.slice(0, visible).forEach(function (card) {
            card.hidden = false;
        });

        var hasResults = matches.length > 0;
        grid.hidden = !hasResults;
        emptyState.hidden = hasResults;
        resultsCount.hidden = !hasResults;
        loadMoreWrap.hidden = !hasResults;

        resultsCount.textContent = matches.length + " ኮርሶች ተገኝተዋል";
        progress.textContent = "ከ" + matches.length + " ውስጥ " + visible + " ታይተዋል";

        var moreLeft = visible < matches.length;
        loadMoreBtn.hidden = !moreLeft;
        allShown.hidden = moreLeft;
    }

    /* Status tabs */
    tabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
            currentFilter = tab.dataset.filter;
            shown = PAGE_SIZE;
            tabs.forEach(function (t) {
                var active = t === tab;
                t.classList.toggle("is-active", active);
                t.setAttribute("aria-pressed", active ? "true" : "false");
            });
            render();
        });
    });

    /* Search box */
    searchInput.addEventListener("input", function () {
        query = searchInput.value.trim().toLowerCase();
        shown = PAGE_SIZE;
        render();
    });

    /* Load more */
    loadMoreBtn.addEventListener("click", function () {
        shown += PAGE_SIZE;
        render();
    });

    /* Clear filters (empty state button) */
    clearBtn.addEventListener("click", function () {
        query = "";
        currentFilter = "all";
        shown = PAGE_SIZE;
        searchInput.value = "";
        tabs.forEach(function (t) {
            var isAll = t.dataset.filter === "all";
            t.classList.toggle("is-active", isAll);
            t.setAttribute("aria-pressed", isAll ? "true" : "false");
        });
        render();
        searchInput.focus();
    });

    /* Header turns white after scrolling (same behavior as index.html) */
    var landingHeader = document.querySelector(".site-header--over-hero");
    if (landingHeader) {
        var updateHeaderStyle = function () {
            landingHeader.classList.toggle("site-header--scrolled", window.scrollY > 40);
        };
        updateHeaderStyle();
        window.addEventListener("scroll", updateHeaderStyle, { passive: true });

        var mobileMenu = landingHeader.querySelector(".mobile-navigation");
        if (mobileMenu) {
            mobileMenu.addEventListener("toggle", function () {
                landingHeader.classList.toggle("site-header--menu-open", mobileMenu.open);
            });
        }
    }

    /* Footer year (the footer markup has <span id="current-year">) */
    var year = document.getElementById("current-year");
    if (year) year.textContent = new Date().getFullYear();

    updateCounts();
    render();
})();
