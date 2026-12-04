document.addEventListener("DOMContentLoaded", () => {
  // 1. Preloader con saludos multi-idioma (solo en front-page)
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
    const wordInterval = setInterval(() => {
      currentIndex++;
      if (currentIndex < words.length) {
        textEl.textContent = words[currentIndex];
      } else {
        clearInterval(wordInterval);
        if (typeof gsap !== "undefined") {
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

  // 2. Detección automática de ubicación
  const locationEl = document.querySelector("#userLocation");
  if (locationEl) {
    fetch("https://ipapi.co/json/")
      .then((res) => res.json())
      .then((data) => {
        if (data && data.country_name) {
          const city = data.city || "Guayaquil";
          locationEl.innerHTML = `Located<br>in ${city},<br>${data.country_name}`;
        }
      })
      .catch(() => {});
  }

  // 3. Lenis Smooth Scroll conectado a GSAP ScrollTrigger
  if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
    gsap.registerPlugin(ScrollTrigger);
  }

  if (typeof Lenis !== "undefined") {
    const lenis = new Lenis({
      duration: 1.2,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
    });

    if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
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

  // 4. Marquesina Gigante Continua
  const heroSlider = document.querySelector("#heroSlider");
  if (heroSlider && typeof gsap !== "undefined") {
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

  // 5. Acordeón de Especialidades (centralizado aquí, sin script inline duplicado)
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

  // 6. HOVER PREVIEW MODAL UNIFICADO (#previewModal / #previewSlider)
  // Funciona sincronizado 1:1 tanto en front-page (services-showcase.php) como en archive-work.php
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

    const useGsap = typeof gsap !== "undefined";
    const imageToSlideIdx = new Map();
    let isVisible = false;

    // Construye/sincroniza los slides reales en #previewSlider desde los data-preview-image del DOM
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

  // 7. Barra de progreso de lectura (solo en single / single-work)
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

  // 8. Filtro de categorías (Blog y Archive Work) con resincronización del Preview Modal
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
