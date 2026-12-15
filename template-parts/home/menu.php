<section class="container-fluid block block-padding ps-5 pe-5 speisen">
	<div editable="rich" class="text-center container">
		<?php if ( ! cafe_zum_feldblick_render_home_region( 'menu-intro' ) ) : ?>
		<p class="h-small text-uppercase">Auszug aus unserer</p>
		<h1 class="text-uppercase">Speisekarte</h1>
		<p class="text-center ps-md-5 pe-md-5 mb-5">
			Bei uns erwartet euch eine köstliche Auswahl an frisch gebackenen Waffeln, hausgemachten Kuchen,
			<br>original DDR-Softeis, kleinen Speisen sowie aromatischem Kaffee und erfrischenden
			<br>Getränken – wir freuen uns darauf, euch bei uns verwöhnen zu dürfen.
		</p>

<?php endif; ?>
<?php get_template_part( 'template-parts/home/menu-items' ); ?>
	</div>
</section>