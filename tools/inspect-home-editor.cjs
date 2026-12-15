const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');
(async () => {
  const cache = path.join(process.env.LOCALAPPDATA, 'ms-playwright');
  const shell = fs.readdirSync(cache).find(n => n.startsWith('chromium_headless_shell-'));
  const browser = await chromium.launch({ executablePath: path.join(cache, shell, 'chrome-headless-shell-win64', 'chrome-headless-shell.exe') });
  try {
    const page = await browser.newPage({ viewport: { width: 1600, height: 1100 } });
    const errors = [];
    page.on('pageerror', e => errors.push(e.message));
    await page.route('**/*', r => new URL(r.request().url()).hostname === 'localhost' ? r.continue() : r.abort());
    await page.goto('http://localhost:8882/studio-auto-login?redirect_to=%2Fwp-admin%2F', { waitUntil: 'domcontentloaded' });
    await page.goto('http://localhost:8882/wp-admin/post.php?post=526&action=edit', { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => window.wp?.data?.select('core/block-editor')?.getBlocks()?.length === 9);
    const frame = page.frames().find(f => f.name() === 'editor-canvas');
    if (!frame) throw new Error('Editor iframe missing.');
    for (const block of await frame.locator('.feldblick-home-preview').all()) await block.scrollIntoViewIfNeeded();
    try { await frame.waitForSelector('.feldblick-preview-menu .eintrag', { timeout: 30000 }); }
    catch (e) { console.log(await frame.locator('body').innerText()); throw e; }
    await frame.waitForSelector('.feldblick-preview-footer #footer');
    if (process.argv.includes('--contact')) {
      console.log(JSON.stringify(await frame.evaluate(() => {
        const h = document.querySelector('.feldblick-editor-contact h1');
        const c = getComputedStyle(h), pseudo = getComputedStyle(h, '::before');
        const range = document.createRange(); range.selectNodeContents(h);
        return { html: h.outerHTML, box: h.getBoundingClientRect().toJSON(), text: range.getBoundingClientRect().toJSON(), padding: c.padding, margin: c.margin, position: c.position, lineHeight: c.lineHeight, before: { bottom: pseudo.bottom, top: pseudo.top, height: pseudo.height, border: pseudo.borderTop, position: pseudo.position } };
      })));
      await frame.locator('.feldblick-editor-contact').screenshot({ path: '.local/editor-contact-before.png' });
      return;
    }
    if (process.argv.includes('--dom')) {
      console.log(JSON.stringify(await frame.evaluate(() => {
        const strip = document.querySelector('.feldblick-editor-strip');
        const describe = el => ({ tag: el.tagName, cls: el.className, display: getComputedStyle(el).display, width: getComputedStyle(el).width, maxWidth: getComputedStyle(el).maxWidth, children: [...el.children].slice(0, 4).map(c => ({ tag: c.tagName, cls: c.className, display: getComputedStyle(c).display, width: getComputedStyle(c).width })) });
        return { html: strip.outerHTML.slice(0, 4500), strip: describe(strip), descendants: [...strip.querySelectorAll('div,figure')].slice(0, 10).map(describe) };
      })));
      return;
    }
    await frame.evaluate(() => document.fonts.ready);
    const result = await frame.evaluate(() => {
      const data = {};
      for (const s of ['body', '.feldblick-editor-welcome', '.brand img', '.feldblick-editor-strip', '.feldblick-editor-strip img', '.feldblick-editor-news', '.feldblick-editor-menu', '.feldblick-preview-footer', '.feldblick-editor-contact']) {
        const el = document.querySelector(s), b = el?.getBoundingClientRect(), c = el ? getComputedStyle(el) : null;
        data[s] = el ? { width: Math.round(b.width), height: Math.round(b.height), font: c.fontFamily, background: c.backgroundColor, padding: c.padding, maxWidth: c.maxWidth } : null;
      }
      return { data, iframeWidth: innerWidth, overflow: document.documentElement.scrollWidth > innerWidth };
    });
    fs.mkdirSync('.local', { recursive: true });
    console.log(JSON.stringify({ ...result, errors }));
    await frame.locator('.feldblick-editor-welcome').screenshot({ path: '.local/editor-welcome.png' });
    await frame.locator('.feldblick-editor-strip').first().screenshot({ path: '.local/editor-pictures.png' });
    await frame.locator('.feldblick-editor-menu').screenshot({ path: '.local/editor-menu.png' });
    await frame.locator('.feldblick-editor-contact').screenshot({ path: '.local/editor-contact.png' });
    await page.screenshot({ path: '.local/editor-page.png' });
  } finally { await browser.close(); }
})().catch(e => { console.error(e); process.exitCode = 1; });
