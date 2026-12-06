<?php
/** Default page — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
    if ( wixnova_is_elementor_built( get_the_ID() ) ) {
        the_content();
    } else {
        wixnova_page_hero( 'Wixnova', get_the_title(), '', '' );
        echo '<section class="section"><div class="container wix-max-w-820"><div class="card">';
        the_content(); wp_link_pages();
        echo '</div>';
        if ( comments_open() || get_comments_number() ) { comments_template(); }
        echo '</div></section>';
    }
endwhile;
get_footer();
