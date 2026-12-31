(function () {
    "use strict";

    function applyImageFallback(image) {
        if (!image || image.dataset.fallbackApplied === "1") {
            return;
        }

        var fallback = image.getAttribute("data-image-fallback");

        if (!fallback) {
            return;
        }

        image.dataset.fallbackApplied = "1";
        image.removeAttribute("srcset");
        image.removeAttribute("sizes");
        image.src = fallback;
    }

    document.addEventListener("error", function (event) {
        if (event.target instanceof HTMLImageElement) {
            applyImageFallback(event.target);
        }
    }, true);

    // Muat ulang halaman admin bila dipulihkan dari back-forward cache
    // setelah logout/idle timeout agar data admin tidak tampil kembali.
    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    function bindImagePreview(inputId, previewId) {
        var input = document.getElementById(inputId);
        var preview = document.getElementById(previewId);

        if (!input || !preview) {
            return;
        }

        input.addEventListener("change", function () {
            var file = this.files && this.files[0];

            if (!file || !file.type || !file.type.startsWith("image/")) {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                preview.removeAttribute("srcset");
                preview.removeAttribute("sizes");
                preview.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    function initBundlePicker() {
        var search = document.getElementById("bundle-item-search");
        var rows = Array.from(document.querySelectorAll("[data-bundle-row]"));
        var selectedCount = document.getElementById("bundle-selected-count");
        var noResult = document.getElementById("bundle-pick-no-result");

        if (!rows.length && !search) {
            return;
        }

        function syncRow(row) {
            var checkbox = row.querySelector('input[type="checkbox"]');
            row.classList.toggle("is-selected", !!checkbox && checkbox.checked);
        }

        function syncCount() {
            if (!selectedCount) {
                return;
            }

            var total = rows.filter(function (row) {
                var checkbox = row.querySelector('input[type="checkbox"]');
                return checkbox && checkbox.checked;
            }).length;

            selectedCount.textContent = total;
        }

        rows.forEach(function (row) {
            var checkbox = row.querySelector('input[type="checkbox"]');

            if (!checkbox) {
                return;
            }

            checkbox.addEventListener("change", function () {
                syncRow(row);
                syncCount();
            });

            row.addEventListener("click", function (event) {
                if (event.target === checkbox || event.target.closest("label")) {
                    return;
                }

                if (event.target.closest('input[type="number"]')) {
                    return;
                }

                checkbox.checked = !checkbox.checked;
                syncRow(row);
                syncCount();
            });
        });

        syncCount();

        if (search) {
            search.addEventListener("input", function () {
                var keyword = this.value.trim().toLowerCase();
                var visible = 0;

                rows.forEach(function (row) {
                    var match = !keyword || (row.dataset.searchText || "").includes(keyword);
                    row.classList.toggle("is-hidden", !match);

                    if (match) {
                        visible += 1;
                    }
                });

                if (noResult) {
                    noResult.classList.toggle("d-none", visible > 0 || rows.length === 0);
                }
            });
        }
    }

    function initSettingsNav() {
        var links = Array.from(document.querySelectorAll("[data-settings-link]"));
        var sections = links
            .map(function (link) {
                return document.querySelector(link.getAttribute("href"));
            })
            .filter(Boolean);

        if (!links.length || !sections.length) {
            return;
        }

        function setActive(id) {
            links.forEach(function (link) {
                link.classList.toggle("is-active", link.getAttribute("href") === "#" + id);
            });
        }

        links.forEach(function (link) {
            link.addEventListener("click", function () {
                setActive(this.getAttribute("href").slice(1));
            });
        });

        if ("IntersectionObserver" in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        setActive(entry.target.id);
                    }
                });
            }, {
                rootMargin: "-20% 0px -65% 0px",
                threshold: 0
            });

            sections.forEach(function (section) {
                observer.observe(section);
            });
        }
    }

    function initAdminZoomLock() {
        // Kunci zoom halaman tabel katalog (Kategori, Jenis, Item, Paket
        // Bundling) pada mobile. Hanya gulir halaman/tabel yang diizinkan.
        if (!document.documentElement.classList.contains("admin-lock-zoom")) {
            return;
        }

        if (window.matchMedia && !window.matchMedia("(max-width: 767.98px)").matches) {
            return;
        }

        var preventZoom = function (event) {
            if (event.cancelable) {
                event.preventDefault();
            }
        };

        // Safari iOS: gesture pinch zoom.
        ["gesturestart", "gesturechange", "gestureend"].forEach(function (name) {
            document.addEventListener(name, preventZoom, { passive: false });
        });

        // Perangkat sentuh: blokir pinch dengan dua jari atau lebih.
        document.addEventListener("touchstart", function (event) {
            if (event.touches && event.touches.length > 1) {
                preventZoom(event);
            }
        }, { passive: false });

        document.addEventListener("touchmove", function (event) {
            if (event.touches && event.touches.length > 1) {
                preventZoom(event);
            }
        }, { passive: false });

        // Cegah zoom lewat trackpad/scroll + Ctrl pada viewport mobile.
        document.addEventListener("wheel", function (event) {
            if (event.ctrlKey) {
                preventZoom(event);
            }
        }, { passive: false });

        // Cegah double-tap zoom.
        document.addEventListener("dblclick", preventZoom, { passive: false });
    }

    function initAdminAccountMenu() {
        var toggle = document.getElementById("admin-account-toggle");
        var card = document.getElementById("admin-account-card");

        if (!toggle || !card || !window.matchMedia) {
            return;
        }

        var mobile = window.matchMedia("(max-width: 767.98px)");

        function setExpanded(expanded) {
            toggle.setAttribute("aria-expanded", expanded ? "true" : "false");
            card.hidden = !expanded;
        }

        function closeMenu() {
            if (!card.hidden || toggle.getAttribute("aria-expanded") === "true") {
                setExpanded(false);
            }
        }

        function syncViewport() {
            if (mobile.matches) {
                toggle.disabled = false;
                toggle.removeAttribute("aria-hidden");
                return;
            }

            closeMenu();
            toggle.disabled = true;
            toggle.setAttribute("aria-hidden", "true");
        }

        toggle.addEventListener("click", function (event) {
            if (!mobile.matches) {
                return;
            }

            event.stopPropagation();
            setExpanded(card.hidden);
        });

        document.addEventListener("click", function (event) {
            if (card.hidden || !mobile.matches) {
                return;
            }

            if (!event.target.closest || !event.target.closest(".admin-account-menu")) {
                closeMenu();
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key !== "Escape" || card.hidden) {
                return;
            }

            closeMenu();
            toggle.focus();
        });

        if (typeof mobile.addEventListener === "function") {
            mobile.addEventListener("change", syncViewport);
        } else if (typeof mobile.addListener === "function") {
            mobile.addListener(syncViewport);
        }

        syncViewport();
    }

    function initAdminUi() {
        initAdminZoomLock();
        initAdminAccountMenu();

        // Sidebar desktop tetap terkunci terbuka.
        (function () {
            var sidebar = document.getElementById("sidebar");
            if (!sidebar || !window.matchMedia) {
                return;
            }

            var desktop = window.matchMedia("(min-width: 1200px)");

            function lockSidebar() {
                if (!desktop.matches) {
                    return;
                }

                sidebar.classList.add("active");
                sidebar.classList.remove("inactive");

                var backdrop = document.querySelector(".sidebar-backdrop");
                if (backdrop) {
                    backdrop.remove();
                }
                document.body.style.overflowY = "";
            }

            lockSidebar();
            if (typeof desktop.addEventListener === "function") {
                desktop.addEventListener("change", lockSidebar);
            } else if (typeof desktop.addListener === "function") {
                desktop.addListener(lockSidebar);
            }

            sidebar.addEventListener("click", function (event) {
                if (desktop.matches && event.target.closest(".burger-btn")) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    lockSidebar();
                }
            }, true);
        })();

        // Jam topbar admin (WIB).
        (function () {
            var clock = document.querySelector(".admin-topbar-clock");
            if (!clock || typeof Intl === "undefined") {
                return;
            }

            var fullEl = clock.querySelector("[data-admin-clock-date-full]");
            var shortEl = clock.querySelector("[data-admin-clock-date-short]");
            var timeEl = clock.querySelector("[data-admin-clock-time]");
            if (!fullEl || !shortEl || !timeEl) {
                return;
            }

            var dateFull, dateShort, timeFormat;
            try {
                dateFull = new Intl.DateTimeFormat("id-ID", { timeZone: "Asia/Jakarta", weekday: "long", day: "numeric", month: "long" });
                dateShort = new Intl.DateTimeFormat("id-ID", { timeZone: "Asia/Jakarta", weekday: "short", day: "numeric", month: "short" });
                timeFormat = new Intl.DateTimeFormat("en-GB", { timeZone: "Asia/Jakarta", hour: "2-digit", minute: "2-digit", hourCycle: "h23" });
            } catch (error) {
                return;
            }

            function render() {
                var now = new Date();
                var hour = "";
                var minute = "";

                timeFormat.formatToParts(now).forEach(function (part) {
                    if (part.type === "hour") {
                        hour = part.value;
                    }
                    if (part.type === "minute") {
                        minute = part.value;
                    }
                });

                fullEl.textContent = dateFull.format(now);
                shortEl.textContent = dateShort.format(now);
                timeEl.textContent = hour + ":" + minute;
            }

            render();
            window.setInterval(render, 1000);
        })();

        // Lebar grafik sebaran kategori dashboard (menggantikan style inline).
        document.querySelectorAll("[data-bar-width]").forEach(function (bar) {
            bar.style.width = bar.getAttribute("data-bar-width");
        });

        // Konfirmasi aksi destruktif tanpa atribut onsubmit inline.
        document.addEventListener("submit", function (event) {
            var form = event.target;

            if (!(form instanceof HTMLFormElement)) {
                return;
            }

            var message = form.getAttribute("data-confirm");

            if (!message) {
                return;
            }

            if (!window.confirm(message)) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        }, true);

        // Tombol tampilkan/sembunyikan password admin.
        document.querySelectorAll(".toggle-password").forEach(function (button) {
            button.addEventListener("click", function () {
                var input = document.getElementById(this.dataset.target);

                if (!input) {
                    return;
                }

                var isHidden = input.type === "password";
                input.type = isHidden ? "text" : "password";
                this.innerHTML = '<i class="bi bi-eye' + (isHidden ? "-slash" : "") + '" aria-hidden="true"></i>';
                this.setAttribute("aria-label", isHidden ? "Sembunyikan password" : "Tampilkan password");
            });
        });

        // Foto yang gagal dimuat sebelum skrip berjalan.
        document.querySelectorAll("img[data-image-fallback]").forEach(function (image) {
            if (image.complete && image.naturalWidth === 0) {
                applyImageFallback(image);
            }
        });

        bindImagePreview("img", "item-image-preview");
        bindImagePreview("image", "bundle-image-preview");
        bindImagePreview("testimonial_image", "testimonial-image-preview");
        initBundlePicker();
        initSettingsNav();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAdminUi);
    } else {
        initAdminUi();
    }
})();
