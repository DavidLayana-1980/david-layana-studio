document.addEventListener("DOMContentLoaded", () => {
  // 1. Preloader con saludos multi-idioma solicitados
  const words = [
    "Hello", // Inglés
    "Bonjour", // Francés
    "Ciao", // Italiano
    "Olá", // Portugués
    "Hallo", // Alemán
    "Привет", // Ruso
    "你好", // Chino simplificado
    "안녕하세요", // Coreano
    "नमस्ते", // Hindi
    "नमः", // Sánscrito
    "مرحباً", // Árabe
    "שלום", // Hebreo
    "Imanalla", // Quichua / Kichwa
    "Hola", // Español
  ];

  const textEl = document.querySelector("#preloaderText");
  const overlay = document.querySelector("#preloader");
  let currentIndex = 0;

  if (textEl && overlay && typeof gsap !== "undefined") {
    const wordInterval = setInterval(() => {
      currentIndex++;
      if (currentIndex < words.length) {
        textEl.textContent = words[currentIndex];
      } else {
        clearInterval(wordInterval);

        // Retiro elástico hacia arriba
        gsap.to(overlay, {
          yPercent: -100,
          duration: 0.8,
          ease: "power3.inOut",
          onComplete: () => {
            overlay.style.display = "none";
          },
        });
      }
    }, 150); // Ritmo optimizado para recorrer la lista
  }

  // 2. Detección automática exacta de ciudad y país para la píldora Located in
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
      .catch(() => {
        // En caso de modo offline mantiene el valor por defecto del HTML
      });
  }

  // 3. Lenis Smooth Scroll
  if (typeof Lenis !== "undefined") {
    const lenis = new Lenis({
      duration: 1.2,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
    });

    if (typeof ScrollTrigger !== "undefined") {
      lenis.on("scroll", ScrollTrigger.update);
      gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
      });
      gsap.ticker.lagSmoothing(0);
    }
  }

  // 4. Marquesina Gigante Continua
  const slider = document.querySelector("#heroSlider");
  if (slider && typeof gsap !== "undefined") {
    let xPercent = 0;
    const direction = -1;
    const speed = 0.025;

    const animateMarquee = () => {
      if (xPercent <= -50) {
        xPercent = 0;
      }
      if (xPercent > 0) {
        xPercent = -50;
      }
      gsap.set(slider, { xPercent: xPercent });
      xPercent += speed * direction;
      requestAnimationFrame(animateMarquee);
    };
    requestAnimationFrame(animateMarquee);
  }

  // 5. Modal Flotante Magnético
  const modal = document.querySelector("#previewModal");
  const previewSlider = document.querySelector("#previewSlider");
  const items = document.querySelectorAll(".service-item");
  const modalHeight = 250;

  if (modal && previewSlider && items.length && typeof gsap !== "undefined") {
    const setX = gsap.quickTo(modal, "x", {
      duration: 0.45,
      ease: "power2.out",
    });
    const setY = gsap.quickTo(modal, "y", {
      duration: 0.45,
      ease: "power2.out",
    });

    window.addEventListener("mousemove", (e) => {
      setX(e.clientX - modal.offsetWidth / 2);
      setY(e.clientY - modal.offsetHeight / 2);
    });

    items.forEach((item) => {
      const index = parseInt(item.dataset.index, 10);

      item.addEventListener("mouseenter", () => {
        gsap.to(modal, {
          scale: 1,
          opacity: 1,
          duration: 0.35,
          ease: "power3.out",
        });
        gsap.to(previewSlider, {
          y: -(index * modalHeight),
          duration: 0.45,
          ease: "power3.out",
        });
      });

      item.addEventListener("mouseleave", () => {
        gsap.to(modal, {
          scale: 0,
          opacity: 0,
          duration: 0.3,
          ease: "power3.out",
        });
      });
    });
  }

  // 6. Barra de progreso de lectura (single.php)
  const progressBar = document.querySelector("#readingProgress");
  if (progressBar) {
    window.addEventListener("scroll", () => {
      const totalScroll =
        document.documentElement.scrollHeight - window.innerHeight;
      const progress = (window.scrollY / totalScroll) * 100;
      progressBar.style.width = `${progress}%`;
    });
  }

  // 7. Filtro de categorías del Blog (home.php)
  const catButtons = document.querySelectorAll(".cat-pill");
  const postRows = document.querySelectorAll(".blog-post-row");

  if (catButtons.length && postRows.length) {
    catButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        catButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        const selectedCat = btn.dataset.category;

        postRows.forEach((row) => {
          if (selectedCat === "all" || row.dataset.cat === selectedCat) {
            row.style.display = "block";
          } else {
            row.style.display = "none";
          }
        });
      });
    });
  }
});
