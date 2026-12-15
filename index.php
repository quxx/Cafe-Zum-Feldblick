<?php

/**
 * Template Name: Blog Index
 * Description: The template for displaying the Blog index /blog.
 *
 */

get_header();

$page_id = get_option('page_for_posts');
?>
<?php get_template_part( 'template-parts/home/video' ); ?>
<section class="container-fluid block block-padding ps-5 pe-5 wiese">
	<div editable="rich" class="text-center oeffnungzeiten feldblick-home-editable">
		<?php if ( ! cafe_zum_feldblick_render_home_region( 'welcome' ) ) : ?>
		<p class="h-small text-uppercase">Herzlich Willkommen im</p>
		<!-- <h1 class="text-uppercase">Fahrradcafé zum Feldblick</h1> -->
		<div style="z-index:2;" class="text-light col-12 brand">
			<div class="lc-block mb-4">
				<img loading="lazy" decoding="async" class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/img/Logo_original.svg" alt="logo" />
			</div>
		</div>
		<p class="text-center vorstellung">
			Genießt bei uns eine Pause vom Alltag und lasst euch von der Ruhe und Schönheit der Natur verzaubern. Ob auf einer Fahrradtour oder einfach auf der Suche nach einem besonderen Ort – hier findet ihr genau das Richtige.
			<br>Wir verwöhnen euch mit hausgemachtem Kuchen, frischem Kaffee, kleinen Speisen, Bier und Wein.
			<br>Erlebt einen gemütlichen Ort in der Natur – perfekt für Genuss, Entspannung und schöne Gespräche.
			<br><br>Wir freuen uns auf euren Besuch!
		</p>
		<?php endif; ?>
<?php get_template_part( 'template-parts/home/hours' ); ?>
	</div>
</section>

<section class="container-fluid pe-0 ps-0 ms-0 me-0 block riss-container">
	<div class="riss-svg"></div>
	<div class="row pe-0 ps-0 me-0 feldblick-home-editable">
		<?php if ( ! cafe_zum_feldblick_render_home_region( 'pictures-1' ) ) : ?>
		<div class=" col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-1.jpg" height="auto" alt="Fahrradcafe Scheune und außenbereich">
		</div>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-schild.jpg" height="auto" alt="Fahrradcafe Holzschild">
		</div>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-garten.jpg" height="auto" alt="Gartenansicht vom Fahrradcafe">
		</div>
		<?php endif; ?>
	</div>
	<div class="riss-svg bottom"></div>
</section>
<?php get_template_part( 'template-parts/home/posts' ); ?>
<section class="container-fluid pe-0 ps-0 ms-0 me-0 block riss-container">
	<div class="riss-svg"></div>
	<div class="row pe-0 ps-0 me-0 feldblick-home-editable">
		<?php if ( ! cafe_zum_feldblick_render_home_region( 'pictures-2' ) ) : ?>
		<div class=" col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-getraenk.jpg" height="auto" alt="Das Fahrradcafe von vorne">
		</div>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-tor.jpg" height="auto" alt="Fahrradcafe Holzschild">
		</div>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-getraenk2.jpg" height="auto" alt="Gartenansicht vom Fahrradcafe">
		</div>
		<?php endif; ?>
	</div>
	<div class="riss-svg bottom"></div>
</section>
<?php get_template_part( 'template-parts/home/menu' ); ?>
<section class="container-fluid pe-0 ps-0 ms-0 me-0 block riss-container">
	<div class="riss-svg"></div>
	<div class="row pe-0 ps-0 me-0 feldblick-home-editable">
		<?php if ( ! cafe_zum_feldblick_render_home_region( 'pictures-3' ) ) : ?>
		<div class=" col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-fahrrad.jpg" height="auto" alt="Das Fahrradcafe von vorne">
		</div>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-katze.jpg" height="auto" alt="Fahrradcafe Holzschild">
		</div>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 imagetiles pe-0 ps-0">
			<img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/img/fahrradcafe-ausblick.jpg" height="auto" alt="Gartenansicht vom Fahrradcafe">
		</div>
		<?php endif; ?>
	</div>
	<div class="riss-svg bottom"></div>
</section>
<section class="container-fluid block block-padding ps-5 pe-5 kontakt" id="kontakt">
	<div class="text-center feldblick-home-editable">
		<?php if ( ! cafe_zum_feldblick_render_home_region( 'contact' ) ) : ?>
		<h1 class="text-uppercase">Kontakt</h1>
		<p class="text-center ps-md-5 pe-md-5">
			Ihr plant einen Besuch mit einer größeren Gruppe oder habt eine spezielle Anfrage?<br>
			Oder möchtet ihr eine Feier oder ein Event bei uns organisieren?<br>
			Dann schreibt uns – wir freuen uns auf eure Nachricht!
		</p>
		<?php endif; ?>
	</div>
<?php get_template_part( 'template-parts/home/contact-button' ); ?>

</section>
<?php
get_footer();
?>
