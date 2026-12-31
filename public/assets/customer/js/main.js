(function () {
    "use strict";

    document.documentElement.classList.add("js");

    const qs = (selector, root = document) => root.querySelector(selector);
    const qsa = (selector, root = document) => Array.from(root.querySelectorAll(selector));
    const getBootstrapInstance = (Component, element) => {
        if (typeof Component !== "function") return null;

        if (typeof Component.getOrCreateInstance === "function") {
            return Component.getOrCreateInstance(element);
        }

        return Component.getInstance?.(element) || new Component(element);
    };

    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    const applyImageFallback = (image) => {
        if (!image || image.dataset.fallbackApplied === "1") return;

        const fallback = image.getAttribute("data-image-fallback");

        if (!fallback) return;

        image.dataset.fallbackApplied = "1";
        image.removeAttribute("srcset");
        image.removeAttribute("sizes");
        image.src = fallback;
    };

    document.addEventListener("error", (event) => {
        if (event.target instanceof HTMLImageElement) {
            applyImageFallback(event.target);
        }
    }, true);

    const QuinUI = {
        setTheme(themeName) {
            if (!themeName) return;

            document.body.setAttribute("data-qs-theme", themeName);
            localStorage.setItem("quin_theme", themeName);

            qsa("[data-qs-theme]:not(body)").forEach((button) => {
                button.classList.toggle("active", button.getAttribute("data-qs-theme") === themeName);
            });
        },

        formatRupiah(value) {
            const numberValue = Number(value || 0);

            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                maximumFractionDigits: 0
            }).format(numberValue);
        },

        scrollTop() {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? "auto" : "smooth"
            });
        }
    };

    window.QuinUI = QuinUI;

    document.addEventListener("DOMContentLoaded", function () {
        const navbar = qs(".brand-navbar");
        const backToTop = qs(".back-to-top");
        const year = qs("#currentYear");
        const sessionToast = qs("#sessionToast");

        if (year) {
            year.textContent = new Date().getFullYear();
        }

        qsa("img[data-image-fallback]").forEach((image) => {
            if (image.complete && image.naturalWidth === 0) {
                applyImageFallback(image);
            }
        });

        const heroBannerTrack = qs(".qs-hero-banner-track");

        if (heroBannerTrack) {
            const heroSlides = qsa(".qs-hero-banner-slide", heroBannerTrack);
            const heroMotionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
            const heroInterval = 5500;
            let heroIndex = 0;
            let heroTimer = null;

            const syncHeroMotion = () => {
                heroBannerTrack.classList.toggle("is-reduced", heroMotionQuery.matches);
            };

            const setHeroPosition = (index, animate) => {
                if (!animate) {
                    heroBannerTrack.classList.add("is-resetting");
                }

                heroBannerTrack.style.transform = `translate3d(-${index * 100}%, 0, 0)`;
                heroIndex = index;

                if (!animate) {
                    void heroBannerTrack.offsetWidth;
                    heroBannerTrack.classList.remove("is-resetting");
                }
            };

            const advanceHeroSlide = () => {
                if (heroIndex >= heroSlides.length - 1) {
                    setHeroPosition(0, false);
                    window.requestAnimationFrame(() => {
                        window.requestAnimationFrame(() => setHeroPosition(1, true));
                    });
                    return;
                }

                setHeroPosition(heroIndex + 1, true);
            };

            const startHeroRotation = () => {
                if (heroTimer !== null || document.hidden) return;
                heroTimer = window.setInterval(advanceHeroSlide, heroInterval);
            };

            const stopHeroRotation = () => {
                if (heroTimer === null) return;
                window.clearInterval(heroTimer);
                heroTimer = null;
            };

            if (heroSlides.length > 1) {
                heroSlides.forEach((slide) => {
                    const image = qs("img", slide);
                    if (!image) return;
                    image.loading = "eager";
                    if (typeof image.decode === "function") {
                        image.decode().catch(() => {});
                    }
                });

                heroBannerTrack.classList.add("is-managed");
                syncHeroMotion();
                setHeroPosition(0, false);

                if (typeof heroMotionQuery.addEventListener === "function") {
                    heroMotionQuery.addEventListener("change", syncHeroMotion);
                } else if (typeof heroMotionQuery.addListener === "function") {
                    heroMotionQuery.addListener(syncHeroMotion);
                }

                document.addEventListener("visibilitychange", () => {
                    if (document.hidden) {
                        stopHeroRotation();
                    } else {
                        startHeroRotation();
                    }
                });

                startHeroRotation();
            }
        }

        document.addEventListener("click", (event) => {
            const link = event.target.closest("[data-history-back]");

            if (
                link &&
                document.referrer &&
                document.referrer.indexOf(location.origin) === 0 &&
                window.history.length > 1
            ) {
                event.preventDefault();
                window.history.back();
            }
        });

        function handleScrollState() {
            const isScrolled = window.scrollY > 24;

            if (navbar) {
                navbar.classList.toggle("is-scrolled", isScrolled);
                navbar.classList.toggle("shadow-sm", isScrolled);
            }

            if (backToTop) {
                if (window.scrollY > 320) {
                    backToTop.style.display = "inline-flex";
                } else {
                    backToTop.style.display = "none";
                }
            }
        }

        handleScrollState();
        window.addEventListener("scroll", handleScrollState, { passive: true });

        if (backToTop) {
            backToTop.addEventListener("click", function (event) {
                event.preventDefault();
                QuinUI.scrollTop();
            });
        }

        qsa("[data-qs-theme]:not(body)").forEach((button) => {
            button.addEventListener("click", function () {
                QuinUI.setTheme(this.getAttribute("data-qs-theme"));
            });
        });

        qsa("[data-copy]").forEach((button) => {
            button.addEventListener("click", async function () {
                const text = this.getAttribute("data-copy");

                if (!text) return;

                try {
                    await navigator.clipboard.writeText(text);

                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fa fa-check me-2"></i>Tersalin';
                    this.classList.add("btn-success");

                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.classList.remove("btn-success");
                    }, 1300);
                } catch (error) {
                    console.warn("Gagal menyalin teks:", error);
                }
            });
        });

        qsa('a[href^="#"]').forEach((link) => {
            link.addEventListener("click", function (event) {
                const targetId = this.getAttribute("href");

                if (
                    !targetId ||
                    targetId === "#" ||
                    this.hasAttribute("data-bs-toggle") ||
                    this.hasAttribute("data-bs-target")
                ) {
                    return;
                }

                const target = qs(targetId);
                if (!target) return;

                event.preventDefault();
                target.scrollIntoView({
                    behavior: prefersReducedMotion ? "auto" : "smooth",
                    block: "start"
                });
            });
        });

        qsa(".navbar-collapse .nav-link:not(.dropdown-toggle), .navbar-collapse .dropdown-item").forEach((link) => {
            link.addEventListener("click", function () {
                const navbarCollapse = qs("#navbarCollapse");

                if (navbarCollapse && navbarCollapse.classList.contains("show") && window.bootstrap) {
                    getBootstrapInstance(bootstrap.Collapse, navbarCollapse)?.hide();
                }
            });
        });

        const hoverDropdown = qs(".brand-navbar .qs-nav-dropdown");
        if (hoverDropdown && window.bootstrap?.Dropdown) {
            const hoverToggle = qs('[data-bs-toggle="dropdown"]', hoverDropdown);
            const canHover = () =>
                window.matchMedia("(hover: hover) and (pointer: fine)").matches && window.innerWidth >= 1200;

            if (hoverToggle) {
                const dropdown = getBootstrapInstance(bootstrap.Dropdown, hoverToggle);

                if (dropdown) {
                    let closeTimer = null;

                    const openDropdown = function () {
                        if (!canHover()) return;

                        window.clearTimeout(closeTimer);
                        dropdown.show();
                    };

                    const closeDropdown = function () {
                        if (!canHover()) return;

                        window.clearTimeout(closeTimer);
                        closeTimer = window.setTimeout(function () {
                            dropdown.hide();
                        }, 160);
                    };

                    hoverDropdown.addEventListener("mouseenter", openDropdown);
                    hoverDropdown.addEventListener("mouseleave", closeDropdown);
                    hoverDropdown.addEventListener("focusin", openDropdown);
                    hoverDropdown.addEventListener("focusout", function (event) {
                        if (!hoverDropdown.contains(event.relatedTarget)) {
                            closeDropdown();
                        }
                    });

                    document.addEventListener("keydown", function (event) {
                        if (event.key === "Escape") {
                            dropdown.hide();
                        }
                    });
                }
            }
        }

        const navbarCollapse = qs("#navbarCollapse");
        if (navbar && navbarCollapse && window.bootstrap?.Collapse) {
            navbarCollapse.addEventListener("show.bs.collapse", function () {
                navbar.classList.add("is-open");
            });
            navbarCollapse.addEventListener("hidden.bs.collapse", function () {
                navbar.classList.remove("is-open");
            });
        }

        qsa(".pagination .page-item").forEach((item) => {
            const link = qs(".page-link", item);

            if (!link) return;

            if (item.classList.contains("active")) {
                link.setAttribute("aria-current", "page");
            }

            if (item.classList.contains("disabled")) {
                link.setAttribute("aria-disabled", "true");
            }
        });

        qsa("form").forEach((form) => {
            form.addEventListener("submit", function () {
                const submitButton = form.querySelector('button[type="submit"]');

                if (!submitButton || submitButton.classList.contains("no-loading")) {
                    return;
                }

                submitButton.classList.add("is-loading");
                submitButton.disabled = true;

                if (!submitButton.dataset.originalText) {
                    submitButton.dataset.originalText = submitButton.innerHTML;
                }

                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
            });
        });

        const counterElements = qsa("[data-count-to]");
        const runCounters = function () {
            counterElements.forEach((counter) => {
                const target = parseInt(counter.getAttribute("data-count-to"), 10) || 0;
                const duration = parseInt(counter.getAttribute("data-duration"), 10) || 900;

                if (prefersReducedMotion) {
                    counter.textContent = target.toLocaleString("id-ID");
                    return;
                }

                const startTime = performance.now();
                let lastValue = -1;

                function updateCounter(currentTime) {
                    const progress = Math.min((currentTime - startTime) / duration, 1);
                    const currentValue = Math.floor(progress * target);

                    if (currentValue !== lastValue) {
                        counter.textContent = currentValue.toLocaleString("id-ID");
                        lastValue = currentValue;
                    }

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    }
                }

                requestAnimationFrame(updateCounter);
            });
        };

        if (counterElements.length) {
            const scheduleCounters = function () {
                if ("requestIdleCallback" in window) {
                    window.requestIdleCallback(runCounters, { timeout: 800 });
                } else {
                    window.setTimeout(runCounters, 150);
                }
            };

            if (document.readyState === "complete") {
                scheduleCounters();
            } else {
                window.addEventListener("load", scheduleCounters, { once: true });
            }
        }

        qsa(".btn-plus, .btn-minus").forEach((button) => {
            button.addEventListener("click", function () {
                const wrapper = this.closest(".quantity") || this.closest(".input-group") || this.parentElement;
                if (!wrapper) return;

                const input = wrapper.querySelector('input[type="number"], input');

                if (!input) return;

                const min = parseFloat(input.getAttribute("min")) || 0;
                const max = parseFloat(input.getAttribute("max")) || Infinity;
                const step = parseFloat(input.getAttribute("step")) || 1;
                const oldValue = parseFloat(input.value) || 0;

                let newValue = oldValue;

                if (this.classList.contains("btn-plus")) {
                    newValue = Math.min(oldValue + step, max);
                }

                if (this.classList.contains("btn-minus")) {
                    newValue = Math.max(oldValue - step, min);
                }

                input.value = newValue;
                input.dispatchEvent(new Event("change", { bubbles: true }));
            });
        });

        if ("IntersectionObserver" in window) {
            const revealObserver = new IntersectionObserver(
                function (entries) {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("is-visible");
                            revealObserver.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.12,
                    rootMargin: "0px 0px -40px 0px"
                }
            );

            qsa(".qs-reveal, [data-reveal], .qs-stagger").forEach((element) => {
                revealObserver.observe(element);
            });
        } else {
            qsa(".qs-reveal, [data-reveal], .qs-stagger").forEach((element) => {
                element.classList.add("is-visible");
            });
        }

        qsa("[data-qs-map]").forEach(function (mapWrapper) {
            const facade = qs(".qs-map-facade", mapWrapper);

            if (!facade) return;

            facade.addEventListener("click", function () {
                const isStaticMobile = facade.classList.contains("qs-map-facade--static")
                    && window.matchMedia("(max-width: 991.98px)").matches;
                const mapLink = facade.getAttribute("data-map-link");

                if (isStaticMobile && mapLink) {
                    window.open(mapLink, "_blank", "noopener,noreferrer");
                    return;
                }

                const src = facade.getAttribute("data-map-src");
                if (!src) return;

                const iframe = document.createElement("iframe");
                iframe.src = src;
                iframe.title = facade.getAttribute("data-map-title") || "Peta lokasi";
                iframe.loading = "lazy";
                iframe.referrerPolicy = "no-referrer-when-downgrade";
                iframe.allowFullscreen = true;
                facade.replaceWith(iframe);
            });
        });

        if (window.bootstrap) {
            qsa(".toast").forEach((toastElement) => {
                if (toastElement.id === "sessionToast") {
                    getBootstrapInstance(bootstrap.Toast, toastElement)?.show();
                }
            });

            if (sessionToast) {
                getBootstrapInstance(bootstrap.Toast, sessionToast)?.show();
            }
        }
    });
})();
