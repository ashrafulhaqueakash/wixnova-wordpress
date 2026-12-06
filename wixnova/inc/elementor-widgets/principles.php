<?php
/** Wixnova Principles — the three working principles, middle card on ink. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_principles extends Wixnova_Widget_Base {
    public function get_name() { return 'principles'; }
    public function get_title() { return __( 'Wixnova Principles', 'wixnova' ); }
    public function get_keywords() { return array( 'principles', 'values', 'how we work' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'How we work' );
        $this->source_control();
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'title', array(
            'label' => __( 'Title', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Flexibility & client-centered approach',
        ) );
        $repeater->add_control( 'items', array(
            'label' => __( 'Items (one per line)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "Dedicated brand lead for every engagement\nFlexible scope — pause or scale weekly\nDirect Slack with senior designers",
        ) );
        $this->add_control( 'items_list', array(
            'label' => __( 'Principles (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'title' => 'Flexibility & client-centered approach', 'items' => "Dedicated brand lead for every engagement\nFlexible scope — pause or scale weekly\nDirect Slack with senior designers" ),
                array( 'title' => 'Speed & quality control', 'items' => "First draft in 48 hours\nUnlimited revisions until pixel-perfect\nQA by an art director on every shipment" ),
                array( 'title' => 'Organization & full control', 'items' => "Single dashboard for every brief & file\nComplete ownership of all source files\nDocumentation & component libraries included" ),
            ),
            'title_field' => '{{{ title }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 3 );
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = isset( $settings['source'] ) ? $settings['source'] : 'data';
        if ( 'manual' === $source ) {
            $principles = isset( $settings['items_list'] ) ? $settings['items_list'] : array();
        } else {
            $principles = wixnova_data_get( 'principles', array() );
        }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . ' wix-mt-8"' . $this->wixnova_stagger_attr( $settings ) . '>';
        foreach ( $principles as $i => $p ) {
            $n = $i + 1;
            $middle = ( 1 === $i );
            $card_class = $middle ? ' wix-card-dark' : '';
            $sticker_class = $middle ? 'sticker is-lime' : 'sticker';
            echo '<article class="card' . esc_attr( $card_class ) . '">';
            echo '<span class="' . esc_attr( $sticker_class ) . '" style="--r:-4deg">Principle 0' . intval( $n ) . '</span>';
            echo '<h3 class="cond wix-fs-7 wix-mt-6">' . esc_html( isset( $p['title'] ) ? $p['title'] : '' ) . '</h3>';
            $items = isset( $p['items'] ) ? $p['items'] : array();
            if ( is_string( $items ) ) {
                $items = array_filter( array_map( 'trim', explode( "\n", $items ) ) );
            }
            if ( $items ) {
                echo '<ul class="check-list wix-mt-5">';
                foreach ( $items as $item ) {
                    echo '<li class="wix-mb-2">' . esc_html( $item ) . '</li>';
                }
                echo '</ul>';
            }
            echo '</article>';
        }
        echo '</div></div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
