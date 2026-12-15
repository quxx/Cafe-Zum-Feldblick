<?php
/** Beitragskarte für Startseite und Aktuelles: die ganze Karte ist ein echter Link (Tastatur, Screenreader, Suchmaschinen). */
defined( 'ABSPATH' ) || exit;
$bild = has_post_thumbnail() ? get_the_post_thumbnail_url() : get_template_directory_uri() . '/assets/img/fahrradcafe-schild-2.jpg';
?>
<a class="card border-0 text-reset text-decoration-none" href="<?php the_permalink(); ?>">
	<img class="card-img-top card-img" src="<?php echo esc_url( $bild ); ?>" alt="">
	<div class="card-body position-relative">
		<h5 class="card-title"><?php the_title(); ?></h5>
		<p class="card-text"><?php echo get_the_excerpt(); ?></p>
		<u class="position-absolute bottom-0 readMore text-muted mb-0">Weiterlesen</u>
	</div>
	<div class="card-footer">
		<small class="text-muted"><?php echo get_the_date(); ?></small>
	</div>
</a>
