<?php
/** Wixnova About Story — headline, intro, story, founder quote, mission/vision/values. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_about_story extends Wixnova_Widget_Base {
    public function get_name() { return 'about_story'; }
    public function get_title() { return __( 'Wixnova About Story', 'wixnova' ); }
    public function get_keywords() { return array( 'about', 'story', 'mission', 'vision', 'values', 'founder' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'About Wixnova' );
        $this->add_control( 'line1', array(
            'label' => __( 'Headline line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => "We don't just build",
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Headline line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'digital — we build growth.',
        ) );
        $this->add_control( 'intro', array(
            'label' => __( 'Intro', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Wixnova is a full-service digital growth partner. Brand, design, development, marketing and automation — one coordinated ecosystem instead of fragmented vendors. Built for serious operators who treat digital as a system, not a side project.',
        ) );
        $this->source_control();
        $this->add_control( 'story', array(
            'label' => __( 'Story paragraphs (blank line between paragraphs)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "Wixnova was founded on a simple observation: most businesses engaging digital agencies end up managing fragments — a designer here, a developer there, a marketer somewhere else. The result is misaligned strategy, inconsistent execution and growth that never reaches its full potential.\n\nWe built Wixnova to solve that problem entirely. By combining branding, design, development, marketing and automation under one coordinated ecosystem, we give businesses a single growth partner with full accountability across every digital function.\n\nEvery service we deliver is designed to create compounding value. The brand we build strengthens the website we develop. The website powers the campaigns we run. The campaigns feed back into the systems we optimise. Nothing operates in isolation.",
        ) );
        $this->add_control( 'founder_quote', array(
            'label' => __( 'Founder quote (**bold** highlights)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'If our clients grow, **we grow.** That is not a tagline — it is the **operating system** of everything we do at Wixnova.',
        ) );
        $this->add_control( 'mission', array(
            'label' => __( 'Mission', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'To help businesses grow through integrated strategy, superior design and performance-driven execution — delivered as one seamless partnership.',
        ) );
        $this->add_control( 'vision', array(
            'label' => __( 'Vision', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'To become the most trusted full-service growth partner for scaling businesses across international markets — known for results, reliability and relentless execution.',
        ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'title', array(
            'label' => __( 'Value', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Growth first',
        ) );
        $repeater->add_control( 'desc', array(
            'label' => __( 'Description', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Every decision answers one question: does this create growth for our client?',
        ) );
        $this->add_control( 'values', array(
            'label' => __( 'Values (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'title' => 'Growth first', 'desc' => 'Every decision answers one question: does this create growth for our client?' ),
                array( 'title' => 'System thinking', 'desc' => 'We build connected systems, not isolated deliverables. Every service compounds on the next.' ),
                array( 'title' => 'Execution quality', 'desc' => 'Strategy without execution is fiction. We are relentless about quality at every stage.' ),
                array( 'title' => 'Long-term partnership', 'desc' => 'We are not a transactional vendor. We invest in every client relationship over time.' ),
                array( 'title' => 'Radical clarity', 'desc' => 'Clear communication, transparent reporting and honest strategy at every stage of the engagement.' ),
                array( 'title' => 'Global standard', 'desc' => 'We hold our work to an international standard regardless of project size or geography.' ),
            ),
            'title_field' => '{{{ title }}}',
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
        $about = wixnova_data_get( 'about', array() );
        if ( 'data' === $source && $about ) {
            $line1 = isset( $about['headline'][0] ) ? $about['headline'][0] : ( isset( $settings['line1'] ) ? $settings['line1'] : '' );
            $line2 = isset( $about['headline'][1] ) ? $about['headline'][1] : ( isset( $settings['line2'] ) ? $settings['line2'] : '' );
            $intro = isset( $about['intro'] ) ? $about['intro'] : '';
            $story = isset( $about['story'] ) ? $about['story'] : array();
            $founder_quote = isset( $about['founderQuote'] ) ? $about['founderQuote'] : '';
            $mission = isset( $about['mission'] ) ? $about['mission'] : '';
            $vision = isset( $about['vision'] ) ? $about['vision'] : '';
            $values = isset( $about['values'] ) ? $about['values'] : array();
        } else {
            $line1 = isset( $settings['line1'] ) ? $settings['line1'] : '';
            $line2 = isset( $settings['line2'] ) ? $settings['line2'] : '';
            $intro = isset( $settings['intro'] ) ? $settings['intro'] : '';
            $story_text = isset( $settings['story'] ) ? $settings['story'] : '';
            $story = preg_split( '/\n\s*\n/', $story_text );
            $founder_quote = isset( $settings['founder_quote'] ) ? $settings['founder_quote'] : '';
            $mission = isset( $settings['mission'] ) ? $settings['mission'] : '';
            $vision = isset( $settings['vision'] ) ? $settings['vision'] : '';
            $values = isset( $settings['values'] ) ? $settings['values'] : array();
        }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2>';
        if ( '' !== $intro ) {
            echo '<p class="lead wix-mt-6 wix-max-w-192">' . esc_html( $intro ) . '</p>';
        }
        if ( $story ) {
            echo '<div class="wix-mt-10 wix-max-w-192">';
            foreach ( $story as $para ) {
                $para = trim( $para );
                if ( '' !== $para ) {
                    echo '<p class="text-ink-3 wix-mb-5 wix-fs-45 wix-lh-17">' . esc_html( $para ) . '</p>';
                }
            }
            echo '</div>';
        }
        if ( '' !== $founder_quote ) {
            echo '<blockquote class="text-statement wix-mt-12 wix-max-w-224">' . wixnova_rich( $founder_quote ) . '</blockquote>';
        }
        if ( '' !== $mission || '' !== $vision ) {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 2 ) . ' wix-mt-12"' . $this->wixnova_stagger_attr( $settings ) . '>';
            if ( '' !== $mission ) {
                echo '<article class="card"><span class="sticker is-lime" style="--r:-4deg">Mission</span><p class="wix-mt-6 wix-font-display wix-fs-5 wix-fw-700 wix-lh-14">' . esc_html( $mission ) . '</p></article>';
            }
            if ( '' !== $vision ) {
                echo '<article class="card"><span class="sticker" style="--r:4deg">Vision</span><p class="wix-mt-6 wix-font-display wix-fs-5 wix-fw-700 wix-lh-14">' . esc_html( $vision ) . '</p></article>';
            }
            echo '</div>';
        }
        if ( $values ) {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . ' wix-mt-8"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $values as $v ) {
                echo '<article class="card"><h3 class="cond wix-fs-7">' . esc_html( isset( $v['title'] ) ? $v['title'] : '' ) . '</h3><p class="text-ink-3 wix-mt-3">' . esc_html( isset( $v['desc'] ) ? $v['desc'] : '' ) . '</p></article>';
            }
            echo '</div>';
        }
        echo '</div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
