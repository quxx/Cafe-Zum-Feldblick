<?php
/**
 * Self-check for cafe_zum_feldblick_enable_page_blocks(): the only code that overwrites page content.
 * Run locally: studio wp eval-file wp-content/themes/Cafe-Zum-Feldblick/tools/check-page-blocks.php
 * Creates temporary draft pages and deletes them again; real pages are not touched.
 */
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
wp_set_current_user( (int) $admins[0] );
$templates = array( 'kontakt.php' => 'kontakt' );
$meta = '_feldblick_contact_blocks';
$created = array();
$page = function ( $content, $template ) use ( &$created ) {
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => 'check-page-blocks', 'post_content' => $content, 'page_template' => $template ), true );
	if ( is_wp_error( $id ) ) throw new Exception( $id->get_error_message() );
	return $created[] = $id;
};
$check = function ( $ok, $label ) {
	if ( ! $ok ) throw new Exception( 'FAILED: ' . $label );
	echo 'ok  ', $label, PHP_EOL;
};
try {
	$own = $page( 'Eigener Text', 'kontakt.php' );
	$result = cafe_zum_feldblick_enable_page_blocks( $own, $templates, $meta );
	$check( is_wp_error( $result ) && 'existing_content' === $result->get_error_code(), 'page with content is refused' );
	$check( 'Eigener Text' === get_post( $own )->post_content && ! get_post_meta( $own, $meta, true ), 'its content and flag stay unchanged' );

	$wrong = $page( '', 'ueber-uns.php' );
	$result = cafe_zum_feldblick_enable_page_blocks( $wrong, $templates, $meta );
	$check( is_wp_error( $result ) && 'wrong_template' === $result->get_error_code() && '' === get_post( $wrong )->post_content, 'wrong template is refused' );

	$empty = $page( '', 'kontakt.php' );
	$check( cafe_zum_feldblick_enable_page_blocks( $empty, $templates, $meta ) === $empty, 'empty page is switched' );
	$expected = file_get_contents( get_template_directory() . '/content/kontakt.html' );
	$check( get_post( $empty )->post_content === $expected && get_post_meta( $empty, $meta, true ), 'content comes from content/kontakt.html and the flag is set' );
	wp_update_post( array( 'ID' => $empty, 'post_content' => 'Später bearbeitet' ) );
	$check( cafe_zum_feldblick_enable_page_blocks( $empty, $templates, $meta ) === $empty && 'Später bearbeitet' === get_post( $empty )->post_content, 'repeat run keeps later edits' );

	wp_set_current_user( 0 );
	$check( is_wp_error( cafe_zum_feldblick_enable_page_blocks( $empty, $templates, $meta ) ), 'logged-out user is refused' );
	echo 'All checks passed.', PHP_EOL;
	$failed = false;
} catch ( Exception $e ) {
	echo $e->getMessage(), PHP_EOL;
	$failed = true;
} finally {
	foreach ( $created as $id ) wp_delete_post( $id, true );
}
// exit() inside catch would skip the cleanup above.
if ( $failed ) exit( 1 );
