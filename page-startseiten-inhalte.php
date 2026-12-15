<?php
/**
 * Template Name: Startseite – Inhaltsbereiche
 * Description: Editing source for the five static homepage regions.
 */
defined( 'ABSPATH' ) || exit;
// The source page is edited in WP-Admin; its public URL points to the homepage.
wp_safe_redirect( home_url( '/' ), 302 );
exit;
