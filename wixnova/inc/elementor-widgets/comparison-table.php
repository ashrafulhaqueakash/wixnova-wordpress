<?php
/** Wixnova Comparison Table — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_comparison_table extends Wixnova_Widget_Base {
    public function get_name() { return 'comparison_table'; }
    public function get_title() { return __( 'Wixnova Comparison Table', 'wixnova' ); }
    public function get_keywords() { return array( 'comparison', 'versus', 'vs', 'table' ); }

    protected function register_controls() {
        $comparison = wixnova_data_get( 'comparison', array() );
        $cols_default = isset( $comparison['cols'] ) ? implode( "\n", $comparison['cols'] ) : '';
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Why Wixnova' );
        $this->add_control( 'line1', array(
            'label'   => __( 'Line 1', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Wixnova vs.', 'wixnova' ),
        ) );
        $this->add_control( 'line2', array(
            'label'   => __( 'Line 2 (lime)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'the alternatives', 'wixnova' ),
        ) );
        $this->add_control( 'lead', array(
            'label'   => __( 'Lead paragraph', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'See exactly why a Wixnova subscription outperforms hiring in-house, managing freelancers, or working with a traditional agency.', 'wixnova' ),
            'rows'    => 3,
        ) );
        $this->source_control();
        $this->add_control( 'cols', array(
            'label'       => __( 'Columns (one per line — first is Wixnova)', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'default'     => $cols_default,
            'condition'   => array( 'source' => 'manual' ),
            'rows'        => 4,
        ) );
        $rows = new \Elementor\Repeater();
        $rows->add_control( 'feature', array(
            'label'   => __( 'Feature', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'All services under one roof', 'wixnova' ),
        ) );
        $rows->add_control( 'col1', array(
            'label'       => __( 'Wixnova — "check", "x" or text', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'check',
        ) );
        $rows->add_control( 'col2', array(
            'label'   => __( 'Column 2 — "check", "x" or text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Rarely', 'wixnova' ),
        ) );
        $rows->add_control( 'col3', array(
            'label'   => __( 'Column 3 — "check", "x" or text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'x',
        ) );
        $rows->add_control( 'col4', array(
            'label'   => __( 'Column 4 — "check", "x" or text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Sometimes', 'wixnova' ),
        ) );
        $row_defaults = array();
        foreach ( isset( $comparison['rows'] ) ? $comparison['rows'] : array() as $r ) {
            $row_defaults[] = array(
                'feature' => isset( $r[0] ) ? $r[0] : '',
                'col1'    => isset( $r[1] ) ? $r[1] : '',
                'col2'    => isset( $r[2] ) ? $r[2] : '',
                'col3'    => isset( $r[3] ) ? $r[3] : '',
                'col4'    => isset( $r[4] ) ? $r[4] : '',
            );
        }
        $this->add_control( 'rows', array(
            'label'       => __( 'Manual rows', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $rows->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $row_defaults,
            'title_field' => '{{{ feature }}}',
        ) );
        $this->add_control( 'footnote', array(
            'label'   => __( 'Footnote', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Wixnova outperforms every alternative across every dimension that matters for sustainable business growth.', 'wixnova' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ) );
    }

    protected function render_cell( $value, $is_wix ) {
        $cls = $is_wix ? ' class="col-wix"' : '';
        echo '<td' . $cls . '>';
        if ( 'check' === $value ) {
            echo '<span class="check-dot' . ( $is_wix ? ' strong' : '' ) . '">&#10003;</span>';
        } elseif ( 'x' === $value ) {
            echo '<span class="x-dot">&#10005;</span>';
        } else {
            echo '<span class="wix-fs-35 wix-fw-500 text-ink-3">' . esc_html( $value ) . '</span>';
        }
        echo '</td>';
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $comparison = wixnova_data_get( 'comparison', array() );
        $cols = array();
        $rows = array();
        if ( 'manual' === $settings['source'] ) {
            $cols = array_filter( array_map( 'trim', explode( "\n", isset( $settings['cols'] ) ? (string) $settings['cols'] : '' ) ) );
            foreach ( isset( $settings['rows'] ) ? $settings['rows'] : array() as $r ) {
                $rows[] = array(
                    isset( $r['feature'] ) ? $r['feature'] : '',
                    isset( $r['col1'] ) ? $r['col1'] : '',
                    isset( $r['col2'] ) ? $r['col2'] : '',
                    isset( $r['col3'] ) ? $r['col3'] : '',
                    isset( $r['col4'] ) ? $r['col4'] : '',
                );
            }
        } else {
            $cols = isset( $comparison['cols'] ) ? $comparison['cols'] : array();
            $rows = isset( $comparison['rows'] ) ? $comparison['rows'] : array();
        }
        if ( ! $cols || ! $rows ) { return; }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="section" aria-labelledby="vs-title"><div class="container">';
        wixnova_section_head( isset( $settings['label'] ) ? $settings['label'] : '', isset( $settings['line1'] ) ? $settings['line1'] : '', isset( $settings['line2'] ) ? $settings['line2'] : '', 'vs-title' );
        if ( ! empty( $settings['lead'] ) ) {
            echo '<p class="lead wix-mt-6 wix-max-w-168">' . esc_html( $settings['lead'] ) . '</p>';
        }
        echo '<div class="no-scrollbar wix-mt-12 wix-overflow-x-auto"><table class="compare-table"><thead><tr><th>' . esc_html__( 'What you need', 'wixnova' ) . '</th>';
        foreach ( $cols as $i => $c ) {
            echo '<th class="' . ( 0 === $i ? 'col-wix' : '' ) . '">' . ( 0 === $i ? '&#10022; ' : '' ) . esc_html( $c ) . '</th>';
        }
        echo '</tr></thead><tbody>';
        foreach ( $rows as $row ) {
            echo '<tr><td>' . esc_html( isset( $row[0] ) ? $row[0] : '' ) . '</td>';
            $cells = array_slice( $row, 1 );
            foreach ( $cells as $j => $v ) {
                $this->render_cell( $v, 0 === $j );
            }
            echo '</tr>';
        }
        echo '</tbody></table></div>';
        if ( ! empty( $settings['footnote'] ) ) {
            echo '<p class="center text-ink-3 wix-mt-6">&#10022; ' . esc_html( $settings['footnote'] ) . '</p>';
        }
        echo '</div></section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
