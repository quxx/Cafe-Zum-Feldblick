// Run before editing index.php; the generated file must pass validate_blocks.
const fs = require('fs');
if (fs.existsSync('content/home-regions.html')) throw new Error('Defaults already exist. Do not overwrite the full-page editor source.');
const { JSDOM } = require('jsdom');
const themeUri = '/wp-content/themes/Cafe-Zum-Feldblick';
const source = fs.readFileSync('index.php', 'utf8')
  .replace(/<\?php echo get_template_directory_uri\(\); \?>/g, themeUri)
  .replace(/<\?php[\s\S]*?\?>/g, '');
const doc = new JSDOM(source).window.document;
const block = (name, attrs, html) => `<!-- wp:${name}${Object.keys(attrs).length ? ' ' + JSON.stringify(attrs) : ''} -->\n${html}\n<!-- /wp:${name} -->\n`;
const p = (el, cls = el.className) => block('paragraph', { className: cls }, `<p class="${cls}">${el.innerHTML.trim()}</p>`);
const group = (children, cls) => block('group', { className: cls, layout: { type: 'default' } }, `<div class="wp-block-group ${cls}">${children}</div>`);
const image = (img, cls) => block('image', { sizeSlug: 'full', linkDestination: 'none', className: cls }, `<figure class="wp-block-image size-full ${cls}"><img src="${img.getAttribute('src')}" alt="${img.getAttribute('alt')}"/></figure>`);
const region = (key, name, children) => block('group', { anchor: key, metadata: { name }, templateLock: 'contentOnly', lock: { move: true, remove: true }, layout: { type: 'default' } }, `<div id="${key}" class="wp-block-group">${children}</div>`);
const welcome = doc.querySelector('.wiese');
let content = region('welcome', 'Begrüßung und Logo', p(welcome.querySelector('.h-small')) + group(group(image(welcome.querySelector('.brand img'), 'feldblick-home-logo'), 'lc-block mb-4'), 'text-light col-12 brand') + p(welcome.querySelector('.vorstellung')));
for (const [i, strip] of [...doc.querySelectorAll('.riss-container')].entries()) {
  content += region('pictures-' + (i + 1), 'Bildstreifen ' + (i + 1), [...strip.querySelectorAll('img')].map(img => image(img, 'col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0')).join(''));
}
const contact = doc.querySelector('section.kontakt');
content += region('contact', 'Kontakttext', block('heading', { level: 1, className: 'text-uppercase' }, `<h1 class="wp-block-heading text-uppercase">${contact.querySelector('h1').innerHTML}</h1>`) + p(contact.querySelector('p')));
fs.mkdirSync('content', { recursive: true });
fs.writeFileSync('content/home-regions.html', content);
console.log('Five editable regions generated from the original homepage.');
