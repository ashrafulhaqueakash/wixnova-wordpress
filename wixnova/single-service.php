<?php
/** Single service — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
    if ( wixnova_is_elementor_built( get_the_ID() ) ) {
        the_content();
    } else {
        $icon = get_post_meta( get_the_ID(), '_wixnova_icon', true );
        if ( ! $icon ) { $icon = 'star'; }
        $pill = get_post_meta( get_the_ID(), '_wixnova_pill', true );
        $bullets = get_post_meta( get_the_ID(), '_wixnova_bullets', true );
        if ( ! is_array( $bullets ) ) { $bullets = array_filter( array_map( 'trim', explode( "\n", (string) $bullets ) ) ); }
        echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html( wixnova_first_term_name( get_the_ID(), 'service_category' ) ) . '</p><h1 class="cond text-mega wix-mt-6">' . esc_html( get_the_title() ) . '</h1>';
        if ( $pill ) { echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">' . esc_html( $pill ) . '</p>'; }
        echo '<div class="wix-mt-8"><span class="icon-sticker wix-mx-auto">' . wixnova_icon_svg( $icon ) . '</span></div></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '<section class="section"><div class="container wix-max-w-820"><div class="card">';
        the_content();
        if ( $bullets ) { echo '<ul class="check-list wix-mt-6">'; foreach ( $bullets as $b ) { echo '<li class="wix-mb-2">' . esc_html( $b ) . '</li>'; } echo '</ul>'; }
        echo '<div class="wix-mt-8">'; wixnova_talk_button( __( 'Start with this service', 'wixnova' ), home_url( '/contact/?service=' . get_post_field( 'post_name' ) ) ); echo '</div></div>';
        echo '<p class="wix-mt-8 wix-center"><a href="' . esc_url( home_url( '/services/' ) ) . '">&larr; ' . esc_html__( 'All 14 services', 'wixnova' ) . '</a></p></div></section>';
    }
endwhile;
get_footer();
