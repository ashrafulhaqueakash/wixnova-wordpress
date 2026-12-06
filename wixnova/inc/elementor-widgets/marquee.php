<?php
/** Wixnova Marquee — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_marquee extends Wixnova_Widget_Base {
    public function get_name() { return 'marquee'; }
    public function get_title() { return __( 'Wixnova Marquee', 'wixnova' ); }
    public function get_keywords() { return array( 'marquee', 'band', 'ticker' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $band1 = new \Elementor\Repeater();
        $band1->add_control( 'phrase', array(
            'label'   => __( 'Phrase', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Design without limits', 'wixnova' ),
        ) );
        $this->add_control( 'band1_phrases', array(
            'label'       => __( 'Band 1 phrases', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $band1->get_controls(),
            'default'     => array(
                array( 'phrase' => __( 'Design without limits', 'wixnova' ) ),
                array( 'phrase' => __( 'Build', 'wixnova' ) ),
                array( 'phrase' => __( 'Grow', 'wixnova' ) ),
                array( 'phrase' => __( 'No lock-in', 'wixnova' ) ),
                array( 'phrase' => __( 'Onboard in 48h', 'wixnova' ) ),
            ),
            'title_field' => '{{{ phrase }}}',
        ) );
        $this->add_control( 'band1_style', array(
            'label'   => __( 'Band 1 style', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'lime' => __( 'Lime', 'wixnova' ),
                'ink'  => __( 'Ink', 'wixnova' ),
            ),
            'default' => 'lime',
        ) );
        $this->add_control( 'band1_reverse', array(
            'label'   => __( 'Band 1 reverse direction', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ) );
        $band2 = new \Elementor\Repeater();
        $band2->add_control( 'phrase', array(
            'label'   => __( 'Phrase', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( '14 services', 'wixnova' ),
        ) );
        $this->add_control( 'band2_phrases', array(
            'label'       => __( 'Band 2 phrases', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $band2->get_controls(),
            'default'     => array(
                array( 'phrase' => __( '14 services', 'wixnova' ) ),
                array( 'phrase' => __( 'One seamless engagement', 'wixnova' ) ),
                array( 'phrase' => __( 'Senior team only', 'wixnova' ) ),
                array( 'phrase' => __( 'Compounding growth', 'wixnova' ) ),
            ),
            'title_field' => '{{{ phrase }}}',
        ) );
        $this->add_control( 'band2_style', array(
            'label'   => __( 'Band 2 style', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'lime' => __( 'Lime', 'wixnova' ),
                'ink'  => __( 'Ink', 'wixnova' ),
            ),
            'default' => 'ink',
        ) );
        $this->add_control( 'band2_reverse', array(
            'label'   => __( 'Band 2 reverse direction', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ) );
        $this->add_control( 'font_size', array(
            'label'      => __( 'Font size (px)', 'wixnova' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 20, 'max' => 96, 'step' => 2 ) ),
            'default'    => array( 'unit' => 'px', 'size' => 48 ),
        ) );
        /* v2.0.6: marquee geometry as controls (source-faithful defaults).
           Source: section py-20 md:py-28; band 1 -rotate-4deg; band 2
           rotate-3deg with -mt-6 md:-mt-10. Values reach the CSS as
           --wix-* variables on {{WRAPPER}} — never inline styles. */
        $this->add_responsive_control( 'marquee_padding', array(
            'label'      => __( 'Section vertical padding', 'wixnova' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'rem' ),
            'range'      => array(
                'px'  => array( 'min' => 0, 'max' => 200 ),
                'rem' => array( 'min' => 0, 'max' => 12, 'step' => .25 ),
            ),
            'desktop_default' => array( 'unit' => 'rem', 'size' => 7 ),
            'tablet_default'  => array( 'unit' => 'rem', 'size' => 7 ),
            'mobile_default'  => array( 'unit' => 'rem', 'size' => 5 ),
            'selectors' => array( '{{WRAPPER}}' => '--wix-marquee-py: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_control( 'band1_rotation', array(
            'label'      => __( 'Band 1 rotation (degrees)', 'wixnova' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'deg' ),
            'range'      => array( 'deg' => array( 'min' => -10, 'max' => 10, 'step' => 1 ) ),
            'default'    => array( 'unit' => 'deg', 'size' => -4 ),
            'selectors'  => array( '{{WRAPPER}}' => '--wix-rot1: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_control( 'band2_rotation', array(
            'label'      => __( 'Band 2 rotation (degrees)', 'wixnova' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'deg' ),
            'range'      => array( 'deg' => array( 'min' => -10, 'max' => 10, 'step' => 1 ) ),
            'default'    => array( 'unit' => 'deg', 'size' => 3 ),
            'selectors'  => array( '{{WRAPPER}}' => '--wix-rot2: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'band_overlap', array(
            'label'       => __( 'Band overlap (band 2 pulled up over band 1)', 'wixnova' ),
            'description' => __( 'Negative value: how far band 2 overlaps band 1. Reduce the overlap (towards 0) if the lower band text hides under the upper band.', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => array( 'px', 'rem' ),
            'range'       => array(
                'px'  => array( 'min' => -80, 'max' => 0 ),
                'rem' => array( 'min' => -5, 'max' => 0, 'step' => .25 ),
            ),
            'desktop_default' => array( 'unit' => 'rem', 'size' => -2.5 ),
            'tablet_default'  => array( 'unit' => 'rem', 'size' => -2.5 ),
            'mobile_default'  => array( 'unit' => 'rem', 'size' => -1.5 ),
            'selectors' => array( '{{WRAPPER}}' => '--wix-band-overlap: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( false );
    }

    protected function render_band( $phrases, $style, $reverse, $size, $motion = true ) {
        $phrases = array_filter( array_map( 'trim', wp_list_pluck( $phrases, 'phrase' ) ) );
        if ( ! $phrases ) { return; }
        $track = 'marquee-track cond wix-fs-var' . ( $reverse ? ' reverse' : '' );
        echo '<div class="marquee-band ' . esc_attr( $style ) . '"><div class="marquee-inner"><div class="' . esc_attr( $track ) . '"' . ( $motion ? ' data-marquee' . ( $reverse ? '="reverse"' : '' ) . ' data-speed="30"' : '' ) . ' style="--wix-fs:' . intval( $size ) . 'px">';
        for ( $dup = 0; $dup < 2; $dup++ ) {
            foreach ( $phrases as $p ) {
                echo '<span>' . esc_html( $p ) . ' &bull;</span>';
            }
        }
        echo '</div></div></div>';
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $size = isset( $settings['font_size']['size'] ) ? intval( $settings['font_size']['size'] ) : 48;
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="marquee" aria-label="' . esc_attr__( 'What we do', 'wixnova' ) . '">';
        $this->render_band( isset( $settings['band1_phrases'] ) ? $settings['band1_phrases'] : array(), isset( $settings['band1_style'] ) ? $settings['band1_style'] : 'lime', 'yes' === $settings['band1_reverse'], $size, $this->wixnova_motion_enabled( $settings ) );
        $size2 = intval( $size * 0.75 );
        $this->render_band( isset( $settings['band2_phrases'] ) ? $settings['band2_phrases'] : array(), isset( $settings['band2_style'] ) ? $settings['band2_style'] : 'ink', 'yes' === $settings['band2_reverse'], $size2, $this->wixnova_motion_enabled( $settings ) );
        echo '</section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
