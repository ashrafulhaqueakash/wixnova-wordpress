<?php
/** Wixnova FAQ Chat — chat-style details/summary accordion from a FAQ set or manual items. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_faq_chat extends Wixnova_Widget_Base {
    public function get_name() { return 'faq_chat'; }
    public function get_title() { return __( 'Wixnova FAQ Chat', 'wixnova' ); }
    public function get_keywords() { return array( 'faq', 'questions', 'chat', 'accordion' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'FAQ' );
        $this->add_control( 'line1', array(
            'label' => __( 'Heading line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Got any',
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Heading line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'questions?',
        ) );
        $this->add_control( 'intro', array(
            'label' => __( 'Intro text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Straight answers to the things every smart buyer wants to know. Can’t find yours? We’ll reply within a few hours.',
        ) );
        $this->add_control( 'set', array(
            'label' => __( 'FAQ set', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'general' => __( 'General (8)', 'wixnova' ),
                'services' => __( 'Services (5)', 'wixnova' ),
                'contact' => __( 'Contact (4)', 'wixnova' ),
                'manual' => __( 'Manual (repeater below)', 'wixnova' ),
            ),
            'default' => 'general',
        ) );
        $this->add_control( 'first_open', array(
            'label' => __( 'First question open', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Open', 'wixnova' ),
            'label_off' => __( 'Closed', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'q', array(
            'label' => __( 'Question', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Is there a minimum contract length?',
        ) );
        $repeater->add_control( 'a', array(
            'label' => __( 'Answer', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'No. Every plan is month-to-month with no lock-in and no cancellation penalties. Upgrade, pause, or cancel any time.',
        ) );
        $this->add_control( 'items', array(
            'label' => __( 'Questions (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'q' => 'Is there a minimum contract length?', 'a' => 'No. Every plan is month-to-month with no lock-in and no cancellation penalties. Upgrade, pause, or cancel any time. We earn your business every month through results.' ),
                array( 'q' => 'How quickly can you actually get started?', 'a' => 'Once you select a plan we kick off onboarding within 48 hours: dedicated point of contact assigned, current digital state audited, and a 30/60/90-day roadmap delivered. Active work begins in the same week.' ),
                array( 'q' => 'What makes Wixnova different from other agencies?', 'a' => 'Three things: scope, accountability, and speed. Most agencies specialize in one area and outsource the rest. Wixnova handles everything in-house — design, development, SEO, paid ads, content, and automation — under one subscription with a single point of contact.' ),
            ),
            'title_field' => '{{{ q }}}',
            'condition' => array( 'set' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $set = isset( $settings['set'] ) ? $settings['set'] : 'general';
        if ( 'manual' === $set ) {
            $items = isset( $settings['items'] ) ? $settings['items'] : array();
        } else {
            $faq = wixnova_data_get( 'faq', array() );
            $items = isset( $faq[ $set ] ) ? $faq[ $set ] : ( isset( $faq['general'] ) ? $faq['general'] : array() );
        }
        if ( ! $items ) {
            return;
        }
        $label = isset( $settings['label'] ) ? $settings['label'] : 'FAQ';
        $line1 = isset( $settings['line1'] ) ? $settings['line1'] : 'Got any';
        $line2 = isset( $settings['line2'] ) ? $settings['line2'] : 'questions?';
        $first_open = ( 'yes' === $settings['first_open'] );
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><div class="' . $this->wixnova_grid_classes( $settings, 2 ) . ' wix-split-14">';
        /* v2.0.13: the left column animates like the PHP fallback
           (wixnova_faq_section) always did — label/intro reveal, heading
           splits. The widget had no data attributes here, so the FAQ
           heading just sat static while every other section animated. */
        echo '<div><p class="label wix-mb-4" data-reveal>' . esc_html( $label ) . '</p><h2 class="cond text-giant wix-mt-5" data-split>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2>';
        if ( ! empty( $settings['intro'] ) ) {
            echo '<p class="wix-mt-5 wix-max-w-88 text-ink-3" data-reveal>' . esc_html( $settings['intro'] ) . '</p>';
        }
        echo '</div>';
        echo '<div data-faq>';
        foreach ( $items as $i => $qa ) {
            $open = ( $first_open && 0 === $i ) ? ' open' : '';
            /* v2.0.13: rotating plus chevron — animations.js rotates it
               45deg (plus becomes ×) when the item opens. */
            echo '<details class="chat wix-mb-4"' . $open . '><summary>' . esc_html( isset( $qa['q'] ) ? $qa['q'] : '' ) . '<span class="faq-chev" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="answer"><p class="bubble">' . esc_html( isset( $qa['a'] ) ? $qa['a'] : '' ) . '</p><span class="avatar" aria-hidden="true">W</span></div></details>';
        }
        echo '</div></div></div>';
    }
    protected function content_template() {
        echo <<<EOT
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label wix-mb-4">{{{ settings.label }}}</p><# } #>
            <h2 class="cond wix-fs-10 wix-mt-5">{{{ settings.line1 }}} <span class="text-lime-700">{{{ settings.line2 }}}</span></h2>
            <# if ( settings.intro ) { #><p class="text-ink-3 wix-mt-5">{{{ settings.intro }}}</p><# } #>
            <div class="wix-mt-6">
                <# _.each( settings.items, function( item ) { #>
                    <details class="chat wix-mb-4"><summary>{{{ item.q }}}<span class="faq-chev" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="answer"><p class="bubble">{{{ item.a }}}</p></div></details>
                <# }); #>
                <# if ( ! settings.items || ! settings.items.length ) { #>
                    <p class="text-ink-3">Questions load from the "{{{ settings.set }}}" FAQ set on the live page (General 8, Services 5, Contact 4).</p>
                <# } #>
            </div>
        </div>
EOT;
    }
}
