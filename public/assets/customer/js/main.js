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

    const sanitizeSameOriginUrl = (value) => {
        if (typeof value !== "string" || value.trim() === "") return "";

        try {
            const parsed = new URL(value, window.location.href);

            if (parsed.origin !== window.location.origin) return "";

            return parsed.pathname + parsed.search + parsed.hash;
        } catch (error) {
            return "";
        }
    };

    const sanitizeImageUrl = (value) => {
        if (typeof value !== "string" || value.trim() === "") return "";

        try {
            const parsed = new URL(value, window.location.href);

            if (parsed.protocol !== "http:" && parsed.protocol !== "https:") return "";

            return parsed.href;
        } catch (error) {
            return "";
        }
    };

    const trackInquiryClick = (id, templateSelector, placeholder) => {
        const targetId = String(id ?? "").trim();

        if (!/^\d+$/.test(targetId)) return;

        const template = qs(templateSelector)?.getAttribute("content") || "";
        const token = qs('meta[name="csrf-token"]')?.getAttribute("content") || "";

        if (!template || !token) return;

        const url = template.replace(placeholder, encodeURIComponent(targetId));

        if (navigator.sendBeacon) {
            const payload = new FormData();

            payload.append("_token", token);

            if (navigator.sendBeacon(url, payload)) return;
        }

        fetch(url, {
            method: "POST",
            credentials: "same-origin",
            keepalive: true,
            headers: {
                "X-CSRF-TOKEN": token,
                "Accept": "application/json"
            }
        }).catch(() => {});
    };

    const trackItemInquiryClick = (itemId) => {
        trackInquiryClick(itemId, 'meta[name="item-inquiry-click-url"]', "__ITEM__");
    };

    const trackBundleInquiryClick = (bundleId) => {
        trackInquiryClick(bundleId, 'meta[name="bundle-inquiry-click-url"]', "__BUNDLE__");
    };

    document.addEventListener("click", (event) => {
        if (!(event.target instanceof Element)) return;

        const inquiryLink = event.target.closest("[data-item-inquiry]");

        if (inquiryLink) {
            trackItemInquiryClick(inquiryLink.getAttribute("data-item-inquiry"));
            return;
        }

        const bundleInquiryLink = event.target.closest("[data-bundle-inquiry]");

        if (!bundleInquiryLink) return;

        trackBundleInquiryClick(bundleInquiryLink.getAttribute("data-bundle-inquiry"));
    });

    const formatPickRupiah = (value) => "Rp" + Math.round(Number(value) || 0).toLocaleString("id-ID");

    const initPickList = () => {
        const root = qs("[data-pick-root]");

        if (!root) return;

        const maxItems = 40;
        const maxQty = 99;
        const storageKey = root.getAttribute("data-pick-storage") || "quin_pick_list_v1";
        const waNumber = (root.getAttribute("data-pick-wa") || "").replace(/\D+/g, "");
        const contactName = root.getAttribute("data-pick-contact") || "Admin";
        const fab = qs("[data-pick-open]", root);
        const panel = qs(".qs-pick-panel", root);
        const backdrop = qs(".qs-pick-backdrop", root);
        const list = qs("[data-pick-items]", root);
        const emptyState = qs("[data-pick-empty]", root);
        const foot = qs("[data-pick-foot]", root);
        const totalEl = qs("[data-pick-total]", root);
        const sendLink = qs("[data-pick-send]", root);
        const note = qs("[data-pick-note]", root);
        const clearButton = qs("[data-pick-clear]", root);
        const toast = qs("[data-pick-toast]", root);
        const countEls = qsa("[data-pick-count]");

        function loadPickItems() {
            try {
                const raw = window.localStorage.getItem(storageKey);

                if (!raw) return [];

                const parsed = JSON.parse(raw);

                if (!Array.isArray(parsed)) return [];

                return parsed
                    .filter((entry) => entry
                        && typeof entry === "object"
                        && typeof entry.id === "string"
                        && entry.id !== ""
                        && typeof entry.name === "string"
                        && entry.name.trim() !== "")
                    .slice(0, maxItems)
                    .map((entry) => ({
                        id: entry.id.slice(0, 80),
                        type: entry.type === "bundle" ? "bundle" : "item",
                        name: entry.name.trim().slice(0, 140),
                        price: Math.max(0, Number(entry.price) || 0),
                        unit: typeof entry.unit === "string" ? entry.unit.trim().slice(0, 60) : "",
                        url: sanitizeSameOriginUrl(entry.url),
                        image: sanitizeImageUrl(entry.image),
                        meta: typeof entry.meta === "string" ? entry.meta.trim().slice(0, 80) : "",
                        qty: Math.min(maxQty, Math.max(1, Math.round(Number(entry.qty) || 1)))
                    }));
            } catch (error) {
                return [];
            }
        }

        let items = loadPickItems();
        let toastTimer = null;
        let lastFocus = null;

        const savePickItems = () => {
            try {
                window.localStorage.setItem(storageKey, JSON.stringify(items));
            } catch (error) {
                // localStorage bisa diblokir (mode privat); daftar tetap berfungsi selama sesi.
            }
        };

        const totalQuantity = () => items.reduce((sum, entry) => sum + entry.qty, 0);
        const totalPrice = () => items.reduce((sum, entry) => sum + entry.price * entry.qty, 0);

        const buildMessage = () => {
            const lines = [`Halo ${contactName}, saya ingin menanyakan ketersediaan pilihan berikut:`, ""];

            items.forEach((entry, index) => {
                const kind = entry.type === "bundle" ? "Paket" : "Item";
                const price = formatPickRupiah(entry.price) + (entry.unit ? " " + entry.unit : "");

                lines.push(`${index + 1}. ${entry.name} (${kind}) x${entry.qty}`);
                lines.push(`   Harga : ${price}`);

                if (entry.meta) {
                    lines.push(`   Kategori : ${entry.meta}`);
                }

                if (entry.url) {
                    lines.push(`   Link : ${window.location.origin + entry.url}`);
                }
            });

            lines.push("");
            lines.push(`Total perkiraan: ${formatPickRupiah(totalPrice())} (dikonfirmasi admin)`);
            lines.push("");
            lines.push("Terima kasih.");

            return lines.join("\n");
        };

        const syncButtons = () => {
            const byId = new Map(items.map((entry) => [entry.id, entry]));

            qsa("[data-pick-add]").forEach((button) => {
                const entry = byId.get(button.getAttribute("data-pick-id"));
                const added = Boolean(entry);
                const label = qs("[data-pick-add-label]", button);
                const icon = qs("i.fa", button) || qs("i", button);

                if (!button.dataset.pickLabelBase) {
                    button.dataset.pickLabelBase = label ? label.textContent.trim() : "";
                }

                button.classList.toggle("is-added", added);

                if (label) {
                    label.textContent = added
                        ? "Ada di daftar" + (entry.qty > 1 ? ` · ${entry.qty}` : "")
                        : button.dataset.pickLabelBase;
                }

                if (icon) {
                    icon.classList.toggle("fa-bag-shopping", !added);
                    icon.classList.toggle("fa-check", added);
                }
            });
        };

        const createPickRow = (entry) => {
            const li = document.createElement("li");

            li.className = "qs-pick-item";
            li.setAttribute("data-pick-item", entry.id);

            if (entry.image) {
                const thumb = document.createElement("img");
                thumb.className = "qs-pick-thumb";
                thumb.src = entry.image;
                thumb.alt = "";
                thumb.width = 64;
                thumb.height = 64;
                thumb.loading = "lazy";
                thumb.decoding = "async";
                li.appendChild(thumb);
            } else {
                const placeholder = document.createElement("span");
                const placeholderIcon = document.createElement("i");

                placeholder.className = "qs-pick-thumb is-placeholder";
                placeholder.setAttribute("aria-hidden", "true");
                placeholderIcon.className = entry.type === "bundle" ? "fa fa-gift" : "fa fa-bag-shopping";
                placeholder.appendChild(placeholderIcon);
                li.appendChild(placeholder);
            }

            const info = document.createElement("div");
            const nameEl = document.createElement(entry.url ? "a" : "span");

            info.className = "qs-pick-info";
            nameEl.className = "qs-pick-name";
            nameEl.textContent = entry.name;

            if (entry.url) {
                nameEl.setAttribute("href", entry.url);
            }

            info.appendChild(nameEl);

            if (entry.meta) {
                const metaEl = document.createElement("span");
                metaEl.className = "qs-pick-meta";
                metaEl.textContent = entry.meta;
                info.appendChild(metaEl);
            }

            const priceEl = document.createElement("span");
            priceEl.className = "qs-pick-price";
            priceEl.textContent = formatPickRupiah(entry.price);

            if (entry.unit) {
                const unitEl = document.createElement("small");
                unitEl.textContent = " " + entry.unit;
                priceEl.appendChild(unitEl);
            }

            info.appendChild(priceEl);
            li.appendChild(info);

            const qty = document.createElement("div");
            const dec = document.createElement("button");
            const qtyValue = document.createElement("span");
            const inc = document.createElement("button");

            qty.className = "qs-pick-qty";
            dec.type = "button";
            dec.className = "qs-pick-qty-btn";
            dec.setAttribute("data-pick-dec", "");
            dec.setAttribute("aria-label", `Kurangi jumlah ${entry.name}`);
            dec.textContent = "−";
            qtyValue.className = "qs-pick-qty-value";
            qtyValue.textContent = String(entry.qty);
            inc.type = "button";
            inc.className = "qs-pick-qty-btn";
            inc.setAttribute("data-pick-inc", "");
            inc.setAttribute("aria-label", `Tambah jumlah ${entry.name}`);
            inc.textContent = "+";
            qty.append(dec, qtyValue, inc);
            li.appendChild(qty);

            const remove = document.createElement("button");
            const removeIcon = document.createElement("i");

            remove.type = "button";
            remove.className = "qs-pick-remove";
            remove.setAttribute("data-pick-remove", "");
            remove.setAttribute("aria-label", `Hapus ${entry.name} dari daftar`);
            removeIcon.className = "fa fa-trash";
            removeIcon.setAttribute("aria-hidden", "true");
            remove.appendChild(removeIcon);
            li.appendChild(remove);

            return li;
        };

        const renderPickList = () => {
            const count = totalQuantity();
            const hasItems = items.length > 0;

            countEls.forEach((el) => {
                el.textContent = String(count);
            });

            root.classList.toggle("has-items", count > 0);

            if (fab) {
                fab.setAttribute("aria-label", count > 0 ? `Buka daftar pilihan (${count} item)` : "Buka daftar pilihan");
            }

            if (list) {
                list.textContent = "";
                list.hidden = !hasItems;

                if (hasItems) {
                    const fragment = document.createDocumentFragment();

                    items.forEach((entry) => fragment.appendChild(createPickRow(entry)));
                    list.appendChild(fragment);
                }
            }

            if (emptyState) emptyState.hidden = hasItems;
            if (foot) foot.hidden = !hasItems;

            if (totalEl) {
                totalEl.textContent = formatPickRupiah(totalPrice());
            }

            if (sendLink) {
                if (waNumber) {
                    sendLink.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(buildMessage())}`;
                    sendLink.classList.remove("is-disabled");
                    sendLink.removeAttribute("aria-disabled");
                    sendLink.removeAttribute("tabindex");
                } else {
                    sendLink.href = "#";
                    sendLink.classList.add("is-disabled");
                    sendLink.setAttribute("aria-disabled", "true");
                    sendLink.setAttribute("tabindex", "-1");
                }
            }

            if (note) note.hidden = Boolean(waNumber);
            if (clearButton) clearButton.hidden = !hasItems;
        };

        const panelIsOpen = () => Boolean(panel && root.classList.contains("is-open"));

        const openPanel = () => {
            if (!panel || !backdrop) return;

            lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            panel.hidden = false;
            backdrop.hidden = false;
            root.classList.add("is-open");
            document.body.classList.add("qs-pick-open");

            if (fab) fab.setAttribute("aria-expanded", "true");

            void panel.offsetWidth;
            panel.classList.add("is-visible");

            const focusTarget = qs(".qs-pick-close", panel) || panel;
            focusTarget.focus({ preventScroll: true });
        };

        const closePanel = (restoreFocus = true) => {
            if (!panel || !backdrop || !panelIsOpen()) return;

            panel.classList.remove("is-visible");
            root.classList.remove("is-open");
            document.body.classList.remove("qs-pick-open");

            if (fab) fab.setAttribute("aria-expanded", "false");

            window.setTimeout(() => {
                if (!root.classList.contains("is-open")) {
                    panel.hidden = true;
                    backdrop.hidden = true;
                }
            }, prefersReducedMotion ? 0 : 240);

            if (restoreFocus && lastFocus && typeof lastFocus.focus === "function") {
                lastFocus.focus({ preventScroll: true });
            }

            lastFocus = null;
        };

        const showPickToast = (message) => {
            if (!toast) return;

            toast.textContent = message;
            toast.hidden = false;
            toast.classList.add("is-visible");
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(() => {
                toast.classList.remove("is-visible");
                window.setTimeout(() => {
                    toast.hidden = true;
                }, prefersReducedMotion ? 0 : 220);
            }, 2200);
        };

        const addFromButton = (button) => {
            const id = button.getAttribute("data-pick-id") || "";

            if (!id) return;

            const existing = items.find((entry) => entry.id === id);

            if (existing) {
                renderPickList();
                openPanel();
                const row = qsa("[data-pick-item]", list || root)
                    .find((element) => element.getAttribute("data-pick-item") === id);

                if (row) {
                    row.classList.add("is-highlight");
                    row.scrollIntoView({ block: "nearest", behavior: prefersReducedMotion ? "auto" : "smooth" });
                    window.setTimeout(() => row.classList.remove("is-highlight"), 1400);
                }

                return;
            }

            if (items.length >= maxItems) {
                showPickToast(`Daftar pilihan maksimal ${maxItems} item.`);
                return;
            }

            const entry = {
                id: id.slice(0, 80),
                type: button.getAttribute("data-pick-type") === "bundle" ? "bundle" : "item",
                name: (button.getAttribute("data-pick-name") || "").trim().slice(0, 140),
                price: Math.max(0, Number(button.getAttribute("data-pick-price")) || 0),
                unit: (button.getAttribute("data-pick-unit") || "").trim().slice(0, 60),
                url: sanitizeSameOriginUrl(button.getAttribute("data-pick-url") || ""),
                image: sanitizeImageUrl(button.getAttribute("data-pick-image") || ""),
                meta: (button.getAttribute("data-pick-meta") || "").trim().slice(0, 80),
                qty: 1
            };

            if (!entry.name) return;

            items.push(entry);
            savePickItems();
            renderPickList();
            syncButtons();
            showPickToast(`${entry.name} ditambahkan ke daftar pilihan.`);

            if (fab) {
                fab.classList.remove("is-bump");
                void fab.offsetWidth;
                fab.classList.add("is-bump");
            }
        };

        const updateQuantity = (id, delta) => {
            const index = items.findIndex((entry) => entry.id === id);

            if (index < 0) return;

            const nextQty = items[index].qty + delta;

            if (nextQty < 1) {
                items.splice(index, 1);
            } else {
                items[index].qty = Math.min(maxQty, nextQty);
            }

            savePickItems();
            renderPickList();
            syncButtons();
        };

        const removePickItem = (id) => {
            const index = items.findIndex((entry) => entry.id === id);

            if (index < 0) return;

            items.splice(index, 1);
            savePickItems();
            renderPickList();
            syncButtons();
        };

        document.addEventListener("click", (event) => {
            if (!(event.target instanceof Element)) return;

            const addButton = event.target.closest("[data-pick-add]");

            if (addButton) {
                event.preventDefault();
                addFromButton(addButton);
                return;
            }

            if (event.target.closest("[data-pick-open]")) {
                event.preventDefault();
                renderPickList();
                openPanel();
                return;
            }

            if (event.target.closest("[data-pick-close]")) {
                event.preventDefault();
                closePanel();
                return;
            }

            if (event.target.closest("[data-pick-clear]")) {
                event.preventDefault();
                items = [];
                savePickItems();
                renderPickList();
                syncButtons();
                showPickToast("Daftar pilihan dikosongkan.");
                return;
            }

            if (event.target.closest("[data-pick-send]")) {
                if (sendLink && !sendLink.classList.contains("is-disabled")) {
                    items.forEach((entry) => {
                        if (entry.type !== "item") return;

                        const match = /^item-(\d+)$/.exec(entry.id);

                        if (match) {
                            trackItemInquiryClick(match[1]);
                        }
                    });
                }

                return;
            }

            const row = event.target.closest("[data-pick-item]");

            if (!row || !list || !list.contains(row)) return;

            const id = row.getAttribute("data-pick-item") || "";

            if (event.target.closest("[data-pick-inc]")) {
                event.preventDefault();
                updateQuantity(id, 1);
            } else if (event.target.closest("[data-pick-dec]")) {
                event.preventDefault();
                updateQuantity(id, -1);
            } else if (event.target.closest("[data-pick-remove]")) {
                event.preventDefault();
                removePickItem(id);
            }
        });

        document.addEventListener("keydown", (event) => {
            if (!panelIsOpen()) return;

            if (event.key === "Escape") {
                event.preventDefault();
                closePanel();
                return;
            }

            if (event.key !== "Tab" || !panel) return;

            const focusable = qsa("a[href], button:not([disabled]), [tabindex]:not([tabindex='-1'])", panel)
                .filter((el) => !el.hidden && el.offsetParent !== null);

            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        window.addEventListener("storage", (event) => {
            if (event.key !== storageKey) return;

            items = loadPickItems();
            renderPickList();
            syncButtons();
        });

        renderPickList();
        syncButtons();
    };

    const initTestimonialForm = () => {
        const forms = qsa("[data-testimonial-form]");

        if (!forms.length) return;

        forms.forEach((form) => {
            const textarea = qs("[data-testimonial-quote]", form);
            const counter = qs("[data-testimonial-count]", form);
            const imageInput = qs("[data-testimonial-image]", form);
            const previewWrap = qs("[data-testimonial-preview]", form);
            const previewImage = qs("[data-testimonial-preview-image]", form);

            if (textarea && counter) {
                const syncCount = () => {
                    counter.textContent = String(textarea.value.length);
                };

                textarea.addEventListener("input", syncCount);
                syncCount();
            }

            if (imageInput && previewWrap && previewImage) {
                imageInput.addEventListener("change", () => {
                    const file = imageInput.files && imageInput.files[0];

                    if (!file || !file.type || !file.type.startsWith("image/")) {
                        previewWrap.hidden = true;
                        previewImage.removeAttribute("src");
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = (event) => {
                        if (typeof event.target?.result === "string") {
                            previewImage.src = event.target.result;
                            previewWrap.hidden = false;
                        }
                    };

                    reader.readAsDataURL(file);
                });
            }
        });
    };

    const initTestimonialMarquee = () => {
        const marquees = qsa("[data-testimonial-marquee]");

        if (!marquees.length) return;

        const speed = 72;

        marquees.forEach((marquee) => {
            const track = qs("[data-testimonial-track]", marquee);
            const originalGroup = track ? qs(".qs-testimonial-group:not([data-testimonial-clone])", track) : null;

            if (!track || !originalGroup) return;

            const makeClone = () => {
                const clone = originalGroup.cloneNode(true);

                clone.setAttribute("data-testimonial-clone", "");
                clone.setAttribute("aria-hidden", "true");
                qsa("button, a, input, select, textarea, [tabindex]", clone).forEach((el) => {
                    el.setAttribute("tabindex", "-1");
                });

                return clone;
            };

            const layout = () => {
                qsa(".qs-testimonial-group[data-testimonial-clone]", track).forEach((group) => group.remove());
                track.style.removeProperty("--qs-testimonial-marquee-duration");

                const viewport = marquee.clientWidth;
                const groupWidth = originalGroup.getBoundingClientRect().width;

                if (!viewport || !groupWidth) return;

                const minHalfWidth = viewport + 24;
                let totalGroups = 1;

                // Jumlah grup dibuat genap agar translasi -50% tersambung mulus.
                while (
                    totalGroups < 2 ||
                    totalGroups % 2 !== 0 ||
                    (totalGroups / 2) * groupWidth < minHalfWidth
                ) {
                    track.appendChild(makeClone());
                    totalGroups += 1;

                    if (totalGroups >= 40) break;
                }

                const duration = ((totalGroups / 2) * groupWidth) / speed;

                track.style.setProperty("--qs-testimonial-marquee-duration", `${duration.toFixed(2)}s`);
            };

            let resizeTimer = null;
            const scheduleLayout = () => {
                window.clearTimeout(resizeTimer);
                resizeTimer = window.setTimeout(layout, 150);
            };

            if ("ResizeObserver" in window) {
                let lastWidth = 0;
                const observer = new ResizeObserver((entries) => {
                    const width = Math.round(entries[0].contentRect.width);

                    if (width === lastWidth) return;

                    lastWidth = width;
                    scheduleLayout();
                });

                observer.observe(marquee);
            } else {
                window.addEventListener("resize", scheduleLayout);
            }

            layout();
        });
    };

    const initLightbox = () => {
        const lightbox = qs("[data-lightbox]");

        if (!lightbox) return;

        const image = qs("[data-lightbox-image]", lightbox);
        const nameEl = qs("[data-lightbox-name]", lightbox);
        const eventEl = qs("[data-lightbox-event]", lightbox);
        const dateEl = qs("[data-lightbox-date]", lightbox);
        const quoteEl = qs("[data-lightbox-quote]", lightbox);
        const closeBtn = qs(".qs-lightbox-close", lightbox);
        const prevBtn = qs("[data-lightbox-prev]", lightbox);
        const nextBtn = qs("[data-lightbox-next]", lightbox);
        let triggers = [];
        let currentIndex = -1;
        let lastFocus = null;

        const collectTriggers = () => qsa("[data-gallery-open]").filter(
            (el) => !lightbox.contains(el) && !el.closest("[data-testimonial-clone]")
        );

        const resolveTrigger = (trigger) => {
            const cloneGroup = trigger.closest("[data-testimonial-clone]");

            if (!cloneGroup || !cloneGroup.parentElement) return trigger;

            const originalGroup = qs(".qs-testimonial-group:not([data-testimonial-clone])", cloneGroup.parentElement);

            if (!originalGroup) return trigger;

            const position = qsa("[data-gallery-open]", cloneGroup).indexOf(trigger);
            const originalButtons = qsa("[data-gallery-open]", originalGroup);

            return position >= 0 && originalButtons[position] ? originalButtons[position] : trigger;
        };

        const showSlide = (index) => {
            if (!triggers.length || !image) return;

            currentIndex = (index + triggers.length) % triggers.length;

            const trigger = triggers[currentIndex];
            const src = sanitizeImageUrl(trigger.getAttribute("data-gallery-src") || "");
            const srcset = trigger.getAttribute("data-gallery-srcset") || "";
            const name = trigger.getAttribute("data-gallery-name") || "";
            const eventLabel = trigger.getAttribute("data-gallery-event") || "";
            const dateLabel = trigger.getAttribute("data-gallery-date") || "";
            const dateIso = trigger.getAttribute("data-gallery-date-iso") || "";
            const quote = trigger.getAttribute("data-gallery-quote") || "";

            if (src) image.src = src;

            if (srcset) {
                image.srcset = srcset;
                image.sizes = "(max-width: 991.98px) 94vw, 860px";
            } else {
                image.removeAttribute("srcset");
                image.removeAttribute("sizes");
            }

            image.alt = name ? `Foto ${name}${eventLabel ? " — " + eventLabel : ""}` : "Foto pelanggan";

            if (nameEl) nameEl.textContent = name;

            if (eventEl) {
                eventEl.textContent = eventLabel;
                eventEl.hidden = !eventLabel;
            }

            if (dateEl) {
                dateEl.textContent = dateLabel;
                dateEl.hidden = !dateLabel;

                if (dateIso) {
                    dateEl.setAttribute("datetime", dateIso);
                } else {
                    dateEl.removeAttribute("datetime");
                }
            }

            if (quoteEl) {
                quoteEl.textContent = quote;
                quoteEl.hidden = !quote;
            }

            const multiple = triggers.length > 1;

            if (prevBtn) prevBtn.hidden = !multiple;
            if (nextBtn) nextBtn.hidden = !multiple;
        };

        const openLightbox = (trigger) => {
            triggers = collectTriggers();

            const index = triggers.indexOf(trigger);

            if (index < 0) return;

            lastFocus = trigger;
            lightbox.hidden = false;
            document.body.classList.add("qs-lightbox-open");
            showSlide(index);
            void lightbox.offsetWidth;
            lightbox.classList.add("is-visible");
            (closeBtn || lightbox).focus({ preventScroll: true });
        };

        const closeLightbox = () => {
            if (lightbox.hidden) return;

            lightbox.classList.remove("is-visible");
            document.body.classList.remove("qs-lightbox-open");

            window.setTimeout(() => {
                if (!lightbox.classList.contains("is-visible")) {
                    lightbox.hidden = true;
                }
            }, prefersReducedMotion ? 0 : 180);

            if (lastFocus && typeof lastFocus.focus === "function") {
                lastFocus.focus({ preventScroll: true });
            }

            lastFocus = null;
        };

        document.addEventListener("click", (event) => {
            if (!(event.target instanceof Element)) return;

            const trigger = event.target.closest("[data-gallery-open]");

            if (trigger) {
                event.preventDefault();
                openLightbox(resolveTrigger(trigger));
                return;
            }

            if (lightbox.hidden) return;

            if (event.target.closest("[data-lightbox-close]")) {
                event.preventDefault();
                closeLightbox();
            } else if (event.target.closest("[data-lightbox-prev]")) {
                event.preventDefault();
                showSlide(currentIndex - 1);
            } else if (event.target.closest("[data-lightbox-next]")) {
                event.preventDefault();
                showSlide(currentIndex + 1);
            }
        });

        document.addEventListener("keydown", (event) => {
            if (lightbox.hidden) return;

            if (event.key === "Escape") {
                event.preventDefault();
                closeLightbox();
            } else if (event.key === "ArrowLeft") {
                showSlide(currentIndex - 1);
            } else if (event.key === "ArrowRight") {
                showSlide(currentIndex + 1);
            } else if (event.key === "Tab") {
                const focusable = [closeBtn, prevBtn, nextBtn].filter((el) => el && !el.hidden);

                if (!focusable.length) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    };

    document.addEventListener("DOMContentLoaded", function () {
        initPickList();
        initTestimonialForm();
        initTestimonialMarquee();
        initLightbox();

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
            const heroInterval = 3500;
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

        const heroShowcase = qs("[data-hero-showcase]");

        if (heroShowcase) {
            const showcaseSlides = qsa("[data-hero-showcase-slide]", heroShowcase);
            const showcaseDots = qsa("[data-hero-showcase-dot]", heroShowcase);
            const showcaseCategory = qs("[data-hero-product-category]", heroShowcase);
            const showcaseName = qs("[data-hero-product-name]", heroShowcase);
            const showcasePrice = qs("[data-hero-product-price]", heroShowcase);
            const showcaseLink = qs("[data-hero-product-link]", heroShowcase);
            const showcaseSecondary = qs("[data-hero-showcase-secondary]", heroShowcase);
            const showcaseSecondaryImage = showcaseSecondary
                ? qs("[data-hero-showcase-secondary-image]", showcaseSecondary)
                : null;
            const showcaseSecondaryTag = showcaseSecondary
                ? qs("[data-hero-showcase-secondary-tag]", showcaseSecondary)
                : null;

            if (showcaseSlides.length > 1) {
                const showcaseMotionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
                const showcaseInterval = 3500;
                let showcaseIndex = 0;
                let showcaseTimer = null;

                const syncShowcaseMotion = () => {
                    heroShowcase.classList.toggle("is-reduced", showcaseMotionQuery.matches);
                };

                const applyShowcaseSlide = (nextIndex) => {
                    const normalizedIndex = ((nextIndex % showcaseSlides.length) + showcaseSlides.length) % showcaseSlides.length;
                    const slide = showcaseSlides[normalizedIndex];

                    showcaseSlides.forEach((item, itemIndex) => {
                        item.classList.toggle("is-active", itemIndex === normalizedIndex);
                    });

                    showcaseDots.forEach((dot, dotIndex) => {
                        const isActive = dotIndex === normalizedIndex;
                        dot.classList.toggle("is-active", isActive);
                        dot.setAttribute("aria-pressed", isActive ? "true" : "false");
                    });

                    if (showcaseCategory) {
                        showcaseCategory.textContent = slide.dataset.category || "";
                    }

                    if (showcaseName) {
                        showcaseName.textContent = slide.dataset.name || "";
                    }

                    if (showcasePrice) {
                        showcasePrice.textContent = slide.dataset.price || "";
                    }

                    if (showcaseLink) {
                        showcaseLink.href = slide.dataset.url || "#";
                        showcaseLink.setAttribute("aria-label", "Lihat detail " + (slide.dataset.name || "item"));
                    }

                    if (showcaseSecondary && showcaseSecondaryImage) {
                        showcaseSecondary.href = slide.dataset.secondaryUrl || "#";
                        showcaseSecondaryImage.src = slide.dataset.secondaryImage || "";

                        if (slide.dataset.secondarySrcset) {
                            showcaseSecondaryImage.srcset = slide.dataset.secondarySrcset;
                        } else {
                            showcaseSecondaryImage.removeAttribute("srcset");
                        }

                        showcaseSecondaryImage.alt = slide.dataset.secondaryName || "";
                        showcaseSecondary.setAttribute(
                            "aria-label",
                            "Lihat detail " + (slide.dataset.secondaryName || "item")
                        );

                        if (showcaseSecondaryTag) {
                            showcaseSecondaryTag.textContent = slide.dataset.secondaryTag || "Koleksi";
                        }
                    }

                    showcaseIndex = normalizedIndex;
                };

                const advanceShowcaseSlide = () => {
                    applyShowcaseSlide(showcaseIndex + 1);
                };

                const startShowcaseRotation = () => {
                    if (showcaseTimer !== null || document.hidden) return;
                    showcaseTimer = window.setInterval(advanceShowcaseSlide, showcaseInterval);
                };

                const stopShowcaseRotation = () => {
                    if (showcaseTimer === null) return;
                    window.clearInterval(showcaseTimer);
                    showcaseTimer = null;
                };

                const restartShowcaseRotation = () => {
                    stopShowcaseRotation();
                    startShowcaseRotation();
                };

                showcaseSlides.forEach((slide) => {
                    slide.loading = "eager";
                    if (typeof slide.decode === "function") {
                        slide.decode().catch(() => {});
                    }
                });

                if (typeof showcaseMotionQuery.addEventListener === "function") {
                    showcaseMotionQuery.addEventListener("change", syncShowcaseMotion);
                } else if (typeof showcaseMotionQuery.addListener === "function") {
                    showcaseMotionQuery.addListener(syncShowcaseMotion);
                }

                showcaseDots.forEach((dot) => {
                    dot.addEventListener("click", () => {
                        applyShowcaseSlide(Number(dot.dataset.heroShowcaseDot || 0));
                        restartShowcaseRotation();
                    });
                });

                heroShowcase.addEventListener("mouseenter", stopShowcaseRotation);
                heroShowcase.addEventListener("mouseleave", startShowcaseRotation);
                heroShowcase.addEventListener("focusin", stopShowcaseRotation);
                heroShowcase.addEventListener("focusout", startShowcaseRotation);

                document.addEventListener("visibilitychange", () => {
                    if (document.hidden) {
                        stopShowcaseRotation();
                    } else {
                        startShowcaseRotation();
                    }
                });

                syncShowcaseMotion();
                applyShowcaseSlide(0);
                startShowcaseRotation();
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
