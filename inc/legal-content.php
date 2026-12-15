<?php
/** Explicit conversion of existing legal pages; never replace existing content. */
defined( 'ABSPATH' ) || exit;

function cafe_zum_feldblick_has_legal_blocks( $id ) {
    return (bool) get_post_meta( $id, '_feldblick_legal_blocks', true );
}

/** Keep punctuation exactly as supplied in the existing legal text. */
function cafe_zum_feldblick_render_legal_content() {
    $priority = has_filter( 'the_content', 'wptexturize' );
    if ( false !== $priority ) remove_filter( 'the_content', 'wptexturize', $priority );
    try {
        the_content();
    } finally {
        if ( false !== $priority ) add_filter( 'the_content', 'wptexturize', $priority );
    }
}

add_action( 'admin_menu', function () {
    add_theme_page( 'Impressum und Datenschutz', 'Rechtstexte als Blöcke', 'edit_theme_options', 'feldblick-legal-content', function () {
        cafe_zum_feldblick_page_blocks_screen( array(
            'title'     => 'Impressum und Datenschutz als Blöcke',
            'intro'     => 'Übernimmt die vorbereiteten bisherigen Texte in die vorhandenen Seiten. Seiten-ID, URL und Template bleiben erhalten. Der Wortlaut wird nicht rechtlich überarbeitet. Vorher die Texte mit dem aktuellen Live-Stand vergleichen.',
            'templates' => array( 'impressum.php' => 'impressum', 'datenschutz.php' => 'datenschutz' ),
            'meta'      => '_feldblick_legal_blocks',
            'action'    => 'feldblick_enable_legal',
            'button'    => 'Bisherigen Text als Blöcke übernehmen',
            'edit'      => 'Seite bearbeiten',
        ) );
    } );
} );

add_action( 'after_setup_theme', function () {
    $id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    if ( is_admin() && $id && in_array( get_page_template_slug( $id ), array( 'impressum.php', 'datenschutz.php' ), true ) ) {
        add_editor_style( array( 'style.css', 'build/main.css' ) );
    }
}, 20 );
