<?php
/** Wixnova Reviews Stack — stacked testimonial cards with prev/next + dots and rating tag. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_reviews_stack extends Wixnova_Widget_Base {
    public function get_name() { return 'reviews_stack'; }
    public function get_title() { return __( 'Wixnova Reviews Stack', 'wixnova' ); }
    public function get_keywords() { return array( 'reviews', 'testimonials', 'stack', 'clients' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Client reviews' );
        $this->add_control( 'line1', array(
            'label' => __( 'Heading line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => "Don't take",
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Heading line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'our word for it.',
        ) );
        $this->source_control( __( 'Testimonials (CPT)', 'wixnova' ) );
        $this->add_control( 'show_rating', array(
            'label' => __( 'Show rating tag', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'quote', array(
            'label' => __( 'Quote', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Wixnova completely transformed our online presence. Within 3 months of working with them, our organic traffic tripled and we were closing deals from inbound leads for the first time.',
        ) );
        $repeater->add_control( 'name', array(
            'label' => __( 'Name', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'James Mitchell',
        ) );
        $repeater->add_control( 'role', array(
            'label' => __( 'Role', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'CEO, RetailFlow',
        ) );
        $repeater->add_control( 'service', array(
            'label' => __( 'Service tag', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'SEO & Web Dev',
        ) );
        $this->add_control( 'items', array(
            'label' => __( 'Reviews (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'quote' => 'Wixnova completely transformed our online presence. Within 3 months of working with them, our organic traffic tripled and we were closing deals from inbound leads for the first time. The team is incredibly responsive and actually cares about results.', 'name' => 'James Mitchell', 'role' => 'CEO, RetailFlow', 'service' => 'SEO & Web Dev' ),
                array( 'quote' => 'We were spending a fortune on Meta ads with terrible results. Wixnova restructured everything — from targeting to creatives to landing pages. Our cost per lead dropped by 62% and the quality of leads went through the roof.', 'name' => 'Sarah Rahman', 'role' => 'Director, NexaRealty', 'service' => 'Meta Lead Gen' ),
                array( 'quote' => 'The branding work Wixnova delivered was beyond what I imagined was possible at this price point. Our new identity is sharp, consistent, and immediately elevated how prospects perceive us.', 'name' => 'Daniel Kim', 'role' => 'Founder, FitForge', 'service' => 'Branding' ),
            ),
            'title_field' => '{{{ name }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = isset( $settings['source'] ) ? $settings['source'] : 'data';
        if ( 'manual' === $source ) {
            $reviews = isset( $settings['items'] ) ? $settings['items'] : array();
        } elseif ( 'cpt' === $source ) {
            $reviews = wixnova_get_reviews();
        } else {
            $reviews = wixnova_data_get( 'reviews', array() );
        }
        if ( ! $reviews ) {
            return;
        }
        $rating = wixnova_data_get( 'rating', array( 'score' => '4.9', 'count' => '150+ reviews' ) );
        $line1 = isset( $settings['line1'] ) ? $settings['line1'] : "Don't take";
        $line2 = isset( $settings['line2'] ) ? $settings['line2'] : 'our word for it.';
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2>';
        echo '<div class="review-stack wix-mt-14" data-stack><div class="squiggle-bg wix-absolute wix-inset-0" aria-hidden="true"></div><div class="wix-relative wix-max-w-224 wix-mx-auto">';
        foreach ( $reviews as $i => $t ) {
            echo '<figure class="review-card' . ( 0 === $i ? '' : ' wix-hidden' ) . '" data-stack-card>';
            if ( ! empty( $t['service'] ) ) {
                echo '<span class="tag wix-bg-lime200">' . esc_html( $t['service'] ) . '</span>';
            }
            echo '<blockquote class="wix-mt-5 wix-font-display wix-fs-quote wix-fw-700 wix-lh-115">&ldquo;' . esc_html( isset( $t['quote'] ) ? $t['quote'] : '' ) . '&rdquo;</blockquote>';
            echo '<figcaption class="wix-mt-auto wix-d-flex wix-items-center wix-gap-4 wix-pt-6"><span class="avatar wix-bg-lime">' . esc_html( wixnova_initials( isset( $t['name'] ) ? $t['name'] : '' ) ) . '</span><span><span class="wix-d-block wix-fw-600">' . esc_html( isset( $t['name'] ) ? $t['name'] : '' ) . '</span><span class="wix-d-block wix-fs-35 text-ink-3">' . esc_html( isset( $t['role'] ) ? $t['role'] : '' ) . '</span></span><span class="wix-ml-auto wix-c-lime700" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span></figcaption>';
            echo '</figure>';
        }
        echo '</div><div class="wix-relative wix-mt-10 wix-d-flex wix-items-center wix-justify-center wix-gap-4">';
        echo '<button type="button" data-stack-prev aria-label="' . esc_attr__( 'Previous review', 'wixnova' ) . '" class="wix-stack-btn">&larr;</button>';
        echo '<div class="wix-d-flex wix-gap-2">';
        foreach ( $reviews as $i => $t ) {
            echo '<button type="button" data-stack-dot="' . intval( $i ) . '" aria-label="' . esc_attr__( 'Review', 'wixnova' ) . ' ' . ( $i + 1 ) . '" class="wix-stack-dot"></button>';
        }
        echo '</div>';
        echo '<button type="button" data-stack-next aria-label="' . esc_attr__( 'Next review', 'wixnova' ) . '" class="wix-stack-btn-dark">&rarr;</button>';
        echo '</div>';
        if ( 'yes' === $settings['show_rating'] ) {
            echo '<p class="wix-relative wix-center wix-mt-6"><span class="tag wix-bg-paper">' . esc_html( isset( $rating['score'] ) ? $rating['score'] : '4.9' ) . ' &middot; ' . esc_html( isset( $rating['count'] ) ? $rating['count'] : '150+ reviews' ) . '</span></p>';
        }
        echo '</div></div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
