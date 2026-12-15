// Change the featured news slide and keep the landing header readable.

const heroCarousel = document.querySelector("[data-hero-carousel]");
const landingHeader = document.querySelector(".site-header--over-hero");

if (landingHeader) {
    const updateHeaderStyle = () => {
        landingHeader.classList.toggle("site-header--scrolled", window.scrollY > 40);
    };

    updateHeaderStyle();
    window.addEventListener("scroll", updateHeaderStyle, { passive: true });

    const mobileMenu = landingHeader.querySelector(".mobile-navigation");
    mobileMenu?.addEventListener("toggle", () => {
        landingHeader.classList.toggle("site-header--menu-open", mobileMenu.open);
    });
}

if (heroCarousel) {
    const heroSlides = [...heroCarousel.querySelectorAll("[data-hero-slide]")];
    const slideIndicators = [...heroCarousel.querySelectorAll("[data-hero-go]")];
    const heroControls = heroCarousel.querySelector("[data-hero-controls]");
    const currentSlideNumber = heroCarousel.querySelector("[data-hero-current]");
    const previousButton = heroCarousel.querySelector("[data-hero-previous]");
    const nextButton = heroCarousel.querySelector("[data-hero-next]");
    const prefersLessMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let currentSlide = 0;
    let rotationTimer;
    let isPaused = false;

    const showSlide = (slideNumber) => {
        currentSlide = (slideNumber + heroSlides.length) % heroSlides.length;

        heroSlides.forEach((slide, index) => {
            const isCurrentSlide = index === currentSlide;
            slide.hidden = false;
            slide.inert = !isCurrentSlide;
            slide.classList.toggle("is-active", isCurrentSlide);
            slide.setAttribute("aria-hidden", String(!isCurrentSlide));
        });

        slideIndicators.forEach((indicator, index) => {
            const isCurrentSlide = index === currentSlide;
            indicator.classList.toggle("is-active", isCurrentSlide);

            if (isCurrentSlide) {
                indicator.setAttribute("aria-current", "true");
            } else {
                indicator.removeAttribute("aria-current");
            }
        });

        if (currentSlideNumber) {
            currentSlideNumber.textContent = String(currentSlide + 1).padStart(2, "0");
        }
    };

    const stopRotation = () => {
        window.clearInterval(rotationTimer);
    };

    const startRotation = () => {
        stopRotation();

        if (isPaused || prefersLessMotion.matches || heroSlides.length < 2) {
            return;
        }

        rotationTimer = window.setInterval(() => {
            showSlide(currentSlide + 1);
        }, 6500);
    };

    const pauseRotation = () => {
        isPaused = true;
        stopRotation();
    };

    const resumeRotation = () => {
        isPaused = false;
        startRotation();
    };

    slideIndicators.forEach((indicator) => {
        indicator.addEventListener("click", () => {
            showSlide(Number(indicator.dataset.heroGo));
            startRotation();
        });
    });

    previousButton?.addEventListener("click", () => {
        showSlide(currentSlide - 1);
        startRotation();
    });

    nextButton?.addEventListener("click", () => {
        showSlide(currentSlide + 1);
        startRotation();
    });

    heroCarousel.addEventListener("pointerenter", pauseRotation);
    heroCarousel.addEventListener("pointerleave", resumeRotation);
    heroCarousel.addEventListener("focusin", pauseRotation);
    heroCarousel.addEventListener("focusout", (event) => {
        if (!heroCarousel.contains(event.relatedTarget)) {
            resumeRotation();
        }
    });

    prefersLessMotion.addEventListener("change", startRotation);

    if (heroSlides.length > 0 && heroControls) {
        showSlide(0);
        heroControls.hidden = false;
        startRotation();
    }
}
