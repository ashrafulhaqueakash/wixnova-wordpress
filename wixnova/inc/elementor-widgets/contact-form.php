<?php
/** Wixnova Contact Form — section with label, intro, what-to-expect list and the form shortcode. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_contact_form extends Wixnova_Widget_Base {
    public function get_name() { return 'contact_form'; }
    public function get_title() { return __( 'Wixnova Contact Form', 'wixnova' ); }
    public function get_keywords() { return array( 'contact', 'form', 'message', 'enquiry' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Contact' );
        $this->add_control( 'title', array(
            'label' => __( 'Title', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Send us a message',
        ) );
        $this->add_control( 'intro', array(
            'label' => __( 'Intro text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Tell us about your goals, timeline and current website — we reply within 24 hours.',
        ) );
        $this->add_control( 'show_expect', array(
            'label' => __( 'Show “what to expect” list', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $this->add_control( 'button_text', array(
            'label' => __( 'Button text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Send message',
            'description' => __( 'Button label on the form submit button.', 'wixnova' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $title = isset( $settings['title'] ) ? $settings['title'] : 'Send us a message';
        $contact = wixnova_data_get( 'contact', array() );
        $expect = isset( $contact['expect'] ) ? $contact['expect'] : array();
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><div class="' . $this->wixnova_grid_classes( $settings, 2 ) . ' wix-split-12">';
        echo '<div>';
        $this->render_label( $settings );
        echo '<h2 class="cond text-giant wix-mt-5">' . esc_html( $title ) . '</h2>';
        if ( ! empty( $settings['intro'] ) ) {
            echo '<p class="lead wix-mt-5">' . esc_html( $settings['intro'] ) . '</p>';
        }
        if ( 'yes' === $settings['show_expect'] && $expect ) {
            echo '<ul class="check-list wix-mt-8">';
            foreach ( $expect as $item ) {
                echo '<li class="wix-mb-3">' . esc_html( $item ) . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';
        echo '<div>';
        echo do_shortcode( '[wixnova_contact_form title="' . esc_attr( $title ) . '" button_text="' . esc_attr( isset( $settings['button_text'] ) ? $settings['button_text'] : 'Send message' ) . '" show_title="no"]' );
        echo '</div>';
        echo '</div></div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
