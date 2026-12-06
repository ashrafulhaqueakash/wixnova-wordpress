<?php
/** Services archive — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( 'Capabilities', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6"><span class="wix-d-block">' . esc_html__( '14 services.', 'wixnova' ) . '</span><span class="wix-d-block text-lime-700">' . esc_html__( 'One engagement.', 'wixnova' ) . '</span></h1></div></section>';
echo '<section class="section"><div class="container"><div class="wix-grid wix-cols-2">';
while ( have_posts() ) : the_post();
    $icon = get_post_meta( get_the_ID(), '_wixnova_icon', true );
    if ( ! $icon ) { $icon = 'star'; }
    echo '<article class="card card-hover"><span class="icon-sticker">' . wixnova_icon_svg( $icon ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo '<p class="wix-mt-6 wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( wixnova_first_term_name( get_the_ID(), 'service_category' ) ) . '</p>';
    echo '<h2 class="cond wix-fs-8 wix-mt-1"><a href="' . esc_url( get_permalink() ) . '" class="wix-no-underline">' . esc_html( get_the_title() ) . '</a></h2>';
    echo '<p class="text-ink-3 wix-mt-2">' . esc_html( get_post_meta( get_the_ID(), '_wixnova_pill', true ) ) . '</p>';
    /* v2.0.17: the archive cards show the same bullets as the Services Grid
       widget — the old archive hid them, so cards looked tall and empty. */
    $bullets = get_post_meta( get_the_ID(), '_wixnova_bullets', true );
    $bullets = array_filter( array_map( 'trim', explode( "\n", (string) $bullets ) ) );
    if ( $bullets ) {
        echo '<ul class="check-list wix-mt-5">';
        foreach ( $bullets as $b ) { echo '<li class="wix-mb-2">' . esc_html( $b ) . '</li>'; }
        echo '</ul>';
    }
    echo '</article>';
endwhile;
echo '</div><div class="pagination">'; the_posts_pagination(); echo '</div></div></section>';
get_footer();
