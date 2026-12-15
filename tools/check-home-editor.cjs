const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');
(async () => {
  const cache = path.join(process.env.LOCALAPPDATA, 'ms-playwright');
  const shell = fs.readdirSync(cache).find(n => n.startsWith('chromium_headless_shell-'));
  const browser = await chromium.launch({ executablePath: path.join(cache, shell, 'chrome-headless-shell-win64', 'chrome-headless-shell.exe') });
  let editor, changed = false, edits;
  try {
    const context = await browser.newContext();
    await context.route('**/*', r => new URL(r.request().url()).hostname === 'localhost' ? r.continue() : r.abort());
    editor = await context.newPage();
    await editor.goto('http://localhost:8882/studio-auto-login?redirect_to=%2Fwp-admin%2F', { waitUntil: 'domcontentloaded' });
    await editor.goto(`http://localhost:8882/wp-admin/post.php?post=${process.argv[2]}&action=edit`, { waitUntil: 'domcontentloaded' });
    await editor.waitForFunction(() => wp?.data?.select('core/block-editor')?.getBlocks()?.length === 9);
    const frame = editor.frames().find(f => f.name() === 'editor-canvas');
    if (!frame) throw new Error('Editor canvas missing.');
    await frame.waitForSelector('.vorstellung[contenteditable="true"]');
    const state = await editor.evaluate(() => {
      const groups = wp.data.select('core/block-editor').getBlocks();
      const invalid = [];
      const walk = blocks => blocks.forEach(b => { if (b.isValid === false) invalid.push(b.name); walk(b.innerBlocks || []); });
      walk(groups);
      const edits = ['welcome', 'news-intro', 'menu-intro'].map(anchor => {
        const first = groups.find(b => b.attributes.anchor === anchor).innerBlocks.find(b => b.name === 'core/paragraph');
        return { anchor, clientId: first.clientId, original: first.attributes.content };
      });
      return { invalid, regions: groups.map(b => b.attributes.anchor), edits, dirty: wp.data.select('core/editor').isEditedPostDirty() };
    });
    if (state.invalid.length || state.dirty) throw new Error('Editor opens with invalid blocks or unsaved changes.');
    edits = state.edits;
    changed = true;
    await editor.evaluate(async edits => {
      for (const edit of edits) wp.data.dispatch('core/block-editor').updateBlockAttributes(edit.clientId, { content: edit.original + ' FELDBLICK-EDITOR-TEST-' + edit.anchor });
      await wp.data.dispatch('core/editor').savePost();
      if (wp.data.select('core/editor').isEditedPostDirty()) throw new Error('Save failed.');
    }, edits);
    const frontend = await context.newPage();
    await frontend.goto('http://localhost:8882/?home-editor-test=1', { waitUntil: 'domcontentloaded' });
    const text = await frontend.locator('body').textContent();
    if (edits.some(edit => !text.includes('FELDBLICK-EDITOR-TEST-' + edit.anchor))) throw new Error('Saved intro text did not reach the homepage.');
    console.log(JSON.stringify({ valid: true, regions: state.regions, savedTextVisibleOnHomepage: true }));
  } finally {
    if (changed && editor) {
      await editor.evaluate(async edits => {
        for (const edit of edits) wp.data.dispatch('core/block-editor').updateBlockAttributes(edit.clientId, { content: edit.original });
        await wp.data.dispatch('core/editor').savePost();
        if (wp.data.select('core/editor').isEditedPostDirty()) throw new Error('Could not restore original text.');
      }, edits);
      console.log('Original text restored through the page editor.');
    }
    await browser.close();
  }
})().catch(e => { console.error(e); process.exitCode = 1; });
