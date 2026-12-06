<?php
/** Wixnova Work Detail — single work/result post (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_work_detail extends Wixnova_Widget_Base {
    public function get_name() { return 'work_detail'; }
    public function get_title() { return __( 'Wixnova Work Detail', 'wixnova' ); }
    public function get_keywords() { return array( 'work', 'result', 'case', 'study', 'single' ); }

    protected function register_controls() {
        $options = array( 'current' => __( 'Current work post', 'wixnova' ) );
        foreach ( wixnova_data_get( 'results', array() ) as $r ) {
            $options[ sanitize_title( $r['client'] ) ] = $r['client'];
        }
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'work_id', array(
            'label'   => __( 'Work / result', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => $options,
            'default' => 'current',
        ) );
        $this->label_control( 'Client results' );
        $this->add_control( 'cta_text', array(
            'label'   => __( 'CTA button text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Get results like this', 'wixnova' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ) );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $work_id = isset( $settings['work_id'] ) ? $settings['work_id'] : 'current';
        $work = null;
        if ( 'current' === $work_id ) {
            $post = get_post();
            if ( $post && 'work' === $post->post_type ) {
                $work = array(
                    'client'   => $post->post_title,
                    'service'  => get_post_meta( $post->ID, '_wixnova_service', true ),
                    'metric'   => get_post_meta( $post->ID, '_wixnova_metric', true ),
                    'headline' => get_post_meta( $post->ID, '_wixnova_headline', true ),
                    'person'   => get_post_meta( $post->ID, '_wixnova_person', true ),
                    'quote'    => $post->post_content,
                );
            }
        }
        if ( ! $work ) {
            foreach ( wixnova_get_results() as $r ) {
                if ( sanitize_title( $r['client'] ) === $work_id ) { $work = $r; break; }
            }
        }
        if ( ! $work ) {
            $all = wixnova_get_results();
            $work = isset( $all[0] ) ? $all[0] : null;
        }
        if ( ! $work ) { return; }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="page-hero"><div class="container wix-relative wix-center">';
        $this->render_label( $settings );
        if ( ! empty( $work['service'] ) ) {
            echo '<p class="wix-mt-4 wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( $work['service'] ) . '</p>';
        }
        echo '<h1 class="cond text-mega wix-mt-4"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $work['client'] ) . '</h1>';
        if ( ! empty( $work['metric'] ) ) {
            echo '<p class="wix-mt-8"><span class="sticker is-lime" style="--r:-3deg">' . esc_html( $work['metric'] ) . '</span></p>';
        }
        if ( ! empty( $work['headline'] ) ) {
            echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">' . esc_html( $work['headline'] ) . '</p>';
        }
        echo '</div></section>';
        echo '<section class="section"><div class="container wix-max-w-820"><div class="card">';
        if ( ! empty( $work['quote'] ) ) {
            echo '<blockquote class="wix-font-display wix-fs-6 wix-fw-700 wix-lh-14">&ldquo;' . esc_html( $work['quote'] ) . '&rdquo;</blockquote>';
        }
        if ( ! empty( $work['person'] ) ) {
            echo '<p class="text-ink-3 wix-mt-4">&mdash; ' . esc_html( $work['person'] ) . '</p>';
        }
        echo '<div class="wix-mt-8 wix-d-flex wix-gap-3 wix-flex-wrap">';
        wixnova_talk_button( isset( $settings['cta_text'] ) ? $settings['cta_text'] : __( 'Get results like this', 'wixnova' ), home_url( '/contact/' ) );
        echo '<a class="btn-line" href="' . esc_url( home_url( '/work/' ) ) . '">' . esc_html__( 'All results', 'wixnova' ) . '</a></div>';
        echo '</div></div></section></div>';
    }

    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
