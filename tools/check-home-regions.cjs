const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');
const { JSDOM } = require('jsdom');
(async () => {
  const cache = path.join(process.env.LOCALAPPDATA, 'ms-playwright');
  const shell = fs.readdirSync(cache).find(n => n.startsWith('chromium_headless_shell-'));
  const browser = await chromium.launch({ executablePath: path.join(cache, shell, 'chrome-headless-shell-win64', 'chrome-headless-shell.exe') });
  try {
    const page = await browser.newPage({ viewport: { width: 1040, height: 1248 } });
    await page.route('**/*', r => new URL(r.request().url()).hostname === 'localhost' ? r.continue() : r.abort());
    const results = {};
    for (const width of [1040, 390]) {
      await page.setViewportSize({ width, height: width === 390 ? 844 : 1248 });
      await page.goto('http://localhost:8882/?home-regions-check=1', { waitUntil: 'domcontentloaded' });
      await page.evaluate(async () => {
        await document.fonts.ready;
        const images = [...document.images].filter(i => new URL(i.src).hostname === 'localhost');
        images.forEach(i => { i.loading = 'eager'; });
        await Promise.race([Promise.all(images.map(i => i.decode().catch(() => {}))), new Promise(r => setTimeout(r, 4000))]);
      });
      results[width] = await page.evaluate(() => {
        const sections = [...document.querySelectorAll('section')];
        const select = s => document.querySelector(s);
        const protectedMarkup = {
          video: select('#home')?.outerHTML,
          menu: select('.speisen .row.text-start')?.outerHTML,
          news: sections.find(s => s.querySelector('.card'))?.querySelector('.container.px-4.pt-3')?.outerHTML,
          hours: select('.oeffnungzeiten .lead')?.outerHTML,
        };
        const boxes = {};
        for (const s of ['.wiese', '.riss-container', '.kontakt', '.vorstellung', '.brand img']) {
          const el = select(s), b = el?.getBoundingClientRect();
          boxes[s] = b ? { x: Math.round(b.x), y: Math.round(b.y), width: Math.round(b.width), height: Math.round(b.height) } : null;
        }
        return { protectedMarkup, boxes, overflow: document.documentElement.scrollWidth > innerWidth,
          images: [...document.querySelectorAll('.riss-container img')].map(i => ({ src: i.getAttribute('src'), loaded: !!i.naturalWidth })) };
      });
    }
    fs.mkdirSync('.local', { recursive: true });
    if (process.argv.includes('--baseline')) {
      fs.writeFileSync('.local/home-before.json', JSON.stringify(results, null, 2));
      console.log('Baseline saved for protected PHP sections and desktop/mobile geometry.');
    } else {
      const before = JSON.parse(fs.readFileSync('.local/home-before.json'));
      // The original snapshot includes the surrounding intros, now editable.
      for (const width of [1040, 390]) {
        const b = before[width].protectedMarkup;
        if (b.menu?.startsWith('<section')) b.menu = new JSDOM(b.menu).window.document.querySelector('.row.text-start').outerHTML;
        if (b.news?.startsWith('<section')) b.news = new JSDOM(b.news).window.document.querySelector('.container.px-4.pt-3').outerHTML;
      }
      for (const width of [1040, 390]) {
        const now = results[width], old = before[width];
        const protectedUnchanged = Object.entries(old.protectedMarkup).every(([key, html]) => html === now.protectedMarkup[key]);
        const legacy = fs.readFileSync('.local/before-full-editor/index.php', 'utf8').replace(/\r\n/g, '\n');
        const start = legacy.indexOf('\t<div class="container px-4 pt-3">');
        const end = legacy.indexOf('\n</section>', start);
        const postPhpUnchanged = legacy.slice(start, end).trim() === fs.readFileSync('template-parts/home/posts-items.php', 'utf8').trim();
        const geometry = Object.fromEntries(Object.keys(now.boxes).map(s => [s, { before: old.boxes[s], after: now.boxes[s] }]));
        console.log(JSON.stringify({ width, protectedUnchanged, postPhpUnchanged, postCardsPresent: !!now.protectedMarkup.news?.includes('card-title'), overflow: now.overflow, imagesLoaded: now.images.every(i => i.loaded), geometry }));
        if (!protectedUnchanged || !postPhpUnchanged || !now.protectedMarkup.news || now.overflow || now.images.some(i => !i.loaded)) process.exitCode = 1;
      }
    }
  } finally { await browser.close(); }
})().catch(e => { console.error(e); process.exitCode = 1; });
