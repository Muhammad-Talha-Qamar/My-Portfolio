#!/usr/bin/env node
/**
 * Zip the WordPress theme after `npm run build` so images and dist assets
 * ship together as one uploadable package.
 */
import { spawn } from 'node:child_process';
import { mkdir } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const themeDir = path.join(root, 'wordpress-theme');
const outDir = path.join(root, 'backups');
const zipName = 'talbyte-portfolio-theme.zip';
const zipPath = path.join(outDir, zipName);

await mkdir(outDir, { recursive: true });

await new Promise((resolve, reject) => {
  const zip = spawn(
    'zip',
    ['-r', '-q', zipPath, 'talbyte-portfolio', '-x', '*.DS_Store'],
    { cwd: themeDir, stdio: 'inherit' }
  );
  zip.on('error', reject);
  zip.on('close', (code) => {
    if (code === 0) resolve();
    else reject(new Error(`zip exited with ${code}`));
  });
});

console.log(`Theme package → backups/${zipName}`);
