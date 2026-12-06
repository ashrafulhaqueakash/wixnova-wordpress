<?php
/** Wixnova Hero + Showreel — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_hero_showreel extends Wixnova_Widget_Base {
    public function get_name() { return 'hero_showreel'; }
    public function get_title() { return __( 'Wixnova Hero + Showreel', 'wixnova' ); }
    public function get_keywords() { return array( 'hero', 'headline', 'showreel', 'rotator' ); }

    protected function register_controls() {
        $site = wixnova_data_get( 'site', array() );
        $lead_default = isset( $site['intro'] ) ? $site['intro'] : '';
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Full-stack growth partner' );
        $this->add_control( 'line1', array(
            'label'   => __( 'Line 1', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Design without', 'wixnova' ),
        ) );
        $this->add_control( 'line2', array(
            'label'   => __( 'Line 2 (lime)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'limits.', 'wixnova' ),
        ) );
        $this->add_control( 'lead', array(
            'label'   => __( 'Lead paragraph', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => $lead_default,
            'rows'    => 3,
        ) );
        $stickers = new \Elementor\Repeater();
        $stickers->add_control( 'text', array(
            'label'   => __( 'Sticker text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( '14 services · 1 team', 'wixnova' ),
        ) );
        $stickers->add_control( 'variant', array(
            'label'   => __( 'Variant', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                ''     => __( 'Ink', 'wixnova' ),
                'lime' => __( 'Lime', 'wixnova' ),
                'line' => __( 'Outline', 'wixnova' ),
            ),
            'default' => '',
        ) );
        $stickers->add_control( 'rotate', array(
            'label'   => __( 'Rotation (deg)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'deg' ),
            'range'   => array( 'deg' => array( 'min' => -7, 'max' => 7, 'step' => 1 ) ),
            'default' => array( 'unit' => 'deg', 'size' => -4 ),
        ) );
        $this->add_control( 'stickers', array(
            'label'       => __( 'Stickers', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $stickers->get_controls(),
            'default'     => array(
                array( 'text' => __( 'Full-stack growth partner', 'wixnova' ), 'variant' => '', 'rotate' => array( 'unit' => 'deg', 'size' => -7 ) ),
                array( 'text' => __( '14 services · 1 team', 'wixnova' ), 'variant' => 'lime', 'rotate' => array( 'unit' => 'deg', 'size' => 5 ) ),
                array( 'text' => __( '0 lock-in contracts', 'wixnova' ), 'variant' => '', 'rotate' => array( 'unit' => 'deg', 'size' => -4 ) ),
            ),
            'title_field' => '{{{ text }}}',
        ) );
        $this->add_control( 'primary_text', array(
            'label'   => __( 'Primary button text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Book a strategy call', 'wixnova' ),
        ) );
        $this->add_control( 'primary_url', array(
            'label'   => __( 'Primary button link', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/contact/' ) ),
        ) );
        $this->add_control( 'secondary_text', array(
            'label'   => __( 'Secondary button text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'See capabilities', 'wixnova' ),
        ) );
        $this->add_control( 'secondary_url', array(
            'label'   => __( 'Secondary button link', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/services/' ) ),
        ) );
        $this->add_control( 'showreel_source', array(
            'label'   => __( 'Showreel source', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'data'   => __( 'Wixnova data (first 3 client results)', 'wixnova' ),
                'manual' => __( 'Manual slides', 'wixnova' ),
            ),
            'default' => 'data',
        ) );
        $slides = new \Elementor\Repeater();
        $slides->add_control( 'headline', array(
            'label'   => __( 'Headline', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Organic traffic tripled within 3 months', 'wixnova' ),
        ) );
        $slides->add_control( 'metric', array(
            'label'   => __( 'Metric', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( '3× organic traffic', 'wixnova' ),
        ) );
        $slides->add_control( 'client', array(
            'label'   => __( 'Client', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'RetailFlow', 'wixnova' ),
        ) );
        $slides->add_control( 'person', array(
            'label'   => __( 'Person', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'James Mitchell, CEO', 'wixnova' ),
        ) );
        $this->add_control( 'slides', array(
            'label'       => __( 'Manual slides', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $slides->get_controls(),
            'condition'   => array( 'showreel_source' => 'manual' ),
            'default'     => array(
                array( 'headline' => __( 'Organic traffic tripled within 3 months', 'wixnova' ), 'metric' => __( '3× organic traffic', 'wixnova' ), 'client' => __( 'RetailFlow', 'wixnova' ), 'person' => __( 'James Mitchell, CEO', 'wixnova' ) ),
                array( 'headline' => __( 'Meta ads rebuilt from targeting to landing pages', 'wixnova' ), 'metric' => __( '−62% cost per lead', 'wixnova' ), 'client' => __( 'NexaRealty', 'wixnova' ), 'person' => __( 'Sarah Rahman, Director', 'wixnova' ) ),
                array( 'headline' => __( 'A sharp, consistent identity that elevated perception', 'wixnova' ), 'metric' => __( 'New identity', 'wixnova' ), 'client' => __( 'FitForge', 'wixnova' ), 'person' => __( 'Daniel Kim, Founder', 'wixnova' ) ),
            ),
            'title_field' => '{{{ headline }}}',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '2', '3', '2', '4' ) );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $positions = array( 'left:8%;top:30%;', 'top:-2rem;right:16%;', 'bottom:-1rem;right:10%;' );
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        echo '<section class="hero" aria-labelledby="hero-title"><div class="container wix-relative wix-center">';
        $this->render_label( $settings );
        echo '<h1 id="hero-title" class="cond text-mega wix-mt-6 wix-relative"' . ( $this->wixnova_motion_enabled( $settings ) ? ' data-split="load"' : '' ) . '>';
        echo '<span class="wix-d-block">' . esc_html( isset( $settings['line1'] ) ? $settings['line1'] : '' ) . '</span>';
        echo '<span class="wix-d-block text-lime-700">' . esc_html( isset( $settings['line2'] ) ? $settings['line2'] : '' ) . '</span>';
        $stickers = isset( $settings['stickers'] ) ? $settings['stickers'] : array();
        foreach ( $stickers as $i => $s ) {
            if ( empty( $s['text'] ) ) { continue; }
            $deg = isset( $s['rotate']['size'] ) ? intval( $s['rotate']['size'] ) : -4;
            $variant = isset( $s['variant'] ) ? $s['variant'] : '';
            $cls = 'sticker' . ( 'lime' === $variant ? ' is-lime' : ( 'line' === $variant ? ' is-line' : '' ) );
            $pos = isset( $positions[ $i % count( $positions ) ] ) ? $positions[ $i % count( $positions ) ] : '';
            $pos_vars = str_replace( array( 'left:', 'top:', 'right:', 'bottom:' ), array( '--wix-left:', '--wix-top:', '--wix-right:', '--wix-bottom:' ), $pos );
            echo '<span class="' . esc_attr( $cls ) . ' wix-hero-sticker" style="--r:' . $deg . 'deg;' . esc_attr( $pos_vars ) . '"' . $this->wixnova_pop_attr( $settings ) . '>' . esc_html( $s['text'] ) . '</span>';
        }
        echo '</h1>';
        if ( ! empty( $settings['lead'] ) ) {
            echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">' . esc_html( $settings['lead'] ) . '</p>';
        }
        echo '<div class="wix-mt-9 wix-d-flex wix-flex-wrap wix-justify-center wix-gap-3">';
        $primary_url = isset( $settings['primary_url']['url'] ) ? $settings['primary_url']['url'] : '';
        if ( '' === $primary_url ) { $primary_url = home_url( '/contact/' ); }
        wixnova_talk_button( isset( $settings['primary_text'] ) ? $settings['primary_text'] : __( 'Book a strategy call', 'wixnova' ), $primary_url, '', 'lg' );
        $secondary_url = isset( $settings['secondary_url']['url'] ) ? $settings['secondary_url']['url'] : '';
        if ( '' === $secondary_url ) { $secondary_url = home_url( '/services/' ); }
        if ( ! empty( $settings['secondary_text'] ) ) {
            echo '<a href="' . esc_url( $secondary_url ) . '" class="btn-line">' . esc_html( $settings['secondary_text'] ) . '</a>';
        }
        echo '</div></div>';
        $slides = array();
        if ( 'manual' === $settings['showreel_source'] ) {
            $slides = isset( $settings['slides'] ) ? $settings['slides'] : array();
        } else {
            $slides = array_slice( wixnova_get_results(), 0, 3 );
        }
        if ( $slides ) {
            echo '<div class="container wix-mt-16"><div class="showreel" data-showreel' . ( $this->wixnova_motion_enabled( $settings ) ? ' data-scene-reveal' : '' ) . '>';
            echo '<p class="label wix-c-lime">' . esc_html__( 'Showreel — client outcomes', 'wixnova' ) . '</p>';
            foreach ( $slides as $i => $r ) {
                echo '<div class="showreel-slide' . ( 0 === $i ? ' active' : '' ) . '">';
                echo '<p class="cond wix-fs-hero wix-mt-4">' . esc_html( isset( $r['headline'] ) ? $r['headline'] : '' ) . '</p>';
                echo '<p class="wix-mt-4 wix-fs-45"><b class="wix-c-lime">' . esc_html( isset( $r['metric'] ) ? $r['metric'] : '' ) . '</b> &middot; ' . esc_html( isset( $r['client'] ) ? $r['client'] : '' ) . ' — ' . esc_html( isset( $r['person'] ) ? $r['person'] : '' ) . '</p>';
                echo '</div>';
            }
            echo '<p class="wix-mt-6 wix-fs-35 wix-c-ink4">' . esc_html__( 'No real showreel video ships with the source — add your MP4 at assets/showreel/wixnova-reel.mp4 and it will play here. Until then, real client outcomes rotate above.', 'wixnova' ) . '</p>';
            echo '<div class="wix-mt-6 wix-d-flex wix-gap-3">';
            echo '<button type="button" class="pill" data-showreel-prev>&larr; ' . esc_html__( 'Prev', 'wixnova' ) . '</button>';
            echo '<button type="button" class="pill" data-showreel-next>' . esc_html__( 'Next', 'wixnova' ) . ' &rarr;</button>';
            echo '<button type="button" class="pill" data-showreel-toggle>' . esc_html__( 'Pause', 'wixnova' ) . '</button>';
            echo '</div></div></div>';
        }
        echo '</section></div>';
    }

    protected function content_template() {
        ?>
        <div class="wixnova-widget wix-center">
            <# if ( settings.label ) { #><p class="label">{{{ settings.label }}}</p><# } #>
            <h1 class="cond text-mega wix-mt-6"><span class="wix-d-block">{{{ settings.line1 }}}</span><span class="wix-d-block text-lime-700">{{{ settings.line2 }}}</span></h1>
            <# if ( settings.lead ) { #><p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">{{{ settings.lead }}}</p><# } #>
            <# if ( settings.primary_text ) { #><p class="wix-mt-8"><span class="btn-talk">{{{ settings.primary_text }}}</span></p><# } #>
        </div>
        <?php
    }
}
