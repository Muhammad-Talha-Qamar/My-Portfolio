(() => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (reduceMotion) return;

  const root = document.documentElement;
  const cheap =
    root.classList.contains("is-lite") ||
    root.classList.contains("is-touch") ||
    window.innerWidth < 768;
  const SPRITE = cheap ? 96 : 256;
  const FRAME_MS = cheap ? 42 : 16;
  const MAX_DPR = cheap ? 1 : 2;
  const MAX_DT = 3;
  const COLORS = [
    "#f36b21",
    "#e8590c",
    "#d9480f",
    "#f08c00",
    "#c2410c",
    "#b45309",
    "#e67700",
    "#a61e4d",
  ];

  // Half-leaf outline (mirrored for a crisp maple silhouette)
  const MAPLE = [
    [0, -1],
    [0.15, -0.6],
    [0.35, -0.75],
    [0.3, -0.35],
    [0.75, -0.55],
    [0.62, -0.25],
    [0.95, -0.1],
    [0.55, 0.1],
    [0.62, 0.3],
    [0.25, 0.25],
    [0.08, 0.45],
  ];

  const defaults = {
    count: 28,
    size: [26, 58],
    speed: [0.45, 1.2],
    wind: [-0.2, 0.7],
    sway: [0.55, 1.65],
    rotationSpeed: [-1.35, 1.35],
    opacity: 0.96,
  };

  function lerpRange(range, t) {
    if (typeof range === "number") return range;
    return range[0] + (range[1] - range[0]) * t;
  }

  function maxRange(range) {
    return typeof range === "number" ? range : Math.max(range[0], range[1]);
  }

  function traceMaple(ctx) {
    ctx.beginPath();
    MAPLE.forEach(([x, y], i) => {
      if (i === 0) ctx.moveTo(x, y);
      else ctx.lineTo(x, y);
    });
    for (let i = MAPLE.length - 1; i >= 0; i -= 1) {
      const [x, y] = MAPLE[i];
      ctx.lineTo(-x, y);
    }
    ctx.closePath();
  }

  function drawVeins(ctx) {
    ctx.beginPath();
    ctx.moveTo(0, 0.95);
    ctx.lineTo(0, 0.4);
    ctx.lineTo(0, -0.85);
    for (const side of [1, -1]) {
      ctx.moveTo(0, 0.4);
      ctx.lineTo(0.82 * side, -0.1);
      ctx.moveTo(0, 0.4);
      ctx.lineTo(0.62 * side, -0.48);
      ctx.moveTo(0, 0.15);
      ctx.lineTo(0.42 * side, 0.22);
    }
    ctx.stroke();
  }

  function makeSprite(color) {
    const canvas = document.createElement("canvas");
    canvas.width = SPRITE;
    canvas.height = SPRITE;
    const ctx = canvas.getContext("2d");
    if (!ctx) return canvas;

    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = cheap ? "low" : "high";
    ctx.translate(SPRITE / 2, SPRITE / 2);
    ctx.scale(SPRITE * 0.47, SPRITE * 0.47);

    // Soft ground shadow for depth
    ctx.save();
    ctx.translate(0.08, 0.1);
    traceMaple(ctx);
    ctx.fillStyle = "rgba(0, 0, 0, 0.28)";
    ctx.fill();
    ctx.restore();

    traceMaple(ctx);
    const body = ctx.createLinearGradient(-1, -1.05, 0.9, 1.15);
    body.addColorStop(0, "#ffe8cc");
    body.addColorStop(0.18, color);
    body.addColorStop(0.55, color);
    body.addColorStop(0.82, "#7a1f08");
    body.addColorStop(1, "#2a0c04");
    ctx.fillStyle = body;
    ctx.fill();

    ctx.globalCompositeOperation = "source-atop";
    const gloss = ctx.createRadialGradient(-0.4, -0.5, 0.04, 0.05, 0.1, 1.25);
    gloss.addColorStop(0, "rgba(255, 255, 255, 0.45)");
    gloss.addColorStop(0.35, "rgba(255, 220, 180, 0.16)");
    gloss.addColorStop(0.7, "rgba(255, 255, 255, 0.02)");
    gloss.addColorStop(1, "rgba(0, 0, 0, 0.22)");
    ctx.fillStyle = gloss;
    ctx.fillRect(-1.25, -1.25, 2.5, 2.5);

    // Subtle mottling for realism
    const mottle = ctx.createRadialGradient(0.35, 0.2, 0.05, 0.2, 0.15, 0.7);
    mottle.addColorStop(0, "rgba(120, 30, 8, 0.18)");
    mottle.addColorStop(1, "rgba(120, 30, 8, 0)");
    ctx.fillStyle = mottle;
    ctx.fillRect(-1.25, -1.25, 2.5, 2.5);

    ctx.globalCompositeOperation = "source-over";
    ctx.strokeStyle = "rgba(55, 18, 0, 0.42)";
    ctx.lineCap = "round";
    ctx.lineJoin = "round";
    ctx.save();
    traceMaple(ctx);
    ctx.clip();
    ctx.lineWidth = 0.038;
    drawVeins(ctx);
    ctx.restore();

    ctx.lineWidth = 0.05;
    ctx.beginPath();
    ctx.moveTo(0, 0.45);
    ctx.lineTo(0, 1);
    ctx.stroke();

    // Crisp outer rim
    ctx.lineWidth = 0.028;
    ctx.strokeStyle = "rgba(255, 210, 150, 0.28)";
    traceMaple(ctx);
    ctx.stroke();

    return canvas;
  }

  function spawnLeaf(motion, width, height, variantCount, rand, scattered) {
    const rSize = rand();
    const size = lerpRange(motion.size, rSize);
    return {
      x: rand() * width,
      y: scattered ? rand() * height : -size - rand() * height * 0.25,
      rotation: rand() * 360,
      swayPhase: rand() * Math.PI * 2,
      flipPhase: rand() * Math.PI * 2,
      variant: Math.floor(rand() * Math.max(1, variantCount)),
      depth: 0.65 + rand() * 0.45,
      rSize,
      rSpeed: rand(),
      rWind: rand(),
      rSway: rand(),
      rRotation: rand(),
      rSwayFreq: rand(),
      rFlipFreq: rand(),
    };
  }

  function stepLeaf(leaf, dt, motion, width, height, variantCount, rand) {
    const size = lerpRange(motion.size, leaf.rSize) * leaf.depth;
    leaf.swayPhase += (0.01 + leaf.rSwayFreq * 0.02) * dt;
    leaf.flipPhase += (0.018 + leaf.rFlipFreq * 0.035) * dt;

    const sway =
      Math.sin(leaf.swayPhase) * lerpRange(motion.sway, leaf.rSway);
    leaf.x += (lerpRange(motion.wind, leaf.rWind) + sway) * dt;

    const fallBoost = 0.58 + 0.42 * Math.abs(Math.cos(leaf.swayPhase));
    leaf.y += lerpRange(motion.speed, leaf.rSpeed) * fallBoost * leaf.depth * dt;
    leaf.rotation += lerpRange(motion.rotationSpeed, leaf.rRotation) * dt;

    if (leaf.y - size > height) {
      Object.assign(
        leaf,
        spawnLeaf(motion, width, height, variantCount, rand, false)
      );
      return;
    }

    const pad = size;
    if (leaf.x > width + pad) leaf.x = -pad;
    else if (leaf.x < -pad) leaf.x = width + pad;
  }

  class FallingLeaves {
    constructor(options = {}) {
      this.options = { ...defaults, ...options };
      this.leaves = [];
      this.sprites = COLORS.map(makeSprite);
      this.width = 0;
      this.height = 0;
      this.frame = 0;
      this.lastTime = 0;
      this.running = false;

      this.canvas = document.createElement("canvas");
      this.canvas.setAttribute("aria-hidden", "true");
      this.canvas.dataset.fallingLeaves = "";
      Object.assign(this.canvas.style, {
        position: "fixed",
        inset: "0",
        width: "100%",
        height: "100%",
        pointerEvents: "none",
        zIndex: "6",
      });
      this.ctx = this.canvas.getContext("2d", {
        alpha: true,
        desynchronized: true,
      });
      if (this.ctx) {
        this.ctx.imageSmoothingEnabled = true;
        this.ctx.imageSmoothingQuality = cheap ? "low" : "high";
      }
      this.lastDraw = 0;
      document.body.appendChild(this.canvas);

      this.onResize = () => this.resize();
      this.onVisibility = () => {
        if (document.hidden) this.stop();
        else if (!this.prefersStill()) this.start();
      };
      this.onMotionChange = () => {
        if (this.prefersStill()) {
          this.stop();
          this.ctx?.clearRect(0, 0, this.width, this.height);
        } else {
          this.start();
        }
      };

      this.reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
      this.reducedMotion.addEventListener?.("change", this.onMotionChange);
      window.addEventListener("resize", this.onResize, { passive: true });
      document.addEventListener("visibilitychange", this.onVisibility);

      this.resize();
      this.syncCount(true);
      if (this.options.autoStart !== false) this.start();
    }

    get motion() {
      const o = this.options;
      return {
        size: o.size ?? defaults.size,
        speed: o.speed ?? defaults.speed,
        wind: o.wind ?? defaults.wind,
        sway: o.sway ?? defaults.sway,
        rotationSpeed: o.rotationSpeed ?? defaults.rotationSpeed,
      };
    }

    prefersStill() {
      return this.reducedMotion.matches;
    }

    resize() {
      const dpr = Math.min(window.devicePixelRatio || 1, MAX_DPR);
      this.width = window.innerWidth;
      this.height = window.innerHeight;
      this.canvas.width = Math.max(1, Math.round(this.width * dpr));
      this.canvas.height = Math.max(1, Math.round(this.height * dpr));
      if (this.ctx) {
        this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        this.ctx.imageSmoothingEnabled = true;
        this.ctx.imageSmoothingQuality = cheap ? "low" : "high";
      }
      this.syncCount(false);
    }

    syncCount(scatter) {
      const lite = document.documentElement.classList.contains("is-lite");
      const touch = document.documentElement.classList.contains("is-touch");
      const narrow = window.innerWidth < 768;
      const tiny = window.innerWidth < 240;
      const target = Math.max(
        0,
        Math.floor(
          tiny
            ? Math.min(this.options.count, 4)
            : cheap || lite || touch || narrow
              ? Math.min(this.options.count, 6)
              : this.options.count
        )
      );
      const variants = this.sprites.length;
      while (this.leaves.length < target) {
        this.leaves.push(
          spawnLeaf(this.motion, this.width, this.height, variants, Math.random, scatter)
        );
      }
      this.leaves.length = target;
    }

    queueTick() {
      if (cheap) {
        this.frame = window.setTimeout(() => this.tick(performance.now()), FRAME_MS);
        return;
      }
      this.frame = requestAnimationFrame((t) => this.tick(t));
    }

    start() {
      if (this.running || this.prefersStill()) return;
      this.running = true;
      this.lastTime = 0;
      this.queueTick();
    }

    stop() {
      this.running = false;
      cancelAnimationFrame(this.frame);
      window.clearTimeout(this.frame);
    }

    tick(now) {
      if (!this.running) return;
      this.lastDraw = now;
      const dt = this.lastTime
        ? Math.min((now - this.lastTime) / (1000 / 60), MAX_DT)
        : 1;
      this.lastTime = now;

      const motion = this.motion;
      const variants = this.sprites.length;
      for (const leaf of this.leaves) {
        stepLeaf(leaf, dt, motion, this.width, this.height, variants, Math.random);
      }
      this.draw();
      this.queueTick();
    }

    draw() {
      const ctx = this.ctx;
      if (!ctx) return;
      ctx.clearRect(0, 0, this.width, this.height);
      ctx.imageSmoothingEnabled = !cheap;
      ctx.imageSmoothingQuality = cheap ? "low" : "high";
      ctx.globalAlpha = this.options.opacity ?? defaults.opacity;

      const maxSize = maxRange(this.motion.size);
      for (const leaf of this.leaves) {
        const sprite = this.sprites[leaf.variant];
        if (!sprite) continue;
        const size = lerpRange(this.motion.size, leaf.rSize) * leaf.depth;
        if (leaf.y < -maxSize || leaf.y > this.height + maxSize) continue;

        const rock = cheap ? 0 : 10 * Math.cos(leaf.swayPhase);
        ctx.save();
        ctx.translate(leaf.x, leaf.y);
        ctx.rotate(((leaf.rotation + rock) * Math.PI) / 180);
        if (!cheap) ctx.scale(Math.cos(leaf.flipPhase), 1);
        ctx.globalAlpha =
          (this.options.opacity ?? defaults.opacity) *
          (0.72 + leaf.depth * 0.28);
        ctx.drawImage(sprite, -size / 2, -size / 2, size, size);
        ctx.restore();
      }
      ctx.globalAlpha = 1;
    }

    destroy() {
      this.stop();
      window.removeEventListener("resize", this.onResize);
      document.removeEventListener("visibilitychange", this.onVisibility);
      this.reducedMotion.removeEventListener?.("change", this.onMotionChange);
      this.canvas.remove();
      this.leaves = [];
    }
  }

  function boot() {
    if (window.__talbyteLeaves) return;
    window.__talbyteLeaves = new FallingLeaves({
      count: cheap ? 6 : 26,
      size: [28, 62],
      speed: [0.42, 1.15],
      wind: [-0.18, 0.68],
      sway: [0.55, 1.7],
      opacity: 0.97,
    });
  }

  function whenIntroDone(cb) {
    if (document.documentElement.dataset.intro !== "pending") {
      cb();
      return;
    }
    const obs = new MutationObserver(() => {
      if (document.documentElement.dataset.intro !== "pending") {
        obs.disconnect();
        // Let the intro slide away before leaves appear
        window.setTimeout(cb, 280);
      }
    });
    obs.observe(document.documentElement, {
      attributes: true,
      attributeFilter: ["data-intro"],
    });
  }

  whenIntroDone(boot);
})();
