<?php
/** Shared one-time switch of an existing PHP-template page to editable blocks. Never overwrites existing content. */
defined( 'ABSPATH' ) || exit;

/**
 * @param int    $id        Page ID.
 * @param array  $templates Allowed page template => content file in content/ (without .html).
 * @param string $meta      Post meta flag that switches the template to block output.
 */
function cafe_zum_feldblick_enable_page_blocks( $id, array $templates, $meta ) {
    if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_post', $id ) ) {
        return new WP_Error( 'forbidden', 'Berechtigung zum Bearbeiten der Seite erforderlich.' );
    }
    $page = get_post( $id );
    $template = get_page_template_slug( $id );
    if ( ! $page || $page->post_type !== 'page' || ! isset( $templates[ $template ] ) ) {
        return new WP_Error( 'wrong_template', 'Bitte der vorhandenen Seite zuerst das passende Template zuweisen.' );
    }
    if ( get_post_meta( $id, $meta, true ) ) return $id;
    // Nonempty page content may be the user's own text. Do not guess or overwrite it.
    if ( trim( $page->post_content ) !== '' ) {
        return new WP_Error( 'existing_content', 'Diese Seite enthält bereits Editor-Inhalte. Es wurde nichts geändert. Bitte diese Inhalte vor der Umstellung mit dem bisherigen PHP-Text abgleichen.' );
    }
    $file = get_template_directory() . '/content/' . $templates[ $template ] . '.html';
    if ( ! is_readable( $file ) ) return new WP_Error( 'missing_source', 'Die vorbereitete Inhaltsdatei fehlt.' );
    $content = str_replace( '/wp-content/themes/Cafe-Zum-Feldblick', esc_url( get_template_directory_uri() ), file_get_contents( $file ) );
    $result = wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $content ) ), true );
    if ( is_wp_error( $result ) ) return $result;
    update_post_meta( $id, $meta, 1 );
    do_action( 'wpfc_clear_all_cache' );
    return $id;
}

/**
 * Admin screen: one button per matching page.
 *
 * @param array $screen title, intro, templates, meta, action, button, edit.
 */
function cafe_zum_feldblick_page_blocks_screen( array $screen ) {
    if ( ! current_user_can( 'edit_theme_options' ) ) return;
    echo '<div class="wrap"><h1>' . esc_html( $screen['title'] ) . '</h1>';
    if ( isset( $_POST[ $screen['action'] ] ) ) {
        $id = absint( $_POST[ $screen['action'] ] );
        check_admin_referer( $screen['action'] . '_' . $id );
        $result = cafe_zum_feldblick_enable_page_blocks( $id, $screen['templates'], $screen['meta'] );
        echo '<div class="notice notice-info"><p>' . esc_html( is_wp_error( $result ) ? $result->get_error_message() : 'Die vorhandene Seite ist jetzt im Block-Editor bearbeitbar.' ) . '</p></div>';
    }
    echo '<p>' . esc_html( $screen['intro'] ) . '</p>';
    $pages = get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => -1, 'meta_key' => '_wp_page_template', 'meta_value' => array_keys( $screen['templates'] ), 'meta_compare' => 'IN' ) );
    if ( ! $pages ) echo '<p>Keine passende Seite gefunden. Unter Seiten das Template der bestehenden Seite prüfen.</p>';
    foreach ( $pages as $page ) {
        echo '<h2>' . esc_html( $page->post_title ) . ' (ID ' . (int) $page->ID . ')</h2>';
        if ( get_post_meta( $page->ID, $screen['meta'], true ) ) {
            echo '<a class="button button-primary" href="' . esc_url( get_edit_post_link( $page->ID, 'raw' ) ) . '">' . esc_html( $screen['edit'] ) . '</a>';
        } else {
            echo '<form method="post">';
            wp_nonce_field( $screen['action'] . '_' . $page->ID );
            echo '<button class="button button-primary" name="' . esc_attr( $screen['action'] ) . '" value="' . (int) $page->ID . '">' . esc_html( $screen['button'] ) . '</button></form>';
        }
    }
    echo '</div>';
}

/** Editor and cache behaviour shared by all switched pages. */
function cafe_zum_feldblick_page_blocks_metas() {
    return array( '_feldblick_legal_blocks', '_feldblick_about_blocks', '_feldblick_contact_blocks' );
}

function cafe_zum_feldblick_has_page_blocks( $id ) {
    foreach ( cafe_zum_feldblick_page_blocks_metas() as $meta ) {
        if ( get_post_meta( $id, $meta, true ) ) return true;
    }
    return false;
}

add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
    if ( isset( $context->post ) && cafe_zum_feldblick_has_page_blocks( $context->post->ID ) ) $settings['canLockBlocks'] = false;
    return $settings;
}, 10, 2 );

add_action( 'post_updated', function ( $id ) {
    if ( cafe_zum_feldblick_has_page_blocks( $id ) ) do_action( 'wpfc_clear_all_cache' );
} );
