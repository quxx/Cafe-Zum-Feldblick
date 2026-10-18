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

function cafe_zum_feldblick_enable_legal_blocks( $id ) {
    if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_post', $id ) ) {
        return new WP_Error( 'forbidden', 'Berechtigung zum Bearbeiten der Seite erforderlich.' );
    }
    $page = get_post( $id );
    $template = get_page_template_slug( $id );
    $templates = array( 'impressum.php' => 'impressum', 'datenschutz.php' => 'datenschutz' );
    if ( ! $page || $page->post_type !== 'page' || ! isset( $templates[ $template ] ) ) {
        return new WP_Error( 'wrong_template', 'Bitte zuerst das passende Template Impressum oder Datenschutz zuweisen.' );
    }
    if ( cafe_zum_feldblick_has_legal_blocks( $id ) ) return $id;
    // Nonempty page content may be the user's own text. Do not guess or overwrite it.
    if ( trim( $page->post_content ) !== '' ) {
        return new WP_Error( 'existing_content', 'Diese Seite enthält bereits Inhalte. Es wurde nichts geändert. Vor der Umstellung die vorhandenen Inhalte mit dem bisherigen PHP-Text abgleichen.' );
    }
    $file = get_template_directory() . '/content/' . $templates[ $template ] . '.html';
    if ( ! is_readable( $file ) ) return new WP_Error( 'missing_source', 'Die vorbereitete Block-Inhaltsdatei fehlt.' );
    $result = wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( file_get_contents( $file ) ) ), true );
    if ( is_wp_error( $result ) ) return $result;
    update_post_meta( $id, '_feldblick_legal_blocks', 1 );
    do_action( 'wpfc_clear_all_cache' );
    return $id;
}

add_action( 'admin_menu', function () {
    add_theme_page( 'Impressum und Datenschutz', 'Rechtstexte als Blöcke', 'edit_theme_options', 'feldblick-legal-content', 'cafe_zum_feldblick_legal_content_screen' );
} );

function cafe_zum_feldblick_legal_content_screen() {
    if ( ! current_user_can( 'edit_theme_options' ) ) return;
    echo '<div class="wrap"><h1>Impressum und Datenschutz als Blöcke</h1>';
    if ( isset( $_POST['feldblick_enable_legal'] ) ) {
        $id = absint( $_POST['feldblick_enable_legal'] );
        check_admin_referer( 'feldblick_enable_legal_' . $id );
        $result = cafe_zum_feldblick_enable_legal_blocks( $id );
        echo '<div class="notice notice-info"><p>' . esc_html( is_wp_error( $result ) ? $result->get_error_message() : 'Die Seite ist jetzt im Block-Editor bearbeitbar.' ) . '</p></div>';
    }
    echo '<p>Übernimmt die vorbereiteten bisherigen Texte in die vorhandenen Seiten. Seiten-ID, URL und Template bleiben erhalten. Der Wortlaut wird nicht rechtlich überarbeitet. Vorher die Texte mit dem aktuellen Live-Stand vergleichen.</p>';
    $pages = get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => -1, 'meta_key' => '_wp_page_template', 'meta_value' => array( 'impressum.php', 'datenschutz.php' ), 'meta_compare' => 'IN' ) );
    if ( ! $pages ) echo '<p>Keine passenden Seiten gefunden. Unter Seiten die vorhandene Seite öffnen und ihr Template Impressum beziehungsweise Datenschutz prüfen.</p>';
    foreach ( $pages as $page ) {
        echo '<h2>' . esc_html( $page->post_title ) . ' (ID ' . (int) $page->ID . ')</h2>';
        if ( cafe_zum_feldblick_has_legal_blocks( $page->ID ) ) {
            echo '<p>Block-Inhalte sind eingerichtet. <a class="button" href="' . esc_url( get_edit_post_link( $page->ID, 'raw' ) ) . '">Seite bearbeiten</a></p>';
        } else {
            echo '<form method="post">';
            wp_nonce_field( 'feldblick_enable_legal_' . $page->ID );
            echo '<button class="button button-primary" name="feldblick_enable_legal" value="' . (int) $page->ID . '">Bisherigen Text als Blöcke übernehmen</button></form>';
        }
    }
    echo '</div>';
}

add_action( 'after_setup_theme', function () {
    $id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    if ( is_admin() && $id && in_array( get_page_template_slug( $id ), array( 'impressum.php', 'datenschutz.php' ), true ) ) {
        add_editor_style( array( 'style.css', 'build/main.css' ) );
    }
}, 20 );

add_action( 'post_updated', function ( $id ) {
    if ( cafe_zum_feldblick_has_legal_blocks( $id ) ) do_action( 'wpfc_clear_all_cache' );
} );
