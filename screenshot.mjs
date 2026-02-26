import { chromium } from '/Users/giacomobogiani/Library/Caches/ms-playwright-go/1.50.1/package/index.mjs';
import { existsSync, mkdirSync, readdirSync } from 'fs';
import { join } from 'path';

const url = process.argv[2] || 'http://localhost:3000';
const label = process.argv[3] || '';
const dir = './temporary screenshots';

if (!existsSync(dir)) mkdirSync(dir, { recursive: true });

// Auto-increment filename
const existing = existsSync(dir) ? readdirSync(dir).filter(f => f.endsWith('.png')).length : 0;
const name = label ? `screenshot-${existing + 1}-${label}.png` : `screenshot-${existing + 1}.png`;
const outPath = join(dir, name);

const browser = await chromium.launch();
const page = await browser.newPage();
await page.setViewportSize({ width: 1440, height: 900 });
await page.goto(url, { waitUntil: 'networkidle' });
await page.screenshot({ path: outPath, fullPage: true });
await browser.close();

console.log(`Screenshot saved: ${outPath}`);
