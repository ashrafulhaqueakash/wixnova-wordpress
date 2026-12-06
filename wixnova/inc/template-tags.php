<?php
/** Shared template helpers — header/footer, sections, cards. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function wixnova_logo() {
    if ( has_custom_logo() ) { the_custom_logo(); return; }
    echo '<a class="logo-text" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr__( 'Wixnova home', 'wixnova' ) . '">Wixnova</a>';
}
function wixnova_talk_button( $text = '', $href = '', $variant = '', $size = '' ) {
    if ( '' === $text ) { $text = __( 'Book a Call', 'wixnova' ); }
    if ( '' === $href ) { $href = home_url( '/contact/' ); }
    $cls = 'btn-talk' . ( 'lime' === $variant ? ' is-lime' : '' ) . ( 'lg' === $size ? ' is-lg' : '' );
    echo '<a href="' . esc_url( $href ) . '" class="' . esc_attr( $cls ) . '">' . esc_html( $text ) . '<span class="dot" aria-hidden="true">&nearr;</span></a>';
}
function wixnova_section_head( $label, $line1, $line2, $id = '', $right = '' ) {
    echo '<div class="wix-grid wix-cols-1 wix-items-end">';
    echo '<div><p class="label" data-reveal>' . esc_html( $label ) . '</p>';
    echo '<h2' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . ' class="cond text-giant" data-split>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2></div>';
    if ( $right ) { echo '<div class="wix-right" data-reveal>' . $right . '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $right is built by theme helpers.
    echo '</div>';
}
function wixnova_page_hero( $label, $line1, $line2, $lead = '', $stickers = array() ) {
    echo '<section class="page-hero"><div class="container wix-relative wix-center">';
    echo '<p class="label" data-reveal>' . esc_html( $label ) . '</p>';
    echo '<h1 class="cond text-mega wix-mt-6 wix-relative"><span class="wix-d-block" data-split>' . esc_html( $line1 ) . '</span><span class="wix-d-block text-lime-700" data-split>' . esc_html( $line2 ) . '</span>';
    foreach ( $stickers as $s ) {
        $pos_vars = str_replace( array( 'left:', 'top:', 'right:', 'bottom:' ), array( '--wix-left:', '--wix-top:', '--wix-right:', '--wix-bottom:' ), isset( $s['pos'] ) ? $s['pos'] : '' );
        echo '<span class="sticker' . ( isset( $s['variant'] ) && 'lime' === $s['variant'] ? ' is-lime' : '' ) . ' wix-hero-sticker" style="--r:' . esc_attr( isset( $s['rotate'] ) ? $s['rotate'] : '-4deg' ) . ';' . esc_attr( $pos_vars ) . '" data-pop>' . esc_html( $s['text'] ) . '</span>';
    }
    echo '</h1>';
    if ( $lead ) { echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto" data-reveal>' . esc_html( $lead ) . '</p>'; }
    echo '</div></section>';
}
function wixnova_icon_svg( $name, $size = 26 ) {
    $icons = array(
        'pen' => '<path d="M12 19l7-7 3 3-7 7zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18zM2 2l7.6 7.6"/><circle cx="11" cy="11" r="2"/>',
        'code' => '<path d="M8 9l-3 3 3 3M16 9l3 3-3 3M13.5 6l-3 12"/>',
        'play' => '<circle cx="12" cy="12" r="9"/><path d="M10 8.5l6 3.5-6 3.5z" fill="currentColor"/>',
        'layers' => '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>',
        'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
        'star' => '<path d="M12 2l2.9 6.9L22 9.3l-5.5 4.8L18.2 21 12 17.3 5.8 21l1.7-6.9L2 9.3l7.1-.4z"/>',
        'trend' => '<path d="M3 17l6-6 4 4 8-8M15 7h6v6"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.5a3.5 3.5 0 0 1 0 7M21.5 20c0-3-1.8-5.2-4.5-5.8"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/>',
        'coin' => '<circle cx="12" cy="12" r="9"/><path d="M15 9.5c-.5-1-1.6-1.5-3-1.5-1.7 0-3 .8-3 2s1.3 1.7 3 2 3 .8 3 2-1.3 2-3 2c-1.4 0-2.5-.5-3-1.5M12 6v2M12 16v2"/>',
        'rocket' => '<path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.2 2.2 0 0 0-2.9-.1z"/><path d="M12 15l-3-3a22 22 0 0 1 2-4A13 13 0 0 1 22 2c0 2.7-.8 7.5-6 11a22 22 0 0 1-4 2z"/><path d="M9 12H4s.6-3 2-4c1.6-1.1 5 0 5 0M12 15v5s3-.6 4-2c1.1-1.6 0-5 0-5"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shield' => '<path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'heart' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>',
        /* v2.0.20: the source Icon set has a laptop (used by the
           Home-office stipend perk) — the theme map was missing it, so
           that perk silently fell back to a star. Exact source path. */
        'laptop' => '<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
    );
    $path = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['star'];
    return '<svg width="' . intval( $size ) . '" height="' . intval( $size ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}
