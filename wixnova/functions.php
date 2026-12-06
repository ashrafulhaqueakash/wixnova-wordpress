<?php
/**
 * Wixnova theme functions.
 * WordPress + Elementor + WooCommerce + ACF (SCF) ecosystem.
 * No build step, no framework — pure PHP + vanilla CSS/JS.
 *
 * @package Wixnova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WIXNOVA_VERSION', '2.0.19' );
define( 'WIXNOVA_DIR', get_template_directory() );
define( 'WIXNOVA_URI', get_template_directory_uri() );

require_once WIXNOVA_DIR . '/inc/data.php';
require_once WIXNOVA_DIR . '/inc/cpt.php';
require_once WIXNOVA_DIR . '/inc/template-tags.php';
require_once WIXNOVA_DIR . '/inc/customizer.php';
require_once WIXNOVA_DIR . '/inc/acf-fields.php';
require_once WIXNOVA_DIR . '/inc/demo-content.php';
require_once WIXNOVA_DIR . '/inc/shortcodes.php';
require_once WIXNOVA_DIR . '/inc/elementor.php';
require_once WIXNOVA_DIR . '/inc/elementor-kit.php';
require_once WIXNOVA_DIR . '/inc/elementor-data.php';
require_once WIXNOVA_DIR . '/inc/woocommerce.php';
require_once WIXNOVA_DIR . '/inc/updates.php';

add_action( 'after_setup_theme', 'wixnova_setup' );
function wixnova_setup() {
    load_theme_textdomain( 'wixnova', WIXNOVA_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array( 'height' => 60, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    // NOTE (v2): wp-block-styles / editor-styles are intentionally NOT
    // enabled — they fight Elementor's canvas and break the design.
    // WooCommerce.
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    // Elementor.
    add_theme_support( 'elementor' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'wixnova' ),
        'footer'  => __( 'Footer Menu', 'wixnova' ),
    ) );
    add_image_size( 'wixnova-shot', 880, 704, true );
    add_image_size( 'wixnova-card', 640, 480, true );
}

add_action( 'wp_enqueue_scripts', 'wixnova_assets' );
function wixnova_assets() {
    // Anton (condensed headlines) + Funnel Display / Funnel Sans (statements + body).
    wp_enqueue_style( 'wixnova-fonts', 'https://fonts.googleapis.com/css2?family=Anton&family=Funnel+Display:wght@300..800&family=Funnel+Sans:wght@300..800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
    wp_enqueue_style( 'wixnova-style', get_stylesheet_uri(), array( 'wixnova-fonts' ), WIXNOVA_VERSION );
    // Motion engine (v2.0.3): the real GSAP 3.13 + ScrollTrigger + SplitText
    // (free since GSAP 3.13) + Lenis 1.3 smooth scroll, all from jsdelivr
    // CDN, footer, in dependency order. If the CDN is unreachable the
    // scripts 404 and assets/js/animations.js falls back to a vanilla
    // IntersectionObserver animation — content is never left hidden.
    wp_enqueue_script( 'wixnova-gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), '3.13.0', true );
    wp_enqueue_script( 'wixnova-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array( 'wixnova-gsap' ), '3.13.0', true );
    wp_enqueue_script( 'wixnova-splittext', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/SplitText.min.js', array( 'wixnova-gsap' ), '3.13.0', true );
    wp_enqueue_script( 'wixnova-lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.3.0/dist/lenis.min.js', array(), '1.3.0', true );
    wp_enqueue_script( 'wixnova-animations', WIXNOVA_URI . '/assets/js/animations.js', array( 'wixnova-gsap', 'wixnova-scrolltrigger', 'wixnova-splittext', 'wixnova-lenis' ), WIXNOVA_VERSION, true );
    wp_enqueue_script( 'wixnova-main', WIXNOVA_URI . '/assets/js/main.js', array( 'wixnova-animations' ), WIXNOVA_VERSION, true );
    /* v2.0.14: Estimate Calculator logic — registered here (with the
       admin-ajax URL + nonce) and enqueued only by the widget's render,
       so pages without the calculator never load it. */
    wp_register_script( 'wixnova-estimate', WIXNOVA_URI . '/assets/js/estimate.js', array(), WIXNOVA_VERSION, true );
    wp_localize_script( 'wixnova-estimate', 'wixnovaEstimate', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'wixnova_estimate' ),
    ) );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

add_action( 'widgets_init', 'wixnova_widgets' );
function wixnova_widgets() {
    register_sidebar( array(
        'name'          => __( 'Blog Sidebar', 'wixnova' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Appears on blog and archive pages.', 'wixnova' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    register_sidebar( array(
        'name'          => __( 'Footer Widgets', 'wixnova' ),
        'id'            => 'footer-1',
        'description'   => __( 'Optional widgets above the footer wordmark.', 'wixnova' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}

/** Excerpt length / more link. */
add_filter( 'excerpt_length', function() { return 28; } );
add_filter( 'excerpt_more', function() { return '&hellip;'; } );

/** Body classes: page slug + WooCommerce shop context. */
add_filter( 'body_class', function( $classes ) {
    if ( is_page() ) {
        $classes[] = 'page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
    }
    return $classes;
} );

/** Admin notice after activation: point to the one-click demo import. */
add_action( 'admin_notices', 'wixnova_activation_notice' );
function wixnova_activation_notice() {
    if ( ! current_user_can( 'manage_options' ) || get_option( 'wixnova_demo_imported' ) ) {
        return;
    }
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( $screen && 'themes' !== $screen->id && 'dashboard' !== $screen->id ) {
        return;
    }
    $url = admin_url( 'tools.php?page=wixnova-demo-import' );
    echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Wixnova is active.', 'wixnova' ) . '</strong> ' . esc_html__( 'Import the real Wixnova demo content (14 services, 9 results, 6 reviews, team, pricing, FAQs) in one click:', 'wixnova' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Import demo content', 'wixnova' ) . '</a></p></div>';
}

/** Recommended plugins (TGM-style notice only — no bundled code). */
add_action( 'admin_notices', 'wixnova_plugin_notice' );
function wixnova_plugin_notice() {
    if ( ! current_user_can( 'install_plugins' ) ) {
        return;
    }
    $missing = array();
    if ( ! did_action( 'elementor/loaded' ) ) { $missing[] = 'Elementor'; }
    if ( ! class_exists( 'WooCommerce' ) ) { $missing[] = 'WooCommerce'; }
    if ( ! function_exists( 'acf_add_local_field_group' ) ) { $missing[] = 'Secure Custom Fields (SCF / ACF)'; }
    if ( ! $missing ) {
        return;
    }
    echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__( 'Wixnova works without extra plugins, and lights up fully with:', 'wixnova' ) . ' <strong>' . esc_html( implode( ', ', $missing ) ) . '</strong> — ' . esc_html__( 'install them from Plugins &rarr; Add New. The theme already includes its Elementor widgets, WooCommerce templates and ACF field groups.', 'wixnova' ) . '</p></div>';
}
