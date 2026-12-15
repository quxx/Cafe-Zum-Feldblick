const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');
(async () => {
  const cache = path.join(process.env.LOCALAPPDATA, 'ms-playwright');
  const shell = fs.readdirSync(cache).find(n => n.startsWith('chromium_headless_shell-'));
  const browser = await chromium.launch({ executablePath: path.join(cache, shell, 'chrome-headless-shell-win64', 'chrome-headless-shell.exe') });
  try {
    const context = await browser.newContext();
    await context.route('**/*', r => new URL(r.request().url()).hostname === 'localhost' ? r.continue() : r.abort());
    const page = await context.newPage();
    const observations = [];
    for (const width of [1040, 390]) {
      await page.setViewportSize({ width, height: 900 });
      for (const slug of ['impressum', 'datenschutz']) {
        await page.goto('http://localhost:8882/' + slug + '/?legal-check=1', { waitUntil: 'networkidle' });
        const data = await page.evaluate(slug => {
          const section = document.querySelector('.' + slug + ':not(.d-flex)');
          const normalize = t => t.replace(/\s+/g, ' ').trim();
          const h1 = section.querySelector('h1');
          const p = section.querySelector('p');
          return { text: normalize(section.textContent), overflow: document.documentElement.scrollWidth > innerWidth,
            headings: Array.from(section.querySelectorAll('h1,h2,h3')).map(h => ({ text: h.textContent, id: h.id })),
            links: Array.from(section.querySelectorAll('a')).map(a => [a.getAttribute('href'), normalize(a.textContent)]),
            brokenAnchors: Array.from(section.querySelectorAll('a[href^="#"]')).filter(a => !document.getElementById(a.hash.slice(1))).map(a => a.hash),
            h1: { x: h1.getBoundingClientRect().x, y: h1.getBoundingClientRect().y, font: getComputedStyle(h1).fontSize },
            paragraph: { x: p.getBoundingClientRect().x, font: getComputedStyle(p).fontSize } };
        }, slug);
        observations.push({ slug, width, ...data });
        if (process.argv[2] !== 'baseline') {
          const baseline = JSON.parse(fs.readFileSync('.local/legal-baseline.json', 'utf8')).find(b => b.slug === slug && b.width === width);
          for (const key of ['text', 'headings', 'links']) if (JSON.stringify(data[key]) !== JSON.stringify(baseline[key])) {
            const a = JSON.stringify(baseline[key]), b = JSON.stringify(data[key]);
            let i = 0; while (a[i] === b[i] && i < a.length) i++;
            throw new Error(`${slug} ${width}: changed ${key} at ${i}: ${a.slice(i-80,i+180)} versus ${b.slice(i-80,i+180)}`);
          }
          if (data.overflow || data.brokenAnchors.length) throw new Error(`${slug}: overflow or broken anchors`);
          if (data.h1.x !== baseline.h1.x || data.paragraph.x !== baseline.paragraph.x || data.h1.y !== baseline.h1.y) throw new Error(`${slug} ${width}: changed content position`);
          await page.screenshot({ path: `.local/${slug}-${width}.png`, fullPage: slug === 'impressum' });
        }
      }
    }
    fs.writeFileSync('.local/legal-' + (process.argv[2] === 'baseline' ? 'baseline' : 'checked') + '.json', JSON.stringify(observations, null, 2));
    console.log(JSON.stringify(observations.map(({text,headings,links,...d}) => ({...d, textLength: text.length, headings: headings.length, links: links.length})), null, 2));
  } finally { await browser.close(); }
})().catch(e => { console.error(e); process.exitCode = 1; });
