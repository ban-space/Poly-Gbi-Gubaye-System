/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ)
 * Hero Carousel System
 * Features:
 * - Auto-advance every 6.5s
 * - Pause on hover & resume on mouse leave
 * - Next / Prev controls with circular wrapping
 * - Dot indicators & numbered slide counter (e.g. "01 / 04")
 * - Smooth fade transitions with ken-burns image animation
 * - Touch swipe gesture support for mobile devices
 * - Keyboard navigation (Left / Right arrows)
 */

(function () {
  "use strict";

  window.PolyCampus = window.PolyCampus || {};

  class HeroCarousel {
    /**
     * @param {HTMLElement | string} container - The carousel container element
     * @param {Object} options - Configuration options
     */
    constructor(container, options = {}) {
      this.container = typeof container === "string" ? document.querySelector(container) : container;
      if (!this.container) return;

      this.options = Object.assign(
        {
          interval: 6500,
          pauseOnHover: true,
          slideSelector: ".hero-slide",
          dotSelector: ".hero-dot",
          prevSelector: '[data-carousel-prev], .hero-prev-btn',
          nextSelector: '[data-carousel-next], .hero-next-btn',
          counterSelector: ".hero-counter",
          contentSelector: ".hero-inner, .hero-content-slide",
        },
        options
      );

      this.slides = Array.from(this.container.querySelectorAll(this.options.slideSelector));
      this.dots = Array.from(this.container.querySelectorAll(this.options.dotSelector));
      this.contentSlides = Array.from(this.container.querySelectorAll(this.options.contentSelector));
      this.prevBtn = this.container.querySelector(this.options.prevSelector);
      this.nextBtn = this.container.querySelector(this.options.nextSelector);
      this.counter = this.container.querySelector(this.options.counterSelector);

      if (this.slides.length === 0) return;

      this.currentIndex = 0;
      this.totalSlides = this.slides.length;
      this.timer = null;
      this.isPaused = false;

      // Touch tracking
      this.touchStartX = 0;
      this.touchEndX = 0;

      this.init();
    }

    init() {
      this.goTo(0);
      this.bindEvents();
      this.startAutoPlay();
    }

    bindEvents() {
      // Prev & Next Buttons
      if (this.prevBtn) {
        this.prevBtn.addEventListener("click", () => {
          this.prev();
          this.restartAutoPlay();
        });
      }

      if (this.nextBtn) {
        this.nextBtn.addEventListener("click", () => {
          this.next();
          this.restartAutoPlay();
        });
      }

      // Dot Navigation
      this.dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
          this.goTo(index);
          this.restartAutoPlay();
        });
      });

      // Pause on Hover
      if (this.options.pauseOnHover) {
        this.container.addEventListener("mouseenter", () => this.pause());
        this.container.addEventListener("mouseleave", () => this.resume());
      }

      // Keyboard navigation when focused or mouse is over
      this.container.setAttribute("tabindex", "0");
      this.container.addEventListener("keydown", (e) => {
        if (e.key === "ArrowLeft") {
          e.preventDefault();
          this.prev();
          this.restartAutoPlay();
        } else if (e.key === "ArrowRight") {
          e.preventDefault();
          this.next();
          this.restartAutoPlay();
        }
      });

      // Touch / Swipe Navigation
      this.container.addEventListener(
        "touchstart",
        (e) => {
          this.touchStartX = e.changedTouches[0].screenX;
        },
        { passive: true }
      );

      this.container.addEventListener(
        "touchend",
        (e) => {
          this.touchEndX = e.changedTouches[0].screenX;
          this.handleSwipe();
        },
        { passive: true }
      );
    }

    handleSwipe() {
      const diff = this.touchStartX - this.touchEndX;
      const threshold = 50; // min swipe distance in px

      if (Math.abs(diff) > threshold) {
        if (diff > 0) {
          // Swiped left -> Next
          this.next();
        } else {
          // Swiped right -> Prev
          this.prev();
        }
        this.restartAutoPlay();
      }
    }

    goTo(index) {
      if (index < 0) {
        index = this.totalSlides - 1;
      } else if (index >= this.totalSlides) {
        index = 0;
      }

      this.currentIndex = index;

      // Update background slides
      this.slides.forEach((slide, i) => {
        const isActive = i === index;
        slide.classList.toggle("active", isActive);
        slide.setAttribute("aria-hidden", isActive ? "false" : "true");

        // Retrigger ken-burns on image
        const img = slide.querySelector("img");
        if (img) {
          if (isActive) {
            img.classList.remove("animate-ken-burns");
            void img.offsetWidth; // Force CSS reflow
            img.classList.add("animate-ken-burns");
          } else {
            img.classList.remove("animate-ken-burns");
          }
        }
      });

      // Update text content slides if separate elements exist
      if (this.contentSlides.length > 0) {
        this.contentSlides.forEach((content, i) => {
          const isActive = i === index;
          content.classList.toggle("active", isActive);
          content.style.display = isActive ? "block" : "none";
          if (isActive) {
            content.classList.remove("animate-fade-up");
            void content.offsetWidth;
            content.classList.add("animate-fade-up");
          }
        });
      }

      // Update Dots
      this.dots.forEach((dot, i) => {
        const isActive = i === index;
        dot.classList.toggle("active", isActive);
        dot.setAttribute("aria-current", isActive ? "true" : "false");
      });

      // Update Counter Display (e.g. "01 / 04")
      if (this.counter) {
        const cur = String(this.currentIndex + 1).padStart(2, "0");
        const tot = String(this.totalSlides).padStart(2, "0");
        this.counter.textContent = `${cur} / ${tot}`;
      }
    }

    next() {
      this.goTo(this.currentIndex + 1);
    }

    prev() {
      this.goTo(this.currentIndex - 1);
    }

    startAutoPlay() {
      if (this.timer) clearInterval(this.timer);
      this.timer = setInterval(() => {
        if (!this.isPaused) {
          this.next();
        }
      }, this.options.interval);
    }

    pause() {
      this.isPaused = true;
    }

    resume() {
      this.isPaused = false;
    }

    restartAutoPlay() {
      this.pause();
      this.startAutoPlay();
      this.resume();
    }

    destroy() {
      if (this.timer) clearInterval(this.timer);
    }
  }

  // Export to window
  window.HeroCarousel = HeroCarousel;
  window.PolyCampus.HeroCarousel = HeroCarousel;

  // Auto-initialize on DOM ready for .hero or [data-carousel="hero"]
  document.addEventListener("DOMContentLoaded", function () {
    const heroEl = document.querySelector('.hero, [data-carousel="hero"]');
    if (heroEl) {
      new HeroCarousel(heroEl);
    }
  });
})();
