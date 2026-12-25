(() => {
  const hero = document.querySelector("#home.hero, .hero");
  const composition = document.querySelector(".hero__composition");
  const line1 = document.querySelector(".hero__word-ashith");
  const line2 = document.querySelector(".hero__word-mk");
  if (!hero || !composition || !line1 || !line2) return;

  const cursorDevice = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  if (!cursorDevice || document.documentElement.classList.contains("is-touch")) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const isLite = document.documentElement.classList.contains("is-lite");
  const TARGET_COUNT = isLite ? 3200 : 6800;
  const POINTER_RADIUS = isLite ? 86 : 118;
  const HOME_K = 0.062;
  const DAMP = 0.845;
  const MAX_SPEED = 16;
  const GRID = isLite ? 3.4 : 3;
  const DOT_RADIUS = isLite ? 1.15 : 1.22;
  const FILL_THRESHOLD = 0.46;

  const canvas = document.createElement("canvas");
  canvas.className = "hero-water-type";
  canvas.setAttribute("aria-hidden", "true");
  composition.appendChild(canvas);

  const ctx = canvas.getContext("2d", { alpha: true });
  if (!ctx) return;

  const sample = document.createElement("canvas");
  const sampleCtx = sample.getContext("2d", { willReadFrequently: true });
  if (!sampleCtx) return;

  let dpr = 1;
  let width = 0;
  let height = 0;
  let particles = [];
  let running = false;
  let raf = 0;
  let visible = true;
  let built = false;

  let pointerX = -9999;
  let pointerY = -9999;
  let pointerVX = 0;
  let pointerVY = 0;
  let lastPointerX = -9999;
  let lastPointerY = -9999;
  let pointerInside = false;

  const ripples = [];
  const mkWrap = line2.closest(".hero__word-mk-wrap");
  let sampledMkTop = 0;

  function accentColor() {
    const value = getComputedStyle(document.documentElement).getPropertyValue("--accent").trim();
    return value || "#f36b21";
  }

  function resizeCanvas() {
    const rect = composition.getBoundingClientRect();
    width = Math.max(1, Math.round(rect.width));
    height = Math.max(1, Math.round(rect.height));
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    sample.width = width;
    sample.height = height;
  }

  function drawWord(el, color) {
    const style = getComputedStyle(el);
    const text = (el.textContent || "").trim();
    if (!text) return;
    const rect = el.getBoundingClientRect();
    const box = composition.getBoundingClientRect();
    const fontSize = parseFloat(style.fontSize) || 64;
    sampleCtx.save();
    sampleCtx.fillStyle = color;
    sampleCtx.font = `${style.fontWeight} ${fontSize}px ${style.fontFamily}`;
    sampleCtx.textAlign = "left";
    sampleCtx.textBaseline = "alphabetic";
    if ("letterSpacing" in sampleCtx) {
      sampleCtx.letterSpacing = style.letterSpacing === "normal" ? "0px" : style.letterSpacing;
    }
    const metrics = sampleCtx.measureText(text);
    const ascent = metrics.actualBoundingBoxAscent || fontSize * 0.78;
    const descent = metrics.actualBoundingBoxDescent || fontSize * 0.12;
    const inkHeight = ascent + descent;
    const x = rect.left - box.left + (rect.width - metrics.width) / 2;
    const y = rect.top - box.top + (rect.height - inkHeight) / 2 + ascent;
    sampleCtx.fillText(text, x, y);
    sampleCtx.restore();
  }

  function cellFill(image, x0, y0, x1, y1) {
    let filled = 0;
    let total = 0;
    const left = Math.max(0, Math.floor(x0));
    const top = Math.max(0, Math.floor(y0));
    const right = Math.min(width, Math.ceil(x1));
    const bottom = Math.min(height, Math.ceil(y1));
    for (let y = top; y < bottom; y += 1) {
      for (let x = left; x < right; x += 1) {
        total += 1;
        if (image[(y * width + x) * 4 + 3] > 150) filled += 1;
      }
    }
    return total ? filled / total : 0;
  }

  function collectWordHomes(el, group, spacing) {
    sampleCtx.clearRect(0, 0, width, height);
    drawWord(el, "#ffffff");
    const image = sampleCtx.getImageData(0, 0, width, height).data;
    const filled = [];
    for (let y = 0; y + spacing <= height; y += spacing) {
      for (let x = 0; x + spacing <= width; x += spacing) {
        if (cellFill(image, x, y, x + spacing, y + spacing) >= FILL_THRESHOLD) {
          filled.push(x + spacing * 0.5, y + spacing * 0.5);
        }
      }
    }
    return { filled, group };
  }

  function collectHomes() {
    let spacing = GRID;
    let first = collectWordHomes(line1, 0, spacing);
    let second = collectWordHomes(line2, 1, spacing);
    let total = first.filled.length / 2 + second.filled.length / 2;
    while (total < TARGET_COUNT * 0.72 && spacing > 2.2) {
      spacing -= 0.2;
      first = collectWordHomes(line1, 0, spacing);
      second = collectWordHomes(line2, 1, spacing);
      total = first.filled.length / 2 + second.filled.length / 2;
    }
    if (!total) return [];
    const homes = [];
    const accent = accentColor();
    const probe = document.createElement("span");
    probe.style.color = accent;
    document.body.appendChild(probe);
    const parsed = (getComputedStyle(probe).color.match(/\d+/g) || ["243", "107", "33"]).map(Number);
    probe.remove();
    const pushHomes = (pack, rgb) => {
      const count = pack.filled.length / 2;
      for (let n = 0; n < count; n += 1) {
        const o = n * 2;
        homes.push({
          hx: pack.filled[o],
          hy: pack.filled[o + 1],
          r: rgb[0],
          g: rgb[1],
          b: rgb[2],
          group: pack.group,
        });
      }
    };
    pushHomes(first, [255, 255, 255]);
    pushHomes(second, parsed);
    canvas.dataset.particles = String(homes.length);
    return homes;
  }

  function rebuild() {
    resizeCanvas();
    const homes = collectHomes();
    particles = homes.map((home, index) => ({
      hx: home.hx,
      hy: home.hy,
      x: home.hx,
      y: home.hy,
      vx: 0,
      vy: 0,
      r: home.r,
      g: home.g,
      b: home.b,
      size: DOT_RADIUS,
      phase: 0,
      group: home.group,
    }));
    sampledMkTop = mkWrap ? mkWrap.getBoundingClientRect().top : 0;
    built = particles.length > 0;
    hero.classList.toggle("is-water-type", built);
    draw(true);
  }

  function mkOffset() {
    if (!mkWrap) return 0;
    return mkWrap.getBoundingClientRect().top - sampledMkTop;
  }

  function addRipple(x, y, power) {
    ripples.push({
      x,
      y,
      radius: 6,
      power,
      life: 1,
    });
    if (ripples.length > 8) ripples.shift();
  }

  function splash(x, y) {
    addRipple(x, y, 1.35);
    for (let i = 0; i < particles.length; i += 1) {
      const p = particles[i];
      const dx = p.x - x;
      const dy = p.y - y;
      const dist = Math.hypot(dx, dy) || 0.001;
      if (dist > 150) continue;
      const falloff = (1 - dist / 150) ** 1.35;
      const burst = (7.5 + Math.random() * 6) * falloff;
      p.vx += (dx / dist) * burst + (Math.random() - 0.5) * 2.4 * falloff;
      p.vy += (dy / dist) * burst + (Math.random() - 0.5) * 2.4 * falloff;
    }
  }

  function step(now) {
    const offsetY = mkOffset();
    pointerVX += ((pointerX - lastPointerX) - pointerVX) * 0.35;
    pointerVY += ((pointerY - lastPointerY) - pointerVY) * 0.35;
    lastPointerX = pointerX;
    lastPointerY = pointerY;
    const pointerSpeed = Math.min(24, Math.hypot(pointerVX, pointerVY));

    for (let r = ripples.length - 1; r >= 0; r -= 1) {
      const ripple = ripples[r];
      ripple.radius += 5.4;
      ripple.life -= 0.028;
      if (ripple.life <= 0) ripples.splice(r, 1);
    }

    for (let i = 0; i < particles.length; i += 1) {
      const p = particles[i];
      const homeY = p.hy + (p.group ? offsetY : 0);
      let ax = (p.hx - p.x) * HOME_K;
      let ay = (homeY - p.y) * HOME_K;

      if (pointerInside) {
        const dx = p.x - pointerX;
        const dy = p.y - pointerY;
        const dist = Math.hypot(dx, dy) || 0.001;
        if (dist < POINTER_RADIUS) {
          const falloff = (1 - dist / POINTER_RADIUS) ** 1.6;
          const nx = dx / dist;
          const ny = dy / dist;
          ax += nx * 3.6 * falloff;
          ay += ny * 3.6 * falloff;
          ax += pointerVX * 0.34 * falloff;
          ay += pointerVY * 0.34 * falloff;
          ax += -ny * pointerSpeed * 0.12 * falloff;
          ay += nx * pointerSpeed * 0.12 * falloff;
        }
      }

      for (let r = 0; r < ripples.length; r += 1) {
        const ripple = ripples[r];
        const dx = p.x - ripple.x;
        const dy = p.y - ripple.y;
        const dist = Math.hypot(dx, dy) || 0.001;
        const band = Math.abs(dist - ripple.radius);
        if (band < 18) {
          const wave = (1 - band / 18) * ripple.life * ripple.power;
          ax += (dx / dist) * wave * 2.4;
          ay += (dy / dist) * wave * 2.4;
        }
      }

      p.vx = (p.vx + ax) * DAMP;
      p.vy = (p.vy + ay) * DAMP;
      const speed = Math.hypot(p.vx, p.vy);
      if (speed > MAX_SPEED) {
        p.vx *= MAX_SPEED / speed;
        p.vy *= MAX_SPEED / speed;
      }
      p.x += p.vx;
      p.y += p.vy;
    }
  }

  function draw(staticOnly) {
    ctx.clearRect(0, 0, width, height);
    for (let i = 0; i < particles.length; i += 1) {
      const p = particles[i];
      ctx.fillStyle = `rgb(${p.r}, ${p.g}, ${p.b})`;
      ctx.beginPath();
      ctx.arc(p.x, p.y, DOT_RADIUS, 0, Math.PI * 2);
      ctx.fill();
    }
  }

  function frame(now) {
    if (!running) return;
    if (visible && built && !reduceMotion) {
      step(now);
      draw(false);
    }
    raf = window.requestAnimationFrame(frame);
  }

  function start() {
    if (running) return;
    running = true;
    raf = window.requestAnimationFrame(frame);
  }

  function stop() {
    running = false;
    if (raf) window.cancelAnimationFrame(raf);
    raf = 0;
  }

  function localPoint(event) {
    const box = canvas.getBoundingClientRect();
    return {
      x: event.clientX - box.left,
      y: event.clientY - box.top,
    };
  }

  function onPointerMove(event) {
    if (event.pointerType && event.pointerType !== "mouse") return;
    const point = localPoint(event);
    pointerX = point.x;
    pointerY = point.y;
    pointerInside =
      point.x > -40 && point.y > -40 && point.x < width + 40 && point.y < height + 40;
    if (reduceMotion) return;
    if (!running) start();
  }

  function onPointerLeave() {
    pointerInside = false;
    pointerX = -9999;
    pointerY = -9999;
  }

  function onPointerDown(event) {
    if (event.pointerType && event.pointerType !== "mouse") return;
    if (reduceMotion || !built) return;
    if (event.target.closest("a, button, input, textarea, select, label")) return;
    const point = localPoint(event);
    const pad = 28;
    const nearType = particles.some((p) => Math.hypot(p.x - point.x, p.y - point.y) < 42);
    if (!nearType && (point.x < -pad || point.y < -pad || point.x > width + pad || point.y > height + pad)) {
      return;
    }
    if (!nearType) return;
    splash(point.x, point.y);
    if (!running) start();
  }

  function boot() {
    rebuild();
    if (!built) return;
    if (reduceMotion) {
      draw(true);
      return;
    }
    start();
  }

  const fontsReady = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();
  fontsReady.then(() => {
    boot();
  });

  window.addEventListener("pointermove", onPointerMove, { passive: true });
  window.addEventListener("pointerdown", onPointerDown, { passive: true });
  window.addEventListener("pointerleave", onPointerLeave);
  window.addEventListener("blur", onPointerLeave);

  let resizeTimer = 0;
  const rebuildSoon = () => {
    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(() => {
      rebuild();
      if (reduceMotion) draw(true);
    }, 80);
  };
  window.addEventListener("resize", rebuildSoon);
  if (typeof ResizeObserver !== "undefined") {
    new ResizeObserver(rebuildSoon).observe(composition);
  }

  if ("IntersectionObserver" in window) {
    new IntersectionObserver(
      ([entry]) => {
        visible = !!(entry && entry.isIntersecting);
        if (visible && !reduceMotion) start();
        if (!visible) stop();
      },
      { threshold: 0.08 }
    ).observe(hero);
  }

  document.addEventListener("visibilitychange", () => {
    if (document.hidden) stop();
    else if (visible && !reduceMotion) start();
  });
})();
