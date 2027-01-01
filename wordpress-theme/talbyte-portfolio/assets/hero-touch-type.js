(() => {
  const cursorDevice = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  if (cursorDevice) return;

  const hero = document.querySelector("#home.hero, .hero");
  const line1 = document.querySelector(".hero__word-ashith");
  const line2 = document.querySelector(".hero__word-mk");
  if (!hero || !line1 || !line2) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const lite =
    document.documentElement.classList.contains("is-lite") ||
    document.documentElement.classList.contains("is-touch");
  const letters = [];

  function splitWord(el) {
    const text = (el.textContent || "").trim();
    if (!text) return;
    el.setAttribute("aria-label", text);
    el.textContent = "";
    [...text].forEach((char, index) => {
      const span = document.createElement("span");
      span.className = char === "." ? "hero-letter hero__period" : "hero-letter";
      span.style.setProperty("--i", String(index));
      span.textContent = char;
      span.setAttribute("aria-hidden", "true");
      el.appendChild(span);
      letters.push(span);
    });
  }

  splitWord(line1);
  splitWord(line2);
  hero.classList.add("is-touch-type");

  if (!hero.querySelector(".hero-touch-hint")) {
    const hint = document.createElement("p");
    hint.className = "hero-touch-hint";
    hint.textContent = "Tap the name";
    line2.parentElement?.appendChild(hint);
  }

  if (reduceMotion) {
    letters.forEach((letter) => letter.classList.add("is-in"));
    return;
  }

  window.requestAnimationFrame(() => {
    letters.forEach((letter) => letter.classList.add("is-in"));
  });

  let waveRaf = 0;
  let waveReady = false;
  const waveStart = performance.now();

  window.setTimeout(() => {
    waveReady = true;
    letters.forEach((letter) => letter.classList.add("is-live"));
    if (!lite) return;
    letters.forEach((letter, index) => {
      letter.style.animationDelay = `${(index * 0.12).toFixed(2)}s`;
    });
  }, 720);

  function wave(now) {
    if (lite) return;
    if (waveReady) {
      const t = (now - waveStart) * 0.001;
      letters.forEach((letter, index) => {
        if (letter.classList.contains("is-tap")) return;
        const y = Math.sin(t * 2.1 + index * 0.55) * 3.2;
        letter.style.transform = `translate3d(0, ${y.toFixed(2)}px, 0)`;
      });
    }
    waveRaf = window.requestAnimationFrame(wave);
  }

  if (!lite) waveRaf = window.requestAnimationFrame(wave);

  function pulseLetters(originX) {
    letters.forEach((letter) => {
      const box = letter.getBoundingClientRect();
      const dist = Math.abs(box.left + box.width / 2 - originX);
      const delay = Math.min(220, dist * 0.35);
      window.setTimeout(() => {
        letter.classList.remove("is-tap");
        void letter.offsetWidth;
        letter.classList.add("is-tap");
        window.setTimeout(() => letter.classList.remove("is-tap"), 420);
      }, delay);
    });
  }

  function addRipple(x, y) {
    const ripple = document.createElement("span");
    ripple.className = "hero-touch-ripple";
    ripple.style.left = `${x}px`;
    ripple.style.top = `${y}px`;
    hero.appendChild(ripple);
    window.setTimeout(() => ripple.remove(), 620);
  }

  hero.addEventListener(
    "pointerdown",
    (event) => {
      if (event.pointerType === "mouse") return;
      if (event.target.closest("a, button")) return;
      const box = hero.getBoundingClientRect();
      addRipple(event.clientX - box.left, event.clientY - box.top);
      if (event.target.closest(".hero__word-ashith, .hero__word-mk, .hero-letter, .hero__word-ashith-wrap, .hero__word-mk-wrap")) {
        pulseLetters(event.clientX);
      }
    },
    { passive: true }
  );

  document.addEventListener("visibilitychange", () => {
    if (lite) return;
    if (document.hidden) {
      if (waveRaf) window.cancelAnimationFrame(waveRaf);
      waveRaf = 0;
    } else if (!waveRaf) {
      waveRaf = window.requestAnimationFrame(wave);
    }
  });
})();
