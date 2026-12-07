import { animate, animateView, inView, spring, stagger } from "motion";
import "./bootstrap";

const COOKIE_CONSENT_KEY = "pssb_cookie_consent_v1";

document.addEventListener(
    "error",
    (event) => {
        const img = event.target;

        if (!(img instanceof HTMLImageElement) || !img.dataset.fallback) return;

        const fallback =
            img.dataset.fallback || document.body.dataset.imageFallback;

        if (!fallback || img.src === fallback) return;

        img.dataset.fallback = "";
        img.src = fallback;

        if (img.dataset.fallbackRemove) {
            img.classList.remove(
                ...img.dataset.fallbackRemove.split(" ").filter(Boolean),
            );
        }

        if (img.dataset.fallbackAdd) {
            img.classList.add(
                ...img.dataset.fallbackAdd.split(" ").filter(Boolean),
            );
        }
    },
    true,
);

document.addEventListener("alpine:init", () => {
    Alpine.data("cookieConsent", () => ({
        visible: false,
        init() {
            const current = this.getConsent();

            if (current) {
                this.applyConsent(current);
                return;
            }

            this.applyConsent(null);
            this.visible = true;
        },
        getConsent() {
            try {
                return window.localStorage.getItem(COOKIE_CONSENT_KEY);
            } catch {
                return null;
            }
        },
        setConsent(value) {
            try {
                window.localStorage.setItem(COOKIE_CONSENT_KEY, value);
            } catch {
                //
            }
        },
        gtag(...args) {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push(args);
        },
        loadGoogleAnalytics() {
            const measurementId = window.siteAnalytics?.googleMeasurementId;

            if (
                !measurementId ||
                document.querySelector("[data-google-analytics-script]")
            ) {
                return;
            }

            const script = document.createElement("script");
            script.async = true;
            script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(measurementId)}`;
            script.dataset.googleAnalyticsScript = "true";
            document.head.appendChild(script);

            window.dataLayer = window.dataLayer || [];
            this.gtag("js", new Date());
            this.gtag("config", measurementId);
        },
        applyConsent(consent) {
            this.gtag("consent", "default", {
                analytics_storage: "denied",
                ad_storage: "denied",
                ad_user_data: "denied",
                ad_personalization: "denied",
            });

            if (consent === "accepted") {
                this.gtag("consent", "update", {
                    analytics_storage: "granted",
                });
                this.loadGoogleAnalytics();
            }
        },
        accept() {
            this.setConsent("accepted");
            this.applyConsent("accepted");
            this.visible = false;
        },
        reject() {
            this.setConsent("rejected");
            this.applyConsent("rejected");
            this.visible = false;
        },
    }));

    const prefersReducedMotion = () =>
        window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    Alpine.data("siteHeader", () => ({
        open: false,
        reveal: false,
        scrolled: false,
        navHeight: 82,

        init() {
            this.scrolled = window.scrollY > 80;

            this.$nextTick(() => {
                this.navHeight = this.$refs.nav.scrollHeight;
            });
        },

        syncScroll() {
            this.scrolled = window.scrollY > 80;
        },

        syncNavHeight() {
            this.navHeight = this.$refs.nav.scrollHeight;
        },

        toggleMenu() {
            if (this.open) {
                this.closeMenu();
                return;
            }

            const menu = this.$refs.mobileMenu;

            if (menu && !prefersReducedMotion()) {
                menu.style.opacity = "0";
                menu.style.transform = "translateY(-8px) scale(0.98)";
            }

            this.open = true;

            this.$nextTick(() => this.animateMenuIn());
        },

        animateMenuIn() {
            const menu = this.$refs.mobileMenu;

            if (!menu || prefersReducedMotion()) return;

            const items = menu.querySelectorAll("[data-mobile-nav-item]");

            items.forEach((item) => {
                item.style.opacity = "0";
                item.style.transform = "translateY(12px)";
            });

            animate(
                menu,
                { opacity: [0, 1], y: [-8, 0], scale: [0.98, 1] },
                { type: spring, duration: 0.4, bounce: 0.2 },
            );

            animate(
                items,
                { opacity: [0, 1], y: [12, 0] },
                {
                    delay: stagger(0.04, { startDelay: 0.06 }),
                    duration: 0.3,
                    ease: "easeOut",
                    onComplete: () => {
                        items.forEach((item) => {
                            item.style.opacity = "";
                            item.style.transform = "";
                        });
                    },
                },
            );
        },

        closeMenu() {
            const menu = this.$refs.mobileMenu;

            if (!menu || prefersReducedMotion() || !this.open) {
                this.open = false;
                return;
            }

            animate(
                menu,
                { opacity: [1, 0], y: [0, -8], scale: [1, 0.98] },
                { duration: 0.18, ease: "easeIn" },
            ).then(() => {
                this.open = false;
                menu.style.opacity = "";
                menu.style.transform = "";
            });
        },
    }));

    Alpine.data("scrollReveal", (keyframes = {}) => ({
        init() {
            if (prefersReducedMotion()) return;

            const fromY = keyframes.y?.[0] ?? 24;
            const rect = this.$el.getBoundingClientRect();
            const isInViewport =
                rect.top < window.innerHeight && rect.bottom > 0;

            if (isInViewport) return;

            this.$el.style.opacity = "0";
            this.$el.style.transform = `translateY(${fromY}px)`;
            this.$el.style.willChange = "opacity, transform";

            inView(
                this.$el,
                () => {
                    animate(
                        this.$el,
                        { opacity: [0, 1], y: [fromY, 0], ...keyframes },
                        {
                            duration: 0.5,
                            ease: "easeOut",
                            onComplete: () => {
                                this.$el.style.opacity = "";
                                this.$el.style.transform = "";
                                this.$el.style.willChange = "";
                            },
                        },
                    );
                },
                { amount: 0.2 },
            );
        },
    }));

    Alpine.data("galleryLightbox", (options = {}) => ({
        isOpen: false,
        images: options.images ?? [],
        currentIndex: 0,
        activeThumb: null,
        transitionTimeout: null,
        scale: 1,
        panX: 0,
        panY: 0,

        get currentImage() {
            return this.images[this.currentIndex] ?? null;
        },

        get transformStyle() {
            if (this.scale === 1) return "";
            return `scale(${this.scale}) translate(${this.panX}px, ${this.panY}px)`;
        },

        get zoomPercent() {
            return Math.round(this.scale * 100);
        },

        resetZoom() {
            this.scale = 1;
            this.panX = 0;
            this.panY = 0;
        },

        open(thumbEl, index) {
            if (!this.images[index]) return;

            this.activeThumb = thumbEl;
            this.currentIndex = index;
            this.resetZoom();

            if (prefersReducedMotion()) {
                this.isOpen = true;
                return;
            }

            animateView(
                () => {
                    this.isOpen = true;
                },
                { type: spring, duration: 0.5, bounce: 0.15 },
            ).add(thumbEl, ".lightbox-image");
        },

        close() {
            clearTimeout(this.transitionTimeout);

            const thumb = this.activeThumb;
            this.resetZoom();

            if (prefersReducedMotion()) {
                this.isOpen = false;
                return;
            }

            animateView(
                () => {
                    this.isOpen = false;
                },
                { type: spring, duration: 0.5, bounce: 0.15 },
            ).add(".lightbox-image", thumb);
        },

        transitionTo(index) {
            if (index === this.currentIndex || !this.images[index]) return;

            clearTimeout(this.transitionTimeout);
            this.resetZoom();
            this.currentIndex = index;
        },

        goTo(index) {
            this.transitionTo(index);
        },

        next() {
            if (this.images.length === 0) return;
            this.transitionTo((this.currentIndex + 1) % this.images.length);
        },

        prev() {
            if (this.images.length === 0) return;
            this.transitionTo(
                (this.currentIndex - 1 + this.images.length) %
                    this.images.length,
            );
        },

        toggleZoom(event) {
            if (this.scale > 1) {
                this.scale = 1;
                this.panX = 0;
                this.panY = 0;
            } else {
                this.zoomIn(event);
            }
        },

        zoomIn(event) {
            this.scale = 2.5;

            if (event) {
                const rect = event.currentTarget.getBoundingClientRect();
                const x = (event.clientX - rect.left) / rect.width - 0.5;
                const y = (event.clientY - rect.top) / rect.height - 0.5;
                this.panX = -x * 100;
                this.panY = -y * 100;
            } else {
                this.panX = 0;
                this.panY = 0;
            }
        },

        handleWheel(event) {
            event.preventDefault();

            const delta = event.deltaY > 0 ? -0.25 : 0.25;
            const newScale = Math.min(Math.max(this.scale + delta, 1), 5);

            if (newScale !== this.scale) {
                const rect = event.currentTarget.getBoundingClientRect();
                const x = (event.clientX - rect.left) / rect.width - 0.5;
                const y = (event.clientY - rect.top) / rect.height - 0.5;

                const ratio = newScale / this.scale;
                this.panX = x * 100 * (1 - ratio) + this.panX * ratio;
                this.panY = y * 100 * (1 - ratio) + this.panY * ratio;
                this.scale = newScale;
            }
        },

        destroy() {
            clearTimeout(this.transitionTimeout);
        },
    }));

    Alpine.data("aboutGallery", (options = {}) => ({
        isOpen: false,
        images: options.images ?? [],
        currentIndex: 0,

        get currentImage() {
            return this.images[this.currentIndex] ?? null;
        },

        open(index) {
            if (!this.images[index]) return;

            this.currentIndex = index;

            const swiper = document.querySelector(".gallery-slider")?.swiper;
            if (swiper?.autoplay) swiper.autoplay.stop();

            this.isOpen = true;
        },

        close() {
            const swiperEl = document.querySelector(".gallery-slider");
            const swiper = swiperEl?.swiper;
            const targetSlide = Math.floor(this.currentIndex / 8);

            const doClose = () => {
                this.isOpen = false;
                if (swiper?.autoplay) swiper.autoplay.start();
            };

            if (swiper && swiper.activeIndex !== targetSlide) {
                swiper.slideTo(targetSlide);
                swiper.once("transitionEnd", doClose);
            } else {
                doClose();
            }
        },

        next() {
            if (this.images.length === 0) return;
            this.currentIndex = (this.currentIndex + 1) % this.images.length;
        },

        prev() {
            if (this.images.length === 0) return;
            this.currentIndex =
                (this.currentIndex - 1 + this.images.length) %
                this.images.length;
        },

        goTo(index) {
            if (!this.images[index]) return;
            this.currentIndex = index;
        },
    }));

    Alpine.data("staggerList", (options = {}) => ({
        observer: null,
        ready: false,
        lastFrom: null,
        lastKey: null,

        animateChildren(children, mode = "page") {
            if (children.length === 0) return;

            const from = this.$el.dataset.staggerFrom ?? null;
            const originChanged =
                this.lastFrom !== null && from !== this.lastFrom;
            const useOrigin = mode !== "page" || originChanged;

            this.lastFrom = from;

            const step = Number(this.$el.dataset.staggerStep ?? 0.05);
            let delay = stagger(step, { ease: "easeOut" });
            let fromY = 20;

            if (useOrigin && from !== null) {
                const style = getComputedStyle(this.$el);
                const grid = [
                    style.gridTemplateColumns.split(" ").length,
                    style.gridTemplateRows.split(" ").length,
                ];
                delay = stagger(step, {
                    grid,
                    from:
                        from === "center"
                            ? "center"
                            : Math.abs(Number(from)) % children.length,
                });
                fromY = 36;
            }

            animate(
                children,
                { opacity: [0, 1], y: [fromY, 0] },
                {
                    delay,
                    ease: "easeOut",
                    onComplete: () => {
                        children.forEach((child) => {
                            child.style.opacity = "";
                            child.style.transform = "";
                        });
                    },
                    ...options,
                },
            );
        },

        init() {
            if (prefersReducedMotion()) return;

            const children = [...this.$el.children];
            const rect = this.$el.getBoundingClientRect();
            const isInViewport =
                rect.top < window.innerHeight && rect.bottom > 0;

            if (!isInViewport) {
                children.forEach((child) => {
                    child.style.opacity = "0";
                    child.style.transform = "translateY(50px)";
                });
            }

            inView(
                this.$el,
                () => {
                    if (this.ready) return;
                    this.ready = true;

                    this.lastFrom = this.$el.dataset.staggerFrom ?? null;
                    this.lastKey = this.$el.dataset.staggerKey ?? null;
                    this.animateChildren([...this.$el.children], "initial");
                },
                { amount: 0.15 },
            );

            this.observer = new MutationObserver(() => {
                if (!this.ready) return;

                const items = [...this.$el.children];
                if (items.length === 0) return;

                const key = this.$el.dataset.staggerKey ?? null;

                if (key !== null && key === this.lastKey) {
                    items.forEach((child) => {
                        child.style.opacity = "";
                        child.style.transform = "";
                    });

                    return;
                }

                this.lastKey = key;

                items.forEach((child) => {
                    child.style.opacity = "0";
                    child.style.transform = "translateY(20px)";
                });

                this.animateChildren(items, "page");
            });
            this.observer.observe(this.$el, { childList: true });
        },

        destroy() {
            this.observer?.disconnect();
        },
    }));
});

const hasSliders = () =>
    document.querySelector(
        [
            ".gallery-slider",
            "[data-gallery]",
            "[data-featured-articles]",
            "[data-category-slider]",
        ].join(","),
    );

if (hasSliders()) {
    import("./sliders").then(
        ({
            initAboutSlider,
            initProductGalleries,
            initHomeArticleSlider,
            initFeaturedArticlesSlider,
            initCategorySlider,
        }) => {
            const run = () => {
                initAboutSlider();
                initProductGalleries();
                initHomeArticleSlider();
                initFeaturedArticlesSlider();
            };

            const initAll = () => {
                run();
                initCategorySlider();
            };

            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", initAll);
            } else {
                initAll();
            }

            let categorySliderIndex = null;

            const setupCategorySliderHook = () => {
                if (window.Livewire?.hook) {
                    window.Livewire.hook("morph.updating", ({ component }) => {
                        if (
                            component.el?.querySelector(
                                "[data-category-slider]",
                            )
                        ) {
                            const swiperEl = component.el.querySelector(
                                ".category-slider-swiper",
                            );
                            if (swiperEl?.swiper) {
                                categorySliderIndex = swiperEl.swiper.realIndex;
                            }
                        }
                    });

                    window.Livewire.hook("morph.updated", ({ component }) => {
                        if (
                            component.el?.querySelector(
                                "[data-category-slider]",
                            )
                        ) {
                            initCategorySlider();
                            const swiperEl = component.el.querySelector(
                                ".category-slider-swiper",
                            );
                            if (
                                swiperEl?.swiper &&
                                categorySliderIndex !== null
                            ) {
                                swiperEl.swiper.slideTo(categorySliderIndex, 0);
                            }
                        }
                    });
                } else {
                    setTimeout(setupCategorySliderHook, 50);
                }
            };

            setupCategorySliderHook();
        },
    );
}
