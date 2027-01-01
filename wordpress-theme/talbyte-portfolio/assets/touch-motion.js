(() => {
  const cursorDevice = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  if (cursorDevice) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const root = document.documentElement;
  const lite = root.classList.contains("is-lite") || reduceMotion;
  root.classList.add("is-touch");
  root.dataset.input = "touch";

  const pressables = [
    ".hero__btn-work",
    ".hero__link-talk",
    ".projects__nav-btn",
    ".project-card",
    ".project-card__cta",
    ".service-card",
    ".skills__pill",
    ".contact__submit",
    ".contact__icon-btn",
    ".navbar__link",
    ".hero__photo-wrapper",
    ".scroll-dial",
  ].join(",");

  document.addEventListener(
    "pointerdown",
    (event) => {
      if (event.pointerType === "mouse") return;
      const target = event.target.closest(pressables);
      if (!target) return;
      target.classList.add("is-pressed");
    },
    { passive: true }
  );

  const clearPressed = () => {
    document.querySelectorAll(".is-pressed").forEach((el) => el.classList.remove("is-pressed"));
  };
  document.addEventListener("pointerup", clearPressed, { passive: true });
  document.addEventListener("pointercancel", clearPressed, { passive: true });

  const photo = document.querySelector(".hero__photo-wrapper");
  if (photo && window.DeviceOrientationEvent && !lite) {
    window.addEventListener(
      "deviceorientation",
      (event) => {
        const tiltX = Math.max(-8, Math.min(8, (event.gamma || 0) * 0.18));
        const tiltY = Math.max(-6, Math.min(6, ((event.beta || 45) - 45) * 0.12));
        photo.style.setProperty("--touch-tilt-x", `${tiltX.toFixed(2)}deg`);
        photo.style.setProperty("--touch-tilt-y", `${tiltY.toFixed(2)}deg`);
      },
      { passive: true }
    );
  }

  const carousel = document.querySelector("[data-projects-carousel]");
  if (carousel && !carousel.querySelector(".projects-swipe-hint")) {
    const hint = document.createElement("p");
    hint.className = "projects-swipe-hint";
    hint.textContent = "Swipe to see more projects";
    carousel.appendChild(hint);
  }

  const revealTargets = [
    ...document.querySelectorAll(
      ".about__headline, .about__para, .skills__title, .skills__col, .projects__title, .projects-carousel, .service-card, .contact__title, .contact__card, .hero__stats-strip, .hero__cta-row"
    ),
  ];

  if (lite || !("IntersectionObserver" in window)) {
    revealTargets.forEach((el) => el.classList.add("is-visible"));
    root.classList.add("touch-js");
    return;
  }

  revealTargets.forEach((el, index) => {
    el.classList.add("touch-reveal");
    el.style.setProperty("--touch-delay", `${Math.min(index % 4, 3) * 70}ms`);
  });

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        io.unobserve(entry.target);
      });
    },
    { threshold: 0.05, rootMargin: "0px 0px -4% 0px" }
  );

  revealTargets.forEach((el) => io.observe(el));

  const revealIfInView = () => {
    revealTargets.forEach((el) => {
      if (el.classList.contains("is-visible")) return;
      const box = el.getBoundingClientRect();
      if (box.top < window.innerHeight * 0.96 && box.bottom > 0) {
        el.classList.add("is-visible");
        io.unobserve(el);
      }
    });
  };

  revealIfInView();
  root.classList.add("touch-js");

  window.addEventListener("scroll", revealIfInView, { passive: true });
  window.addEventListener("hashchange", () => window.setTimeout(revealIfInView, 80));
  window.setTimeout(revealIfInView, 120);
})();
