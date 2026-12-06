<?php
/** Wixnova Stats Count-Up — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_stats_countup extends Wixnova_Widget_Base {
    public function get_name() { return 'stats_countup'; }
    public function get_title() { return __( 'Wixnova Stats Count-Up', 'wixnova' ); }
    public function get_keywords() { return array( 'stats', 'numbers', 'count' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->source_control();
        $stats = new \Elementor\Repeater();
        $stats->add_control( 'value', array(
            'label'   => __( 'Value', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 150,
        ) );
        $stats->add_control( 'suffix', array(
            'label'   => __( 'Suffix', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '+',
        ) );
        $stats->add_control( 'label', array(
            'label'   => __( 'Label', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Projects delivered', 'wixnova' ),
        ) );
        $defaults = array();
        foreach ( wixnova_data_get( 'stats', array() ) as $s ) {
            $defaults[] = array(
                'value'  => isset( $s['value'] ) ? $s['value'] : 0,
                'suffix' => isset( $s['suffix'] ) ? $s['suffix'] : '',
                'label'  => isset( $s['label'] ) ? $s['label'] : '',
            );
        }
        $this->add_control( 'stats', array(
            'label'       => __( 'Manual stats', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $stats->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $defaults,
            'title_field' => '{{{ value }}}{{{ suffix }}} — {{{ label }}}',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 5, 5, 2, 2 ); // v2.0.6: 5 stats — source grid-cols-2 md:grid-cols-5, gap-8 (2rem).
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $stats = array();
        if ( 'manual' === $settings['source'] ) {
            $stats = isset( $settings['stats'] ) ? $settings['stats'] : array();
        } else {
            $stats = wixnova_data_get( 'stats', array() );
        }
        if ( ! $stats ) { return; }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><dl class="' . $this->wixnova_grid_classes( $settings, 5, 5, 2 ) . ' wix-center">';
        foreach ( $stats as $s ) {
            $value = isset( $s['value'] ) ? intval( $s['value'] ) : 0;
            echo '<div><dd class="cond wix-fs-stat"><span data-count="' . $value . '">' . $value . '</span>' . esc_html( isset( $s['suffix'] ) ? $s['suffix'] : '' ) . '</dd><dt class="wix-mt-2 wix-fw-500 text-ink-3">' . esc_html( isset( $s['label'] ) ? $s['label'] : '' ) . '</dt></div>';
        }
        echo '</dl></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
