<?php
/** Build a reviewable file; validate it before updating the source page. */
$page = cafe_zum_feldblick_home_content_page();
if ( ! $page ) WP_CLI::error( 'Homepage content source missing.' );
if ( strpos( $page->post_content, 'wp:feldblick/home-preview' ) !== false ) WP_CLI::error( 'Full-page editor already prepared; existing editor changes will not be overwritten.' );
$blocks = array_values( array_filter( parse_blocks( $page->post_content ), function ( $b ) { return $b['blockName'] === 'core/group'; } ) );
$regions = array();
$preview = function ( $kind ) {
	return array( 'blockName' => 'feldblick/home-preview', 'attrs' => array( 'kind' => $kind, 'lock' => array( 'move' => true, 'remove' => true ) ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() );
};
foreach ( $blocks as $block ) {
	$key = $block['attrs']['anchor'] ?? '';
	if ( ! in_array( $key, array( 'welcome', 'pictures-1', 'pictures-2', 'pictures-3', 'contact' ), true ) ) continue;
	if ( $key === 'welcome' ) $class = 'container-fluid block block-padding ps-5 pe-5 wiese text-center oeffnungzeiten feldblick-home-editable feldblick-editor-welcome';
	elseif ( $key === 'contact' ) $class = 'container-fluid block block-padding ps-5 pe-5 kontakt text-center feldblick-home-editable feldblick-editor-contact';
	else $class = 'container-fluid block riss-container feldblick-home-editable feldblick-editor-strip';
	$block['attrs']['className'] = $class;
	$block['innerContent'][0] = preg_replace( '/class="wp-block-group[^"]*"/', 'class="wp-block-group ' . $class . '"', $block['innerContent'][0], 1 );
	if ( $key === 'welcome' || $key === 'contact' ) {
		$block['innerBlocks'] = array_values( array_filter( $block['innerBlocks'], function ( $b ) { return $b['blockName'] !== 'feldblick/home-preview'; } ) );
		$block['innerBlocks'][] = $preview( $key === 'welcome' ? 'hours' : 'contact-button' );
		array_splice( $block['innerContent'], count( $block['innerContent'] ) - 1, 0, array( null ) );
	}
	$regions[ $key ] = $block;
}
if ( count( $regions ) !== 5 ) WP_CLI::error( 'Expected all five content regions.' );
$full = array( $preview( 'top' ), $regions['welcome'], $regions['pictures-1'], $preview( 'posts' ), $regions['pictures-2'], $preview( 'menu' ), $regions['pictures-3'], $regions['contact'], $preview( 'footer' ) );
$content = serialize_blocks( $full );
$base = dirname( __DIR__ );
file_put_contents( $base . '/.local/home-full-current.html', $content );
file_put_contents( $base . '/content/home-regions.html', str_replace( get_template_directory_uri(), '/wp-content/themes/Cafe-Zum-Feldblick', $content ) );
echo 'Full-page source prepared for validation; source page not updated yet.';
