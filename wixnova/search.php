<?php
/** Search results — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( 'Search', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6">' . sprintf( esc_html__( 'Results for “%s”', 'wixnova' ), esc_html( get_search_query() ) ) . '</h1>';
echo '<form role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '" class="wix-max-w-128 wix-mt-8 wix-mx-auto wix-d-flex wix-gap-2"><input type="search" name="s" class="field" value="' . esc_attr( get_search_query() ) . '" placeholder="' . esc_attr__( 'Search…', 'wixnova' ) . '"><button class="btn-talk" type="submit">' . esc_html__( 'Search', 'wixnova' ) . '<span class="dot">&nearr;</span></button></form></div></section>';
echo '<section class="section"><div class="container"><div class="wix-grid wix-cols-2">';
if ( have_posts() ) {
    while ( have_posts() ) : the_post();
        echo '<article class="card card-hover"><h2 class="cond wix-fs-8"><a href="' . esc_url( get_permalink() ) . '" class="wix-no-underline">' . esc_html( get_the_title() ) . '</a></h2><div class="text-ink-3 wix-mt-2">'; the_excerpt(); echo '</div></article>';
    endwhile;
} else {
    echo '<div class="card"><h2 class="cond wix-fs-8">' . esc_html__( 'Nothing found', 'wixnova' ) . '</h2><p class="text-ink-3">' . esc_html__( 'Try a different search, or browse services and work.', 'wixnova' ) . '</p></div>';
}
echo '</div></div></section>';
get_footer();
