<?php
/** Wixnova Brand Interlude — centred giant "One brand. All solutions." headline. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_brand_interlude extends Wixnova_Widget_Base {
    public function get_name() { return 'brand_interlude'; }
    public function get_title() { return __( 'Wixnova Brand Interlude', 'wixnova' ); }
    public function get_keywords() { return array( 'brand', 'interlude', 'headline', 'statement' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'One brand. All solutions.' );
        $this->add_control( 'line1', array(
            'label' => __( 'Headline line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'ONE BRAND.',
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Headline line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'ALL SOLUTIONS.',
        ) );
        $this->add_control( 'outline', array(
            'label' => __( 'Outline second line', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Outline', 'wixnova' ),
            'label_off' => __( 'Solid lime', 'wixnova' ),
            'return_value' => 'yes',
            'default' => '',
        ) );
        $this->sticker_controls( 'All solutions' );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ) );
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $line1 = isset( $settings['line1'] ) ? $settings['line1'] : 'ONE BRAND.';
        $line2 = isset( $settings['line2'] ) ? $settings['line2'] : 'ALL SOLUTIONS.';
        echo '<div class="wixnova-widget wix-center"' . $this->wixnova_motion_attr( $settings ) . ( $this->wixnova_motion_enabled( $settings ) ? ' data-scene="lime"' : '' ) . '>';
        $this->render_label( $settings );
        echo '<h2 class="cond wix-fs-mega wix-lh-95 wix-uppercase wix-mt-5"' . ( $this->wixnova_motion_enabled( $settings ) ? ' data-kinetic' : '' ) . '>';
        echo esc_html( $line1 ) . '<br>';
        if ( 'yes' === $settings['outline'] ) {
            echo '<span class="wix-outline-text">' . esc_html( $line2 ) . '</span>';
        } else {
            echo '<span class="text-lime-700">' . esc_html( $line2 ) . '</span>';
        }
        echo '</h2>';
        echo '<div class="wix-mt-8">';
        $this->render_sticker( $settings );
        echo '</div>';
        echo '</div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
