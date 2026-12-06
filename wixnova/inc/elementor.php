<?php
/**
 * Elementor integration (v2 — Elementor-first): theme locations + all
 * Wixnova widgets. Every page section is a widget; PHP templates only
 * output the_content() for Elementor-built posts. @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'elementor/theme/register_locations', 'wixnova_elementor_locations' );
function wixnova_elementor_locations( $manager ) {
    $manager->register_location( 'header' );
    $manager->register_location( 'footer' );
}

add_action( 'elementor/elements/categories_registered', 'wixnova_elementor_category' );
function wixnova_elementor_category( $manager ) {
    $manager->add_category( 'wixnova', array( 'title' => __( 'Wixnova', 'wixnova' ), 'icon' => 'fa fa-plug' ) );
}

/** All 28 Wixnova widgets: file (dashes) => widget name (underscores). */
function wixnova_elementor_widget_map() {
    return array(
        'label-sticker'    => 'label_sticker',
        'section-heading'  => 'section_heading',
        'button-talk'      => 'button_talk',
        'hero-showreel'    => 'hero_showreel',
        'stats-countup'    => 'stats_countup',
        'marquee'          => 'marquee',
        'client-roster'    => 'client_roster',
        'who-we-are'       => 'who_we_are',
        'featured-services'=> 'featured_services',
        'services-grid'    => 'services_grid',
        'service-detail'   => 'service_detail',
        'process-steps'    => 'process_steps',
        'comparison-table' => 'comparison_table',
        'work-grid'        => 'work_grid',
        'work-detail'      => 'work_detail',
        'brand-interlude'  => 'brand_interlude',
        'principles'       => 'principles',
        'reviews-stack'    => 'reviews_stack',
        'video-quotes'     => 'video_quotes',
        'team'             => 'team',
        'stack-industries' => 'stack_industries',
        'pricing-plans'    => 'pricing_plans',
        'estimate-calculator' => 'estimate_calculator',
        'faq-chat'         => 'faq_chat',
        'about-story'      => 'about_story',
        'careers'          => 'careers',
        'contact-form'     => 'contact_form',
        'newsletter'       => 'newsletter',
        'footer-cta'       => 'footer_cta',
    );
}

add_action( 'elementor/widgets/register', 'wixnova_elementor_widgets' );
function wixnova_elementor_widgets( $manager ) {
    $dir = get_template_directory() . '/inc/elementor-widgets/';
    require_once $dir . 'base.php';
    foreach ( wixnova_elementor_widget_map() as $file => $name ) {
        $path = $dir . $file . '.php';
        if ( ! file_exists( $path ) ) {
            continue;
        }
        require_once $path;
        $class = 'Wixnova_Widget_' . $name;
        if ( class_exists( $class ) ) {
            $manager->register( new $class() );
        }
    }
}
