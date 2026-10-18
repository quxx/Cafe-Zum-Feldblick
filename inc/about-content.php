<?php
/** Editable content for the existing About page and its protected previews. */
defined( 'ABSPATH' ) || exit;

function cafe_zum_feldblick_enable_about_blocks( $id ) {
    if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_post', $id ) ) {
        return new WP_Error( 'forbidden', 'Berechtigung zum Bearbeiten der Seite erforderlich.' );
    }
    $page = get_post( $id );
    if ( ! $page || $page->post_type !== 'page' || get_page_template_slug( $id ) !== 'ueber-uns.php' ) {
        return new WP_Error( 'wrong_template', 'Bitte das Template Über Uns der vorhandenen Seite zuweisen.' );
    }
    if ( get_post_meta( $id, '_feldblick_about_blocks', true ) ) return $id;
    if ( trim( $page->post_content ) !== '' ) {
        return new WP_Error( 'existing_content', 'Diese Seite enthält bereits Editor-Inhalte. Es wurde nichts geändert. Bitte diese Inhalte vor der Umstellung mit dem bisherigen PHP-Text abgleichen.' );
    }
    $file = get_template_directory() . '/content/ueber-uns.html';
    if ( ! is_readable( $file ) ) return new WP_Error( 'missing_source', 'Die vorbereitete Inhaltsdatei fehlt.' );
    $content = str_replace( '/wp-content/themes/Cafe-Zum-Feldblick', esc_url( get_template_directory_uri() ), file_get_contents( $file ) );
    $result = wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $content ) ), true );
    if ( is_wp_error( $result ) ) return $result;
    update_post_meta( $id, '_feldblick_about_blocks', 1 );
    do_action( 'wpfc_clear_all_cache' );
    return $id;
}

add_action( 'admin_menu', function () {
    add_theme_page( 'Über uns – Inhalte', 'Über uns – Inhalte', 'edit_theme_options', 'feldblick-about-content', 'cafe_zum_feldblick_about_content_screen' );
} );

function cafe_zum_feldblick_about_content_screen() {
    if ( ! current_user_can( 'edit_theme_options' ) ) return;
    echo '<div class="wrap"><h1>Über uns – Texte und Bilder</h1>';
    if ( isset( $_POST['feldblick_enable_about'] ) ) {
        $id = absint( $_POST['feldblick_enable_about'] );
        check_admin_referer( 'feldblick_enable_about_' . $id );
        $result = cafe_zum_feldblick_enable_about_blocks( $id );
        echo '<div class="notice notice-info"><p>' . esc_html( is_wp_error( $result ) ? $result->get_error_message() : 'Die vorhandene Seite ist jetzt im Block-Editor bearbeitbar.' ) . '</p></div>';
    }
    echo '<p>Übernimmt die vorbereiteten bisherigen Texte, Fotos und Bildunterschriften in die vorhandene Seite. Überschriften, Spenden-Einleitung und Stellenangebot sind direkt bearbeitbar; die GoFundMe-Einbindung bleibt eine geschützte Vorschau. Vor der Einrichtung die Texte mit dem aktuellen Live-Stand vergleichen.</p>';
    $pages = get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => -1, 'meta_key' => '_wp_page_template', 'meta_value' => 'ueber-uns.php' ) );
    if ( ! $pages ) echo '<p>Keine passende Seite gefunden. Unter Seiten das Template Über Uns der bestehenden Über-uns-Seite prüfen.</p>';
    foreach ( $pages as $page ) {
        echo '<h2>' . esc_html( $page->post_title ) . ' (ID ' . (int) $page->ID . ')</h2>';
        if ( get_post_meta( $page->ID, '_feldblick_about_blocks', true ) ) {
            echo '<a class="button button-primary" href="' . esc_url( get_edit_post_link( $page->ID, 'raw' ) ) . '">Über uns bearbeiten</a>';
        } else {
            echo '<form method="post">';
            wp_nonce_field( 'feldblick_enable_about_' . $page->ID );
            echo '<button class="button button-primary" name="feldblick_enable_about" value="' . (int) $page->ID . '">Bisherige Inhalte als Blöcke übernehmen</button></form>';
        }
    }
    echo '</div>';
}

add_action( 'init', function () {
    $file = get_template_directory() . '/assets/about-editor.js';
    wp_register_script( 'feldblick-about-editor', get_template_directory_uri() . '/assets/about-editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), (string) filemtime( $file ), true );
    register_block_type( 'feldblick/about-preview', array(
        'api_version' => 3,
        'editor_script' => 'feldblick-about-editor',
        'attributes' => array( 'kind' => array( 'type' => 'string', 'enum' => array( 'header', 'donation', 'footer' ) ) ),
        'supports' => array( 'html' => false, 'inserter' => false, 'reusable' => false ),
        'render_callback' => function ( $attrs ) {
            $kind = $attrs['kind'] ?? '';
            $editor = defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_pages' );
            if ( $kind === 'donation' ) {
                ob_start();
                get_template_part( 'template-parts/about/donation', null, array( 'editor' => $editor ) );
                return ob_get_clean();
            }
            if ( ! $editor || ! in_array( $kind, array( 'header', 'footer' ), true ) ) return '';
            ob_start();
            if ( $kind === 'header' ) {
                get_template_part( 'template-parts/home/navigation' );
                get_template_part( 'page-header' );
            } else {
                get_template_part( 'template-parts/home/footer' );
            }
            return '<div class="feldblick-about-preview-' . esc_attr( $kind ) . '">' . ob_get_clean() . '</div>';
        },
    ) );
} );

add_action( 'current_screen', function ( $screen ) {
    $id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    if ( $screen->base === 'post' && $screen->post_type === 'page' && get_page_template_slug( $id ) === 'ueber-uns.php' ) {
        add_editor_style( array( 'style.css', 'build/main.css' ) );
    }
} );

add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
    if ( isset( $context->post ) && get_post_meta( $context->post->ID, '_feldblick_about_blocks', true ) ) $settings['canLockBlocks'] = false;
    return $settings;
}, 10, 2 );

add_action( 'post_updated', function ( $id ) {
    if ( get_post_meta( $id, '_feldblick_about_blocks', true ) ) do_action( 'wpfc_clear_all_cache' );
} );
