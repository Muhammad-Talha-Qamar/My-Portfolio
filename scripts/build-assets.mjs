#!/usr/bin/env node
/**
 * Minify theme CSS/JS and compress heavy PNGs used on first paint.
 * Output → wordpress-theme/talbyte-portfolio/assets/dist/
 */
import * as esbuild from 'esbuild';
import sharp from 'sharp';
import { mkdir, readFile, writeFile, copyFile, access } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const themeAssets = path.join(root, 'wordpress-theme/talbyte-portfolio/assets');
const dist = path.join(themeAssets, 'dist');

async function exists(p) {
  try {
    await access(p);
    return true;
  } catch {
    return false;
  }
}

async function minifyCss(src, dest) {
  const css = await readFile(src, 'utf8');
  const result = await esbuild.transform(css, {
    loader: 'css',
    minify: true,
    legalComments: 'none',
  });
  await writeFile(dest, result.code);
  return { before: css.length, after: result.code.length };
}

async function minifyJs(src, dest) {
  await esbuild.build({
    entryPoints: [src],
    outfile: dest,
    bundle: false,
    minify: true,
    legalComments: 'none',
    target: ['es2018'],
    logLevel: 'silent',
  });
  const before = (await readFile(src)).length;
  const after = (await readFile(dest)).length;
  return { before, after };
}

async function toWebp(srcRel, quality = 78) {
  const src = path.join(themeAssets, srcRel);
  if (!(await exists(src))) return null;
  const destRel = srcRel.replace(/\.(png|jpe?g)$/i, '.webp');
  const dest = path.join(themeAssets, destRel);
  await sharp(src).webp({ quality, effort: 4 }).toFile(dest);
  const before = (await readFile(src)).length;
  const after = (await readFile(dest)).length;
  return { srcRel, destRel, before, after };
}

function kb(n) {
  return `${(n / 1024).toFixed(1)}KB`;
}

await mkdir(dist, { recursive: true });

const css = await minifyCss(
  path.join(themeAssets, 'style.css'),
  path.join(dist, 'style.min.css')
);
const main = await minifyJs(
  path.join(themeAssets, 'main.js'),
  path.join(dist, 'main.min.js')
);
const aos = await minifyJs(
  path.join(themeAssets, 'aos-init.js'),
  path.join(dist, 'aos-init.min.js')
);
const scrollFx = await minifyJs(
  path.join(themeAssets, 'scroll-fx.js'),
  path.join(dist, 'scroll-fx.min.js')
);
const intro = await minifyJs(
  path.join(themeAssets, 'intro-loader.js'),
  path.join(dist, 'intro-loader.min.js')
);
const leaves = await minifyJs(
  path.join(themeAssets, 'falling-leaves.js'),
  path.join(dist, 'falling-leaves.min.js')
);
const grid = await minifyJs(
  path.join(themeAssets, 'interactive-grid.js'),
  path.join(dist, 'interactive-grid.min.js')
);
const water = await minifyJs(
  path.join(themeAssets, 'hero-water-type.js'),
  path.join(dist, 'hero-water-type.min.js')
);
const touchType = await minifyJs(
  path.join(themeAssets, 'hero-touch-type.js'),
  path.join(dist, 'hero-touch-type.min.js')
);
const touchMotion = await minifyJs(
  path.join(themeAssets, 'touch-motion.js'),
  path.join(dist, 'touch-motion.min.js')
);
const dial = await minifyJs(
  path.join(themeAssets, 'scroll-dial.js'),
  path.join(dist, 'scroll-dial.min.js')
);
const bench = await minifyJs(
  path.join(themeAssets, 'skills-bench.js'),
  path.join(dist, 'skills-bench.min.js')
);
const headingType = await minifyJs(
  path.join(themeAssets, 'heading-type.js'),
  path.join(dist, 'heading-type.min.js')
);

const images = [];
for (const img of ['images/main.jpg']) {
  const r = await toWebp(img, 80);
  if (r) images.push(r);
}

const thumbsDir = path.join(themeAssets, 'images/thumbs');
try {
  const { readdir } = await import('node:fs/promises');
  const thumbs = (await readdir(thumbsDir)).filter((f) => /\.jpe?g$/i.test(f));
  for (const f of thumbs) {
    const srcRel = `images/thumbs/${f}`;
    const src = path.join(themeAssets, srcRel);
    const destRel = srcRel.replace(/\.jpe?g$/i, '.webp');
    const dest = path.join(themeAssets, destRel);
    await sharp(src)
      .resize({ width: 720, withoutEnlargement: true })
      .webp({ quality: 72, effort: 4 })
      .toFile(dest);
    const before = (await readFile(src)).length;
    const after = (await readFile(dest)).length;
    images.push({ srcRel, destRel, before, after });
  }
} catch {
  /* thumbs optional */
}

const manifest = {
  builtAt: new Date().toISOString(),
  css: { file: 'dist/style.min.css', ...css },
  js: {
    main: { file: 'dist/main.min.js', ...main },
    aosInit: { file: 'dist/aos-init.min.js', ...aos },
    scrollFx: { file: 'dist/scroll-fx.min.js', ...scrollFx },
    intro: { file: 'dist/intro-loader.min.js', ...intro },
    leaves: { file: 'dist/falling-leaves.min.js', ...leaves },
    grid: { file: 'dist/interactive-grid.min.js', ...grid },
    water: { file: 'dist/hero-water-type.min.js', ...water },
    touchType: { file: 'dist/hero-touch-type.min.js', ...touchType },
    touchMotion: { file: 'dist/touch-motion.min.js', ...touchMotion },
    dial: { file: 'dist/scroll-dial.min.js', ...dial },
    bench: { file: 'dist/skills-bench.min.js', ...bench },
    headingType: { file: 'dist/heading-type.min.js', ...headingType },
  },
  webp: images,
};
await writeFile(path.join(dist, 'manifest.json'), JSON.stringify(manifest, null, 2));

console.log('Build complete → assets/dist/');
console.log(`  CSS  ${kb(css.before)} → ${kb(css.after)}`);
console.log(`  JS   ${kb(main.before)} → ${kb(main.after)}`);
console.log(`  AOS  ${kb(aos.before)} → ${kb(aos.after)}`);
console.log(`  FX   ${kb(scrollFx.before)} → ${kb(scrollFx.after)}`);
console.log(`  INTRO ${kb(intro.before)} → ${kb(intro.after)}`);
console.log(`  LEAVES ${kb(leaves.before)} → ${kb(leaves.after)}`);
console.log(`  GRID ${kb(grid.before)} → ${kb(grid.after)}`);
console.log(`  WATER ${kb(water.before)} → ${kb(water.after)}`);
console.log(`  TOUCHTYPE ${kb(touchType.before)} → ${kb(touchType.after)}`);
console.log(`  TOUCH ${kb(touchMotion.before)} → ${kb(touchMotion.after)}`);
console.log(`  DIAL ${kb(dial.before)} → ${kb(dial.after)}`);
console.log(`  BENCH ${kb(bench.before)} → ${kb(bench.after)}`);
console.log(`  HEADS ${kb(headingType.before)} → ${kb(headingType.after)}`);
for (const img of images) {
  console.log(`  WEBP ${img.srcRel} ${kb(img.before)} → ${img.destRel} ${kb(img.after)}`);
}
