<section class="container-fluid pe-0 ps-0 ms-0 me-0 block block-padding">
	<div class="text-center">
<?php if ( ! cafe_zum_feldblick_render_home_region( 'news-intro' ) ) : ?>
		<h1 class="text-uppercase">Aktuelles</h1>
		<p class="text-center ps-5 pe-5">
			Hier erfahrt ihr, was bei uns los ist – aktuelle Events, besondere Tage und alles, was ihr nicht verpassen solltet.
		</p>
<?php endif; ?>
	</div>
<?php get_template_part( 'template-parts/home/posts-items' ); ?>
</section>