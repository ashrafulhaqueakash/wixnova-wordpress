<?php
/** Wixnova Label / Sticker — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_label_sticker extends Wixnova_Widget_Base {
    public function get_name() { return 'label_sticker'; }
    public function get_title() { return __( 'Wixnova Label / Sticker', 'wixnova' ); }
    public function get_keywords() { return array( 'label', 'sticker', 'pill' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Wixnova' );
        $this->sticker_controls( 'Design without limits.' );
        $this->add_control( 'text', array(
            'label'   => __( 'Text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Design without limits.', 'wixnova' ),
            'rows'    => 3,
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        $this->render_sticker( $settings );
        if ( ! empty( $settings['text'] ) ) {
            /* v2.0.10: explicit gap — the reset zeroes the <p>'s old 1em top
               margin, which used to separate the big text from the sticker. */
            echo '<p class="cond text-big wix-mt-6">' . esc_html( $settings['text'] ) . '</p>';
        }
        echo '</div>';
    }

    protected function content_template() {
        ?>
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label wix-mb-4">{{{ settings.label }}}</p><# } #>
            <# if ( settings.sticker ) { #><span class="sticker">{{{ settings.sticker }}}</span><# } #>
            <# if ( settings.text ) { #><p class="cond text-big wix-mt-6">{{{ settings.text }}}</p><# } #>
        </div>
        <?php
    }
}
