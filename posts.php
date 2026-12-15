<?php
/* Template Name: Aktuelles */

get_header();

include_once("page-header.php");

// Auf einer statischen Seite steht die Seitenzahl je nach URL in "paged" oder "page".
$seite = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$beitraege = new WP_Query(array(
  'posts_per_page' => 12,
  'paged'          => $seite,
  'orderby'        => 'date',
  'order'          => 'DESC',
));
?>
<section id="aktuelles" class="container-fluid pe-0 ps-0 ms-0 me-0 block block-padding page-height">
  <div class="text-center">
    <h1 class="title text-uppercase">Aktuelles</h1>
    <p class="text-center ps-5 pe-5">
      Erfahre, was bei uns passiert – von gemütlichen Events bis hin zu besonderen Aktionen, die du nicht verpassen solltest.
    </p>
  </div>
  <div class="container px-4 pt-3">
    <div class="row">
      <?php
      while ($beitraege->have_posts()) : $beitraege->the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('col-12 col-sm-6 col-lg-4 col-xl-3 mb-5 grid-item'); ?>>
          <?php get_template_part('template-parts/post-card'); ?>
        </article>
      <?php
      endwhile;
      wp_reset_postdata(); ?>
    </div>
    <?php
    $links = paginate_links(array(
      'total'     => $beitraege->max_num_pages,
      'current'   => $seite,
      'type'      => 'array',
      'mid_size'  => 1,
      'prev_text' => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span class="visually-hidden">Neuere Beiträge</span>',
      'next_text' => '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span class="visually-hidden">Ältere Beiträge</span>',
    ));
    if ($links) : ?>
      <nav class="d-flex justify-content-center" aria-label="Seiten">
        <ul class="pagination justify-content-center feldblick-pagination">
          <?php foreach ($links as $link) : ?>
            <li class="page-item<?php echo strpos($link, 'current') !== false ? ' active' : ''; ?>"><?php echo str_replace('page-numbers', 'page-link page-numbers', $link); ?></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>


<?php
get_footer();
?>
