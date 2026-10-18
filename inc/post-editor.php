<?php
/** Style the native post editor as single.php without storing preview markup. */
defined( 'ABSPATH' ) || exit;

add_action( 'current_screen', function ( $screen ) {
    if ( $screen->base === 'post' && $screen->post_type === 'post' ) {
        add_editor_style( array( 'style.css', 'build/main.css' ) );
    }
} );

add_action( 'enqueue_block_editor_assets', function () {
    $screen = get_current_screen();
    if ( ! $screen || $screen->post_type !== 'post' ) return;
    $file = get_template_directory() . '/assets/post-editor.js';
    wp_enqueue_script( 'feldblick-post-editor', get_template_directory_uri() . '/assets/post-editor.js', array( 'wp-data', 'wp-element', 'wp-plugins', 'wp-date' ), (string) filemtime( $file ), true );
    ob_start();
    get_template_part( 'template-parts/home/navigation' );
    get_template_part( 'page-header' );
    $header = ob_get_clean();
    ob_start();
    get_template_part( 'template-parts/home/footer' );
    $footer = ob_get_clean();
    wp_add_inline_script( 'feldblick-post-editor', 'window.feldblickPostEditor = ' . wp_json_encode( array(
        'header' => $header,
        'footer' => $footer,
        'backUrl' => site_url( '/aktuelles' ),
        'dateFormat' => get_option( 'date_format' ),
    ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
} );
