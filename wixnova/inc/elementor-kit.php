<?php
/**
 * Elementor Kit defaults (v2 — Elementor-first).
 * Elementor ships with its own container width, colour and typography
 * schemes; left alone they override the Wixnova tokens and the design
 * looks broken. On theme activation we set Elementor to match the theme:
 * 1360px container, schemes disabled, internal CSS print method, and the
 * Wixnova global colours + fonts on the active Kit (when the Kit API is
 * available). Everything is guarded so the theme works with Elementor
 * free, Elementor Pro, or no Elementor at all. @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Is the current request inside the Elementor editor? */
function wixnova_is_elementor_editor() {
    if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return true;
    }
    if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->editor ) && method_exists( \Elementor\Plugin::$instance->editor, 'is_edit_mode' ) ) {
        return \Elementor\Plugin::$instance->editor->is_edit_mode();
    }
    return false;
}

/** Is this post built with Elementor? */
function wixnova_is_elementor_built( $post_id = 0 ) {
    if ( ! $post_id ) {
        $post_id = get_queried_object_id();
    }
    if ( ! $post_id ) {
        return false;
    }
    return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

add_action( 'after_switch_theme', 'wixnova_apply_elementor_kit' );
add_action( 'admin_init', 'wixnova_apply_elementor_kit_once' );
function wixnova_apply_elementor_kit_once() {
    if ( get_option( 'wixnova_kit_applied' ) || ! current_user_can( 'manage_options' ) ) {
        return;
    }
    wixnova_apply_elementor_kit();
}

function wixnova_apply_elementor_kit() {
    if ( ! did_action( 'elementor/loaded' ) && ! class_exists( '\Elementor\Plugin' ) ) {
        return;
    }
    // Container + spacing: match the theme (1360px, no widget gaps fighting .section padding).
    update_option( 'elementor_container_width', 1360 );
    update_option( 'elementor_space_between_widgets', 0 );
    update_option( 'elementor_disable_color_schemes', 'yes' );
    update_option( 'elementor_disable_typography_schemes', 'yes' );
    // Internal CSS print method: Elementor writes the page CSS inline so the
    // design cannot break when a cache/minify plugin drops the external file.
    update_option( 'elementor_css_print_method', 'internal' );
    // Do not let Elementor's lightbox / default image sizes fight the theme.
    update_option( 'elementor_global_image_lightbox', 'yes' );
    update_option( 'elementor_exclude_user_roles', array() );

    // Global colours + fonts on the active Kit (Elementor 3.x Kit API).
    if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->kits_manager ) ) {
        $kits_manager = \Elementor\Plugin::$instance->kits_manager;
        if ( method_exists( $kits_manager, 'get_active_kit' ) ) {
            $kit = $kits_manager->get_active_kit();
            if ( $kit && method_exists( $kit, 'update_settings' ) ) {
                $kit->update_settings( array(
                    'custom_colors' => array(
                        array( '_id' => 'wixlime', 'title' => __( 'Lime', 'wixnova' ), 'color' => '#B5E96B' ),
                        array( '_id' => 'wixink', 'title' => __( 'Ink', 'wixnova' ), 'color' => '#10140C' ),
                        array( '_id' => 'wixpaper', 'title' => __( 'Paper', 'wixnova' ), 'color' => '#F3F4EC' ),
                        array( '_id' => 'wixpaperwhite', 'title' => __( 'Paper white', 'wixnova' ), 'color' => '#FBFCF7' ),
                        array( '_id' => 'wixlime700', 'title' => __( 'Lime 700', 'wixnova' ), 'color' => '#4F7A1C' ),
                        array( '_id' => 'wixink3', 'title' => __( 'Ink 3', 'wixnova' ), 'color' => '#5D6553' ),
                    ),
                    'custom_typography' => array(
                        array( '_id' => 'wixcond', 'title' => __( 'Headline — Anton', 'wixnova' ), 'typography_font_family' => 'Anton', 'typography_font_weight' => '400' ),
                        array( '_id' => 'wixdisplay', 'title' => __( 'Statement — Funnel Display', 'wixnova' ), 'typography_font_family' => 'Funnel Display', 'typography_font_weight' => '800' ),
                        array( '_id' => 'wixbody', 'title' => __( 'Body — Funnel Sans', 'wixnova' ), 'typography_font_family' => 'Funnel Sans', 'typography_font_weight' => '400' ),
                    ),
                    'site_name' => 'Wixnova',
                ) );
            }
        }
    }
    update_option( 'wixnova_kit_applied', time() );
}

/** Enqueue the theme fonts + stylesheet inside the Elementor editor AND frontend. */
add_action( 'elementor/frontend/after_enqueue_styles', 'wixnova_elementor_styles' );
add_action( 'elementor/editor/after_enqueue_styles', 'wixnova_elementor_styles' );
function wixnova_elementor_styles() {
    wp_enqueue_style( 'wixnova-fonts', 'https://fonts.googleapis.com/css2?family=Anton&family=Funnel+Display:wght@300..800&family=Funnel+Sans:wght@300..800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
    wp_enqueue_style( 'wixnova-style', get_stylesheet_uri(), array( 'wixnova-fonts' ), WIXNOVA_VERSION );
}

/** In the editor, Elementor must never inherit the theme's block-editor styles. */
add_action( 'elementor/editor/after_enqueue_scripts', 'wixnova_elementor_editor_fix' );
function wixnova_elementor_editor_fix() {
    wp_add_inline_style( 'wixnova-style', 'body.elementor-editor-active .js [data-reveal],body.elementor-editor-active .js [data-pop],body.elementor-editor-active .js [data-split]{opacity:1!important;transform:none!important;visibility:visible!important}' );
}
