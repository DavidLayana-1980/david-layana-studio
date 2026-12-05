document.addEventListener("DOMContentLoaded", () => {
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;
  const useGsap = typeof gsap !== "undefined";

  // 1. Menú Móvil Fullscreen
  const mobileTrigger = document.getElementById("mobileMenuTrigger");
  const mobileClose = document.getElementById("mobileMenuClose");
  const mobileOverlay = document.getElementById("mobileNavOverlay");

  const setMobileNavOpen = (isOpen) => {
    if (!mobileOverlay || !mobileTrigger) return;
    mobileOverlay.classList.toggle("is-open", isOpen);
    mobileOverlay.setAttribute("aria-hidden", String(!isOpen));
    mobileTrigger.setAttribute("aria-expanded", String(isOpen));
    document.body.classList.toggle("mobile-nav-open", isOpen);
  };

  if (mobileTrigger && mobileOverlay) {
    mobileTrigger.addEventListener("click", () => {
      const open = mobileOverlay.classList.contains("is-open");
      setMobileNavOpen(!open);
    });

    if (mobileClose) {
      mobileClose.addEventListener("click", () => setMobileNavOpen(false));
    }

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && mobileOverlay.classList.contains("is-open")) {
        setMobileNavOpen(false);
      }
    });
  }

  // 2. Transiciones de Página con Curva Elástica / Media Luna (GSAP — Estilo Dennis Snellenberg)
  const cameFromInternalNav =
    sessionStorage.getItem("studio_nav_transition") === "1";
  const pendingNavLabel = sessionStorage.getItem("studio_nav_label") || "";
  sessionStorage.removeItem("studio_nav_transition");
  sessionStorage.removeItem("studio_nav_label");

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
      if (path.startsWith("/work")) return "Work";
      if (path.startsWith("/blog")) return "Blog";
      if (path.startsWith("/about")) return "About";
      if (path.startsWith("/contact")) return "Contact";
    } catch {
      // fallback al texto del enlace
    }

    const text = (link.textContent || "").replace(/[↗←]/g, "").trim();
    return text.length > 26 ? `${text.slice(0, 26)}…` : text || "Studio";
  };

  // Animación de ENTRADA (subida de cortinilla con borde inferior curvo elástico)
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
    if (transitionCurveBottom)
      gsap.set(transitionCurveBottom, { height: "18vh" });
    if (transitionInner) gsap.set(transitionInner, { opacity: 1, y: 0 });

    const enterTl = gsap.timeline({
      onComplete: () => {
        transitionOverlay.classList.remove("is-active");
        gsap.set(transitionOverlay, { y: "125vh" });
        if (transitionCurveBottom)
          gsap.set(transitionCurveBottom, { height: "0vh" });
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

  // Animación de SALIDA (subida desde abajo con domo superior curvo elástico)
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
        setMobileNavOpen(false);
        return;
      }

      if (isNavigating) {
        e.preventDefault();
        return;
      }

      e.preventDefault();
      isNavigating = true;
      setMobileNavOpen(false);

      const label = inferLabelFromLink(link);
      transitionLabel.textContent = label;
      sessionStorage.setItem("studio_nav_transition", "1");
      sessionStorage.setItem("studio_nav_label", label);

      transitionOverlay.classList.add("is-active");
      gsap.set(transitionOverlay, { y: "125vh" });
      if (transitionCurveTop) gsap.set(transitionCurveTop, { height: "20vh" });
      if (transitionCurveBottom)
        gsap.set(transitionCurveBottom, { height: "0vh" });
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

    // Protección contra bfcache (botón Atrás del navegador)
    window.addEventListener("pageshow", (event) => {
      if (event.persisted) {
        isNavigating = false;
        transitionOverlay.classList.remove("is-active");
        gsap.set(transitionOverlay, { y: "125vh" });
        if (transitionCurveTop) gsap.set(transitionCurveTop, { height: "0vh" });
        if (transitionCurveBottom)
          gsap.set(transitionCurveBottom, { height: "0vh" });
      }
    });
  }

  // 3. Preloader con saludos multi-idioma (solo primera visita directa a front-page)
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
    "नमः",
    "مرحباً",
    "שלום",
    "Imanalla",
    "Hola",
  ];

  const textEl = document.querySelector("#preloaderText");
  const overlay = document.querySelector("#preloader");
  let currentIndex = 0;

  if (textEl && overlay) {
    if (cameFromInternalNav || prefersReducedMotion) {
      overlay.style.display = "none";
    } else {
      const wordInterval = setInterval(() => {
        currentIndex++;
        if (currentIndex < words.length) {
          textEl.textContent = words[currentIndex];
        } else {
          clearInterval(wordInterval);
          if (useGsap) {
            gsap.to(overlay, {
              yPercent: -100,
              duration: 0.8,
              ease: "power3.inOut",
              onComplete: () => {
                overlay.style.display = "none";
              },
            });
          } else {
            overlay.style.display = "none";
          }
        }
      }, 150);
    }
  }

  // 4. Detección automática de ubicación (Hero + About + Contact) y reloj local en vivo
  const locationEl = document.querySelector("#userLocation");
  const inlineLocations = document.querySelectorAll(
    "[data-live-location-inline]",
  );

  if (locationEl || inlineLocations.length) {
    const applyLocation = (city, country) => {
      if (locationEl) {
        locationEl.innerHTML = `Located<br>in ${city},<br>${country}`;
      }
      inlineLocations.forEach((el) => {
        el.textContent = `${city}, ${country}`;
      });
    };

    const cachedLoc = sessionStorage.getItem("studio_geo_cache");
    if (cachedLoc) {
      try {
        const parsed = JSON.parse(cachedLoc);
        if (parsed.city && parsed.country) {
          applyLocation(parsed.city, parsed.country);
        }
      } catch {
        // continuar con fetch
      }
    } else {
      fetch("https://ipapi.co/json/")
        .then((res) => res.json())
        .then((data) => {
          if (data && data.country_name) {
            const city = data.city || "Guayaquil";
            const country = data.country_name;
            sessionStorage.setItem(
              "studio_geo_cache",
              JSON.stringify({ city, country }),
            );
            applyLocation(city, country);
          }
        })
        .catch(() => {});
    }
  }

  const localTimeEl = document.getElementById("contactLocalTime");
  if (localTimeEl) {
    const updateLocalClock = () => {
      try {
        const formatted = new Intl.DateTimeFormat("es-EC", {
          hour: "2-digit",
          minute: "2-digit",
          hour12: false,
          timeZone: "America/Guayaquil",
        }).format(new Date());
        localTimeEl.textContent = `Hora local: ${formatted} (GMT-5)`;
      } catch {
        localTimeEl.textContent = "";
      }
    };
    updateLocalClock();
    setInterval(updateLocalClock, 30000);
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
        requestAnimationFrame(raf);
      };
      requestAnimationFrame(raf);
    }
  }

  // 6. Marquesina Gigante Continua
  const heroSlider = document.querySelector("#heroSlider");
  if (heroSlider && useGsap && !prefersReducedMotion) {
    let xPercent = 0;
    const direction = -1;
    const speed = 0.025;

    const animateMarquee = () => {
      if (xPercent <= -50) xPercent = 0;
      if (xPercent > 0) xPercent = -50;
      gsap.set(heroSlider, { xPercent });
      xPercent += speed * direction;
      requestAnimationFrame(animateMarquee);
    };
    requestAnimationFrame(animateMarquee);
  }

  // 7. Acordeón de Especialidades
  const accordionTriggers = document.querySelectorAll(
    ".service-accordion-trigger",
  );
  accordionTriggers.forEach((btn) => {
    btn.addEventListener("click", () => {
      const panel = btn.nextElementSibling;
      const plus = btn.querySelector(".service-plus");
      const isOpen = btn.getAttribute("aria-expanded") === "true";

      accordionTriggers.forEach((other) => {
        if (other !== btn) {
          other.setAttribute("aria-expanded", "false");
          if (other.nextElementSibling) {
            other.nextElementSibling.style.maxHeight = "0px";
          }
          const otherPlus = other.querySelector(".service-plus");
          if (otherPlus) otherPlus.style.transform = "rotate(0deg)";
        }
      });

      if (!isOpen && panel) {
        btn.setAttribute("aria-expanded", "true");
        panel.style.maxHeight = `${panel.scrollHeight}px`;
        if (plus) plus.style.transform = "rotate(45deg)";
      } else if (panel) {
        btn.setAttribute("aria-expanded", "false");
        panel.style.maxHeight = "0px";
        if (plus) plus.style.transform = "rotate(0deg)";
      }
    });
  });

  // 8. Selector interactivo de servicio en page-contact.php
  const servicePills = document.querySelectorAll(".contact-service-pill");
  const serviceInput = document.getElementById("contact_service");
  if (servicePills.length && serviceInput) {
    servicePills.forEach((pill) => {
      pill.addEventListener("click", () => {
        servicePills.forEach((p) => {
          p.classList.remove("active");
          p.setAttribute("aria-pressed", "false");
        });
        pill.classList.add("active");
        pill.setAttribute("aria-pressed", "true");
        serviceInput.value = pill.getAttribute("data-service-value") || "";
      });
    });
  }

  // 9. HOVER PREVIEW MODAL UNIFICADO (#previewModal / #previewSlider)
  const previewController = initHoverPreviewModal();

  function initHoverPreviewModal() {
    const modal = document.getElementById("previewModal");
    const previewSlider = document.getElementById("previewSlider");
    const hasHoverPointer = window.matchMedia(
      "(hover: hover) and (pointer: fine)",
    ).matches;

    if (!modal || !previewSlider || !hasHoverPointer) {
      return { rebuild: () => {}, hide: () => {} };
    }

    const imageToSlideIdx = new Map();
    let isVisible = false;

    function rebuild() {
      const triggers = Array.from(
        document.querySelectorAll(".js-preview-trigger"),
      ).filter((el) => el.style.display !== "none");

      imageToSlideIdx.clear();
      previewSlider.innerHTML = "";

      triggers.forEach((trigger) => {
        const imgUrl = (
          trigger.getAttribute("data-preview-image") || ""
        ).trim();
        const title = (trigger.getAttribute("data-preview-title") || "").trim();

        if (!imgUrl) {
          trigger.dataset.syncedIdx = "-1";
          return;
        }

        let slideIndex;
        if (imageToSlideIdx.has(imgUrl)) {
          slideIndex = imageToSlideIdx.get(imgUrl);
        } else {
          slideIndex = imageToSlideIdx.size;
          imageToSlideIdx.set(imgUrl, slideIndex);

          const slide = document.createElement("div");
          slide.className = "modal-media-item";

          const img = document.createElement("img");
          img.src = imgUrl;
          img.alt = title;
          img.loading = "eager";
          img.decoding = "async";

          slide.appendChild(img);
          previewSlider.appendChild(slide);
        }

        trigger.dataset.syncedIdx = String(slideIndex);
      });

      if (useGsap) {
        gsap.set(previewSlider, { yPercent: 0 });
      } else {
        previewSlider.style.transform = "translate3d(0, 0%, 0)";
      }
    }

    rebuild();

    let setX = null;
    let setY = null;

    if (useGsap) {
      gsap.set(modal, { xPercent: -50, yPercent: -50, scale: 0, opacity: 0 });
      setX = gsap.quickTo(modal, "x", { duration: 0.5, ease: "power3.out" });
      setY = gsap.quickTo(modal, "y", { duration: 0.5, ease: "power3.out" });
    }

    const moveModal = (clientX, clientY) => {
      if (useGsap && setX && setY) {
        setX(clientX);
        setY(clientY);
      } else {
        modal.style.transform = `translate3d(${clientX - 190}px, ${clientY - 125}px, 0)`;
      }
    };

    const showModalAt = (slideIdx) => {
      if (slideIdx < 0 || imageToSlideIdx.size === 0) {
        hide();
        return;
      }

      if (useGsap) {
        gsap.to(previewSlider, {
          yPercent: -(slideIdx * 100),
          duration: 0.45,
          ease: "power3.out",
          overwrite: "auto",
        });

        if (!isVisible) {
          isVisible = true;
          gsap.to(modal, {
            scale: 1,
            opacity: 1,
            duration: 0.35,
            ease: "power3.out",
            overwrite: "auto",
          });
        }
      } else {
        previewSlider.style.transform = `translate3d(0, -${slideIdx * 100}%, 0)`;
        modal.style.opacity = "1";
        isVisible = true;
      }
    };

    const hide = () => {
      if (!isVisible) return;
      isVisible = false;

      if (useGsap) {
        gsap.to(modal, {
          scale: 0,
          opacity: 0,
          duration: 0.28,
          ease: "power3.in",
          overwrite: "auto",
        });
      } else {
        modal.style.opacity = "0";
      }
    };

    window.addEventListener("mousemove", (e) => {
      moveModal(e.clientX, e.clientY);

      const trigger = e.target.closest(".js-preview-trigger");
      if (trigger && trigger.style.display !== "none") {
        const idx = parseInt(trigger.dataset.syncedIdx || "-1", 10);
        if (idx >= 0) {
          showModalAt(idx);
          return;
        }
      }

      hide();
    });

    document.addEventListener("mouseleave", hide);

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

  // 11. Filtro de categorías (Blog y Archive Work)
  const catButtons = document.querySelectorAll(".cat-pill");
  const postRows = document.querySelectorAll(".blog-post-row");

  if (catButtons.length && postRows.length) {
    catButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        catButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        const selectedCat = btn.dataset.category || "all";

        postRows.forEach((row) => {
          const rowCats = (row.dataset.cat || "").split(" ").filter(Boolean);
          const matches =
            selectedCat === "all" || rowCats.includes(selectedCat);
          row.style.display = matches ? "block" : "none";
        });

        previewController.hide();
        previewController.rebuild();
      });
    });
  }
});
