<?php
/** Wixnova Who We Are — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_who_we_are extends Wixnova_Widget_Base {
    public function get_name() { return 'who_we_are'; }
    public function get_title() { return __( 'Wixnova Who We Are', 'wixnova' ); }
    public function get_keywords() { return array( 'about', 'who', 'pillars', 'statement' ); }

    protected function register_controls() {
        $who = wixnova_data_get( 'whoWeAre', array() );
        $statement = isset( $who['statement'] ) ? $who['statement'] : '';
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Who we are — a modern agency built for how businesses actually grow' );
        $this->add_control( 'statement', array(
            'label'       => __( 'Statement (**bold** becomes lime)', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'default'     => $statement,
            'rows'        => 4,
            'description' => __( 'Wrap words in **double asterisks** to highlight them in lime.', 'wixnova' ),
        ) );
        $this->source_control();
        $pillars = new \Elementor\Repeater();
        $pillars->add_control( 'title', array(
            'label'   => __( 'Title', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Performance-first', 'wixnova' ),
        ) );
        $pillars->add_control( 'desc', array(
            'label'   => __( 'Description', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Every project engineered for long-term, compounding growth through technical excellence.', 'wixnova' ),
            'rows'    => 3,
        ) );
        $defaults = array();
        foreach ( isset( $who['pillars'] ) ? $who['pillars'] : array() as $p ) {
            $defaults[] = array(
                'title' => isset( $p['title'] ) ? $p['title'] : '',
                'desc'  => isset( $p['desc'] ) ? $p['desc'] : '',
            );
        }
        $this->add_control( 'pillars', array(
            'label'       => __( 'Manual pillars', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $pillars->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $defaults,
            'title_field' => '{{{ title }}}',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 4 );
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ) );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $who = wixnova_data_get( 'whoWeAre', array() );
        $statement = isset( $settings['statement'] ) ? $settings['statement'] : '';
        if ( '' === $statement ) { $statement = isset( $who['statement'] ) ? $who['statement'] : ''; }
        $pillars = array();
        if ( 'manual' === $settings['source'] ) {
            $pillars = isset( $settings['pillars'] ) ? $settings['pillars'] : array();
        } else {
            $pillars = isset( $who['pillars'] ) ? $who['pillars'] : array();
        }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="section" aria-labelledby="about-title"><div class="container">';
        echo '<p id="about-title" class="label center">' . esc_html( isset( $settings['label'] ) ? $settings['label'] : '' ) . '</p>';
        if ( '' !== $statement ) {
            echo '<p class="text-statement wix-font-display wix-fw-800 wix-center wix-max-w-288 wix-mt-10 wix-mx-auto"' . ( $this->wixnova_motion_enabled( $settings ) ? ' data-wordfill' : '' ) . '>' . wixnova_rich( $statement ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wixnova_rich() escapes.
        }
        if ( $pillars ) {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 4 ) . ' wix-max-w-288 wix-mt-24 wix-mx-auto"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $pillars as $i => $p ) {
                echo '<div class="card' . ( 3 === $i ? ' bg-lime' : '' ) . '">';
                echo '<p class="cond wix-fs-12 wix-c-lime700">0' . ( $i + 1 ) . '</p>';
                echo '<h3 class="cond wix-fs-7 wix-mt-3">' . esc_html( isset( $p['title'] ) ? $p['title'] : '' ) . '</h3>';
                echo '<p class="text-ink-3 wix-mt-2">' . esc_html( isset( $p['desc'] ) ? $p['desc'] : '' ) . '</p>';
                echo '</div>';
            }
            echo '</div>';
        }
        echo '</div></section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
