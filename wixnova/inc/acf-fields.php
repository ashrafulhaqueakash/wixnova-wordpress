<?php
/**
 * ACF / Secure Custom Fields field groups.
 * Guarded by function_exists() — the theme works without the plugin and
 * lights up with SCF/ACF installed. Field keys use the same get_field() API.
 * @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'acf/init', 'wixnova_acf_fields' );
function wixnova_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) { return; }
    acf_add_local_field_group( array(
        'key' => 'group_wixnova_site', 'title' => __( 'Wixnova — Site Settings', 'wixnova' ),
        'fields' => array(
            array( 'key' => 'field_wixnova_tagline', 'label' => __( 'Tagline', 'wixnova' ), 'name' => 'tagline', 'type' => 'text', 'default_value' => 'Your Full-Stack Digital Growth Partner.' ),
            array( 'key' => 'field_wixnova_email', 'label' => __( 'Email', 'wixnova' ), 'name' => 'email', 'type' => 'email', 'default_value' => 'hello@wixnova.com' ),
            array( 'key' => 'field_wixnova_linkedin', 'label' => __( 'LinkedIn URL', 'wixnova' ), 'name' => 'linkedin', 'type' => 'url' ),
            array( 'key' => 'field_wixnova_hero_label', 'label' => __( 'Hero label', 'wixnova' ), 'name' => 'hero_label', 'type' => 'text', 'default_value' => 'Full-stack growth partner' ),
            array( 'key' => 'field_wixnova_hero_line1', 'label' => __( 'Hero line 1', 'wixnova' ), 'name' => 'hero_line1', 'type' => 'text', 'default_value' => 'Design without' ),
            array( 'key' => 'field_wixnova_hero_line2', 'label' => __( 'Hero line 2', 'wixnova' ), 'name' => 'hero_line2', 'type' => 'text', 'default_value' => 'limits.' ),
        ),
        'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'wixnova-settings' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_wixnova_service', 'title' => __( 'Service Details', 'wixnova' ),
        'fields' => array(
            array( 'key' => 'field_service_icon', 'label' => __( 'Icon', 'wixnova' ), 'name' => 'icon', 'type' => 'select', 'choices' => array( 'pen' => 'Pen', 'code' => 'Code', 'play' => 'Play', 'layers' => 'Layers', 'chat' => 'Chat', 'star' => 'Star', 'trend' => 'Trend', 'users' => 'Users', 'search' => 'Search', 'target' => 'Target', 'coin' => 'Coin', 'rocket' => 'Rocket', 'clock' => 'Clock', 'shield' => 'Shield' ) ),
            array( 'key' => 'field_service_pill', 'label' => __( 'Pill line', 'wixnova' ), 'name' => 'pill', 'type' => 'text' ),
            array( 'key' => 'field_service_bullets', 'label' => __( 'Bullets', 'wixnova' ), 'name' => 'bullets', 'type' => 'repeater', 'sub_fields' => array( array( 'key' => 'field_service_bullet', 'label' => __( 'Bullet', 'wixnova' ), 'name' => 'bullet', 'type' => 'text' ) ) ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'service' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_wixnova_work', 'title' => __( 'Result Details', 'wixnova' ),
        'fields' => array(
            array( 'key' => 'field_work_service', 'label' => __( 'Service label', 'wixnova' ), 'name' => 'service_label', 'type' => 'text' ),
            array( 'key' => 'field_work_metric', 'label' => __( 'Metric', 'wixnova' ), 'name' => 'metric', 'type' => 'text' ),
            array( 'key' => 'field_work_headline', 'label' => __( 'Headline', 'wixnova' ), 'name' => 'headline', 'type' => 'text' ),
            array( 'key' => 'field_work_person', 'label' => __( 'Person', 'wixnova' ), 'name' => 'person', 'type' => 'text' ),
            array( 'key' => 'field_work_cats', 'label' => __( 'Filter categories (space-separated: web branding marketing growth)', 'wixnova' ), 'name' => 'filter_cats', 'type' => 'text' ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'work' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_wixnova_plan', 'title' => __( 'Plan Details', 'wixnova' ),
        'fields' => array(
            array( 'key' => 'field_plan_label', 'label' => __( 'Label', 'wixnova' ), 'name' => 'plan_label', 'type' => 'text' ),
            array( 'key' => 'field_plan_price', 'label' => __( 'Price', 'wixnova' ), 'name' => 'price', 'type' => 'text' ),
            array( 'key' => 'field_plan_per', 'label' => __( 'Per', 'wixnova' ), 'name' => 'per', 'type' => 'text' ),
            array( 'key' => 'field_plan_cta', 'label' => __( 'Button text', 'wixnova' ), 'name' => 'cta', 'type' => 'text' ),
            array( 'key' => 'field_plan_best', 'label' => __( 'Best for', 'wixnova' ), 'name' => 'best_for', 'type' => 'text' ),
            array( 'key' => 'field_plan_featured', 'label' => __( 'Featured plan', 'wixnova' ), 'name' => 'featured', 'type' => 'true_false' ),
            array( 'key' => 'field_plan_features', 'label' => __( 'Features', 'wixnova' ), 'name' => 'features', 'type' => 'repeater', 'sub_fields' => array( array( 'key' => 'field_plan_feature', 'label' => __( 'Feature', 'wixnova' ), 'name' => 'feature', 'type' => 'text' ) ) ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'pricing_plan' ) ) ),
    ) );
    acf_add_local_field_group( array(
        'key' => 'group_wixnova_team', 'title' => __( 'Person Details', 'wixnova' ),
        'fields' => array(
            array( 'key' => 'field_person_role', 'label' => __( 'Role', 'wixnova' ), 'name' => 'role', 'type' => 'text' ),
            array( 'key' => 'field_person_email', 'label' => __( 'Email', 'wixnova' ), 'name' => 'email', 'type' => 'email' ),
            array( 'key' => 'field_person_linkedin', 'label' => __( 'LinkedIn URL', 'wixnova' ), 'name' => 'linkedin', 'type' => 'url' ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'team' ), array( 'param' => 'post_type', 'operator' => '==', 'value' => 'testimonial' ) ) ),
    ) );
    // Options page (only when ACF is present).
    if ( function_exists( 'acf_add_options_page' ) ) {
        acf_add_options_page( array( 'page_title' => __( 'Wixnova Settings', 'wixnova' ), 'menu_slug' => 'wixnova-settings', 'capability' => 'manage_options' ) );
    }
}
