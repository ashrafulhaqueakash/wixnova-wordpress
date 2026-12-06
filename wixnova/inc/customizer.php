<?php
/** Customizer: logo, colours, header CTA, footer text, socials. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'customize_register', 'wixnova_customize' );
function wixnova_customize( $wp_customize ) {
    $wp_customize->add_section( 'wixnova_brand', array( 'title' => __( 'Wixnova Brand', 'wixnova' ), 'priority' => 30 ) );
    $fields = array(
        'wixnova_header_cta' => array( 'label' => __( 'Header CTA text', 'wixnova' ), 'default' => __( 'Book a Call', 'wixnova' ) ),
        'wixnova_email' => array( 'label' => __( 'Contact email', 'wixnova' ), 'default' => 'hello@wixnova.com' ),
        'wixnova_footer_text' => array( 'label' => __( 'Footer line', 'wixnova' ), 'default' => __( 'A remote-first agency engineering bold brands across the universe of design, code & growth.', 'wixnova' ) ),
        'wixnova_linkedin' => array( 'label' => __( 'LinkedIn URL', 'wixnova' ), 'default' => 'https://www.linkedin.com/in/itsreallyabdullah/' ),
    );
    foreach ( $fields as $id => $f ) {
        $wp_customize->add_setting( $id, array( 'default' => $f['default'], 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
        $wp_customize->add_control( $id, array( 'label' => $f['label'], 'section' => 'wixnova_brand', 'type' => 'text' ) );
    }
    $wp_customize->add_setting( 'wixnova_lime', array( 'default' => '#B5E96B', 'sanitize_callback' => 'sanitize_hex_color' ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wixnova_lime', array( 'label' => __( 'Lime accent', 'wixnova' ), 'section' => 'wixnova_brand' ) ) );
    $wp_customize->add_setting( 'wixnova_paper', array( 'default' => '#F3F4EC', 'sanitize_callback' => 'sanitize_hex_color' ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wixnova_paper', array( 'label' => __( 'Paper background', 'wixnova' ), 'section' => 'wixnova_brand' ) ) );
}
add_action( 'wp_head', 'wixnova_customizer_css' );
function wixnova_customizer_css() {
    $lime = get_theme_mod( 'wixnova_lime', '#B5E96B' );
    $paper = get_theme_mod( 'wixnova_paper', '#F3F4EC' );
    if ( '#B5E96B' === $lime && '#F3F4EC' === $paper ) { return; }
    echo '<style>:root{--lime:' . esc_attr( $lime ) . ';--paper:' . esc_attr( $paper ) . '}</style>';
}