function wixnova_shot( $i, $class = '' ) {
    $sw = wixnova_swatch( $i );
    echo '<div class="shot ' . esc_attr( $class ) . '" style="--c:' . esc_attr( $sw['c'] ) . ';--t:' . esc_attr( $sw['t'] ) . '" aria-hidden="true"><div class="shot-win"><div class="s-text"><i></i><i></i><i></i><i></i><b></b></div><div class="s-img"></div><div class="s-cards"><s></s><s></s><s></s></div></div></div>';
}
function wixnova_marquee() {
    echo '<section class="marquee" aria-label="' . esc_attr__( 'What we do', 'wixnova' ) . '"><div class="marquee-band lime"><div class="marquee-inner"><div class="marquee-track cond wix-fs-hero" data-marquee data-speed="30"><span>Design without limits &bull;</span><span>Build &bull;</span><span>Grow &bull;</span><span>No lock-in &bull;</span><span>Onboard in 48h &bull;</span><span>Design without limits &bull;</span><span>Build &bull;</span><span>Grow &bull;</span><span>No lock-in &bull;</span><span>Onboard in 48h &bull;</span></div></div></div>';
    echo '<div class="marquee-band ink"><div class="marquee-inner"><div class="marquee-track reverse cond wix-fs-statement" data-marquee="reverse" data-speed="34"><span>14 services &bull;</span><span>One seamless engagement &bull;</span><span>Senior team only &bull;</span><span>Compounding growth &bull;</span><span>14 services &bull;</span><span>One seamless engagement &bull;</span><span>Senior team only &bull;</span><span>Compounding growth &bull;</span></div></div></div></section>';
}
function wixnova_faq_section( $items, $line1 = 'Got any', $line2 = 'questions?', $label = 'FAQ' ) {
    if ( ! $items ) { return; }
    echo '<section class="section"><div class="container"><div class="wix-grid wix-cols-2 wix-split-14">';
    echo '<div><p class="label" data-reveal>' . esc_html( $label ) . '</p><h2 class="cond text-giant wix-mt-5" data-split>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2><p class="wix-mt-5 wix-max-w-88 text-ink-3" data-reveal>' . esc_html__( 'Straight answers to the things every smart buyer wants to know. Can’t find yours? We’ll reply within a few hours.', 'wixnova' ) . '</p></div>';
    echo '<div data-faq data-reveal>';
    foreach ( $items as $i => $qa ) {
        echo '<details class="chat wix-mb-4"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $qa['q'] ) . '<span class="faq-chev" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="answer"><p class="bubble">' . esc_html( $qa['a'] ) . '</p><span class="avatar" aria-hidden="true">W</span></div></details>';
    }
    echo '</div></div></div></section>';
}
function wixnova_pricing_section( $show_projects = false ) {
    $plans = wixnova_get_plans();
    $projects = wixnova_get_projects();
    if ( ! $plans ) { return; }
    echo '<section class="section" id="pricing"><div class="container">';
    wixnova_section_head( __( 'Pricing', 'wixnova' ), __( 'Flat-monthly plans.', 'wixnova' ), __( 'No surprises.', 'wixnova' ), 'pricing-title' );
    echo '<p class="lead wix-mt-6 wix-max-w-168" data-reveal>' . esc_html__( 'Three plans built on our fourteen services. Pick one, queue tickets, and wake up to ready-to-ship work — every business day.', 'wixnova' ) . '</p>';
    echo '<div data-pricing-tabs>';
    if ( $show_projects ) {
        echo '<div class="wix-mt-10 wix-d-flex wix-justify-end"><div class="wix-d-inline-flex wix-rounded-full wix-bg-paper wix-p-1" role="tablist" aria-label="' . esc_attr__( 'Pricing type', 'wixnova' ) . '"><button type="button" class="chip wix-border-0" aria-pressed="true" data-tab="subs">' . esc_html__( 'Monthly plans', 'wixnova' ) . '</button><button type="button" class="chip wix-border-0" aria-pressed="false" data-tab="projects">' . esc_html__( 'One-time projects', 'wixnova' ) . '</button></div></div>';
    }
    echo '<div class="wix-grid wix-cols-3 wix-mt-16" data-stagger data-tab-panel="subs">';
    foreach ( $plans as $p ) {
        $featured = ! empty( $p['featured'] );
        echo '<article class="price-card' . ( $featured ? ' featured' : '' ) . '">';
        if ( $featured ) { echo '<span class="sticker is-lime wix-sticker-pop" style="--r:6deg">' . esc_html__( 'Most popular', 'wixnova' ) . '</span>'; }
        echo '<p class="wix-eyebrow ' . ( $featured ? 'wix-c-lime' : 'wix-c-lime700' ) . '">' . esc_html( $p['label'] ) . '</p>';
        echo '<h3 class="cond wix-fs-9 wix-mt-2">' . esc_html( $p['name'] ) . '</h3>';
        echo '<p class="wix-mt-6"><span class="cond wix-fs-18 wix-lh-1">' . esc_html( $p['price'] ) . '</span> <span class="wix-fs-35">' . esc_html( $p['per'] ) . '</span></p>';
        echo '<p class="wix-mt-4 ' . ( $featured ? 'text-ink-4' : 'text-ink-3' ) . '">' . esc_html( $p['desc'] ) . '</p>';
        echo '<div class="wix-mt-7">'; wixnova_talk_button( $p['cta'], home_url( '/contact/' ), $featured ? 'lime' : '' ); echo '</div>';
        echo '<ul class="check-list wix-mt-8 wix-border-top wix-pt-8">';
        foreach ( (array) $p['features'] as $f ) { echo '<li class="wix-mb-3">' . esc_html( $f ) . '</li>'; }
        echo '</ul><p class="wix-mt-auto wix-pt-8 wix-fs-35 ' . ( $featured ? 'text-ink-4' : 'text-ink-3' ) . '"><b class="' . ( $featured ? 'wix-c-paper' : 'wix-c-ink' ) . '">' . esc_html__( 'Best for:', 'wixnova' ) . '</b> ' . esc_html( $p['bestFor'] ) . '</p>';
        echo '</article>';
    }
    echo '</div>';
    if ( $show_projects && $projects ) {
        echo '<div class="wix-grid wix-cols-2 wix-mt-16 wix-hidden" data-tab-panel="projects">';
        foreach ( $projects as $i => $p ) {
            echo '<article class="card card-hover wix-d-flex wix-flex-col"><div class="wix-d-flex wix-justify-between wix-gap-4"><div><p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html__( 'One-time project', 'wixnova' ) . ' &middot; ' . esc_html( $p['time'] ) . '</p><h3 class="cond wix-fs-9 wix-mt-2">' . esc_html( $p['name'] ) . '</h3></div><span class="sticker" style="--r:' . ( $i % 2 ? '4deg' : '-4deg' ) . '">' . esc_html( $p['price'] ) . '</span></div>';
            echo '<p class="text-ink-3 wix-mt-4">' . esc_html( $p['desc'] ) . '</p><ul class="check-list wix-grid wix-cols-2 wix-mt-6">';
            foreach ( (array) $p['features'] as $f ) { echo '<li>' . esc_html( $f ) . '</li>'; }
            echo '</ul><div class="wix-mt-auto wix-d-flex wix-flex-wrap wix-justify-between wix-gap-4 wix-pt-8 wix-items-center"><p class="wix-fs-35 text-ink-3"><b class="wix-c-ink">' . esc_html__( 'Best for:', 'wixnova' ) . '</b> ' . esc_html( $p['bestFor'] ) . '</p>'; wixnova_talk_button( __( 'Scope this project', 'wixnova' ), home_url( '/contact/' ) ); echo '</div></article>';
        }
        echo '</div>';
    }
    echo '</div></div></section>';
}
function wixnova_reviews_section() {
    $reviews = wixnova_get_reviews();
    $rating = wixnova_data_get( 'rating', array( 'score' => '4.9', 'count' => '150+ reviews' ) );
    $video = wixnova_data_get( 'videoQuotes', array() );
    if ( ! $reviews ) { return; }
    echo '<section class="section"><div class="container">';
    wixnova_section_head( __( 'Client reviews', 'wixnova' ), __( "Don't take", 'wixnova' ), __( 'our word for it.', 'wixnova' ), 'rev-title' );
    echo '<div class="review-stack wix-mt-14" data-stack data-reveal><div class="squiggle-bg wix-absolute wix-inset-0" aria-hidden="true"></div><div class="wix-relative wix-max-w-224 wix-mx-auto">';
    foreach ( $reviews as $i => $t ) {
        echo '<figure class="review-card' . ( 0 === $i ? '' : ' wix-hidden' ) . '" data-stack-card><span class="tag wix-bg-lime200">' . esc_html( $t['service'] ) . '</span><blockquote class="wix-mt-5 wix-font-display wix-fs-quote wix-fw-700 wix-lh-115">&ldquo;' . esc_html( $t['quote'] ) . '&rdquo;</blockquote><figcaption class="wix-mt-auto wix-d-flex wix-items-center wix-gap-4 wix-pt-6"><span class="avatar wix-bg-lime">' . esc_html( wixnova_initials( $t['name'] ) ) . '</span><span><span class="wix-d-block wix-fw-600">' . esc_html( $t['name'] ) . '</span><span class="wix-d-block wix-fs-35 text-ink-3">' . esc_html( $t['role'] ) . '</span></span><span class="wix-ml-auto wix-c-lime700" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span></figcaption></figure>';
    }
    echo '</div><div class="wix-relative wix-mt-10 wix-d-flex wix-items-center wix-justify-center wix-gap-4"><button type="button" data-stack-prev aria-label="' . esc_attr__( 'Previous review', 'wixnova' ) . '" class="wix-stack-btn">&larr;</button><div class="wix-d-flex wix-gap-2">';
    foreach ( $reviews as $i => $t ) { echo '<button type="button" data-stack-dot="' . intval( $i ) . '" aria-label="' . esc_attr__( 'Review', 'wixnova' ) . ' ' . ( $i + 1 ) . '" class="wix-stack-dot"></button>'; }
    echo '</div><button type="button" data-stack-next aria-label="' . esc_attr__( 'Next review', 'wixnova' ) . '" class="wix-stack-btn-dark">&rarr;</button></div>';
    echo '<p class="wix-relative wix-center wix-mt-6"><span class="tag wix-bg-paper">' . esc_html( $rating['score'] ) . ' &middot; ' . esc_html( $rating['count'] ) . '</span></p></div>';
    if ( $video ) {
        echo '<div class="wix-mt-16 wix-overflow-hidden"><p class="label center">' . esc_html__( 'Hear it straight from clients', 'wixnova' ) . '</p><div class="wix-grid wix-cols-3 wix-mt-8">';
        foreach ( $video as $v ) {
            echo '<div class="card"><div class="wix-d-flex wix-justify-between"><span class="tag wix-bg-lime">&bull; ' . esc_html__( 'Verified', 'wixnova' ) . '</span><span class="wix-fs-35 text-ink-3">&9654; ' . esc_html( $v['len'] ) . '</span></div><p class="wix-mt-4 wix-font-display wix-fs-5 wix-fw-700 wix-lh-14">&ldquo;' . esc_html( $v['quote'] ) . '&rdquo;</p><p class="wix-mt-5 wix-fs-35"><b>' . esc_html( $v['name'] ) . '</b> <span class="text-ink-3">&middot; ' . esc_html( $v['role'] ) . '</span></p></div>';
        }
        echo '</div></div>';
    }
    echo '</div></section>';
}
