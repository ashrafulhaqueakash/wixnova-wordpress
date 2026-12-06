<?php
/** Generic archive — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( 'Archive', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6">' . esc_html( get_the_archive_title() ) . '</h1>';
the_archive_description( '<p class="lead wix-lead wix-max-w-168 wix-mt-8 wix-mx-auto">', '</p>' );
echo '</div></section><section class="section"><div class="container"><div class="wix-grid wix-cols-2">';
while ( have_posts() ) : the_post();
    echo '<article class="card card-hover"><h2 class="cond wix-fs-8"><a href="' . esc_url( get_permalink() ) . '" class="wix-no-underline">' . esc_html( get_the_title() ) . '</a></h2><div class="text-ink-3 wix-mt-2">'; the_excerpt(); echo '</div></article>';
endwhile;
echo '</div><div class="pagination">'; the_posts_pagination(); echo '</div></div></section>';
get_footer();
