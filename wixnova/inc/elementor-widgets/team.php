<?php
/** Wixnova Team — team member cards with avatar initials and contact tags. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_team extends Wixnova_Widget_Base {
    public function get_name() { return 'team'; }
    public function get_title() { return __( 'Wixnova Team', 'wixnova' ); }
    public function get_keywords() { return array( 'team', 'people', 'about', 'founders' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'The team' );
        $this->add_control( 'line1', array(
            'label' => __( 'Heading line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Meet the',
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Heading line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'team.',
        ) );
        $this->source_control( __( 'Team members (CPT)', 'wixnova' ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'name', array(
            'label' => __( 'Name', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Sarwar Kamal',
        ) );
        $repeater->add_control( 'role', array(
            'label' => __( 'Role', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Founder & Owner',
        ) );
        $repeater->add_control( 'bio', array(
            'label' => __( 'Bio', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'The visionary behind Wixnova.',
        ) );
        $repeater->add_control( 'email', array(
            'label' => __( 'Email', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'sarwar@wixnova.com',
        ) );
        $repeater->add_control( 'linkedin', array(
            'label' => __( 'LinkedIn URL', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => '' ),
        ) );
        $this->add_control( 'items', array(
            'label' => __( 'Team (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'name' => 'Sarwar Kamal', 'role' => 'Founder & Owner', 'bio' => 'The visionary behind Wixnova. Built this agency from the ground up on one belief — every business deserves a digital presence that actually drives growth.', 'email' => 'sarwar@wixnova.com', 'linkedin' => array( 'url' => '' ) ),
                array( 'name' => 'Abdullah Al Mamun', 'role' => 'Chief Executive Officer | Co-Founder', 'bio' => 'Drives the operational engine of Wixnova. Bridges the gap between client goals and team execution, turning ambitious plans into measurable outcomes.', 'email' => 'mamun@wixnova.com', 'linkedin' => array( 'url' => 'https://www.linkedin.com/in/itsreallyabdullah/' ) ),
                array( 'name' => 'Swapan', 'role' => 'Managing Director | Co-Founder', 'bio' => 'The operational backbone of Wixnova\'s day-to-day. Oversees project delivery so every campaign, build, and creative output crosses the finish line above expectation.', 'email' => '', 'linkedin' => array( 'url' => '' ) ),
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
            $team = isset( $settings['items'] ) ? $settings['items'] : array();
        } elseif ( 'cpt' === $source ) {
            $team = wixnova_get_team();
        } else {
            $team = wixnova_data_get( 'team', array() );
        }
        if ( ! $team ) {
            return;
        }
        $line1 = isset( $settings['line1'] ) ? $settings['line1'] : 'Meet the';
        $line2 = isset( $settings['line2'] ) ? $settings['line2'] : 'team.';
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2>';
        echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . ' wix-mt-12"' . $this->wixnova_stagger_attr( $settings ) . '>';
        foreach ( $team as $i => $m ) {
            $name = isset( $m['name'] ) ? $m['name'] : '';
            $email = isset( $m['email'] ) ? $m['email'] : '';
            $linkedin = isset( $m['linkedin'] ) ? $m['linkedin'] : '';
            if ( is_array( $linkedin ) ) {
                $linkedin = isset( $linkedin['url'] ) ? $linkedin['url'] : '';
            }
            $sw = wixnova_swatch( $i );
            echo '<article class="card"><span class="avatar wix-avatar-lg" style="--wix-bg:' . esc_attr( $sw['c'] ) . '">' . esc_html( wixnova_initials( $name ) ) . '</span>';
            echo '<h3 class="cond wix-fs-8 wix-mt-5">' . esc_html( $name ) . '</h3>';
            echo '<p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( isset( $m['role'] ) ? $m['role'] : '' ) . '</p>';
            echo '<p class="text-ink-3 wix-mt-3">' . esc_html( isset( $m['bio'] ) ? $m['bio'] : '' ) . '</p>';
            if ( '' !== $email || '' !== $linkedin ) {
                echo '<p class="wix-mt-6 wix-d-flex wix-flex-wrap wix-gap-2">';
                if ( '' !== $email ) {
                    echo '<a class="tag" href="mailto:' . esc_attr( $email ) . '">Email</a>';
                }
                if ( '' !== $linkedin ) {
                    echo '<a class="tag" href="' . esc_url( $linkedin ) . '" target="_blank" rel="noopener noreferrer">LinkedIn</a>';
                }
                echo '</p>';
            }
            echo '</article>';
        }
        echo '</div></div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
