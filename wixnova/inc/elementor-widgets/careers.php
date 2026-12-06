<?php
/** Wixnova Careers — headline, beliefs, perks, hiring steps and open roles. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_careers extends Wixnova_Widget_Base {
    public function get_name() { return 'careers'; }
    public function get_title() { return __( 'Wixnova Careers', 'wixnova' ); }
    public function get_keywords() { return array( 'careers', 'jobs', 'hiring', 'perks', 'team' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Careers' );
        $this->add_control( 'line1', array(
            'label' => __( 'Headline line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => "Build work you'll",
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Headline line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'brag about for years.',
        ) );
        $this->add_control( 'intro', array(
            'label' => __( 'Intro', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "We're a small studio of designers, engineers, and storytellers shipping uncommonly good digital products. No layers, no theater — just craft, kindness, and momentum.",
        ) );
        /* v2.0.19: the hero (label + headline + intro) was hard left-aligned
           while every other page hero is centered — now an Alignment
           control, default Center, like Section Heading. The class (not
           a selector) carries it, so the lead block is margin-centred
           too when centered — see .wix-careers-hero in style.css. */
        $this->add_control( 'hero_align', array(
            'label' => __( 'Hero alignment', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left'   => array( 'title' => __( 'Left', 'wixnova' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => __( 'Center', 'wixnova' ), 'icon' => 'eicon-text-align-center' ),
                'right'  => array( 'title' => __( 'Right', 'wixnova' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'default' => 'center',
        ) );
        $this->source_control();
        $this->add_control( 'show_jobs', array(
            'label' => __( 'Show open roles (job CPT)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        /* v2.0.21: beliefs heading controls — the source beliefs section
           has a SectionHead (label + giant two-line heading) and a lead
           paragraph, not the bare "What we believe" h3 the old render
           printed. */
        $this->add_control( 'beliefs_label', array(
            'label' => __( 'Beliefs label', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'What we stand for',
        ) );
        $this->add_control( 'beliefs_line1', array(
            'label' => __( 'Beliefs headline line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Four beliefs',
        ) );
        $this->add_control( 'beliefs_line2', array(
            'label' => __( 'Beliefs headline line 2 (lime)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'behind every project.',
        ) );
        $this->add_control( 'beliefs_lead', array(
            'label' => __( 'Beliefs intro', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "They're not posters on a wall. They're how we hire, how we critique work, and how we treat each other on a hard Tuesday.",
        ) );
        $belief_repeater = new \Elementor\Repeater();
        $belief_repeater->add_control( 'title', array(
            'label' => __( 'Belief', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Taste over trend',
        ) );
        $belief_repeater->add_control( 'desc', array(
            'label' => __( 'Description', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'We chase craft, not algorithms. Every pixel, transition, and line of copy earns its place.',
        ) );
        $this->add_control( 'beliefs', array(
            'label' => __( 'Beliefs (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $belief_repeater->get_controls(),
            'default' => array(
                array( 'title' => 'Taste over trend', 'desc' => 'We chase craft, not algorithms. Every pixel, transition, and line of copy earns its place.' ),
                array( 'title' => 'Care, loudly', 'desc' => "We care about each other, about the work, and about the people who'll use what we build." ),
                array( 'title' => 'Ship, then sharpen', 'desc' => 'Momentum beats perfection. We ship the smallest brilliant thing, then keep refining it.' ),
                array( 'title' => 'Quietly ambitious', 'desc' => 'No big egos, just big standards. We let the work speak for the studio.' ),
            ),
            'title_field' => '{{{ title }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $perk_repeater = new \Elementor\Repeater();
        $perk_repeater->add_control( 'icon', array(
            'label' => __( 'Icon', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'globe' => __( 'Globe', 'wixnova' ),
                'coin' => __( 'Coin', 'wixnova' ),
                'heart' => __( 'Heart', 'wixnova' ),
                'book' => __( 'Book', 'wixnova' ),
                'clock' => __( 'Clock', 'wixnova' ),
                'laptop' => __( 'Laptop', 'wixnova' ),
                'star' => __( 'Star', 'wixnova' ),
            ),
            'default' => 'globe',
        ) );
        $perk_repeater->add_control( 'title', array(
            'label' => __( 'Perk', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Remote first',
        ) );
        $perk_repeater->add_control( 'desc', array(
            'label' => __( 'Description', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Work from anywhere. Quarterly offsites in places worth flying for.',
        ) );
        /* v2.0.20: perks heading controls — the source perks section has a
           SectionHead (label + giant two-line heading), not the bare
           "Perks" h3 the old render printed. */
        $this->add_control( 'perks_label', array(
            'label' => __( 'Perks label', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Life at Wixnova',
        ) );
        $this->add_control( 'perks_line1', array(
            'label' => __( 'Perks headline line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Perks that actually',
        ) );
        $this->add_control( 'perks_line2', array(
            'label' => __( 'Perks headline line 2 (lime)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'move the needle.',
        ) );
        $this->add_control( 'perks', array(
            'label' => __( 'Perks (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $perk_repeater->get_controls(),
            'default' => array(
                array( 'icon' => 'globe', 'title' => 'Remote first', 'desc' => 'Work from anywhere. Quarterly offsites in places worth flying for.' ),
                array( 'icon' => 'coin', 'title' => 'Honest pay', 'desc' => 'Transparent bands, equity in the studio, profit share at year-end.' ),
                array( 'icon' => 'heart', 'title' => 'Full health cover', 'desc' => 'Medical, dental, mental health, and an annual wellness stipend.' ),
                array( 'icon' => 'book', 'title' => 'Learn budget', 'desc' => '$2.5k a year for courses, conferences, books, or that fancy course.' ),
                array( 'icon' => 'clock', 'title' => 'Real time off', 'desc' => 'Unlimited PTO with a 25-day minimum. We actually mean it.' ),
                array( 'icon' => 'laptop', 'title' => 'Home-office stipend', 'desc' => 'Desk, chair, display, the works. Replaceable every 3 years.' ),
            ),
            'title_field' => '{{{ title }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        /* v2.0.21: hiring heading controls — same SectionHead pattern as
           beliefs/perks (label + giant two-line heading + lead). */
        $this->add_control( 'hiring_label', array(
            'label' => __( 'Hiring label', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'How we hire',
        ) );
        $this->add_control( 'hiring_line1', array(
            'label' => __( 'Hiring headline line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Four steps.',
        ) );
        $this->add_control( 'hiring_line2', array(
            'label' => __( 'Hiring headline line 2 (lime)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Two weeks. No theatre.',
        ) );
        $this->add_control( 'hiring_lead', array(
            'label' => __( 'Hiring intro', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Most candidates go from "hello" to "offer" in under fourteen days, and we pay for any take-home work.',
        ) );
        $hiring_repeater = new \Elementor\Repeater();
        $hiring_repeater->add_control( 'title', array(
            'label' => __( 'Step', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Intro chat',
        ) );
        $hiring_repeater->add_control( 'desc', array(
            'label' => __( 'Description', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'A 30-min conversation with the founding team. Mutual curiosity, no trick questions.',
        ) );
        $this->add_control( 'hiring', array(
            'label' => __( 'Hiring steps (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $hiring_repeater->get_controls(),
            'default' => array(
                array( 'title' => 'Intro chat', 'desc' => 'A 30-min conversation with the founding team. Mutual curiosity, no trick questions.' ),
                array( 'title' => 'Craft review', 'desc' => 'We walk through your portfolio or a small paid exercise. Real work, no whiteboards.' ),
                array( 'title' => 'Team hang', 'desc' => 'Meet 3–4 future teammates over a relaxed call. Ask us anything.' ),
                array( 'title' => 'Offer & onboard', 'desc' => 'Decision within a week. A 30-day onboarding plan with a buddy.' ),
            ),
            'title_field' => '{{{ title }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 4 );
        /* v2.0.20: the perks grid has its OWN columns control. It used to
           read the shared `columns` setting through the perks render's
           hardcoded 2-col classes, so it was 2-across at every width.
           Source lays perks out 3-across on desktop (lg:grid-cols-3),
           2 on tablet, 1 on mobile — those are the defaults here. */
        $this->start_controls_section( 'perks_layout_section', array(
            'label' => __( 'Perks layout', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_LAYOUT,
        ) );
        $this->add_responsive_control( 'perk_columns', array(
            'label' => __( 'Perk columns', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
            'desktop_default' => '3',
            'tablet_default'  => '2',
            'mobile_default'  => '1',
        ) );
        $this->end_controls_section();
        /* v2.0.21: beliefs + hiring grids have their OWN columns controls.
           Source: beliefs 4-across on desktop (lg:grid-cols-4), 2 on
           tablet; hiring 4-across from tablet up (md:grid-cols-4). */
        $this->start_controls_section( 'beliefs_layout_section', array(
            'label' => __( 'Beliefs layout', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_LAYOUT,
        ) );
        $this->add_responsive_control( 'belief_columns', array(
            'label' => __( 'Belief columns', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
            'desktop_default' => '4',
            'tablet_default'  => '2',
            'mobile_default'  => '1',
        ) );
        $this->end_controls_section();
        $this->start_controls_section( 'hiring_layout_section', array(
            'label' => __( 'Hiring layout', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_LAYOUT,
        ) );
        $this->add_responsive_control( 'hiring_columns', array(
            'label' => __( 'Hiring columns', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
            'desktop_default' => '4',
            'tablet_default'  => '4',
            'mobile_default'  => '1',
        ) );
        $this->end_controls_section();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = isset( $settings['source'] ) ? $settings['source'] : 'data';
        $careers = wixnova_data_get( 'careers', array() );
        if ( 'data' === $source && $careers ) {
            $line1 = isset( $careers['headline'][0] ) ? $careers['headline'][0] : ( isset( $settings['line1'] ) ? $settings['line1'] : '' );
            $line2 = isset( $careers['headline'][1] ) ? $careers['headline'][1] : ( isset( $settings['line2'] ) ? $settings['line2'] : '' );
            $intro = isset( $careers['intro'] ) ? $careers['intro'] : '';
            $stats = isset( $careers['stats'] ) ? $careers['stats'] : array();
            $beliefs = isset( $careers['beliefs'] ) ? $careers['beliefs'] : array();
            $perks = isset( $careers['perks'] ) ? $careers['perks'] : array();
            $hiring = isset( $careers['hiring'] ) ? $careers['hiring'] : array();
        } else {
            $line1 = isset( $settings['line1'] ) ? $settings['line1'] : '';
            $line2 = isset( $settings['line2'] ) ? $settings['line2'] : '';
            $intro = isset( $settings['intro'] ) ? $settings['intro'] : '';
            $stats = isset( $careers['stats'] ) ? $careers['stats'] : array();
            $beliefs = isset( $settings['beliefs'] ) ? $settings['beliefs'] : array();
            $perks = isset( $settings['perks'] ) ? $settings['perks'] : array();
            $hiring = isset( $settings['hiring'] ) ? $settings['hiring'] : array();
        }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $hero_align = isset( $settings['hero_align'] ) && in_array( $settings['hero_align'], array( 'left', 'center', 'right' ), true ) ? $settings['hero_align'] : 'center';
        echo '<div class="wix-careers-hero wix-' . esc_attr( $hero_align ) . '">';
        $this->render_label( $settings );
        echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $line1 ) . '<br><span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2>';
        if ( '' !== $intro ) {
            echo '<p class="lead wix-mt-6 wix-max-w-192">' . esc_html( $intro ) . '</p>';
        }
        echo '</div>';
        if ( $stats ) {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 4 ) . ' wix-mt-10"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $stats as $s ) {
                $value = isset( $s['text'] ) ? $s['text'] : ( ( isset( $s['value'] ) ? $s['value'] : '' ) . ( isset( $s['suffix'] ) ? $s['suffix'] : '' ) );
                /* v2.0.10: wix-mt-2 — source careers stats: <dt class="mt-2">. */
                echo '<div class="card wix-center"><p class="cond wix-fs-10">' . esc_html( $value ) . '</p><p class="text-ink-3 wix-fs-35 wix-mt-2">' . esc_html( isset( $s['label'] ) ? $s['label'] : '' ) . '</p></div>';
            }
            echo '</div>';
        }
        if ( $beliefs ) {
            /* v2.0.21: source-faithful beliefs — SectionHead (label + giant
               two-line heading) + lead, over a 4-col card grid with big
               lime-700 numbers; the 3rd card is lime, as in the source.
               The old render was a bare h3 over a 2-col grid of
               numberless cards. */
            $beliefs_label = isset( $settings['beliefs_label'] ) ? $settings['beliefs_label'] : 'What we stand for';
            $beliefs_line1 = isset( $settings['beliefs_line1'] ) ? $settings['beliefs_line1'] : 'Four beliefs';
            $beliefs_line2 = isset( $settings['beliefs_line2'] ) ? $settings['beliefs_line2'] : 'behind every project.';
            $beliefs_lead = isset( $settings['beliefs_lead'] ) ? $settings['beliefs_lead'] : "They're not posters on a wall. They're how we hire, how we critique work, and how we treat each other on a hard Tuesday.";
            echo '<div class="wix-mt-16">';
            if ( '' !== $beliefs_label ) {
                echo '<p class="label">' . esc_html( $beliefs_label ) . '</p>';
            }
            echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $beliefs_line1 ) . '<br><span class="text-lime-700">' . esc_html( $beliefs_line2 ) . '</span></h2>';
            if ( '' !== $beliefs_lead ) {
                echo '<p class="lead wix-mt-6 wix-max-w-168">' . esc_html( $beliefs_lead ) . '</p>';
            }
            echo '</div>';
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 4, 2, 1, 'belief_columns' ) . ' wix-mt-16"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $beliefs as $i => $b ) {
                echo '<article class="card card-hover' . ( 2 === $i ? ' bg-lime' : '' ) . '"><span class="cond wix-fs-12 text-lime-700">0' . intval( $i + 1 ) . '</span><h3 class="cond wix-fs-7 wix-mt-3">' . esc_html( isset( $b['title'] ) ? $b['title'] : '' ) . '</h3><p class="text-ink-3 wix-mt-2">' . esc_html( isset( $b['desc'] ) ? $b['desc'] : '' ) . '</p></article>';
            }
            echo '</div>';
        }
        if ( $perks ) {
            /* v2.0.20: source-faithful perks — SectionHead (label + giant
               two-line heading) over a 3-col card grid: icon on top, title
               below, desc below that. The old render put .check-list on a
               flex row, so every perk showed a stray ✓ bubble floating
               beside its icon — the source has no checkmarks on perks at
               all — and the grid was 2 cols at every width. */
            $perks_label = isset( $settings['perks_label'] ) ? $settings['perks_label'] : 'Life at Wixnova';
            $perks_line1 = isset( $settings['perks_line1'] ) ? $settings['perks_line1'] : 'Perks that actually';
            $perks_line2 = isset( $settings['perks_line2'] ) ? $settings['perks_line2'] : 'move the needle.';
            echo '<div class="wix-mt-16">';
            if ( '' !== $perks_label ) {
                echo '<p class="label">' . esc_html( $perks_label ) . '</p>';
            }
            echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $perks_line1 ) . '<br><span class="text-lime-700">' . esc_html( $perks_line2 ) . '</span></h2></div>';
            echo '<ul class="' . $this->wixnova_grid_classes( $settings, 3, 2, 1, 'perk_columns' ) . ' wix-list-none wix-p-0 wix-mt-16"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $perks as $perk ) {
                $icon = isset( $perk['icon'] ) ? $perk['icon'] : 'star';
                echo '<li class="card card-hover"><span class="icon-sticker">' . wixnova_icon_svg( $icon, 26 ) . '</span><h3 class="cond wix-fs-7 wix-mt-6">' . esc_html( isset( $perk['title'] ) ? $perk['title'] : '' ) . '</h3><p class="text-ink-3 wix-mt-2">' . esc_html( isset( $perk['desc'] ) ? $perk['desc'] : '' ) . '</p></li>';
            }
            echo '</ul>';
        }
        if ( $hiring ) {
            /* v2.0.21: source-faithful hiring — SectionHead + lead, over a
               4-col card grid with giant outlined step numbers (the
               theme's .wix-num: lime fill, ink stroke; solid ink on the
               lime 4th card). The old render was a bare h3 over a
               single-column list of flex rows with small numbers. */
            $hiring_label = isset( $settings['hiring_label'] ) ? $settings['hiring_label'] : 'How we hire';
            $hiring_line1 = isset( $settings['hiring_line1'] ) ? $settings['hiring_line1'] : 'Four steps.';
            $hiring_line2 = isset( $settings['hiring_line2'] ) ? $settings['hiring_line2'] : 'Two weeks. No theatre.';
            $hiring_lead = isset( $settings['hiring_lead'] ) ? $settings['hiring_lead'] : 'Most candidates go from "hello" to "offer" in under fourteen days, and we pay for any take-home work.';
            echo '<div class="wix-mt-16">';
            if ( '' !== $hiring_label ) {
                echo '<p class="label">' . esc_html( $hiring_label ) . '</p>';
            }
            echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $hiring_line1 ) . '<br><span class="text-lime-700">' . esc_html( $hiring_line2 ) . '</span></h2>';
            if ( '' !== $hiring_lead ) {
                echo '<p class="lead wix-mt-6 wix-max-w-168">' . esc_html( $hiring_lead ) . '</p>';
            }
            echo '</div>';
            echo '<ol class="' . $this->wixnova_grid_classes( $settings, 4, 4, 1, 'hiring_columns' ) . ' wix-list-none wix-p-0 wix-mt-16"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $hiring as $i => $step ) {
                echo '<li class="card' . ( 3 === $i ? ' bg-lime' : '' ) . '"><span class="cond wix-num">0' . intval( $i + 1 ) . '</span><h3 class="cond wix-fs-7 wix-mt-3">' . esc_html( isset( $step['title'] ) ? $step['title'] : '' ) . '</h3><p class="text-ink-3 wix-mt-2">' . esc_html( isset( $step['desc'] ) ? $step['desc'] : '' ) . '</p></li>';
            }
            echo '</ol>';
        }
        if ( 'yes' === $settings['show_jobs'] ) {
            echo '<h3 class="cond wix-fs-8 wix-mt-16">Open roles</h3>';
            $jobs = get_posts( array( 'post_type' => 'job', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
            if ( $jobs ) {
                echo '<div class="wix-mt-6 wix-d-grid wix-gap-4">';
                foreach ( $jobs as $job ) {
                    /* v2.0.15: structured details on the card — location,
                       type and salary when the role has them — plus the
                       live site's "(Demo content)" mark on seeded roles. */
                    $job_meta = array();
                    $job_location = get_post_meta( $job->ID, '_wixnova_job_location', true );
                    $job_type = get_post_meta( $job->ID, '_wixnova_job_type', true );
                    $job_salary = get_post_meta( $job->ID, '_wixnova_job_salary', true );
                    if ( $job_location ) { $job_meta[] = $job_location; }
                    if ( $job_type ) { $job_meta[] = $job_type; }
                    if ( $job_salary ) { $job_meta[] = $job_salary; }
                    $job_demo = get_post_meta( $job->ID, '_wixnova_job_demo', true );
                    echo '<article class="card wix-d-flex wix-flex-wrap wix-justify-between wix-gap-4 wix-items-center"><div><h4 class="cond wix-fs-6">' . esc_html( $job->post_title ) . ( $job_demo ? ' <span class="sticker" style="--r:2deg">' . esc_html__( 'Demo content', 'wixnova' ) . '</span>' : '' ) . '</h4>';
                    if ( $job_meta ) { echo '<p class="text-ink-3 wix-fs-35 wix-mt-1">' . esc_html( implode( ' · ', $job_meta ) ) . '</p>'; }
                    echo '<p class="text-ink-3 wix-fs-35 wix-mt-1">' . esc_html( wp_trim_words( $job->post_content, 18 ) ) . '</p></div>';
                    wixnova_talk_button( __( 'View role', 'wixnova' ), get_permalink( $job->ID ) );
                    echo '</article>';
                }
                echo '</div>';
            } else {
                $site = wixnova_data_get( 'site', array() );
                $email = isset( $site['email'] ) ? $site['email'] : 'hello@wixnova.com';
                echo '<p class="text-ink-3 wix-mt-6 wix-max-w-168">No open role is listed right now — but we are always happy to hear from exceptional people. Send a general application to <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a> and tell us what you would love to build here.</p>';
            }
        }
        echo '</div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
