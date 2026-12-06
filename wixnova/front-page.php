<?php
/** Front page — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
if ( wixnova_is_elementor_built( get_queried_object_id() ) ) {
    while ( have_posts() ) : the_post(); the_content(); endwhile;
} else {
    $site = wixnova_data_get( 'site', array() );
    wixnova_page_hero( __( 'Full-stack growth partner', 'wixnova' ), __( 'Design without', 'wixnova' ), __( 'limits.', 'wixnova' ), isset( $site['intro'] ) ? $site['intro'] : '' );
    echo '<section class="section"><div class="container"><div class="card center"><p class="label">' . esc_html__( 'Built with Elementor', 'wixnova' ) . '</p><p class="lead wix-mt-4">' . esc_html__( 'This page is designed in Elementor. Run Tools → Wixnova Demo Import, then open it with Edit with Elementor — every section is a Wixnova widget.', 'wixnova' ) . '</p><div class="wix-mt-8">';
    wixnova_talk_button( __( 'Book a strategy call', 'wixnova' ), home_url( '/contact/' ) );
    echo '</div></div></div></section>';
    while ( have_posts() ) : the_post(); the_content(); endwhile;
}
get_footer();
