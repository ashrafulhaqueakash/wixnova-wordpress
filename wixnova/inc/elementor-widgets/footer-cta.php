<?php
/** Wixnova Footer CTA — lime call-to-action block with buttons, email and copyright line. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_footer_cta extends Wixnova_Widget_Base {
    public function get_name() { return 'footer_cta'; }
    public function get_title() { return __( 'Wixnova Footer CTA', 'wixnova' ); }
    public function get_keywords() { return array( 'footer', 'cta', 'call to action', 'contact' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->add_control( 'heading', array(
            'label' => __( 'Heading', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Your growth starts now. Not later.',
        ) );
        $this->add_control( 'text', array(
            'label' => __( 'Text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Join ambitious businesses that chose Wixnova to build, create, and grow. No lock-in contracts — just results.',
        ) );
        $this->add_control( 'primary_text', array(
            'label' => __( 'Primary button text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Book free discovery call',
        ) );
        $this->add_control( 'primary_url', array(
            'label' => __( 'Primary button URL', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/contact/' ) ),
        ) );
        $this->add_control( 'secondary_text', array(
            'label' => __( 'Secondary button text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'View plans',
        ) );
        $this->add_control( 'secondary_url', array(
            'label' => __( 'Secondary button URL', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/pricing/' ) ),
        ) );
        $this->add_control( 'email', array(
            'label' => __( 'Email', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'hello@wixnova.com',
        ) );
        $this->add_control( 'footer_line', array(
            'label' => __( 'Footer line', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'A remote-first agency engineering bold brands across the universe of design, code & growth.',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '0', '4', '0' ) );
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $heading = isset( $settings['heading'] ) ? $settings['heading'] : 'Your growth starts now. Not later.';
        $text = isset( $settings['text'] ) ? $settings['text'] : '';
        $primary_text = isset( $settings['primary_text'] ) ? $settings['primary_text'] : 'Book free discovery call';
        $primary_url = isset( $settings['primary_url']['url'] ) ? $settings['primary_url']['url'] : home_url( '/contact/' );
        if ( '' === $primary_url ) {
            $primary_url = home_url( '/contact/' );
        }
        $secondary_text = isset( $settings['secondary_text'] ) ? $settings['secondary_text'] : 'View plans';
        $secondary_url = isset( $settings['secondary_url']['url'] ) ? $settings['secondary_url']['url'] : home_url( '/pricing/' );
        if ( '' === $secondary_url ) {
            $secondary_url = home_url( '/pricing/' );
        }
        $email = isset( $settings['email'] ) ? $settings['email'] : 'hello@wixnova.com';
        $footer_line = isset( $settings['footer_line'] ) ? $settings['footer_line'] : '';
        echo '<footer class="site-footer wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><div class="container">';
        echo '<h2 class="wix-font-display wix-fs-display wix-fw-800 wix-lh-95 wix-ls-tight wix-max-w-224">' . esc_html( $heading ) . '</h2>';
        if ( '' !== $text ) {
            echo '<p class="wix-mt-6 wix-max-w-112 wix-fs-45 wix-c-ink2">' . esc_html( $text ) . '</p>';
        }
        echo '<div class="wix-mt-10 wix-d-flex wix-flex-wrap wix-gap-4">';
        wixnova_talk_button( $primary_text, $primary_url, '', 'lg' );
        echo '<a href="' . esc_url( $secondary_url ) . '" class="btn-line">' . esc_html( $secondary_text ) . '</a>';
        echo '</div>';
        echo '<div class="wix-mt-12"><p class="wix-fs-35 wix-fw-500 wix-c-olive">' . esc_html__( 'Email us', 'wixnova' ) . '</p>';
        echo '<a href="mailto:' . esc_attr( $email ) . '" class="wix-font-display wix-fs-6 wix-fw-700 wix-underline wix-underline-thick wix-underline-offset-4">' . esc_html( $email ) . '</a></div>';
        echo '<div class="wix-mt-20 wix-d-flex wix-flex-wrap wix-justify-between wix-gap-3 wix-fs-35 wix-fw-500">';
        echo '<p>&copy; ' . esc_html( gmdate( 'Y' ) ) . ' Wixnova. ' . esc_html( $footer_line ) . '</p>';
        echo '<p><a href="https://wixnova.com/privacy-policy">' . esc_html__( 'Privacy', 'wixnova' ) . '</a> &middot; <a href="https://wixnova.com/terms-of-service">' . esc_html__( 'Terms', 'wixnova' ) . '</a></p>';
        echo '</div></div>';
        echo '<div class="wix-footer-word-wrap" aria-hidden="true"><div class="footer-word center" data-footer-logo>WIXNOVA</div></div><div class="wix-h-6"></div></footer>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
