<?php
/** WooCommerce wrapper — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( 'Shop', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6">'; woocommerce_page_title(); echo '</h1></div></section>';
echo '<section class="section"><div class="container">';
woocommerce_content();
echo '</div></section>';
get_footer();
