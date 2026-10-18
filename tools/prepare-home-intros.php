<?php
/** Prepare expanded editable intros, keeping existing user content intact. */
$base = dirname( __DIR__ );
$page = cafe_zum_feldblick_home_content_page();
$new = array();
foreach ( parse_blocks( file_get_contents( $base . '/.local/new-intros.html' ) ) as $b ) {
	if ( $b['blockName'] === 'core/group' ) $new[ $b['attrs']['anchor'] ] = $b;
}
if ( count( $new ) !== 2 ) WP_CLI::error( 'Two intro regions required.' );
$blocks = parse_blocks( $page->post_content );
$replaced = 0;
foreach ( $blocks as &$b ) {
	if ( $b['blockName'] === 'core/group' && isset( $new[ $b['attrs']['anchor'] ?? '' ] ) ) WP_CLI::error( 'Editable intros already exist; refusing to overwrite edits.' );
	if ( $b['blockName'] === 'feldblick/home-preview' && in_array( $b['attrs']['kind'], array( 'posts', 'menu' ), true ) ) {
		$b = $new[ $b['attrs']['kind'] === 'posts' ? 'news-intro' : 'menu-intro' ];
		$replaced++;
	}
}
unset( $b );
if ( $replaced !== 2 ) WP_CLI::error( 'Expected exactly two previews to extend.' );
$content = serialize_blocks( $blocks );
file_put_contents( $base . '/.local/home-with-intros.html', $content );
file_put_contents( $base . '/content/home-regions.html', str_replace( get_template_directory_uri(), '/wp-content/themes/Cafe-Zum-Feldblick', $content ) );
echo 'Expanded source prepared; validate before updating the page.';
