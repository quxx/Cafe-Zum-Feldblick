<?php
/* Template Name: Über Uns */
if ( ! get_post_meta( get_queried_object_id(), '_feldblick_about_blocks', true ) ) {
    get_template_part( 'template-parts/about/legacy' );
    return;
}
get_header();
get_template_part( 'page-header' );
while ( have_posts() ) {
    the_post();
    the_content();
}
get_footer();