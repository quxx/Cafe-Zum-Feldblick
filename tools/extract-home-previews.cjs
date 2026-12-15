// Move the existing PHP output into shared parts for frontend and editor preview.
const fs = require('fs');
const out = 'template-parts/home';
if (fs.existsSync(`${out}/footer.php`)) throw new Error('PHP parts already extracted. Do not run this one-time refactor again.');
fs.mkdirSync(out, { recursive: true });
function take(file, name, start, end) {
  const source = fs.readFileSync(file, 'utf8').replace(/\r\n/g, '\n');
  if (source.includes(`get_template_part( 'template-parts/home/${name}' )`)) return;
  const begin = source.indexOf(start);
  const finish = source.indexOf(end, begin);
  if (begin < 0 || finish < 0) throw new Error(`Cannot locate ${name}`);
  const html = source.slice(begin, finish + end.length);
  fs.writeFileSync(`${out}/${name}.php`, html);
  fs.writeFileSync(file, source.slice(0, begin) + `<?php get_template_part( 'template-parts/home/${name}' ); ?>` + source.slice(finish + end.length));
}
take('index.php', 'video', '<section id="home"', '</section>');
take('index.php', 'hours', '\t\t<br>\n\t\t<p class="text-uppercase h1 h-small">', '\t\t?>');
take('index.php', 'posts', '<section class="container-fluid pe-0 ps-0 ms-0 me-0 block block-padding">', '</section>');
take('index.php', 'menu', '<section class="container-fluid block block-padding ps-5 pe-5 speisen">', '</section>');
take('index.php', 'contact-button', '\t<div class="row justify-content-center">', '\t</div>');
take('header.php', 'navigation', '  <nav class="navbar', '  </nav>');
take('footer.php', 'footer', '<footer id="footer"', '</footer><!-- /#footer -->');
// A preview can render the same part repeatedly in one request.
const menu = `${out}/menu.php`;
fs.writeFileSync(menu, fs.readFileSync(menu, 'utf8').replace('function zeige_speisekarte_auszug(', "if ( ! function_exists( 'zeige_speisekarte_auszug' ) ) {\n\t\t\tfunction zeige_speisekarte_auszug(").replace('// Zähler-Variable initialisieren', '}\n\n\t\t\t// Zähler-Variable initialisieren'));
console.log('Existing PHP sections moved to shared template parts.');
