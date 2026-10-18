	<div class="container px-4 pt-3">
		<div class="row">
			<?php
			query_posts('posts_per_page=4');
			$i = 0;
			while (have_posts()) : the_post(); ?>
				<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-5<?php if ($i >= 2) echo ' d-none' ?><?php if ($i == 2) echo ' d-lg-flex' ?><?php if ($i == 3) echo ' d-xl-flex' ?>" onclick="document.location='<?php the_permalink(); ?>'">
					<div class="card border-0">
						<?php
						if (has_post_thumbnail()) {
							echo '<img class="card-img-top card-img" src="' . get_the_post_thumbnail_url() . '" alt="Card image cap">';
						} else {
							echo '<img class="card-img-top card-img" src="' . get_template_directory_uri() . '/assets/img/fahrradcafe-schild-2.jpg" alt="Card image cap">';
						}
						?>
						<div class="card-body position-relative">
							<h5 class="card-title"><?php echo get_the_title(); ?></h5>
							<p class="card-text"><?php echo get_the_excerpt(); ?></p>
							<u class="position-absolute bottom-0 readMore text-muted mb-0">Weiterlesen</u>
						</div>
						<div class="card-footer">
							<small class="text-muted"><?php echo get_the_date() ?></small>
						</div>
					</div>
				</div>
			<?php
				$i++;
			endwhile;
			wp_reset_query(); ?>
		</div>
		<div class="row justify-content-center">
			<a href="<?php echo site_url('/aktuelles'); ?>" class="btn btn-outline-primary btn-block col-lg-4 col-md-4 col-sm-6 col-xs-6">Mehr anzeigen</a>
		</div>
	</div>