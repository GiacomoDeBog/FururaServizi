import { chromium } from '/Users/giacomobogiani/Library/Caches/ms-playwright-go/1.50.1/package/index.mjs';
import { existsSync, mkdirSync } from 'fs';

const url = process.argv[2] || 'http://localhost:3000';
const selector = process.argv[3] || '.cards-row';
const dir = './temporary screenshots';

if (!existsSync(dir)) mkdirSync(dir, { recursive: true });

const browser = await chromium.launch();
const page = await browser.newPage();
await page.setViewportSize({ width: 1440, height: 900 });
await page.goto(url, { waitUntil: 'networkidle' });

const el = await page.$(selector);
if (el) {
    await el.screenshot({ path: `${dir}/crop-${selector.replace(/[^a-z]/gi,'-')}.png` });
    console.log(`Saved crop of ${selector}`);
} else {
    console.log('Element not found:', selector);
}

await browser.close();
