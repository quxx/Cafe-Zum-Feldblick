const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');
(async () => {
  const cache = path.join(process.env.LOCALAPPDATA, 'ms-playwright');
  const shell = fs.readdirSync(cache).find(n => n.startsWith('chromium_headless_shell-'));
  const browser = await chromium.launch({ executablePath: path.join(cache, shell, 'chrome-headless-shell-win64', 'chrome-headless-shell.exe') });
  try {
    const page = await browser.newPage();
    fs.mkdirSync('template-parts/legal', { recursive: true });
    for (const slug of ['impressum', 'datenschutz']) {
      const fallback = 'template-parts/legal/' + slug + '.php';
      const original = fs.readFileSync(fs.existsSync(fallback) ? fallback : slug + '.php', 'utf8');
      if (!fs.existsSync(fallback)) fs.writeFileSync(fallback, original);
      await page.setContent(original.slice(original.indexOf('<div class="container-fluid')));
      const result = await page.evaluate(slug => {
        const source = document.querySelector('.' + slug + ' > .col-12');
        const block = (name, attrs, html) => '<!-- wp:' + name + (Object.keys(attrs).length ? ' ' + JSON.stringify(attrs) : '') + ' -->\n' + html + '\n<!-- /wp:' + name + ' -->';
        function convert(el) {
          if (el.nodeType !== 1) return '';
          const tag = el.tagName.toLowerCase();
          const attrs = {};
          if (el.id) attrs.anchor = el.id;
          if (el.className) attrs.className = el.className;
          if (/^h[1-6]$/.test(tag)) {
            attrs.level = Number(tag[1]);
            el.classList.add('wp-block-heading');
            return block('heading', attrs, el.outerHTML);
          }
          if (tag === 'ul' || tag === 'ol') {
            if (tag === 'ol') attrs.ordered = true;
            const classes = 'wp-block-list' + (el.className ? ' ' + el.className : '');
            return block('list', attrs, '<' + tag + ' class="' + classes + '">' + Array.from(el.children).map(convert).join('\n') + '</' + tag + '>');
          }
          if (tag === 'li') {
            const copy = el.cloneNode(true);
            copy.querySelectorAll(':scope > ul, :scope > ol').forEach(n => n.remove());
            const nested = Array.from(el.children).filter(n => /^(UL|OL)$/.test(n.tagName)).map(convert).join('\n');
            return block('list-item', {}, '<li>' + copy.innerHTML + nested + '</li>');
          }
          if (tag === 'p' && el.textContent.trim()) return block('paragraph', attrs, el.outerHTML);
          if (tag === 'br') return block('spacer', { className: 'feldblick-legal-spacer' }, '<div class="wp-block-spacer feldblick-legal-spacer" aria-hidden="true"></div>');
          if (tag === 'p') return '';
          throw new Error('Unhandled element: ' + tag);
        }
        const text = source.textContent.replace(/\s+/g, ' ').trim();
        const blocks = Array.from(source.children).map(convert).filter(Boolean).join('\n\n');
        const className = 'feldblick-legal-content container-fluid block block-padding page-height ' + slug;
        return { text, content: block('group', { className, layout: { type: 'default' } }, '<div class="wp-block-group ' + className + '">' + blocks + '</div>') };
      }, slug);
      fs.writeFileSync('content/' + slug + '.html', result.content + '\n');
      fs.writeFileSync('.local/' + slug + '-original-text.txt', result.text);
    }
  } finally { await browser.close(); }
})().catch(e => { console.error(e); process.exitCode = 1; });
