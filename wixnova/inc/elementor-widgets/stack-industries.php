<?php
/** Wixnova Stack & Industries — tools we live in + industries we innovate across. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_stack_industries extends Wixnova_Widget_Base {
    public function get_name() { return 'stack_industries'; }
    public function get_title() { return __( 'Wixnova Stack & Industries', 'wixnova' ); }
    public function get_keywords() { return array( 'stack', 'tools', 'industries', 'technologies' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Tools & industries' );
        $this->add_control( 'stack_title', array(
            'label' => __( 'Stack heading', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Tools we live in.',
        ) );
        $this->add_control( 'industries_title', array(
            'label' => __( 'Industries heading', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Innovating across 12+ industries',
        ) );
        $this->source_control();
        $stack_repeater = new \Elementor\Repeater();
        $stack_repeater->add_control( 'name', array(
            'label' => __( 'Tool', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Figma',
        ) );
        $this->add_control( 'stack_items', array(
            'label' => __( 'Stack (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $stack_repeater->get_controls(),
            'default' => array(
                array( 'name' => 'Figma' ), array( 'name' => 'Framer' ), array( 'name' => 'Webflow' ),
                array( 'name' => 'WordPress' ), array( 'name' => 'Shopify' ), array( 'name' => 'React' ),
                array( 'name' => 'Next.js' ), array( 'name' => 'TypeScript' ), array( 'name' => 'Tailwind' ),
                array( 'name' => 'Node.js' ), array( 'name' => 'Supabase' ), array( 'name' => 'Vercel' ),
                array( 'name' => 'Google Ads' ), array( 'name' => 'Meta' ), array( 'name' => 'HubSpot' ),
                array( 'name' => 'Notion' ), array( 'name' => 'Slack' ), array( 'name' => 'After Effects' ),
            ),
            'title_field' => '{{{ name }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $ind_repeater = new \Elementor\Repeater();
        $ind_repeater->add_control( 'name', array(
            'label' => __( 'Industry', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'SaaS',
        ) );
        $this->add_control( 'industry_items', array(
            'label' => __( 'Industries (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $ind_repeater->get_controls(),
            'default' => array(
                array( 'name' => 'SaaS' ), array( 'name' => 'E-commerce' ), array( 'name' => 'Real estate' ),
                array( 'name' => 'Healthcare' ), array( 'name' => 'Education' ), array( 'name' => 'Fitness' ),
                array( 'name' => 'Legal' ), array( 'name' => 'Finance' ), array( 'name' => 'B2B services' ),
                array( 'name' => 'Growth-stage startups' ),
            ),
            'title_field' => '{{{ name }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 2 );
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = isset( $settings['source'] ) ? $settings['source'] : 'data';
        if ( 'manual' === $source ) {
            $stack = isset( $settings['stack_items'] ) ? $settings['stack_items'] : array();
            $industries = isset( $settings['industry_items'] ) ? $settings['industry_items'] : array();
        } else {
            $stack = wixnova_data_get( 'stack', array() );
            $industries = wixnova_data_get( 'industries', array() );
        }
        $stack_title = isset( $settings['stack_title'] ) ? $settings['stack_title'] : 'Tools we live in.';
        $industries_title = isset( $settings['industries_title'] ) ? $settings['industries_title'] : 'Innovating across 12+ industries';
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<div class="' . $this->wixnova_grid_classes( $settings, 2 ) . ' wix-mt-8"' . $this->wixnova_stagger_attr( $settings ) . '>';
        echo '<div><h3 class="cond wix-fs-8">' . esc_html( $stack_title ) . '</h3><p class="wix-mt-5 wix-d-flex wix-flex-wrap wix-gap-2">';
        foreach ( $stack as $tool ) {
            $name = is_array( $tool ) ? ( isset( $tool['name'] ) ? $tool['name'] : '' ) : $tool;
            echo '<span class="pill">' . esc_html( $name ) . '</span>';
        }
        echo '</p></div>';
        echo '<div><h3 class="cond wix-fs-8">' . esc_html( $industries_title ) . '</h3><p class="wix-mt-5 wix-d-flex wix-flex-wrap wix-gap-3">';
        foreach ( $industries as $i => $ind ) {
            $name = is_array( $ind ) ? ( isset( $ind['name'] ) ? $ind['name'] : '' ) : $ind;
            $deg = ( $i % 2 ) ? 4 : -4;
            echo '<span class="sticker is-line" style="--r:' . intval( $deg ) . 'deg">' . esc_html( $name ) . '</span>';
        }
        echo '</p></div>';
        echo '</div></div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
