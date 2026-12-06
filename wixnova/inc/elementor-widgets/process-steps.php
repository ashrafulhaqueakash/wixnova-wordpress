<?php
/** Wixnova Process Steps — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_process_steps extends Wixnova_Widget_Base {
    public function get_name() { return 'process_steps'; }
    public function get_title() { return __( 'Wixnova Process Steps', 'wixnova' ); }
    public function get_keywords() { return array( 'process', 'steps', 'onboarding', 'how' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'The process' );
        $this->add_control( 'line1', array(
            'label'   => __( 'Line 1', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Onboarding to growth', 'wixnova' ),
        ) );
        $this->add_control( 'line2', array(
            'label'   => __( 'Line 2 (lime)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'in 5 steps.', 'wixnova' ),
        ) );
        $this->source_control();
        $steps = new \Elementor\Repeater();
        $steps->add_control( 'when', array(
            'label'   => __( 'When (tag)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Day 0', 'wixnova' ),
        ) );
        $steps->add_control( 'title', array(
            'label'   => __( 'Title', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Choose your plan', 'wixnova' ),
        ) );
        $steps->add_control( 'lead', array(
            'label'   => __( 'Lead', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Pick the tier that fits your stage.', 'wixnova' ),
        ) );
        $steps->add_control( 'desc', array(
            'label'   => __( 'Description', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'We map your goals against the right scope — no pressure, no hard sell.', 'wixnova' ),
            'rows'    => 3,
        ) );
        $steps->add_control( 'items', array(
            'label'   => __( 'Checklist items (one per line)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( "30-min fit call\nTailored plan recommendation\nTransparent flat pricing", 'wixnova' ),
            'rows'    => 3,
        ) );
        $defaults = array();
        foreach ( wixnova_data_get( 'process', array() ) as $p ) {
            $defaults[] = array(
                'when'  => isset( $p['when'] ) ? $p['when'] : '',
                'title' => isset( $p['title'] ) ? $p['title'] : '',
                'lead'  => isset( $p['lead'] ) ? $p['lead'] : '',
                'desc'  => isset( $p['desc'] ) ? $p['desc'] : '',
                'items' => isset( $p['items'] ) ? implode( "\n", $p['items'] ) : '',
            );
        }
        $this->add_control( 'steps', array(
            'label'       => __( 'Manual steps', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $steps->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $defaults,
            'title_field' => '{{{ title }}}',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 5, 2, 1 ); // v2.0.6: 5 steps — source grid md:grid-cols-2 lg:grid-cols-5.
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ), '{{WRAPPER}} .wixnova-widget > section' );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $steps = array();
        if ( 'manual' === $settings['source'] ) {
            foreach ( isset( $settings['steps'] ) ? $settings['steps'] : array() as $p ) {
                $steps[] = array(
                    'when'  => isset( $p['when'] ) ? $p['when'] : '',
                    'title' => isset( $p['title'] ) ? $p['title'] : '',
                    'lead'  => isset( $p['lead'] ) ? $p['lead'] : '',
                    'desc'  => isset( $p['desc'] ) ? $p['desc'] : '',
                    'items' => array_filter( array_map( 'trim', explode( "\n", isset( $p['items'] ) ? (string) $p['items'] : '' ) ) ),
                );
            }
        } else {
            $steps = wixnova_data_get( 'process', array() );
        }
        if ( ! $steps ) { return; }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="section bg-paper-2" aria-labelledby="process-title"><div class="container">';
        wixnova_section_head( isset( $settings['label'] ) ? $settings['label'] : '', isset( $settings['line1'] ) ? $settings['line1'] : '', isset( $settings['line2'] ) ? $settings['line2'] : '', 'process-title' );
        echo '<ol class="' . $this->wixnova_grid_classes( $settings, 5, 2, 1 ) . ' wix-mt-16 wix-list-none wix-p-0"' . $this->wixnova_stagger_attr( $settings ) . '>';
        $total = count( $steps );
        foreach ( $steps as $i => $p ) {
            $last = $i === $total - 1;
            echo '<li class="card card-hover wix-d-flex wix-flex-col' . ( $last ? ' bg-lime' : '' ) . '">';
            echo '<div class="wix-d-flex wix-justify-between wix-items-baseline"><span class="cond wix-num">0' . ( $i + 1 ) . '</span><span class="tag">' . esc_html( isset( $p['when'] ) ? $p['when'] : '' ) . '</span></div>';
            echo '<h3 class="cond wix-fs-7 wix-mt-4">' . esc_html( isset( $p['title'] ) ? $p['title'] : '' ) . '</h3>';
            echo '<p class="wix-mt-2 wix-fw-600">' . esc_html( isset( $p['lead'] ) ? $p['lead'] : '' ) . '</p>';
            echo '<p class="wix-mt-2 wix-fs-35 text-ink-3">' . esc_html( isset( $p['desc'] ) ? $p['desc'] : '' ) . '</p>';
            $items = isset( $p['items'] ) ? $p['items'] : array();
            if ( $items ) {
                /* v2.0.12: `wix-process-list` pushes the checklist to the
                   bottom of the stretched card (margin-top:auto), so all
                   five lists start at the same height instead of wherever
                   each card's title/desc happens to end. */
                echo '<ul class="check-list wix-fs-35 wix-process-list">';
                foreach ( $items as $x ) { echo '<li class="wix-mb-2">' . esc_html( $x ) . '</li>'; }
                echo '</ul>';
            }
            echo '</li>';
        }
        echo '</ol></div></section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
