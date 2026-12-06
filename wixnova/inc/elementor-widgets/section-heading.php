<?php
/** Wixnova Section Heading — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_section_heading extends Wixnova_Widget_Base {
    public function get_name() { return 'section_heading'; }
    public function get_title() { return __( 'Wixnova Section Heading', 'wixnova' ); }
    public function get_keywords() { return array( 'heading', 'section', 'title', 'headline' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Capabilities' );
        $this->add_control( 'line1', array(
            'label'   => __( 'Line 1', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( '14 services.', 'wixnova' ),
        ) );
        $this->add_control( 'line2', array(
            'label'   => __( 'Line 2 (lime)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'One engagement.', 'wixnova' ),
        ) );
        $this->add_control( 'lead', array(
            'label'   => __( 'Lead paragraph', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Design, development, marketing and automation under one roof — one senior team, one point of contact.', 'wixnova' ),
            'rows'    => 3,
        ) );
        $this->add_control( 'align', array(
            'label'   => __( 'Alignment', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left'   => array( 'title' => __( 'Left', 'wixnova' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => __( 'Center', 'wixnova' ), 'icon' => 'eicon-text-align-center' ),
                'right'  => array( 'title' => __( 'Right', 'wixnova' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'default'   => 'center',
            'selectors' => array( '{{WRAPPER}} .wixnova-widget' => 'text-align: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        /* v2.0.19: alignment class on the wrapper (default Center) so the
           max-width lead block is margin-centred too when centred. */
        $align = isset( $settings['align'] ) && in_array( $settings['align'], array( 'left', 'center', 'right' ), true ) ? $settings['align'] : 'center';
        echo '<div class="wixnova-widget wix-section-heading wix-' . esc_attr( $align ) . '"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<h2 class="cond text-giant wix-heading wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>';
        echo esc_html( isset( $settings['line1'] ) ? $settings['line1'] : '' );
        if ( ! empty( $settings['line2'] ) ) {
            echo '<br><span class="text-lime-700">' . esc_html( $settings['line2'] ) . '</span>';
        }
        echo '</h2>';
        if ( ! empty( $settings['lead'] ) ) {
            echo '<p class="lead wix-mt-6 wix-max-w-168">' . esc_html( $settings['lead'] ) . '</p>';
        }
        echo '</div>';
    }

    protected function content_template() {
        ?>
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label">{{{ settings.label }}}</p><# } #>
            <h2 class="cond text-giant wix-mt-5">{{{ settings.line1 }}}<# if ( settings.line2 ) { #><br><span class="text-lime-700">{{{ settings.line2 }}}</span><# } #></h2>
            <# if ( settings.lead ) { #><p class="lead wix-mt-6">{{{ settings.lead }}}</p><# } #>
        </div>
        <?php
    }
}
