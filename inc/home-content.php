<?php
/** Editable static homepage regions inside the existing PHP layout. */
defined( 'ABSPATH' ) || exit;

function cafe_zum_feldblick_home_content_page() {
	$id = (int) get_option( 'cafe_zum_feldblick_home_content_page', 0 );
	$page = $id ? get_post( $id ) : null;
	return $page && $page->post_type === 'page' && $page->post_status === 'publish' ? $page : null;
}

/** Output only a named group's children. Missing regions use the PHP fallback. */
function cafe_zum_feldblick_render_home_region( $name ) {
	static $blocks = null; // Parse once per request, not once per region.
	if ( null === $blocks ) {
		$page = cafe_zum_feldblick_home_content_page();
		$blocks = $page ? parse_blocks( $page->post_content ) : array();
	}
	foreach ( $blocks as $block ) {
		if ( $block['blockName'] === 'core/group' && ( $block['attrs']['anchor'] ?? '' ) === $name ) {
			foreach ( $block['innerBlocks'] as $child ) echo render_block( $child );
			return true;
		}
	}
	return false;
}

/** Explicit, repeat-safe setup; never overwrites a page edited by the user. */
function cafe_zum_feldblick_create_home_content_page() {
	if ( ! current_user_can( 'edit_pages' ) || ! current_user_can( 'publish_pages' ) ) return new WP_Error( 'forbidden', 'Berechtigung zum Veröffentlichen von Seiten erforderlich.' );
	$existing = cafe_zum_feldblick_home_content_page();
	if ( $existing ) return $existing->ID;
	if ( get_page_by_path( 'startseiten-inhalte' ) ) return new WP_Error( 'existing_slug', 'Die URL-Kennung startseiten-inhalte ist bereits vergeben. Es wurde nichts überschrieben.' );
	$file = get_template_directory() . '/content/home-regions.html';
	if ( ! is_readable( $file ) ) return new WP_Error( 'missing_source', 'Die vorbereitete Inhaltsdatei fehlt.' );
	$content = str_replace( '/wp-content/themes/Cafe-Zum-Feldblick', esc_url( get_template_directory_uri() ), file_get_contents( $file ) );
	$id = wp_insert_post( array(
		'post_type' => 'page', 'post_status' => 'publish',
		'post_title' => 'Startseite',
		'post_name' => 'startseiten-inhalte',
		'post_content' => wp_slash( $content ),
		'comment_status' => 'closed', 'ping_status' => 'closed',
		'page_template' => 'page-startseiten-inhalte.php',
	), true );
	if ( ! is_wp_error( $id ) ) {
		update_option( 'cafe_zum_feldblick_home_content_page', $id, false );
		do_action( 'wpfc_clear_all_cache' );
	}
	return $id;
}

add_action( 'admin_menu', function () {
	add_theme_page( 'Startseite – Texte und Bilder', 'Startseiten-Inhalte', 'edit_theme_options', 'feldblick-home-content', 'cafe_zum_feldblick_home_content_screen' );
} );

function cafe_zum_feldblick_home_content_screen() {
	if ( ! current_user_can( 'edit_theme_options' ) ) return;
	$message = '';
	if ( isset( $_POST['feldblick_create_home_content'] ) ) {
		check_admin_referer( 'feldblick_create_home_content' );
		$result = cafe_zum_feldblick_create_home_content_page();
		$message = is_wp_error( $result ) ? $result->get_error_message() : 'Die Inhaltsseite ist angelegt. Du kannst jetzt Texte und Bilder bearbeiten.';
	}
	echo '<div class="wrap"><h1>Startseite – Texte und Bilder</h1>';
	if ( $message ) echo '<div class="notice notice-info"><p>' . esc_html( $message ) . '</p></div>';
	echo '<p>Im Seiteneditor siehst du die vollständige Startseite mit dem vorhandenen Design. Begrüßung, Kontakttext sowie Überschriften und Einleitungen von Aktuelles und Speisekarte sind direkt bearbeitbar. Bilder kannst du an ihrer Position ersetzen.</p>';
	echo '<p>Die eigentlichen Speisekarteneinträge und Beitragskarten, Öffnungszeiten sowie Kopf- und Fußbereich sind gesperrte Vorschauen. Ihre Inhalte werden weiterhin über die bisherigen Funktionen gepflegt.</p>';
	$page = cafe_zum_feldblick_home_content_page();
	if ( $page ) {
		echo '<p><a class="button button-primary" href="' . esc_url( get_edit_post_link( $page->ID, 'raw' ) ) . '">Startseite bearbeiten</a></p>';
	} else {
		echo '<form method="post">'; wp_nonce_field( 'feldblick_create_home_content' );
		submit_button( 'Inhaltsseite mit den bisherigen Texten und Bildern anlegen', 'primary', 'feldblick_create_home_content' );
		echo '</form>';
	}
	echo '<p>Die Startseiteneinstellung unter Einstellungen → Lesen bleibt unverändert. Der öffentliche Link der Inhaltsseite führt zur Startseite.</p></div>';
}

add_action( 'post_updated', function ( $id ) {
	if ( $id === (int) get_option( 'cafe_zum_feldblick_home_content_page', 0 ) ) do_action( 'wpfc_clear_all_cache' );
} );

add_filter( 'allowed_block_types_all', function ( $allowed, $context ) {
	$page_id = (int) get_option( 'cafe_zum_feldblick_home_content_page', 0 );
	if ( $page_id && isset( $context->post ) && (int) $context->post->ID === $page_id ) return array( 'core/group', 'core/paragraph', 'core/heading', 'core/image', 'feldblick/home-preview' );
	return $allowed;
}, 10, 2 );

add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
	if ( isset( $context->post ) && (int) $context->post->ID === (int) get_option( 'cafe_zum_feldblick_home_content_page', 0 ) ) $settings['canLockBlocks'] = false;
	return $settings;
}, 10, 2 );
