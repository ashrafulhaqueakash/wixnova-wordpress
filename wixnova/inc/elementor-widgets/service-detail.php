<?php
/** Wixnova Service Detail — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_service_detail extends Wixnova_Widget_Base {
    public function get_name() { return 'service_detail'; }
    public function get_title() { return __( 'Wixnova Service Detail', 'wixnova' ); }
    public function get_keywords() { return array( 'service', 'detail', 'single', 'bullets' ); }

    protected function register_controls() {
        $options = array( 'current' => __( 'Current service post', 'wixnova' ) );
        foreach ( wixnova_data_get( 'services', array() ) as $s ) {
            $options[ $s['id'] ] = $s['name'];
        }
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'service_id', array(
            'label'   => __( 'Service', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => $options,
            'default' => 'current',
        ) );
        $this->label_control( 'Service' );
        $this->add_control( 'cta_text', array(
            'label'   => __( 'CTA button text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Book a Call', 'wixnova' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ) );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $service_id = isset( $settings['service_id'] ) ? $settings['service_id'] : 'current';
        $service = null;
        if ( 'current' === $service_id ) {
            $post = get_post();
            if ( $post && 'service' === $post->post_type ) {
                $bullets = get_post_meta( $post->ID, '_wixnova_bullets', true );
                $service = array(
                    'id'      => $post->post_name,
                    'name'    => $post->post_title,
                    'cat'     => wixnova_first_term_name( $post->ID, 'service_category' ),
                    'icon'    => get_post_meta( $post->ID, '_wixnova_icon', true ),
                    'pill'    => get_post_meta( $post->ID, '_wixnova_pill', true ),
                    'bullets' => is_array( $bullets ) ? $bullets : array_filter( array_map( 'trim', explode( "\n", (string) $bullets ) ) ),
                );
                if ( '' === $service['icon'] ) { $service['icon'] = 'star'; }
                if ( '' === $service['pill'] ) { $service['pill'] = wp_trim_words( $post->post_content, 18 ); }
            }
        }
        if ( ! $service ) {
            foreach ( wixnova_data_get( 'services', array() ) as $s ) {
                if ( $s['id'] === $service_id ) { $service = $s; break; }
            }
        }
        if ( ! $service ) {
            $all = wixnova_get_services();
            $service = isset( $all[0] ) ? $all[0] : null;
        }
        if ( ! $service ) { return; }
        $slug = isset( $service['id'] ) ? $service['id'] : '';
        $contact_url = add_query_arg( 'service', $slug, home_url( '/contact/' ) );
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="page-hero"><div class="container wix-relative wix-center">';
        $this->render_label( $settings );
        echo '<span class="icon-sticker wix-mt-6 wix-d-inline-flex">' . wixnova_icon_svg( isset( $service['icon'] ) ? $service['icon'] : 'star', 32 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG helper.
        if ( ! empty( $service['cat'] ) ) {
            echo '<p class="wix-mt-4 wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( $service['cat'] ) . '</p>';
        }
        echo '<h1 class="cond text-mega wix-mt-4"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $service['name'] ) . '</h1>';
        if ( ! empty( $service['pill'] ) ) {
            /* v2.0.10: wix-mt-6 — the h1 above is text-mega, whose old 0.67em
               bottom margin (up to 123px) used to be the only gap. No source
               service-detail page exists; 24px matches the theme's
               headline → content rhythm. */
            echo '<p class="wix-mt-6"><span class="sticker is-line wix-normal" style="--r:-3deg">' . esc_html( $service['pill'] ) . '</span></p>';
        }
        if ( ! empty( $service['bullets'] ) ) {
            echo '<ul class="check-list wix-mt-10 wix-mx-auto wix-max-w-144 wix-left">';
            foreach ( $service['bullets'] as $b ) { echo '<li class="wix-mb-3">' . esc_html( $b ) . '</li>'; }
            echo '</ul>';
        }
        echo '<div class="wix-mt-10">';
        wixnova_talk_button( isset( $settings['cta_text'] ) ? $settings['cta_text'] : __( 'Book a Call', 'wixnova' ), $contact_url, '', 'lg' );
        echo '</div></div></section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
