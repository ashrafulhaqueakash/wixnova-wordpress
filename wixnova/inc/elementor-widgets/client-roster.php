<?php
/** Wixnova Client Roster — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_client_roster extends Wixnova_Widget_Base {
    public function get_name() { return 'client_roster'; }
    public function get_title() { return __( 'Wixnova Client Roster', 'wixnova' ); }
    public function get_keywords() { return array( 'clients', 'roster', 'logos', 'trusted' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Client roster 2026 · Trusted by category-defining teams' );
        $this->source_control();
        $names = new \Elementor\Repeater();
        $names->add_control( 'name', array(
            'label'   => __( 'Client name', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Northwind', 'wixnova' ),
        ) );
        $defaults = array();
        foreach ( wixnova_data_get( 'roster', array() ) as $n ) {
            $defaults[] = array( 'name' => $n );
        }
        $this->add_control( 'clients', array(
            'label'       => __( 'Manual client names', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $names->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $defaults,
            'title_field' => '{{{ name }}}',
        ) );
        /* v2.0.6: roster is a scrolling marquee in the source
           (duplicated names, flex w-max gap-14, data-marquee speed 40).
           Marquee on/off, speed and gap are Content controls; the gap
           reaches the CSS as --wix-roster-gap on {{WRAPPER}}. */
        $this->add_control( 'marquee_enabled', array(
            'label'        => __( 'Scrolling marquee', 'wixnova' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => __( 'On', 'wixnova' ),
            'label_off'    => __( 'Off', 'wixnova' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ) );
        $this->add_control( 'marquee_speed', array(
            'label'      => __( 'Marquee speed (seconds per loop)', 'wixnova' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 's' ),
            'range'      => array( 's' => array( 'min' => 5, 'max' => 180, 'step' => 1 ) ),
            'default'    => array( 'unit' => 's', 'size' => 40 ),
            'condition'  => array( 'marquee_enabled' => 'yes' ),
        ) );
        $this->add_control( 'roster_gap', array(
            'label'      => __( 'Gap between names', 'wixnova' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'rem' ),
            'range'      => array(
                'px'  => array( 'min' => 0, 'max' => 96 ),
                'rem' => array( 'min' => 0, 'max' => 6, 'step' => .25 ),
            ),
            'default'    => array( 'unit' => 'rem', 'size' => 3.5 ),
            'selectors'  => array( '{{WRAPPER}}' => '--wix-roster-gap: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '2.5', '2.5', '2.5', '2.5' ), '{{WRAPPER}} .wixnova-widget > section' );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $names = array();
        if ( 'manual' === $settings['source'] ) {
            $names = wp_list_pluck( isset( $settings['clients'] ) ? $settings['clients'] : array(), 'name' );
        } else {
            $names = wixnova_data_get( 'roster', array() );
        }
        $names = array_filter( array_map( 'trim', $names ) );
        if ( ! $names ) { return; }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="wix-overflow-hidden wix-border-top wix-border-bottom wix-bg-paper" aria-label="' . esc_attr__( 'Client roster', 'wixnova' ) . '">';
        echo '<p class="label center">' . esc_html( isset( $settings['label'] ) ? $settings['label'] : '' ) . '</p>';
        $marquee_on = ( isset( $settings['marquee_enabled'] ) ? $settings['marquee_enabled'] : 'yes' ) === 'yes';
        if ( $marquee_on ) {
            // Source Roster(): the 12 names duplicated, flex w-max gap-14,
            // data-marquee speed 40 — a scrolling marquee, not a static row.
            $speed = isset( $settings['marquee_speed']['size'] ) ? intval( $settings['marquee_speed']['size'] ) : 40;
            $speed = max( 5, min( 180, $speed ) );
            $names = array_merge( $names, $names );
            echo '<div class="roster-track wix-mt-8"' . ( $this->wixnova_motion_enabled( $settings ) ? ' data-marquee data-speed="' . $speed . '"' : '' ) . '>';
            foreach ( $names as $n ) {
                echo '<span class="roster-name cond wix-fs-10 wix-uppercase wix-c-faint">' . esc_html( $n ) . ' <span class="wix-c-lime700">&#10022;</span></span>';
            }
            echo '</div>';
        } else {
            echo '<div class="wix-mt-8 wix-d-flex wix-flex-wrap wix-justify-center wix-gap-4-14">';
            foreach ( $names as $n ) {
                echo '<span class="cond wix-fs-10 wix-uppercase wix-c-faint">' . esc_html( $n ) . ' <span class="wix-c-lime700">&#10022;</span></span>';
            }
            echo '</div>';
        }
        echo '</section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
