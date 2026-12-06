<?php
/** Wixnova Newsletter — footer-style email capture (same markup as footer.php). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_newsletter extends Wixnova_Widget_Base {
    public function get_name() { return 'newsletter'; }
    public function get_title() { return __( 'Wixnova Newsletter', 'wixnova' ); }
    public function get_keywords() { return array( 'newsletter', 'subscribe', 'email', 'signup' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Monthly growth notes' );
        $this->add_control( 'title', array(
            'label' => __( 'Title', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Monthly growth notes',
        ) );
        $this->add_control( 'placeholder', array(
            'label' => __( 'Email placeholder', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'you@company.com',
        ) );
        $this->add_control( 'button_label', array(
            'label' => __( 'Button label', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Subscribe',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $label = isset( $settings['label'] ) ? $settings['label'] : '';
        $title = isset( $settings['title'] ) ? $settings['title'] : 'Monthly growth notes';
        $placeholder = isset( $settings['placeholder'] ) ? $settings['placeholder'] : 'you@company.com';
        $button_label = isset( $settings['button_label'] ) ? $settings['button_label'] : 'Subscribe';
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        if ( '' !== $label ) {
            echo '<p class="label">' . esc_html( $label ) . '</p>';
        }
        echo wixnova_newsletter_notice();
        echo '<form method="post" data-validate class="wix-mt-4">';
        echo wp_nonce_field( 'wixnova_newsletter', 'wixnova_newsletter_nonce', true, false );
        $field_id = 'nl-email-' . sanitize_html_class( $this->get_id() );
        echo '<label class="field-label wix-c-olive" for="' . esc_attr( $field_id ) . '">' . esc_html( $title ) . '</label>';
        echo '<div class="wix-mt-2 wix-d-flex wix-rounded-full wix-bg-ink wix-p-1">';
        echo '<input id="' . esc_attr( $field_id ) . '" type="email" name="wixnova_newsletter_email" required placeholder="' . esc_attr( $placeholder ) . '" class="wix-min-w-0 wix-flex-1 wix-bg-transparent wix-border-0 wix-py-2 wix-px-4 wix-fs-35 wix-c-paper" aria-label="' . esc_attr__( 'Email address', 'wixnova' ) . '">';
        echo '<button class="arrow-dot" aria-label="' . esc_attr( $button_label ) . '">&nearr;</button>';
        echo '</div></form>';
        echo '</div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
