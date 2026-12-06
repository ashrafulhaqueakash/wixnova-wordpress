<?php
/**
 * Wixnova data layer.
 * Loads the real wixnova.com copy from assets/data/wixnova-data.json and
 * exposes it to templates. CPT content takes precedence when it exists;
 * otherwise templates fall back to this data so the theme looks complete
 * immediately after activation, before any demo import.
 *
 * @package Wixnova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function wixnova_get_data() {
    static $data = null;
    if ( null !== $data ) {
        return $data;
    }
    $file = get_template_directory() . '/assets/data/wixnova-data.json';
    if ( ! file_exists( $file ) ) {
        $data = array();
        return $data;
    }
    $json = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
    $data = json_decode( $json, true );
    if ( ! is_array( $data ) ) {
        $data = array();
    }
    return $data;
}

function wixnova_data_get( $key, $default = array() ) {
    $data = wixnova_get_data();
    return isset( $data[ $key ] ) ? $data[ $key ] : $default;
}

/** Split "plain **bold** plain" — **…** becomes a lime highlight span. */
function wixnova_rich( $text ) {
    $text = esc_html( $text );
    return preg_replace( '/\*\*([^*]+)\*\*/', '<span class="text-lime-700">$1</span>', $text );
}

function wixnova_initials( $name ) {
    $parts = preg_split( '/\s+/', trim( $name ) );
    $out   = '';
    foreach ( $parts as $p ) {
        if ( '' !== $p ) {
            $out .= strtoupper( substr( $p, 0, 1 ) );
        }
    }
    return substr( $out, 0, 2 );
}

function wixnova_swatches() {
    return array(
        array( 'c' => '#B5E96B', 't' => '#E3F3C9' ),
        array( 'c' => '#7CC6FF', 't' => '#DCEFFD' ),
        array( 'c' => '#FF8A65', 't' => '#FDE3D9' ),
        array( 'c' => '#FFD24D', 't' => '#FDF1C6' ),
        array( 'c' => '#B79CFF', 't' => '#ECE5FF' ),
        array( 'c' => '#5EE0B5', 't' => '#D8F6EC' ),
        array( 'c' => '#FF9FCB', 't' => '#FCE3EF' ),
        array( 'c' => '#10140C', 't' => '#CFD5C3' ),
        array( 'c' => '#9DD84A', 't' => '#E8EBDD' ),
    );
}

function wixnova_swatch( $i ) {
    $sw = wixnova_swatches();
    return $sw[ $i % count( $sw ) ];
}

