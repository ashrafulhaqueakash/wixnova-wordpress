<?php
/** Single work / result — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
    if ( wixnova_is_elementor_built( get_the_ID() ) ) {
        the_content();
    } else {
        $metric = get_post_meta( get_the_ID(), '_wixnova_metric', true );
        $service = get_post_meta( get_the_ID(), '_wixnova_service', true );
        $person = get_post_meta( get_the_ID(), '_wixnova_person', true );
        $headline = get_post_meta( get_the_ID(), '_wixnova_headline', true );
        echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html( $service ) . '</p><h1 class="cond text-mega wix-mt-6">' . esc_html( get_the_title() ) . '</h1>';
        if ( $metric ) { echo '<p class="wix-mt-8"><span class="sticker is-lime" style="--r:-3deg">' . esc_html( $metric ) . '</span></p>'; }
        if ( $headline ) { echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">' . esc_html( $headline ) . '</p>'; }
        echo '</div></section>';
        echo '<section class="section"><div class="container wix-max-w-820"><div class="card">';
        if ( get_the_content() ) { echo '<blockquote class="wix-font-display wix-fs-6 wix-fw-700 wix-lh-14">&ldquo;'; the_content(); echo '&rdquo;</blockquote>'; }
        if ( $person ) { echo '<p class="text-ink-3 wix-mt-4">&mdash; ' . esc_html( $person ) . '</p>'; }
        echo '<div class="wix-mt-8 wix-d-flex wix-gap-3 wix-flex-wrap">'; wixnova_talk_button( __( 'Get results like this', 'wixnova' ), home_url( '/contact/' ) ); echo '<a class="btn-line" href="' . esc_url( home_url( '/work/' ) ) . '">' . esc_html__( 'All results', 'wixnova' ) . '</a></div>';
        echo '</div></div></section>';
    }
endwhile;
get_footer();
