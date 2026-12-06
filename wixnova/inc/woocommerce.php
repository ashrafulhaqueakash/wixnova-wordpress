<?php
/** WooCommerce compatibility. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'after_setup_theme', 'wixnova_woo_setup' );
function wixnova_woo_setup() {
    if ( ! class_exists( 'WooCommerce' ) ) { return; }
    // Shop loop: 3 columns, 12 per page, Wixnova card styling via style.css.
    add_filter( 'loop_shop_columns', function() { return 3; } );
    add_filter( 'loop_shop_per_page', function() { return 12; } );
}
// Cart count in the header CTA area (filterable, off by default if WooCommerce is absent).
function wixnova_cart_link() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) { return ''; }
    $count = WC()->cart->get_cart_contents_count();
    return '<a class="pill" href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html__( 'Cart', 'wixnova' ) . ' (' . intval( $count ) . ')</a>';
}
