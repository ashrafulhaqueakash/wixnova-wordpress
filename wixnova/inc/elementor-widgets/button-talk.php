<?php
/** Wixnova Talk Button — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_button_talk extends Wixnova_Widget_Base {
    public function get_name() { return 'button_talk'; }
    public function get_title() { return __( 'Wixnova Talk Button', 'wixnova' ); }
    public function get_keywords() { return array( 'button', 'cta', 'call', 'book' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'text', array(
            'label'   => __( 'Button text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Book a Call', 'wixnova' ),
        ) );
        $this->add_control( 'url', array(
            'label'   => __( 'Link', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/contact/' ) ),
            'placeholder' => home_url( '/contact/' ),
        ) );
        $this->add_control( 'variant', array(
            'label'   => __( 'Variant', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                ''     => __( 'Ink', 'wixnova' ),
                'lime' => __( 'Lime', 'wixnova' ),
            ),
            'default' => '',
        ) );
        $this->add_control( 'size', array(
            'label'   => __( 'Size', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                ''   => __( 'Normal', 'wixnova' ),
                'lg' => __( 'Large', 'wixnova' ),
            ),
            'default' => '',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $url = isset( $settings['url']['url'] ) ? $settings['url']['url'] : '';
        if ( '' === $url ) { $url = home_url( '/contact/' ); }
        $text = isset( $settings['text'] ) ? $settings['text'] : '';
        if ( '' === $text ) { $text = __( 'Book a Call', 'wixnova' ); }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        wixnova_talk_button( $text, $url, isset( $settings['variant'] ) ? $settings['variant'] : '', isset( $settings['size'] ) ? $settings['size'] : '' );
        echo '</div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
