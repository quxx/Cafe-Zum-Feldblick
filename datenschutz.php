<?php
/* Template Name: Datenschutz */

if ( ! cafe_zum_feldblick_has_legal_blocks( get_queried_object_id() ) ) {
    get_template_part( 'template-parts/legal/datenschutz' );
    return;
}
get_header();
get_template_part( 'page-header' );
while ( have_posts() ) {
    the_post();
    cafe_zum_feldblick_render_legal_content();
}
get_footer();