/** Services: CPT posts first, JSON fallback. Returns normalised arrays. */
function wixnova_get_services() {
    $posts = get_posts( array( 'post_type' => 'service', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
    if ( $posts ) {
        $out = array();
        foreach ( $posts as $p ) {
            $bullets = get_post_meta( $p->ID, '_wixnova_bullets', true );
            $out[] = array(
                'id'      => $p->post_name,
                'name'    => $p->post_title,
                'cat'     => wixnova_first_term_name( $p->ID, 'service_category' ),
                'icon'    => get_post_meta( $p->ID, '_wixnova_icon', true ) ?: 'star',
                'pill'    => get_post_meta( $p->ID, '_wixnova_pill', true ) ?: wp_trim_words( $p->post_content, 18 ),
                'bullets' => is_array( $bullets ) ? $bullets : array_filter( array_map( 'trim', explode( "\n", (string) $bullets ) ) ),
                'url'     => get_permalink( $p->ID ),
            );
        }
        return $out;
    }
    return wixnova_data_get( 'services', array() );
}

function wixnova_get_results() {
    $posts = get_posts( array( 'post_type' => 'work', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
    if ( $posts ) {
        $out = array();
        foreach ( $posts as $p ) {
            $cats = wp_get_post_terms( $p->ID, 'work_category', array( 'fields' => 'slugs' ) );
            $out[] = array(
                'client'   => $p->post_title,
                'service'  => get_post_meta( $p->ID, '_wixnova_service', true ),
                'cats'     => is_array( $cats ) ? $cats : array( 'web' ),
                'metric'   => get_post_meta( $p->ID, '_wixnova_metric', true ),
                'headline' => get_post_meta( $p->ID, '_wixnova_headline', true ) ?: wp_trim_words( $p->post_content, 14 ),
                'person'   => get_post_meta( $p->ID, '_wixnova_person', true ),
                'quote'    => $p->post_content,
                'url'      => get_permalink( $p->ID ),
            );
        }
        return $out;
    }
    return wixnova_data_get( 'results', array() );
}

function wixnova_get_reviews() {
    $posts = get_posts( array( 'post_type' => 'testimonial', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
    if ( $posts ) {
        $out = array();
        foreach ( $posts as $p ) {
            $out[] = array(
                'quote'   => $p->post_content,
                'name'    => $p->post_title,
                'role'    => get_post_meta( $p->ID, '_wixnova_role', true ),
                'service' => get_post_meta( $p->ID, '_wixnova_service', true ),
            );
        }
        return $out;
    }
    return wixnova_data_get( 'reviews', array() );
}

function wixnova_get_team() {
    $posts = get_posts( array( 'post_type' => 'team', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
    if ( $posts ) {
        $out = array();
        foreach ( $posts as $p ) {
            $out[] = array(
                'name'     => $p->post_title,
                'role'     => get_post_meta( $p->ID, '_wixnova_role', true ),
                'bio'      => $p->post_content,
                'email'    => get_post_meta( $p->ID, '_wixnova_email', true ),
                'linkedin' => get_post_meta( $p->ID, '_wixnova_linkedin', true ),
            );
        }
        return $out;
    }
    return wixnova_data_get( 'team', array() );
}

function wixnova_get_plans() {
    $posts = get_posts( array( 'post_type' => 'pricing_plan', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
    if ( $posts ) {
        $out = array();
        foreach ( $posts as $p ) {
            $features = get_post_meta( $p->ID, '_wixnova_features', true );
            $out[] = array(
                'name'     => $p->post_title,
                'label'    => get_post_meta( $p->ID, '_wixnova_label', true ),
                'price'    => get_post_meta( $p->ID, '_wixnova_price', true ),
                'per'      => get_post_meta( $p->ID, '_wixnova_per', true ),
                'featured' => (bool) get_post_meta( $p->ID, '_wixnova_featured', true ),
                'desc'     => $p->post_content,
                'features' => is_array( $features ) ? $features : array_filter( array_map( 'trim', explode( "\n", (string) $features ) ) ),
                'bestFor'  => get_post_meta( $p->ID, '_wixnova_best_for', true ),
                'cta'      => get_post_meta( $p->ID, '_wixnova_cta', true ) ?: __( 'Start', 'wixnova' ),
            );
        }
        return $out;
    }
    $pricing = wixnova_data_get( 'pricing', array() );
    return isset( $pricing['subscriptions'] ) ? $pricing['subscriptions'] : array();
}

function wixnova_get_projects() {
    $pricing = wixnova_data_get( 'pricing', array() );
    return isset( $pricing['projects'] ) ? $pricing['projects'] : array();
}

function wixnova_first_term_name( $post_id, $taxonomy ) {
    $terms = wp_get_post_terms( $post_id, $taxonomy );
    if ( $terms && ! is_wp_error( $terms ) ) {
        return $terms[0]->name;
    }
    return '';
}

/** ACF/SCF-aware field getter: get_field() when available, else post meta / theme mod. */
function wixnova_field( $key, $post_id = null ) {
    if ( function_exists( 'get_field' ) ) {
        $val = get_field( $key, $post_id );
        if ( null !== $val && '' !== $val ) {
            return $val;
        }
    }
    if ( $post_id ) {
        $val = get_post_meta( $post_id, '_' . $key, true );
        if ( '' !== $val ) {
            return $val;
        }
    }
    return get_theme_mod( 'wixnova_' . $key, '' );
}
