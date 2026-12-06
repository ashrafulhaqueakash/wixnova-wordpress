<?php
/** Blog index — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( 'Blog', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6"><span class="wix-d-block">' . esc_html__( 'Notes on', 'wixnova' ) . '</span><span class="wix-d-block text-lime-700">' . esc_html__( 'growth.', 'wixnova' ) . '</span></h1>';
echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">' . esc_html__( 'Notes on design, growth and shipping work that compounds.', 'wixnova' ) . '</p></div></section>';
echo '<section class="section"><div class="container"><div class="wix-grid wix-cols-2 wix-cols-main"><div>';
if ( have_posts() ) {
    echo '<div class="wix-grid wix-cols-2">';
    while ( have_posts() ) : the_post();
        echo '<article class="card card-hover">';
        if ( has_post_thumbnail() ) { echo '<a href="' . esc_url( get_permalink() ) . '">'; the_post_thumbnail( 'wixnova-card', array( 'style' => 'border-radius:1rem' ) ); echo '</a>'; }
        echo '<p class="wix-mt-4 wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( get_the_date() ) . '</p>';
        echo '<h2 class="cond wix-fs-8 wix-mt-2"><a href="' . esc_url( get_permalink() ) . '" class="wix-no-underline">' . esc_html( get_the_title() ) . '</a></h2><div class="text-ink-3 wix-mt-2">'; the_excerpt(); echo '</div>';
        echo '<a class="btn-line wix-mt-6" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'Read more', 'wixnova' ) . '</a></article>';
    endwhile;
    echo '</div><div class="pagination">'; the_posts_pagination(); echo '</div>';
} else {
    echo '<div class="card"><h2 class="cond wix-fs-8">' . esc_html__( 'No posts yet', 'wixnova' ) . '</h2><p class="text-ink-3 wix-mt-2">' . esc_html__( 'Publish your first post from Posts → Add New.', 'wixnova' ) . '</p></div>';
}
echo '</div>';
get_sidebar();
echo '</div></div></section>';
get_footer();
