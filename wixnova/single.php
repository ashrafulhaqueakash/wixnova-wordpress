<?php
/** Single post — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
    if ( wixnova_is_elementor_built( get_the_ID() ) ) {
        the_content();
    } else {
        echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html( get_the_date() ) . ' &middot; ';
        the_category( ', ' );
        echo '</p><h1 class="cond wix-fs-title wix-mt-6">' . esc_html( get_the_title() ) . '</h1><p class="text-ink-3 wix-mt-4">' . esc_html__( 'By', 'wixnova' ) . ' ' . esc_html( get_the_author() ) . '</p></div></section>';
        echo '<section class="section"><div class="container wix-max-w-820">';
        if ( has_post_thumbnail() ) { echo '<div class="wix-mb-8">'; the_post_thumbnail( 'large', array( 'style' => 'border-radius:1.5rem;width:100%' ) ); echo '</div>'; }
        echo '<div class="card">'; the_content(); wp_link_pages(); echo '</div>';
        echo '<div class="post-nav"><div>'; previous_post_link( '%link', '&larr; %title' ); echo '</div><div>'; next_post_link( '%link', '%title &rarr;' ); echo '</div></div>';
        if ( comments_open() || get_comments_number() ) { comments_template(); }
        echo '</div></section>';
    }
endwhile;
get_footer();
