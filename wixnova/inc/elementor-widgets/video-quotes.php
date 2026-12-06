<?php
/** Wixnova Video Quotes — short client video testimonials in a grid. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_video_quotes extends Wixnova_Widget_Base {
    public function get_name() { return 'video_quotes'; }
    public function get_title() { return __( 'Wixnova Video Quotes', 'wixnova' ); }
    public function get_keywords() { return array( 'video', 'quotes', 'clients', 'testimonials' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Hear it straight from clients' );
        $this->source_control();
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'quote', array(
            'label' => __( 'Quote', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Wixnova rebuilt our funnel in 6 weeks. Trial signups doubled.',
        ) );
        $repeater->add_control( 'name', array(
            'label' => __( 'Name', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Priya Shah',
        ) );
        $repeater->add_control( 'role', array(
            'label' => __( 'Role', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Founder · Northwind SaaS',
        ) );
        $repeater->add_control( 'len', array(
            'label' => __( 'Length (m:ss)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '0:42',
        ) );
        $this->add_control( 'items', array(
            'label' => __( 'Video quotes (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'quote' => 'Wixnova rebuilt our funnel in 6 weeks. Trial signups doubled.', 'name' => 'Priya Shah', 'role' => 'Founder · Northwind SaaS', 'len' => '0:42' ),
                array( 'quote' => 'Best agency partnership we\'ve had. Ship velocity is unreal.', 'name' => 'Marcus Lee', 'role' => 'Head of Growth · Lumen Labs', 'len' => '1:08' ),
                array( 'quote' => 'Brand feels premium now. CAC dropped 31% in one quarter.', 'name' => 'Elena Rivera', 'role' => 'CMO · Aster Health', 'len' => '0:55' ),
                array( 'quote' => 'They treat our roadmap like their own. Rare and valuable.', 'name' => 'David Okafor', 'role' => 'CEO · Relay Logistics', 'len' => '0:38' ),
                array( 'quote' => 'Design system + dev handoff was flawless. Zero friction.', 'name' => 'Sara Lindqvist', 'role' => 'Product Lead · Mosaic Studio', 'len' => '1:21' ),
                array( 'quote' => 'Investor-grade site in a month. Closed our seed days later.', 'name' => 'Jordan Patel', 'role' => 'Co-founder · Halo Fintech', 'len' => '0:49' ),
            ),
            'title_field' => '{{{ name }}}',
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
            $video = isset( $settings['items'] ) ? $settings['items'] : array();
        } else {
            $video = wixnova_data_get( 'videoQuotes', array() );
        }
        if ( ! $video ) {
            return;
        }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . ' wix-mt-8"' . $this->wixnova_stagger_attr( $settings ) . '>';
        foreach ( $video as $v ) {
            echo '<div class="card"><div class="wix-d-flex wix-justify-between wix-items-center"><span class="tag wix-bg-lime">&bull; ' . esc_html__( 'Verified', 'wixnova' ) . '</span><span class="wix-fs-35 wix-d-inline-flex wix-items-center wix-gap-035 text-ink-3">' . wixnova_icon_svg( 'play', 16 ) . ' ' . esc_html( isset( $v['len'] ) ? $v['len'] : '' ) . '</span></div>';
            echo '<p class="wix-mt-4 wix-font-display wix-fs-5 wix-fw-700 wix-lh-14">&ldquo;' . esc_html( isset( $v['quote'] ) ? $v['quote'] : '' ) . '&rdquo;</p>';
            echo '<p class="wix-mt-5 wix-fs-35"><b>' . esc_html( isset( $v['name'] ) ? $v['name'] : '' ) . '</b> <span class="text-ink-3">&middot; ' . esc_html( isset( $v['role'] ) ? $v['role'] : '' ) . '</span></p></div>';
        }
        echo '</div></div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
