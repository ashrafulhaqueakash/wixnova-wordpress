<?php
/** Wixnova Child — enqueue parent styles, then add your own. @package Wixnova_Child */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'wp_enqueue_scripts', 'wixnova_child_assets' );
function wixnova_child_assets() {
    wp_enqueue_style( 'wixnova-child-style', get_stylesheet_uri(), array( 'wixnova-style' ), '2.0.0' );
}
