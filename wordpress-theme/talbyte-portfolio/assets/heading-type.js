(() => {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const headings = [...document.querySelectorAll("[data-heading-type]")];
  if (!headings.length) return;

  const lite = document.documentElement.classList.contains("is-lite");
  const TYPE_MS = lite ? 54 : 44;
  const DELETE_MS = lite ? 34 : 26;
  const HOLD_MS = 1700;
  const EMPTY_MS = 420;

  const items = [];
  let timer = 0;
  let started = false;

  function currentContentNodes(root) {
    const nodes = [];
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    let node = walker.nextNode();
    while (node) {
      if (node.nodeValue && node.nodeValue.trim()) nodes.push(node);
      else if (node.nodeValue === "") nodes.push(node);
      node = walker.nextNode();
    }
    return nodes;
  }

  function collectTextNodes(root) {
    const raw = [];
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    let node = walker.nextNode();
    while (node) {
      if (node.nodeValue) raw.push({ node, full: node.nodeValue });
      node = walker.nextNode();
    }

    const content = raw.filter((part) => part.full.trim());
    if (!content.length) return [];

    content.forEach((part, index) => {
      let text = part.full.replace(/\s+/g, " ");
      if (index === 0) text = text.replace(/^\s+/, "");
      if (index === content.length - 1) text = text.replace(/\s+$/, "");
      part.node.nodeValue = text;
      part.full = text;
    });

    return content.filter((part) => part.full);
  }

  function fullText(parts) {
    return parts.map((part) => part.full).join("");
  }

  function sourceOf(item) {
    return item.live || item.source;
  }

  function paint(item, count) {
    const source = sourceOf(item);
    const nodes = currentContentNodes(item.el);
    let left = count;
    for (let i = 0; i < source.length; i += 1) {
      const full = source[i] || "";
      const take = Math.max(0, Math.min(full.length, left));
      const next = take ? full.slice(0, take) : "";
      const node = nodes[i];
      if (node && node.nodeValue !== next) node.nodeValue = next;
      left -= full.length;
    }
  }

  function restore(item) {
    const nodes = currentContentNodes(item.el);
    for (let i = 0; i < item.source.length; i += 1) {
      const node = nodes[i];
      if (node && node.nodeValue !== item.source[i]) node.nodeValue = item.source[i];
    }
    item.live = null;
    item.el.classList.remove("is-heading-busy");
    item.index = item.source.join("").length;
    item.total = item.index;
    item.phase = "hold";
  }

  function setBusy(item, busy) {
    item.el.classList.toggle("is-heading-busy", busy);
  }

  function tickItem(item, now) {
    if (!item.visible || now < item.next) return;

    if (item.phase === "hold") {
      item.live = currentContentNodes(item.el).map((node) => node.nodeValue || "");
      item.total = item.live.join("").length;
      item.index = item.total;
      item.phase = "delete";
      item.next = now + DELETE_MS;
      setBusy(item, true);
      return;
    }

    if (item.phase === "delete") {
      item.index -= 1;
      paint(item, item.index);
      if (item.index <= 0) {
        item.phase = "empty";
        item.next = now + EMPTY_MS;
      } else {
        item.next = now + DELETE_MS;
      }
      return;
    }

    if (item.phase === "empty") {
      item.phase = "type";
      item.next = now + TYPE_MS;
      return;
    }

    item.index += 1;
    paint(item, item.index);
    if (item.index >= item.total) {
      item.phase = "hold";
      item.next = now + HOLD_MS;
      setBusy(item, false);
    } else {
      item.next = now + TYPE_MS;
    }
  }

  function anyVisible() {
    for (let i = 0; i < items.length; i += 1) {
      if (items[i].visible) return true;
    }
    return false;
  }

  function schedule() {
    if (timer || document.hidden || !anyVisible()) return;
    timer = window.setTimeout(run, lite ? 34 : 26);
  }

  function run() {
    timer = 0;
    if (document.hidden) return;
    const now = performance.now();
    for (let i = 0; i < items.length; i += 1) tickItem(items[i], now);
    schedule();
  }

  function startItem(item) {
    if (item.visible) return;
    item.visible = true;
    item.index = 0;
    item.phase = "type";
    item.next = performance.now() + 80;
    paint(item, 0);
    setBusy(item, true);
    schedule();
  }

  function stopItem(item) {
    if (!item.visible) return;
    item.visible = false;
    restore(item);
  }

  function boot() {
    if (started) return;
    started = true;

    headings.forEach((el) => {
      const parts = collectTextNodes(el);
      const text = fullText(parts).replace(/\s+/g, " ").trim();
      if (text.length < 2 || !parts.length) return;
      const source = parts.map((part) => part.full);
      const caret = document.createElement("span");
      caret.className = "heading-type__caret";
      caret.setAttribute("aria-hidden", "true");
      el.appendChild(caret);
      el.classList.add("is-heading-type");
      if (!el.getAttribute("aria-label")) el.setAttribute("aria-label", text);
      const height = Math.ceil(el.getBoundingClientRect().height);
      if (height > 0) el.style.minHeight = `${height}px`;
      items.push({
        el,
        source,
        total: source.join("").length,
        index: source.join("").length,
        live: null,
        phase: "hold",
        next: 0,
        visible: false,
      });
    });

    if (!items.length) return;

    const inView = (el) => {
      const rect = el.getBoundingClientRect();
      const viewH = window.innerHeight || 0;
      if (rect.height <= 0 || viewH <= 0) return false;
      const visible = Math.min(rect.bottom, viewH) - Math.max(rect.top, 0);
      return visible / rect.height >= 0.35;
    };

    const syncVisible = () => {
      items.forEach((item) => {
        if (inView(item.el)) startItem(item);
        else stopItem(item);
      });
    };

    if ("IntersectionObserver" in window) {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            const item = items.find((candidate) => candidate.el === entry.target);
            if (!item) return;
            if (entry.isIntersecting && entry.intersectionRatio >= 0.35) startItem(item);
            else stopItem(item);
          });
        },
        { threshold: [0, 0.35, 0.7] }
      );
      items.forEach((item) => io.observe(item.el));
    }

    let scrollRaf = 0;
    const onScroll = () => {
      if (scrollRaf) return;
      scrollRaf = window.requestAnimationFrame(() => {
        scrollRaf = 0;
        syncVisible();
      });
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    syncVisible();

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        if (timer) {
          window.clearTimeout(timer);
          timer = 0;
        }
        return;
      }
      schedule();
    });
  }

  function whenReady(cb) {
    const fonts = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();
    const introDone = () => document.documentElement.dataset.intro === "done";
    fonts.then(() => {
      if (introDone()) {
        cb();
        return;
      }
      const mo = new MutationObserver(() => {
        if (!introDone()) return;
        mo.disconnect();
        cb();
      });
      mo.observe(document.documentElement, { attributes: true, attributeFilter: ["data-intro"] });
    });
  }

  whenReady(boot);
})();
