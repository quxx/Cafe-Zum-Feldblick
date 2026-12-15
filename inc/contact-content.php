<?php
/** Editable content for the existing Kontakt page; the form stays a protected preview. */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
    add_theme_page( 'Kontakt – Inhalte', 'Kontakt – Inhalte', 'edit_theme_options', 'feldblick-contact-content', function () {
        cafe_zum_feldblick_page_blocks_screen( array(
            'title'     => 'Kontakt – Texte und Kontaktdaten',
            'intro'     => 'Übernimmt die bisherigen Texte, Telefonnummer, Adresse und E-Mail in die vorhandene Seite. Das Kontaktformular bleibt eine geschützte Vorschau und wird weiter in Contact Form 7 gepflegt. Vor der Einrichtung die Texte mit dem aktuellen Live-Stand vergleichen.',
            'templates' => array( 'kontakt.php' => 'kontakt' ),
            'meta'      => '_feldblick_contact_blocks',
            'action'    => 'feldblick_enable_contact',
            'button'    => 'Bisherige Inhalte als Blöcke übernehmen',
            'edit'      => 'Kontakt bearbeiten',
        ) );
    } );
} );

add_action( 'current_screen', function ( $screen ) {
    $id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    if ( $screen->base === 'post' && $screen->post_type === 'page' && get_page_template_slug( $id ) === 'kontakt.php' ) {
        // Same Font Awesome build as header.php, so the contact icons show in the editor too.
        add_editor_style( array( 'style.css', 'build/main.css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css' ) );
    }
} );
