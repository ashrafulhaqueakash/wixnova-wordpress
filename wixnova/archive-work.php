<?php
/** Work archive — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$filters = wixnova_data_get( 'resultFilters', array() );
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( 'Client results', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6"><span class="wix-d-block">' . esc_html__( 'Results you', 'wixnova' ) . '</span><span class="wix-d-block text-lime-700">' . esc_html__( 'can measure.', 'wixnova' ) . '</span></h1></div></section>';
echo '<section class="section"><div class="container"><div data-filter-group><div class="wix-d-flex wix-flex-wrap wix-gap-2 wix-mb-12">';
foreach ( $filters as $f ) { echo '<button type="button" class="chip" aria-pressed="' . ( 'all' === $f['id'] ? 'true' : 'false' ) . '" data-filter="' . esc_attr( $f['id'] ) . '">' . esc_html( $f['label'] ) . '</button>'; }
echo '<span data-filter-count class="wix-self-center wix-fs-35 text-ink-3"></span></div><div class="wix-grid wix-cols-3">';
$i = 0;
while ( have_posts() ) : the_post();
    $cats = wp_get_post_terms( get_the_ID(), 'work_category', array( 'fields' => 'slugs' ) );
    echo '<article class="group" data-filter-item data-category="' . esc_attr( implode( ' ', is_array( $cats ) ? $cats : array( 'web' ) ) ) . '"><div class="wix-relative">';
    wixnova_shot( $i );
    /* v2.0.17: no sticker when there is no metric — the live case studies
       have none, and an empty sticker pill renders as a blank blob. */
    $metric = get_post_meta( get_the_ID(), '_wixnova_metric', true );
    if ( '' !== $metric ) {
        echo '<span class="sticker is-line wix-sticker-abs wix-sticker-sm" style="--r:-4deg">' . esc_html( $metric ) . '</span>';
    }
    echo '</div>';
    /* v2.0.10: wix-lh-1 — source work titles are text-3xl leading-none. */
    echo '<h2 class="cond wix-fs-7 wix-lh-1 wix-mt-5"><a href="' . esc_url( get_permalink() ) . '" class="wix-no-underline">' . esc_html( get_the_title() ) . '</a></h2>';
    /* v2.0.10: wix-mt-1 — source service line is mt-1 under the title. */
    echo '<p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700 wix-mt-1">' . esc_html( get_post_meta( get_the_ID(), '_wixnova_service', true ) ) . '</p>';
    echo '<p class="text-ink-3 wix-mt-2">' . esc_html( get_post_meta( get_the_ID(), '_wixnova_headline', true ) ) . '</p></article>';
    $i++;
endwhile;
echo '</div></div><div class="pagination">'; the_posts_pagination(); echo '</div></div></section>';
get_footer();
