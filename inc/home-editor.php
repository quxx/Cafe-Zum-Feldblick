<?php
/** Full-page Gutenberg canvas with editor-only previews of existing PHP parts. */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	wp_register_script( 'feldblick-home-editor', get_template_directory_uri() . '/assets/home-editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), (string) filemtime( get_template_directory() . '/assets/home-editor.js' ), true );
	register_block_type( 'feldblick/home-preview', array(
		'api_version' => 3,
		'editor_script' => 'feldblick-home-editor',
		'attributes' => array( 'kind' => array( 'type' => 'string', 'enum' => array( 'top', 'hours', 'posts', 'menu', 'contact-button', 'footer' ) ) ),
		'supports' => array( 'html' => false, 'inserter' => false, 'reusable' => false ),
		'render_callback' => function ( $attrs ) {
			// These blocks occupy their real positions only in the editing canvas.
			// The public homepage still calls its original PHP parts directly.
			if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST || ! current_user_can( 'edit_pages' ) ) return '';
			$kind = $attrs['kind'] ?? '';
			$parts = array( 'top' => array( 'video', 'navigation' ), 'hours' => array( 'hours' ), 'posts' => array( 'posts-items' ), 'menu' => array( 'menu-items' ), 'contact-button' => array( 'contact-button' ), 'footer' => array( 'footer' ) );
			if ( ! isset( $parts[ $kind ] ) ) return '';
			$old_post = $GLOBALS['post'] ?? null;
			$old_query = $GLOBALS['wp_query'];
			ob_start();
			try {
				foreach ( $parts[ $kind ] as $part ) get_template_part( 'template-parts/home/' . $part );
				$html = ob_get_contents();
			} finally {
				ob_end_clean();
				$GLOBALS['wp_query'] = $old_query;
				$GLOBALS['post'] = $old_post;
				if ( $old_post ) setup_postdata( $old_post );
			}
			if ( $kind === 'top' ) {
				$html = str_replace( '<video id="hero-video"', '<video id="hero-video" src="' . esc_url( get_template_directory_uri() . '/assets/hls_multi/muted.mp4' ) . '" poster="' . esc_url( get_template_directory_uri() . '/assets/img/fahrradcafe-1.jpg' ) . '"', $html );
				$html = preg_replace( '/\sautoplay\b/', '', $html );
				$html = str_replace( 'preload="auto"', 'preload="none"', $html );
				$html = str_replace( 'navbar-absolute ', 'navbar-absolute isFront ', $html );
			}
			return '<div class="feldblick-preview-content feldblick-preview-' . esc_attr( $kind ) . '">' . $html . '</div>';
		},
	) );
} );

add_action( 'after_setup_theme', function () {
	if ( is_admin() && isset( $_GET['post'] ) && absint( $_GET['post'] ) === (int) get_option( 'cafe_zum_feldblick_home_content_page', 0 ) ) {
		add_editor_style( array( 'style.css', 'build/main.css', 'assets/home-editor.css' ) );
	}
}, 20 );
