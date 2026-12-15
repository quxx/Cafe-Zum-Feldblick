	<div class="container px-4 pt-3">
		<div class="row">
			<?php
			$neueste = new WP_Query(array('posts_per_page' => 4));
			$i = 0;
			while ($neueste->have_posts()) : $neueste->the_post(); ?>
				<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-5<?php if ($i >= 2) echo ' d-none' ?><?php if ($i == 2) echo ' d-lg-flex' ?><?php if ($i == 3) echo ' d-xl-flex' ?>">
					<?php get_template_part('template-parts/post-card'); ?>
				</div>
			<?php
				$i++;
			endwhile;
			wp_reset_postdata(); ?>
		</div>
		<div class="row justify-content-center">
			<a href="<?php echo site_url('/aktuelles'); ?>" class="btn btn-outline-primary btn-block col-lg-4 col-md-4 col-sm-6 col-xs-6">Mehr anzeigen</a>
		</div>
	</div>