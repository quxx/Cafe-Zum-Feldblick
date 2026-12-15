<?php
/** Editable content for the existing About page and its protected previews. */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
    add_theme_page( 'Über uns – Inhalte', 'Über uns – Inhalte', 'edit_theme_options', 'feldblick-about-content', function () {
        cafe_zum_feldblick_page_blocks_screen( array(
            'title'     => 'Über uns – Texte und Bilder',
            'intro'     => 'Übernimmt die vorbereiteten bisherigen Texte, Fotos und Bildunterschriften in die vorhandene Seite. Überschriften, Spenden-Einleitung und Stellenangebot sind direkt bearbeitbar; die GoFundMe-Einbindung bleibt eine geschützte Vorschau. Vor der Einrichtung die Texte mit dem aktuellen Live-Stand vergleichen.',
            'templates' => array( 'ueber-uns.php' => 'ueber-uns' ),
            'meta'      => '_feldblick_about_blocks',
            'action'    => 'feldblick_enable_about',
            'button'    => 'Bisherige Inhalte als Blöcke übernehmen',
            'edit'      => 'Über uns bearbeiten',
        ) );
    } );
} );

add_action( 'init', function () {
    $file = get_template_directory() . '/assets/about-editor.js';
    wp_register_script( 'feldblick-about-editor', get_template_directory_uri() . '/assets/about-editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), (string) filemtime( $file ), true );
    register_block_type( 'feldblick/about-preview', array(
        'api_version' => 3,
        'editor_script' => 'feldblick-about-editor',
        'attributes' => array( 'kind' => array( 'type' => 'string', 'enum' => array( 'header', 'donation', 'contact-form', 'footer' ) ) ),
        'supports' => array( 'html' => false, 'inserter' => false, 'reusable' => false ),
        'render_callback' => function ( $attrs ) {
            $kind = $attrs['kind'] ?? '';
            $editor = defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_pages' );
            if ( $kind === 'donation' ) {
                ob_start();
                get_template_part( 'template-parts/about/donation', null, array( 'editor' => $editor ) );
                return ob_get_clean();
            }
            if ( $kind === 'contact-form' ) {
                ob_start();
                get_template_part( 'template-parts/contact/form' );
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
