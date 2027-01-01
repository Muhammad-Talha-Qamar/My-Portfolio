(() => {
  const rail = document.getElementById("rail");
  const bench = document.getElementById("bench");
  const stage = document.getElementById("stage");
  const nodesEl = document.getElementById("nodes");
  const wires = document.getElementById("wires");
  const shot = document.getElementById("shot");
  const screen = document.querySelector(".bench__screen");
  const logoPanel = document.getElementById("logoPanel");
  const logoMark = document.getElementById("logoMark");
  const skillsSection = document.getElementById("skills");

  if (!rail || !bench || !stage || !nodesEl || !wires || !shot || !screen || !logoPanel || !logoMark) {
    return;
  }

  const ICONS = {
    html: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4.136 3.012 5.85 21.04 12 22.9l6.15-1.86 1.714-18.028H4.136zm12.86 6.2H8.75l.22 2.46h7.76l-.66 7.01L12 19.51l-4.07-.83-.28-3.12h2.16l.14 1.56 2.05.42 2.05-.42.22-2.4H8.4l-.62-6.92h9.44l-.22 2.46z"/></svg>',
    css: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4.192 3.143h15.615l-1.42 16.034-6.404 1.812-6.37-1.81L4.192 3.143zM16.9 6.424l-9.8.002.158 1.736 7.88.002-.196 2.195H9.322l.157 1.736 5.3.002-.26 2.83-2.52.703-2.52-.71-.16-1.806H7.64l.33 3.426 4.03 1.14 4.02-1.14.56-6.25.32-3.866z"/></svg>',
    js: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 3h18v18H3V3zm13.525 13.707c-.131-.821-.666-1.511-2.252-2.155l-.776-.333c-.464-.203-.666-.388-.666-.666 0-.277.198-.48.51-.48.31 0 .504.13.666.48l1.508-.964c-.295-.666-.87-1.155-2.174-1.155-1.36 0-2.252.81-2.252 1.925 0 1.14.666 1.734 1.998 2.286l.61.26c.554.24.776.433.776.74 0 .36-.31.554-.776.554-.61 0-.96-.314-1.155-.832l-1.545.888c.37.888 1.214 1.554 2.73 1.554 1.62 0 2.798-.81 2.798-2.102zm-6.51.073c-.202.36-.388.666-.832.666-.425 0-.666-.222-.98-.666l-1.508.91c.37.74 1.11 1.277 2.51 1.277 1.51 0 2.49-.777 2.49-2.102V10.36H10.5v6.5z"/></svg>',
    ts: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 3h18v18H3V3zm10.71 14.86c.4.73 1.07 1.26 2.3 1.26 1.2 0 1.96-.6 1.96-1.55 0-.9-.52-1.32-1.74-1.84l-.6-.26c-1.73-.74-2.88-1.66-2.88-3.62 0-1.8 1.37-3.17 3.52-3.17 1.53 0 2.63.53 3.42 1.92l-1.87 1.2c-.41-.74-.86-1.03-1.55-1.03-.7 0-1.15.45-1.15 1.03 0 .72.45 1.01 1.48 1.46l.6.26c2.04.87 3.2 1.76 3.2 3.76 0 2.16-1.7 3.34-3.98 3.34-2.23 0-3.67-1.06-4.37-2.46l1.66-1.1zM8.06 9.12H12V7.5H4.3v1.62h2.36V19.2h1.4V9.12z"/></svg>',
    php: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 4.5C5.8 4.5.9 7.7.9 12S5.8 19.5 12 19.5 23.1 16.3 23.1 12 18.2 4.5 12 4.5zm-5.3 9.86H5.26l.86-4.3h1.9c1.55 0 2.2.66 1.96 1.9-.25 1.3-1.2 2.4-3.28 2.4zm.66-2.96c.1-.5-.16-.72-.74-.72h-.5l-.3 1.5h.5c.58 0 .94-.22 1.04-.78zm5.02 2.96H10.9l.86-4.3h1.62l-.2 1.02c.38-.76 1.04-1.16 1.86-1.16.2 0 .36.02.5.06l-.3 1.56c-.16-.04-.36-.08-.58-.08-.86 0-1.4.48-1.58 1.4l-.3 1.5zm4.96 0h-1.66l.2-1.02c-.4.78-1.06 1.16-1.88 1.16-1.18 0-1.78-.7-1.52-2.02l.5-2.46h1.66l-.44 2.2c-.14.7.1 1.04.7 1.04.64 0 1.08-.42 1.24-1.18l.4-2.06h1.66l-.86 4.34z"/></svg>',
    node: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 1.85 3.4 6.8v10.4L12 22.15l8.6-4.95V6.8L12 1.85zm0 2.02 6.7 3.85v.02L12 11.6 5.3 7.74 12 3.87zM5.05 9.2 11.2 12.7v7.08L5.05 16.3V9.2zm13.9 7.1-6.15 3.48V12.7l6.15-3.5v7.1z"/></svg>',
    next: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M11.572 0c-.176 0-.31.001-.358.007a19.76 19.76 0 0 1-.364.033C7.443.346 4.25 2.185 2.228 5.012a11.875 11.875 0 0 0-2.119 5.243c-.096.659-.108.854-.108 1.747s.012 1.089.108 1.748c.652 4.506 3.86 8.292 8.209 9.695.779.25 1.6.422 2.534.525.363.04 1.935.04 2.299 0 1.611-.178 2.977-.577 4.323-1.264.207-.106.247-.134.219-.158-.02-.013-.9-1.193-1.955-2.62l-1.919-2.592-2.404-3.558a338.739 338.739 0 0 0-2.422-3.556c-.009-.002-.018 1.579-.023 3.51-.007 3.38-.01 3.515-.052 3.595a.426.426 0 0 1-.206.214c-.075.037-.14.044-.495.044H7.81l-.108-.068a.438.438 0 0 1-.157-.171l-.05-.106.006-4.703.007-4.705.072-.092a.645.645 0 0 1 .174-.143c.096-.047.134-.051.54-.051.478 0 .558.018.682.154.035.038 1.337 1.999 2.895 4.361a10760.433 10760.433 0 0 0 4.735 7.17l1.9 2.879.096-.063c.551-.385 1.372-1.142 1.859-1.745a11.96 11.96 0 0 0 2.5-5.052c.108-.625.12-.82.12-1.738 0-.918-.012-1.113-.12-1.738a11.89 11.89 0 0 0-2.263-5.122A12.016 12.016 0 0 0 13.03.203a19.4 19.4 0 0 0-1.458-.2zm5.084 7.255c.12 0 .14.015.198.1.041.06.052.176.052 1.52v1.45l-1.244-1.89a38.3 38.3 0 0 1-1.242-1.91c0-.016.986-.03 2.236-.03z"/></svg>',
    react: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 10.11c1.03 0 1.87.84 1.87 1.89 0 1-.84 1.85-1.87 1.85S10.13 13 10.13 12c0-1.05.84-1.89 1.87-1.89zM7.37 20c.63.38 1.37.15 2.02-.45.73.1 1.5.16 2.28.16.83 0 1.63-.07 2.4-.2.66.62 1.4.86 2.03.48.78-.45.98-1.56.62-2.9.5-.55.96-1.17 1.37-1.83 1.4-.16 2.4-.8 2.4-1.7s-1-1.54-2.4-1.7c-.4-.66-.87-1.28-1.37-1.83.36-1.34.16-2.45-.62-2.9-.63-.38-1.37-.14-2.03.48A16.7 16.7 0 0 0 12 4.3c-.78 0-1.55.06-2.28.16C9.07 3.86 8.33 3.63 7.7 4.01c-.78.45-.98 1.56-.62 2.9-.5.55-.97 1.17-1.37 1.83-1.4.16-2.4.8-2.4 1.7s1 1.54 2.4 1.7c.41.66.87 1.28 1.37 1.83-.36 1.34-.16 2.45.62 2.9zm.92-1.6c-.2.12-.58-.08-.9-.72.4.16.84.3 1.3.4-.14.16-.27.27-.4.32zm7.42 0c-.13-.05-.26-.16-.4-.32.46-.1.9-.24 1.3-.4-.32.64-.7.84-.9.72zM12 17.7c-.7 0-1.37-.05-2-.15.5-.7.95-1.5 1.34-2.36.22.02.44.03.66.03s.44-.01.66-.03c.39.86.84 1.66 1.34 2.36-.63.1-1.3.15-2 .15zm-4.4-2.16c-.18-.5-.3-1.04-.36-1.6.55-.3 1.16-.57 1.82-.8.1.5.24.98.4 1.45-.7.28-1.33.6-1.86.95zm8.8 0c-.53-.35-1.16-.67-1.86-.95.16-.47.3-.95.4-1.45.66.23 1.27.5 1.82.8-.06.56-.18 1.1-.36 1.6zM4.7 12c0-.34.5-.7 1.38-.94.1.66.28 1.34.52 2-.88.2-1.9.08-1.9-.06zm14.6 0c0 .14-1.02.26-1.9.06.24-.66.42-1.34.52-2 .88.24 1.38.6 1.38.94zM7.6 8.46c.53.35 1.16.67 1.86.95-.16.47-.3.95-.4 1.45-.66-.23-1.27-.5-1.82-.8.06-.56.18-1.1.36-1.6zm8.8 0c.18.5.3 1.04.36 1.6-.55.3-1.16.57-1.82.8-.1-.5-.24-.98-.4-1.45.7-.28 1.33-.6 1.86-.95zM12 6.3c.7 0 1.37.05 2 .15-.5.7-.95 1.5-1.34 2.36-.22-.02-.44-.03-.66-.03s-.44.01-.66.03C11.0 7.95 10.5 7.15 10 6.45c.63-.1 1.3-.15 2-.15zM8.31 5.6c.13.05.26.16.4.32-.46.1-.9.24-1.3.4.32-.64.7-.84.9-.72zm7.38 0c.2-.12.58.08.9.72-.4-.16-.84-.3-1.3-.4.14-.16.27-.27.4-.32z"/></svg>',
    wordpress: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zM3.443 12c0-1.226.267-2.39.742-3.44L8.02 19.21A8.56 8.56 0 0 1 3.443 12zm8.557 8.557a8.5 8.5 0 0 1-2.51-.376l2.666-7.747 2.73 7.48a.77.77 0 0 0 .062.13 8.52 8.52 0 0 1-2.948.513zm1.2-12.55c.533-.028 1.014-.084 1.014-.084.477-.056.42-.758-.058-.73 0 0-1.434.113-2.358.113-.87 0-2.33-.113-2.33-.113-.478-.028-.534.702-.057.73 0 0 .452.056.93.084l1.38 3.784-1.94 5.814L6.5 7.997c.533-.028 1.014-.084 1.014-.084.477-.056.42-.758-.058-.73 0 0-1.433.113-2.357.113-.166 0-.36-.004-.57-.01A8.54 8.54 0 0 1 12 3.443c2.226 0 4.254.85 5.776 2.242-.037-.002-.072-.007-.11-.007-1.12 0-1.915.973-1.915 2.02 0 .938.54 1.732 1.116 2.67.433.757.934 1.73.934 3.136 0 .973-.374 2.103-.867 3.676l-1.137 3.797-4.117-12.23zm3.9 11.85 2.507-7.247c.47-1.174.626-2.11.626-2.945 0-.303-.02-.584-.057-.85A8.51 8.51 0 0 1 20.557 12a8.55 8.55 0 0 1-3.457 6.857z"/></svg>',
    supabase: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.35 21.66c-.5.63-1.52.28-1.52-.54V13.7h8.3c1.5 0 2.34 1.74 1.4 2.9L13.35 21.66zM10.65 2.34c.5-.63 1.52-.28 1.52.54V10.3H3.87c-1.5 0-2.34-1.74-1.4-2.9L10.65 2.34z"/></svg>',
    postgres: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.4 2.1c-1.8.1-3.3.7-4.3 1.5C6.6 2.7 4.7 3.4 3.8 5.1c-.7 1.3-.6 3.1.2 4.5.3.5.4 1.3.2 2.1-.3 1.2-.2 2.7.6 3.8.5.7 1.3 1.1 2.1 1.2.2 1.3.9 2.4 2 3 1.4.8 3.3.6 4.5-.4.6 1.1 1.8 1.8 3.1 1.8 2.3 0 4.1-1.9 4.1-4.2 0-.6-.1-1.2-.4-1.7.9-.7 1.5-1.8 1.5-3.1 0-1.4-.7-2.6-1.8-3.3.2-.6.3-1.2.3-1.8 0-2.6-2.4-4.7-5.8-4.9zm.3 2.1c2.3.1 3.9 1.4 3.9 3.1 0 .5-.1.9-.3 1.3l-.5.8.8.4c.7.4 1.1 1.1 1.1 1.9 0 .9-.5 1.6-1.2 2l-.7.4.4.7c.2.3.3.7.3 1.1 0 1.2-.9 2.1-2.1 2.1-.9 0-1.6-.5-1.9-1.3l-.5-1.2-.9.9c-.7.7-1.8.8-2.6.3-.6-.4-1-1-1.1-1.8l-.1-.9h-.9c-.5 0-.9-.2-1.1-.6-.4-.6-.4-1.5-.2-2.3.3-1.1.1-2.3-.5-3.2-.5-.8-.5-1.8-.1-2.6.5-1 1.7-1.5 2.8-1.1l.9.4.7-.7c.7-.7 1.8-1.1 3.1-1.2z"/></svg>',
    api: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.2 6.1 2.8 12l4.4 5.9 1.6-1.2L5.3 12l3.5-4.7-1.6-1.2zm9.6 0-1.6 1.2L18.7 12l-3.5 4.7 1.6 1.2L21.2 12l-4.4-5.9zM13.3 4.2 9.2 19.4l1.9.5 4.1-15.2-1.9-.5z"/></svg>',
    git: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.6 10.7 13.3 2.4a1.9 1.9 0 0 0-2.7 0L8.8 4.2l2.3 2.3a2.2 2.2 0 0 1 2.8 2.8l2.2 2.2a2.2 2.2 0 1 1-1.1 1.1l-2.1-2.1v5.5a2.2 2.2 0 1 1-1.6 0V9.4a2.2 2.2 0 0 1-1.2-2.9L8 4.3 2.4 9.9a1.9 1.9 0 0 0 0 2.7l8.3 8.3a1.9 1.9 0 0 0 2.7 0l8.2-8.2a1.9 1.9 0 0 0 0-2.7z"/></svg>',
    github: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2C6.48 2 2 6.58 2 12.26c0 4.52 2.87 8.35 6.84 9.71.5.1.68-.22.68-.48 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .07 1.53 1.06 1.53 1.06.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.55-1.14-4.55-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.31.1-2.73 0 0 .84-.27 2.75 1.05A9.3 9.3 0 0 1 12 6.84c.85.004 1.71.12 2.51.35 1.9-1.32 2.74-1.05 2.74-1.05.55 1.42.2 2.47.1 2.73.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.49A10.03 10.03 0 0 0 22 12.26C22 6.58 17.52 2 12 2z"/></svg>',
    vscode: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.82 2.2 8.86 9.96 4.7 6.74 2.4 8.02v7.96l2.3 1.28 4.16-3.22 8.96 7.76 3.78-1.72V3.92L17.82 2.2zm.38 4.18v11.24L12.1 12l6.1-5.62zM5.02 9.7l2.46 2.3-2.46 2.3V9.7z"/></svg>',
    cursor: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.2 20.4 7v10L12 21.8 3.6 17V7L12 2.2zm0 2.3L6.1 7.7v8.6L12 19.5l5.9-3.2V7.7L12 4.5zm0 2.3 3.7 2v4.4L12 15.5l-3.7-2V9.1L12 6.8z"/></svg>',
    hostinger: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v3A1.5 1.5 0 0 1 18.5 10h-13A1.5 1.5 0 0 1 4 8.5v-3zm0 10A1.5 1.5 0 0 1 5.5 14h13a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-3zM7 7.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5zm0 10a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5z"/></svg>',
  };

  const SKILL_META = {
    html: { name: "HTML5" },
    css: { name: "CSS" },
    js: { name: "JavaScript" },
    ts: { name: "TypeScript" },
    php: { name: "PHP" },
    node: { name: "Node.js" },
    next: { name: "Next.js" },
    react: { name: "React" },
    wordpress: { name: "WordPress" },
    supabase: { name: "Supabase" },
    postgres: { name: "PostgreSQL" },
    api: { name: "REST APIs" },
    git: { name: "Git" },
    github: { name: "GitHub" },
    vscode: { name: "VS Code" },
    cursor: { name: "Cursor" },
    hostinger: { name: "Hostinger" },
  };

  const PROJECTS = Array.isArray(window.talbyteSkillsBench?.projects)
    ? window.talbyteSkillsBench.projects
    : [];

  if (!PROJECTS.length) {
    return;
  }

  const imageCache = new Map();

  function preloadImage(url) {
    if (!url || imageCache.has(url)) return imageCache.get(url);
    const img = new Image();
    img.decoding = "async";
    img.src = url;
    imageCache.set(url, img);
    return img;
  }

  PROJECTS.forEach((project) => {
    preloadImage(project.image);
    preloadImage(project.logo);
    preloadImage(project.aura);
  });

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  let activeId = PROJECTS[0].id;
  let pipelineTimer = 0;

  function projectById(id) {
    return PROJECTS.find((project) => project.id === id) || PROJECTS[0];
  }

  function renderRail() {
    PROJECTS.forEach((project) => {
      const button = document.createElement("button");
      button.className = "rail__btn";
      button.type = "button";
      button.role = "tab";
      button.dataset.project = project.id;
      button.textContent = project.name;
      button.addEventListener("click", () => selectProject(project.id));
      rail.appendChild(button);
    });
  }

  function placeNodes(count) {
    const nodes = [...nodesEl.querySelectorAll(".node")];
    const desktop = window.innerWidth >= 980;
    nodes.forEach((node, index) => {
      if (!desktop) {
        node.style.left = "";
        node.style.top = "";
        return;
      }
      const side = index < Math.ceil(count / 2) ? "left" : "right";
      const group = side === "left" ? nodes.slice(0, Math.ceil(count / 2)) : nodes.slice(Math.ceil(count / 2));
      const local = side === "left" ? index : index - Math.ceil(count / 2);
      const span = Math.max(group.length - 1, 1);
      node.style.left = side === "left" ? "14%" : "86%";
      node.style.top = `${16 + (local / span) * 68}%`;
    });
  }

  function drawWires() {
    if (window.innerWidth < 980) {
      wires.innerHTML = "";
      return;
    }
    const stageBox = stage.getBoundingClientRect();
    const screenBox = screen.getBoundingClientRect();
    const cx = screenBox.left + screenBox.width / 2 - stageBox.left;
    const cy = screenBox.top + screenBox.height / 2 - stageBox.top;
    wires.setAttribute("viewBox", `0 0 ${stageBox.width} ${stageBox.height}`);
    wires.innerHTML = [...nodesEl.querySelectorAll(".node")]
      .map((node) => {
        const box = node.getBoundingClientRect();
        const x = box.left + box.width / 2 - stageBox.left;
        const y = box.top + box.height / 2 - stageBox.top;
        const mx = (x + cx) / 2;
        return `<path d="M ${x} ${y} C ${mx} ${y}, ${mx} ${cy}, ${cx} ${cy}"></path>`;
      })
      .join("");
  }

  function runPipeline() {
    const steps = [...document.querySelectorAll("#pipeline li")];
    steps.forEach((step) => step.classList.remove("is-on"));
    window.clearTimeout(pipelineTimer);
    if (reduceMotion) {
      steps.forEach((step) => step.classList.add("is-on"));
      return;
    }
    steps[0]?.classList.add("is-on");
    pipelineTimer = window.setTimeout(() => {
      steps[1]?.classList.add("is-on");
      pipelineTimer = window.setTimeout(() => steps[2]?.classList.add("is-on"), 280);
    }, 280);
  }

  function paintProject(project) {
    document.getElementById("tag").textContent = project.tag;
    document.getElementById("project-title").textContent = project.name;
    document.getElementById("project-blurb").textContent = project.blurb;
    document.getElementById("project-live").href = project.url;
    if (project.logo) {
      screen.classList.add("is-logo");
      logoPanel.hidden = false;
      logoPanel.style.setProperty("--logo-bg", `url("${project.aura}")`);
      logoMark.src = project.logo;
      logoMark.alt = project.name + " logo";
      shot.removeAttribute("src");
      shot.alt = "";
    } else {
      screen.classList.remove("is-logo");
      logoPanel.hidden = true;
      logoPanel.style.removeProperty("--logo-bg");
      logoMark.removeAttribute("src");
      logoMark.alt = "";
      const cached = preloadImage(project.image);
      shot.src = cached && cached.src ? cached.src : project.image;
      shot.alt = project.name + " preview";
    }

    nodesEl.innerHTML = project.skills
      .map((id, index) => {
        const meta = SKILL_META[id] || { name: id };
        return `<button class="node" type="button" data-skill="${id}" style="--delay:${index * 45}ms"><span class="node__icon">${ICONS[id] || ""}</span><span class="node__name">${meta.name}</span></button>`;
      })
      .join("");

    placeNodes(project.skills.length);
    rail.querySelectorAll(".rail__btn").forEach((button) => {
      button.classList.toggle("is-active", button.dataset.project === project.id);
      button.setAttribute("aria-selected", button.dataset.project === project.id ? "true" : "false");
    });
  }

  function selectProject(id) {
    const project = projectById(id);
    activeId = project.id;
    bench.classList.remove("is-wired");
    bench.classList.add("is-switching");
    window.setTimeout(() => {
      paintProject(project);
      bench.classList.remove("is-switching");
      requestAnimationFrame(() => {
        bench.classList.add("is-wired");
        drawWires();
        runPipeline();
      });
    }, reduceMotion ? 0 : 180);
  }

  renderRail();
  selectProject(activeId);

  window.addEventListener("resize", () => {
    placeNodes(projectById(activeId).skills.length);
    drawWires();
  });

  window.addEventListener("keydown", (event) => {
    if (event.key !== "ArrowRight" && event.key !== "ArrowLeft") return;
    if (!skillsSection?.contains(document.activeElement)) return;
    const index = PROJECTS.findIndex((project) => project.id === activeId);
    const next = event.key === "ArrowRight" ? index + 1 : index - 1;
    const project = PROJECTS[(next + PROJECTS.length) % PROJECTS.length];
    selectProject(project.id);
  });
})();
