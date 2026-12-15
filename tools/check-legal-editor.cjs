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
    await page.goto('http://localhost:8882/studio-auto-login?redirect_to=%2Fwp-admin%2F', { waitUntil: 'domcontentloaded' });
    for (const [id,slug] of [[8,'impressum'],[12,'datenschutz']]) {
      await page.goto(`http://localhost:8882/wp-admin/post.php?post=${id}&action=edit`, { waitUntil: 'domcontentloaded' });
      await page.waitForFunction(() => window.wp?.data?.select('core/block-editor')?.getBlocks().length > 0);
      const state = await page.evaluate(() => {
        const blocks = wp.data.select('core/block-editor').getBlocks();
        const flat = []; const walk = bs => bs.forEach(b => { flat.push(b); walk(b.innerBlocks || []); }); walk(blocks);
        const paragraph = flat.find(b => b.name === 'core/paragraph');
        return { invalid: flat.filter(b => !b.isValid).map(b => b.name), dirty: wp.data.select('core/editor').isEditedPostDirty(), count: flat.length, clientId: paragraph.clientId, original: paragraph.attributes.content };
      });
      if (state.invalid.length || state.dirty) throw new Error(slug + ': invalid or dirty on opening: ' + JSON.stringify(state));
      const canvas = page.frames().find(f => f.name() === 'editor-canvas') || page;
      await canvas.waitForSelector('.feldblick-legal-content h1[contenteditable="true"]');
      const styles = await canvas.locator('.feldblick-legal-content h1').evaluate(h => ({font: getComputedStyle(h).fontFamily, fontSize: getComputedStyle(h).fontSize, lineHeight: getComputedStyle(h,'::before').height, lineTop: getComputedStyle(h,'::before').top, lineBottom: getComputedStyle(h,'::before').bottom}));
      await canvas.locator('.feldblick-legal-content').screenshot({path: `.local/${slug}-editor.png`, timeout: 15000});
      let changed = false;
      try {
        changed = true;
        await page.evaluate(async s => { wp.data.dispatch('core/block-editor').updateBlockAttributes(s.clientId,{content:s.original+' FELDBLICK-LEGAL-TEST'}); await wp.data.dispatch('core/editor').savePost(); if(wp.data.select('core/editor').isEditedPostDirty()) throw new Error('Save failed'); }, state);
        const front = await context.newPage();
        try {
          await front.goto(`http://localhost:8882/${slug}/?editor-check=1`, { waitUntil: 'domcontentloaded' });
          if (!(await front.locator('.feldblick-legal-content').textContent()).includes('FELDBLICK-LEGAL-TEST')) throw new Error('Saved text missing');
        } finally { await front.close(); }
      } finally {
        if (changed) await page.evaluate(async s => { wp.data.dispatch('core/block-editor').updateBlockAttributes(s.clientId,{content:s.original}); await wp.data.dispatch('core/editor').savePost(); if(wp.data.select('core/editor').isEditedPostDirty()) throw new Error('Restore failed'); }, state);
      }
      console.log(JSON.stringify({slug, validBlocks:state.count, savedAndRestored:true, styles}));
    }
  } finally { await browser.close(); }
})().catch(e => { console.error(e); process.exitCode = 1; });
