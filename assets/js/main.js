document.addEventListener("DOMContentLoaded", () => {
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;
  const useGsap = typeof gsap !== "undefined";
  const config =
    typeof window.studioConfig === "object" && window.studioConfig !== null
      ? window.studioConfig
      : {};

  // 1. Menú Móvil Fullscreen con trampa de foco e inert
  const mobileTrigger = document.getElementById("mobileMenuTrigger");
  const mobileClose = document.getElementById("mobileMenuClose");
  const mobileOverlay = document.getElementById("mobileNavOverlay");

  const getFocusableInOverlay = () => {
    if (!mobileOverlay) return [];
    return Array.from(
      mobileOverlay.querySelectorAll(
        'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])',
      ),
    );
  };

  const setMobileNavOpen = (isOpen, restoreFocus = true) => {
    if (!mobileOverlay || !mobileTrigger) return;

    mobileOverlay.classList.toggle("is-open", isOpen);
    mobileOverlay.setAttribute("aria-hidden", String(!isOpen));
    mobileOverlay.inert = !isOpen;
    mobileTrigger.setAttribute("aria-expanded", String(isOpen));
    document.body.classList.toggle("mobile-nav-open", isOpen);

    if (isOpen) {
      const target = mobileClose || getFocusableInOverlay()[0];
      if (target) {
        window.requestAnimationFrame(() => target.focus());
      }
    } else if (restoreFocus) {
      mobileTrigger.focus();
    }
  };

  if (mobileTrigger && mobileOverlay) {
    mobileOverlay.inert = true;

    mobileTrigger.addEventListener("click", () => {
      const open = mobileOverlay.classList.contains("is-open");
      setMobileNavOpen(!open);
    });

    if (mobileClose) {
      mobileClose.addEventListener("click", () => setMobileNavOpen(false));
    }

    document.addEventListener("keydown", (e) => {
      if (!mobileOverlay.classList.contains("is-open")) return;

      if (e.key === "Escape") {
        e.preventDefault();
        setMobileNavOpen(false);
        return;
      }

      if (e.key === "Tab") {
        const focusables = getFocusableInOverlay();
        if (!focusables.length) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];

        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  }

  // 2. Transiciones de Página con Curva Elástica (GSAP — Estilo Dennis Snellenberg)
  let cameFromInternalNav = false;
  let pendingNavLabel = "";

  try {
    cameFromInternalNav =
      sessionStorage.getItem("studio_nav_transition") === "1";
    pendingNavLabel = sessionStorage.getItem("studio_nav_label") || "";
    sessionStorage.removeItem("studio_nav_transition");
    sessionStorage.removeItem("studio_nav_label");
  } catch {
    // sessionStorage puede estar deshabilitado en navegación privada estricta
  }

  const transitionOverlay = document.getElementById("pageTransition");
  const transitionLabel = document.getElementById("pageTransitionLabel");
  const transitionCurveTop = document.getElementById("pageTransitionCurveTop");
  const transitionCurveBottom = document.getElementById(
    "pageTransitionCurveBottom",
  );
  const transitionInner = transitionOverlay
    ? transitionOverlay.querySelector(".page-transition-inner")
    : null;

  const inferLabelFromLink = (link) => {
    const explicit = (link.getAttribute("data-transition-label") || "").trim();
    if (explicit) return explicit;

    try {
      const path = new URL(link.href, window.location.origin).pathname
        .replace(/\/+$/, "")
        .toLowerCase();
      if (path === "" || path === "/") return "Home";
      if (path.startsWith("/work") || path.startsWith("/especialidad")) {
        return "Work";
      }
      if (path.startsWith("/blog")) return "Blog";
      if (path.startsWith("/about")) return "About";
      if (path.startsWith("/contact")) return "Contact";
    } catch {
      // fallback al texto del enlace
    }

    const text = (link.textContent || "").replace(/[↗←]/g, "").trim();
    return text.length > 26 ? `${text.slice(0, 26)}…` : text || "Studio";
  };

  if (
    transitionOverlay &&
    transitionLabel &&
    useGsap &&
    !prefersReducedMotion &&
    cameFromInternalNav
  ) {
    const entryLabel =
      pendingNavLabel || document.body.dataset.pageLabel || "Home";
    transitionLabel.textContent = entryLabel;
    transitionOverlay.classList.add("is-active");

    gsap.set(transitionOverlay, { y: "0vh" });
    if (transitionCurveTop) gsap.set(transitionCurveTop, { height: "0vh" });
    if (transitionCurveBottom) {
      gsap.set(transitionCurveBottom, { height: "18vh" });
    }
    if (transitionInner) gsap.set(transitionInner, { opacity: 1, y: 0 });

    const enterTl = gsap.timeline({
      onComplete: () => {
        transitionOverlay.classList.remove("is-active");
        gsap.set(transitionOverlay, { y: "125vh" });
        if (transitionCurveBottom) {
          gsap.set(transitionCurveBottom, { height: "0vh" });
        }
      },
    });

    if (transitionInner) {
      enterTl.to(transitionInner, {
        opacity: 0,
        y: -24,
        duration: 0.3,
        delay: 0.14,
        ease: "power2.in",
      });
    }

    enterTl.to(
      transitionOverlay,
      {
        y: "-125vh",
        duration: 0.82,
        ease: "power4.inOut",
      },
      "-=0.14",
    );

    if (transitionCurveBottom) {
      enterTl.to(
        transitionCurveBottom,
        {
          height: "0vh",
          duration: 0.78,
          ease: "power3.inOut",
        },
        "<+=0.08",
      );
    }
  }

  if (
    transitionOverlay &&
    transitionLabel &&
    useGsap &&
    !prefersReducedMotion
  ) {
    let isNavigating = false;

    document.addEventListener("click", (e) => {
      if (
        e.defaultPrevented ||
        e.metaKey ||
        e.ctrlKey ||
        e.shiftKey ||
        e.altKey ||
        e.button !== 0
      ) {
        return;
      }

      if (!(e.target instanceof Element)) return;
      const link = e.target.closest("a[href]");
      if (!link) return;

      const rawHref = (link.getAttribute("href") || "").trim();
      if (
        !rawHref ||
        rawHref.startsWith("#") ||
        rawHref.startsWith("mailto:") ||
        rawHref.startsWith("tel:") ||
        rawHref.startsWith("javascript:") ||
        link.target === "_blank" ||
        link.hasAttribute("download") ||
        link.hasAttribute("data-no-transition")
      ) {
        return;
      }

      let targetUrl;
      try {
        targetUrl = new URL(link.href, window.location.origin);
      } catch {
        return;
      }

      if (targetUrl.origin !== window.location.origin) return;

      const samePath =
        targetUrl.pathname.replace(/\/+$/, "") ===
        window.location.pathname.replace(/\/+$/, "");
      if (samePath && targetUrl.search === window.location.search) {
        setMobileNavOpen(false, false);
        return;
      }

      if (isNavigating) {
        e.preventDefault();
        return;
      }

      e.preventDefault();
      isNavigating = true;
      setMobileNavOpen(false, false);

      const label = inferLabelFromLink(link);
      transitionLabel.textContent = label;

      try {
        sessionStorage.setItem("studio_nav_transition", "1");
        sessionStorage.setItem("studio_nav_label", label);
      } catch {
        // continuar navegación normalmente
      }

      transitionOverlay.classList.add("is-active");
      gsap.set(transitionOverlay, { y: "125vh" });
      if (transitionCurveTop) gsap.set(transitionCurveTop, { height: "20vh" });
      if (transitionCurveBottom) {
        gsap.set(transitionCurveBottom, { height: "0vh" });
      }
      if (transitionInner) gsap.set(transitionInner, { opacity: 0, y: 26 });

      const exitTl = gsap.timeline({
        onComplete: () => {
          window.location.href = targetUrl.href;
        },
      });

      exitTl.to(transitionOverlay, {
        y: "0vh",
        duration: 0.68,
        ease: "power4.inOut",
      });

      if (transitionCurveTop) {
        exitTl.to(
          transitionCurveTop,
          {
            height: "0vh",
            duration: 0.64,
            ease: "power4.inOut",
          },
          "<",
        );
      }

      if (transitionInner) {
        exitTl.to(
          transitionInner,
          {
            opacity: 1,
            y: 0,
            duration: 0.34,
            ease: "power3.out",
          },
          "-=0.26",
        );
      }

      exitTl.to({}, { duration: 0.16 });
    });

    window.addEventListener("pageshow", (event) => {
      if (event.persisted) {
        isNavigating = false;
        transitionOverlay.classList.remove("is-active");
        gsap.set(transitionOverlay, { y: "125vh" });
        if (transitionCurveTop) gsap.set(transitionCurveTop, { height: "0vh" });
        if (transitionCurveBottom) {
          gsap.set(transitionCurveBottom, { height: "0vh" });
        }
      }
    });
  }

  // 3. Preloader con saludos multilingües (solo primera visita de la sesión, con fallback seguro)
  const textEl = document.querySelector("#preloaderText");
  const overlay = document.querySelector("#preloader");

  if (textEl && overlay) {
    let preloaderSeen = false;
    try {
      preloaderSeen = sessionStorage.getItem("studio_preloader_seen") === "1";
    } catch {
      preloaderSeen = false;
    }

    const dismissPreloader = (immediate = false) => {
      try {
        sessionStorage.setItem("studio_preloader_seen", "1");
      } catch {
        // ignorar
      }

      if (immediate || !useGsap) {
        overlay.style.display = "none";
        return;
      }

      gsap.to(overlay, {
        yPercent: -100,
        duration: 0.72,
        ease: "power3.inOut",
        onComplete: () => {
          overlay.style.display = "none";
        },
      });
    };

    if (
      cameFromInternalNav ||
      prefersReducedMotion ||
      preloaderSeen ||
      config.enablePreloader === false
    ) {
      dismissPreloader(true);
    } else {
      const words = [
        "Hello",
        "Bonjour",
        "Ciao",
        "Olá",
        "Hallo",
        "Привет",
        "你好",
        "안녕하세요",
        "नमस्ते",
        "Imanalla",
        "Hola",
      ];
      let currentIndex = 0;

      const wordInterval = window.setInterval(() => {
        currentIndex += 1;
        if (currentIndex < words.length) {
          textEl.textContent = words[currentIndex];
        } else {
          window.clearInterval(wordInterval);
          dismissPreloader(false);
        }
      }, 135);

      // Respaldo de seguridad para nunca bloquear la vista
      window.setTimeout(() => {
        window.clearInterval(wordInterval);
        if (overlay.style.display !== "none") {
          dismissPreloader(true);
        }
      }, 3600);
    }
  }

  // 4. Localizador geográfico en vivo (Ciudad + País con respaldo multi-proveedor) y reloj local
  initGeoLocation();

  function initGeoLocation() {
    const locationEl = document.getElementById("userLocation");
    const inlineLocations = Array.from(
      document.querySelectorAll("[data-live-location-inline]"),
    );

    if (!locationEl && !inlineLocations.length) {
      return;
    }

    const GEO_CACHE_KEY = "studio_geo_cache_v2";
    const GEO_CACHE_TTL_MS = 30 * 60 * 1000;

    const applyLocation = (cityRaw, countryRaw) => {
      const city = typeof cityRaw === "string" ? cityRaw.trim() : "";
      const country = typeof countryRaw === "string" ? countryRaw.trim() : "";
      if (!city && !country) return;

      const showBoth =
        city !== "" &&
        country !== "" &&
        city.toLowerCase() !== country.toLowerCase();

      if (locationEl) {
        const prefix = (locationEl.dataset.locationPrefix || "Located").trim();
        locationEl.textContent = "";
        locationEl.appendChild(document.createTextNode(prefix));
        locationEl.appendChild(document.createElement("br"));

        if (showBoth) {
          locationEl.appendChild(document.createTextNode(`in ${city},`));
          locationEl.appendChild(document.createElement("br"));
          locationEl.appendChild(document.createTextNode(country));
        } else {
          locationEl.appendChild(
            document.createTextNode(`in ${country || city}`),
          );
        }
      }

      const inlineText = showBoth ? `${city}, ${country}` : country || city;
      inlineLocations.forEach((el) => {
        el.textContent = inlineText;
      });
    };

    try {
      const cachedRaw = sessionStorage.getItem(GEO_CACHE_KEY);
      if (cachedRaw) {
        const parsed = JSON.parse(cachedRaw);
        const isFresh =
          parsed &&
          typeof parsed.ts === "number" &&
          Date.now() - parsed.ts < GEO_CACHE_TTL_MS;
        if (isFresh && parsed.city && parsed.country) {
          applyLocation(parsed.city, parsed.country);
          return;
        }
      }
    } catch {
      // continuar con detección en vivo
    }

    const fetchWithTimeout = async (url, timeoutMs = 4000) => {
      const controller =
        typeof AbortController !== "undefined" ? new AbortController() : null;
      const timer = controller
        ? window.setTimeout(() => controller.abort(), timeoutMs)
        : 0;

      try {
        const response = await fetch(url, {
          headers: { Accept: "application/json" },
          signal: controller ? controller.signal : undefined,
        });
        if (!response.ok) return null;
        return await response.json();
      } catch {
        return null;
      } finally {
        if (timer) window.clearTimeout(timer);
      }
    };

    const providers = [
      {
        url: "https://ipwho.is/",
        parse: (data) => {
          if (!data || data.success === false) return null;
          return {
            city: typeof data.city === "string" ? data.city.trim() : "",
            country:
              typeof data.country === "string" ? data.country.trim() : "",
          };
        },
      },
      {
        url: "https://get.geojs.io/v1/ip/geo.json",
        parse: (data) => {
          if (!data) return null;
          return {
            city: typeof data.city === "string" ? data.city.trim() : "",
            country:
              typeof data.country === "string" ? data.country.trim() : "",
          };
        },
      },
      {
        url: "https://ipapi.co/json/",
        parse: (data) => {
          if (!data || data.error) return null;
          return {
            city: typeof data.city === "string" ? data.city.trim() : "",
            country:
              typeof data.country_name === "string"
                ? data.country_name.trim()
                : "",
          };
        },
      },
    ];

    (async () => {
      let fallbackCountry = "";

      for (const provider of providers) {
        const json = await fetchWithTimeout(provider.url);
        const result = provider.parse(json);
        if (!result) continue;

        if (result.city && result.country) {
          applyLocation(result.city, result.country);
          try {
            sessionStorage.setItem(
              GEO_CACHE_KEY,
              JSON.stringify({
                city: result.city,
                country: result.country,
                ts: Date.now(),
              }),
            );
          } catch {
            // ignorar en navegación privada estricta
          }
          return;
        }

        if (!fallbackCountry && result.country) {
          fallbackCountry = result.country;
        }
      }

      if (fallbackCountry) {
        applyLocation("", fallbackCountry);
      }
    })();
  }

  const localTimeEl = document.getElementById("contactLocalTime");
  if (localTimeEl) {
    const studioTz =
      typeof config.timezone === "string" && config.timezone.trim() !== ""
        ? config.timezone.trim()
        : "America/Guayaquil";

    const updateLocalClock = () => {
      try {
        const now = new Date();
        const formatted = new Intl.DateTimeFormat("es-EC", {
          hour: "2-digit",
          minute: "2-digit",
          hour12: false,
          timeZone: studioTz,
        }).format(now);
        const tzShort = new Intl.DateTimeFormat("en-US", {
          timeZone: studioTz,
          timeZoneName: "shortOffset",
        })
          .formatToParts(now)
          .find((part) => part.type === "timeZoneName")?.value;

        localTimeEl.textContent = tzShort
          ? `Hora local: ${formatted} (${tzShort})`
          : `Hora local: ${formatted}`;
      } catch {
        localTimeEl.textContent = "";
      }
    };

    updateLocalClock();
    window.setInterval(updateLocalClock, 30000);
  }

  // Foco accesible tras respuesta del formulario de contacto (PRG)
  const contactStatus = document.getElementById("contact-form-status");
  if (contactStatus && contactStatus.querySelector(".contact-alert")) {
    contactStatus.focus({ preventScroll: true });
  }

  // 5. Lenis Smooth Scroll conectado a GSAP ScrollTrigger
  if (useGsap && typeof ScrollTrigger !== "undefined") {
    gsap.registerPlugin(ScrollTrigger);
  }

  if (typeof Lenis !== "undefined" && !prefersReducedMotion) {
    const lenis = new Lenis({
      duration: 1.2,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
    });

    if (useGsap && typeof ScrollTrigger !== "undefined") {
      lenis.on("scroll", ScrollTrigger.update);
      gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
      });
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (time) => {
        lenis.raf(time);
        window.requestAnimationFrame(raf);
      };
      window.requestAnimationFrame(raf);
    }
  }

  // 6. Marquesina Gigante Continua (se pausa fuera de pantalla o cuando la pestaña está oculta)
  const heroSlider = document.querySelector("#heroSlider");
  const heroSection = document.querySelector(".hero-section");
  if (heroSlider && useGsap && !prefersReducedMotion) {
    let xPercent = 0;
    const speed = 0.025;
    let isHeroVisible = true;
    let rafId = 0;

    const animateMarquee = () => {
      if (!isHeroVisible || document.hidden) {
        rafId = 0;
        return;
      }
      if (xPercent <= -50) xPercent = 0;
      gsap.set(heroSlider, { xPercent });
      xPercent -= speed;
      rafId = window.requestAnimationFrame(animateMarquee);
    };

    const startMarquee = () => {
      if (!rafId && isHeroVisible && !document.hidden) {
        rafId = window.requestAnimationFrame(animateMarquee);
      }
    };

    if ("IntersectionObserver" in window && heroSection) {
      const observer = new IntersectionObserver(
        (entries) => {
          isHeroVisible = Boolean(entries[0] && entries[0].isIntersecting);
          if (isHeroVisible) {
            startMarquee();
          }
        },
        { threshold: 0.01 },
      );
      observer.observe(heroSection);
    }

    document.addEventListener("visibilitychange", () => {
      if (!document.hidden) startMarquee();
    });

    startMarquee();
  }

  // 7. Acordeón de Especialidades accesible (con hidden + recálculo en resize)
  const accordionTriggers = Array.from(
    document.querySelectorAll(".service-accordion-trigger"),
  );

  const closeAccordionItem = (trigger) => {
    const panelId = trigger.getAttribute("aria-controls");
    const panel = panelId
      ? document.getElementById(panelId)
      : trigger.nextElementSibling;
    const plus = trigger.querySelector(".service-plus");

    trigger.setAttribute("aria-expanded", "false");
    if (plus) plus.style.transform = "rotate(0deg)";

    if (!panel) return;
    if (prefersReducedMotion) {
      panel.style.maxHeight = "0px";
      panel.hidden = true;
      return;
    }

    panel.style.maxHeight = "0px";
    window.setTimeout(() => {
      if (trigger.getAttribute("aria-expanded") === "false") {
        panel.hidden = true;
      }
    }, 460);
  };

  const openAccordionItem = (trigger) => {
    const panelId = trigger.getAttribute("aria-controls");
    const panel = panelId
      ? document.getElementById(panelId)
      : trigger.nextElementSibling;
    const plus = trigger.querySelector(".service-plus");

    if (!panel) return;
    panel.hidden = false;
    trigger.setAttribute("aria-expanded", "true");
    if (plus) plus.style.transform = "rotate(45deg)";

    window.requestAnimationFrame(() => {
      panel.style.maxHeight = `${panel.scrollHeight}px`;
    });
  };

  accordionTriggers.forEach((btn) => {
    btn.addEventListener("click", () => {
      const isOpen = btn.getAttribute("aria-expanded") === "true";

      accordionTriggers.forEach((other) => {
        if (other !== btn && other.getAttribute("aria-expanded") === "true") {
          closeAccordionItem(other);
        }
      });

      if (isOpen) {
        closeAccordionItem(btn);
      } else {
        openAccordionItem(btn);
      }
    });
  });

  window.addEventListener("resize", () => {
    accordionTriggers.forEach((btn) => {
      if (btn.getAttribute("aria-expanded") === "true") {
        const panelId = btn.getAttribute("aria-controls");
        const panel = panelId
          ? document.getElementById(panelId)
          : btn.nextElementSibling;
        if (panel && !panel.hidden) {
          panel.style.maxHeight = `${panel.scrollHeight}px`;
        }
      }
    });
  });

  // 8. Selector accesible de servicio en page-contact.php (role="radiogroup" + flechas)
  const servicePills = Array.from(
    document.querySelectorAll(".contact-service-pill"),
  );
  const serviceInput = document.getElementById("contact_service");

  if (servicePills.length && serviceInput) {
    const selectServicePill = (pill, moveFocus = false) => {
      servicePills.forEach((p) => {
        const active = p === pill;
        p.classList.toggle("active", active);
        p.setAttribute("aria-checked", String(active));
        p.setAttribute("tabindex", active ? "0" : "-1");
      });
      serviceInput.value = pill.getAttribute("data-service-value") || "";
      if (moveFocus) pill.focus();
    };

    servicePills.forEach((pill, index) => {
      pill.addEventListener("click", () => selectServicePill(pill, false));
      pill.addEventListener("keydown", (e) => {
        if (e.key === "ArrowRight" || e.key === "ArrowDown") {
          e.preventDefault();
          const next = servicePills[(index + 1) % servicePills.length];
          selectServicePill(next, true);
        } else if (e.key === "ArrowLeft" || e.key === "ArrowUp") {
          e.preventDefault();
          const prev =
            servicePills[
              (index - 1 + servicePills.length) % servicePills.length
            ];
          selectServicePill(prev, true);
        }
      });
    });
  }

  // 9. Hover Preview Modal Unificado (escritorio + laptops híbridas táctiles + modo accesible)
  const previewController = initHoverPreviewModal();

  function isSafeImageUrl(rawUrl) {
    if (!rawUrl) return false;
    try {
      const parsed = new URL(rawUrl, window.location.origin);
      return parsed.protocol === "https:" || parsed.protocol === "http:";
    } catch {
      return false;
    }
  }

  function initHoverPreviewModal() {
    const modal = document.getElementById("previewModal");
    const previewSlider = document.getElementById("previewSlider");

    if (!modal || !previewSlider) {
      return { rebuild: () => {}, hide: () => {} };
    }

    const slideKeyToIdx = new Map();
    let isVisible = false;
    let activeSlideIdx = -1;
    let lastClientX = -1;
    let lastClientY = -1;

    function createEditorialCardSlide(trigger) {
      const num = (trigger.getAttribute("data-preview-num") || "").trim();
      const title = (trigger.getAttribute("data-preview-title") || "").trim();
      const tech = (trigger.getAttribute("data-preview-tech") || "").trim();
      const badge = (
        trigger.getAttribute("data-preview-badge") || "Área activa"
      ).trim();

      const slide = document.createElement("div");
      slide.className = "modal-media-item";

      const card = document.createElement("div");
      card.className = "modal-media-card";

      const top = document.createElement("div");
      top.className = "modal-media-card-top";

      const numEl = document.createElement("span");
      numEl.className = "modal-media-card-num";
      numEl.textContent = num ? `Especialidad ${num}` : "Especialidad";

      const badgeEl = document.createElement("span");
      badgeEl.className = "modal-media-card-badge";
      badgeEl.textContent = badge;

      top.appendChild(numEl);
      top.appendChild(badgeEl);

      const titleEl = document.createElement("p");
      titleEl.className = "modal-media-card-title";
      titleEl.textContent = title || "Caso de estudio";

      const techEl = document.createElement("p");
      techEl.className = "modal-media-card-tech";
      techEl.textContent = tech || "Casos de estudio en preparación";

      card.appendChild(top);
      card.appendChild(titleEl);
      card.appendChild(techEl);
      slide.appendChild(card);

      return slide;
    }

    function rebuild() {
      const triggers = Array.from(
        document.querySelectorAll(".js-preview-trigger"),
      ).filter((el) => el.style.display !== "none");

      slideKeyToIdx.clear();
      previewSlider.textContent = "";
      activeSlideIdx = -1;

      triggers.forEach((trigger) => {
        const imgUrl = (
          trigger.getAttribute("data-preview-image") || ""
        ).trim();
        const mode = (trigger.getAttribute("data-preview-mode") || "").trim();
        const title = (trigger.getAttribute("data-preview-title") || "").trim();

        if (isSafeImageUrl(imgUrl)) {
          const key = `img:${imgUrl}`;
          let slideIndex;

          if (slideKeyToIdx.has(key)) {
            slideIndex = slideKeyToIdx.get(key);
          } else {
            slideIndex = slideKeyToIdx.size;
            slideKeyToIdx.set(key, slideIndex);

            const slide = document.createElement("div");
            slide.className = "modal-media-item";

            const img = document.createElement("img");
            img.src = imgUrl;
            img.alt = title;
            img.loading = "eager";
            img.decoding = "async";
            img.referrerPolicy = "no-referrer";

            slide.appendChild(img);
            previewSlider.appendChild(slide);
          }

          trigger.dataset.syncedIdx = String(slideIndex);
          return;
        }

        if (mode === "card" && title !== "") {
          const num = (trigger.getAttribute("data-preview-num") || "").trim();
          const key = `card:${num}:${title}`;
          let slideIndex;

          if (slideKeyToIdx.has(key)) {
            slideIndex = slideKeyToIdx.get(key);
          } else {
            slideIndex = slideKeyToIdx.size;
            slideKeyToIdx.set(key, slideIndex);
            previewSlider.appendChild(createEditorialCardSlide(trigger));
          }

          trigger.dataset.syncedIdx = String(slideIndex);
          return;
        }

        trigger.dataset.syncedIdx = "-1";
      });

      if (useGsap) {
        gsap.set(previewSlider, { yPercent: 0 });
      } else {
        previewSlider.style.transform = "translate3d(0, 0%, 0)";
      }
    }

    rebuild();

    const animateMotion = useGsap && !prefersReducedMotion;
    let setX = null;
    let setY = null;

    if (useGsap) {
      gsap.set(modal, {
        xPercent: -50,
        yPercent: -50,
        scale: prefersReducedMotion ? 1 : 0,
        opacity: 0,
      });

      if (animateMotion) {
        setX = gsap.quickTo(modal, "x", { duration: 0.45, ease: "power3.out" });
        setY = gsap.quickTo(modal, "y", { duration: 0.45, ease: "power3.out" });
      }
    }

    const moveModal = (clientX, clientY, snap = false) => {
      if (useGsap) {
        if (animateMotion && setX && setY) {
          if (snap) {
            setX(clientX, clientX);
            setY(clientY, clientY);
          } else {
            setX(clientX);
            setY(clientY);
          }
        } else {
          gsap.set(modal, { x: clientX, y: clientY });
        }
      } else {
        modal.style.transform = `translate3d(${clientX - 190}px, ${clientY - 125}px, 0)`;
      }
    };

    const showModalAt = (slideIdx, clientX, clientY) => {
      if (
        slideIdx < 0 ||
        slideKeyToIdx.size === 0 ||
        window.innerWidth <= 900
      ) {
        hide();
        return;
      }

      const wasHidden = !isVisible;
      moveModal(clientX, clientY, wasHidden);

      if (slideIdx !== activeSlideIdx) {
        activeSlideIdx = slideIdx;
        if (animateMotion && !wasHidden) {
          gsap.to(previewSlider, {
            yPercent: -(slideIdx * 100),
            duration: 0.42,
            ease: "power3.out",
            overwrite: "auto",
          });
        } else if (useGsap) {
          gsap.set(previewSlider, { yPercent: -(slideIdx * 100) });
        } else {
          previewSlider.style.transform = `translate3d(0, -${slideIdx * 100}%, 0)`;
        }
      }

      if (wasHidden) {
        isVisible = true;
        if (animateMotion) {
          gsap.to(modal, {
            scale: 1,
            opacity: 1,
            duration: 0.32,
            ease: "power3.out",
            overwrite: "auto",
          });
        } else if (useGsap) {
          gsap.set(modal, { scale: 1, opacity: 1 });
        } else {
          modal.style.opacity = "1";
        }
      }
    };

    const hide = () => {
      if (!isVisible) return;
      isVisible = false;

      if (animateMotion) {
        gsap.to(modal, {
          scale: 0,
          opacity: 0,
          duration: 0.25,
          ease: "power3.in",
          overwrite: "auto",
        });
      } else if (useGsap) {
        gsap.set(modal, { opacity: 0 });
      } else {
        modal.style.opacity = "0";
      }
    };

    const evaluateTarget = (targetEl, clientX, clientY) => {
      if (!(targetEl instanceof Element) || window.innerWidth <= 900) {
        hide();
        return;
      }

      const trigger = targetEl.closest(".js-preview-trigger");
      if (trigger && trigger.style.display !== "none") {
        const idx = parseInt(trigger.dataset.syncedIdx || "-1", 10);
        if (idx >= 0) {
          showModalAt(idx, clientX, clientY);
          return;
        }
      }

      hide();
    };

    const handlePointerMove = (e) => {
      if (e.pointerType === "touch") {
        hide();
        return;
      }

      lastClientX = e.clientX;
      lastClientY = e.clientY;
      evaluateTarget(e.target, e.clientX, e.clientY);
    };

    if ("PointerEvent" in window) {
      window.addEventListener("pointermove", handlePointerMove, {
        passive: true,
      });
      window.addEventListener(
        "pointerdown",
        (e) => {
          if (e.pointerType === "touch") hide();
        },
        { passive: true },
      );
    } else {
      window.addEventListener("mousemove", handlePointerMove, {
        passive: true,
      });
    }

    window.addEventListener(
      "scroll",
      () => {
        if (!isVisible || lastClientX < 0 || lastClientY < 0) return;
        const underCursor = document.elementFromPoint(lastClientX, lastClientY);
        evaluateTarget(underCursor, lastClientX, lastClientY);
      },
      { passive: true },
    );

    document.addEventListener("mouseleave", hide);
    window.addEventListener("blur", hide);

    return { rebuild, hide };
  }

  // 10. Barra de progreso de lectura
  const progressBar = document.querySelector("#readingProgress");
  if (progressBar) {
    window.addEventListener(
      "scroll",
      () => {
        const totalScroll =
          document.documentElement.scrollHeight - window.innerHeight;
        if (totalScroll <= 0) {
          progressBar.style.width = "0%";
          return;
        }
        const progress = Math.min(
          100,
          Math.max(0, (window.scrollY / totalScroll) * 100),
        );
        progressBar.style.width = `${progress}%`;
      },
      { passive: true },
    );
  }

  // 11. Filtro de categorías / especialidades (Blog y Archive Work) con estado vacío claro
  const catButtons = Array.from(document.querySelectorAll("button.cat-pill"));
  const postRows = Array.from(document.querySelectorAll(".blog-post-row"));
  const tableHead = document.querySelector(".work-archive-table-head");
  const filterEmptyState = document.getElementById("filterEmptyState");
  const filterEmptyMessage = document.getElementById("filterEmptyMessage");
  const resetFilterBtn = document.querySelector(".js-reset-filter");

  if (catButtons.length) {
    const applyCategoryFilter = (btn) => {
      catButtons.forEach((b) => {
        const active = b === btn;
        b.classList.toggle("active", active);
        b.setAttribute("aria-pressed", String(active));
      });

      const selectedCat = btn.dataset.category || "all";
      let visibleCount = 0;

      postRows.forEach((row) => {
        const rowCats = (row.dataset.cat || "").split(" ").filter(Boolean);
        const matches = selectedCat === "all" || rowCats.includes(selectedCat);
        row.style.display = matches ? "block" : "none";
        if (matches) visibleCount += 1;
      });

      if (tableHead) {
        tableHead.style.display = visibleCount > 0 ? "" : "none";
      }

      if (filterEmptyState) {
        const isEmpty = visibleCount === 0;
        filterEmptyState.hidden = !isEmpty;
        if (isEmpty && filterEmptyMessage) {
          const customNote = (btn.dataset.emptyNote || "").trim();
          if (customNote !== "") {
            filterEmptyMessage.textContent = customNote;
          }
        }
      }

      previewController.hide();
      previewController.rebuild();
    };

    catButtons.forEach((btn) => {
      btn.addEventListener("click", () => applyCategoryFilter(btn));
    });

    if (resetFilterBtn) {
      resetFilterBtn.addEventListener("click", () => {
        const allBtn = catButtons.find((b) => b.dataset.category === "all");
        if (allBtn) {
          applyCategoryFilter(allBtn);
          allBtn.focus();
        }
      });
    }
  }
});