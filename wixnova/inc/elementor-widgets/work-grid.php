<?php
/** Wixnova Work Grid — results with filters and an optional case-feature layout. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_work_grid extends Wixnova_Widget_Base {
    public function get_name() { return 'work_grid'; }
    public function get_title() { return __( 'Wixnova Work Grid', 'wixnova' ); }
    public function get_keywords() { return array( 'work', 'results', 'portfolio', 'filter', 'case study' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Results' );
        $this->sticker_controls( '9 case studies' );
        $this->source_control( __( 'Work posts (CPT)', 'wixnova' ) );
        $this->add_control( 'layout', array(
            'label' => __( 'Layout', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'grid' => __( 'Grid', 'wixnova' ),
                'case-feature' => __( 'Case feature (large first result)', 'wixnova' ),
            ),
            'default' => 'grid',
        ) );
        $this->add_control( 'show_filters', array(
            'label' => __( 'Show filters', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $this->add_control( 'count', array(
            'label' => __( 'How many results', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'min' => 1,
            'max' => 9,
            'default' => 9,
        ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'client', array(
            'label' => __( 'Client', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'CloudBase',
        ) );
        $repeater->add_control( 'service', array(
            'label' => __( 'Service', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Product UI/UX Redesign',
        ) );
        $repeater->add_control( 'metric', array(
            'label' => __( 'Metric', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '',
        ) );
        $repeater->add_control( 'headline', array(
            'label' => __( 'Headline', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'A clearer onboarding flow and a modern interface for a SaaS product, designed in Figma and handed off to developers.',
        ) );
        $repeater->add_control( 'person', array(
            'label' => __( 'Person', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '',
        ) );
        $this->add_control( 'items', array(
            'label' => __( 'Results (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'client' => 'CloudBase', 'service' => 'Product UI/UX Redesign', 'metric' => '', 'headline' => 'A clearer onboarding flow and a modern interface for a SaaS product, designed in Figma and handed off to developers.', 'person' => '' ),
                array( 'client' => 'Lumen Health', 'service' => 'Lead Generation Campaign', 'metric' => '', 'headline' => 'A Meta ads funnel and landing page system that brought steady, qualified enquiries to a local clinic.', 'person' => '' ),
                array( 'client' => 'AINC', 'service' => 'Brand Identity & Visual System', 'metric' => '', 'headline' => 'A complete visual identity system for an AI strategy collective: technologically credible, deeply human and built to scale from a favicon to a building façade.', 'person' => '' ),
            ),
            'title_field' => '{{{ client }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 3 );
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render_result_card( $r, $i ) {
        $cats = isset( $r['cats'] ) ? $r['cats'] : array();
        if ( ! is_array( $cats ) || ! $cats ) {
            $cats = array( sanitize_title( isset( $r['service'] ) ? $r['service'] : 'web' ) );
        }
        $url = isset( $r['url'] ) ? $r['url'] : '';
        $metric = isset( $r['metric'] ) ? $r['metric'] : '';
        $client = isset( $r['client'] ) ? $r['client'] : '';
        $service = isset( $r['service'] ) ? $r['service'] : '';
        $headline = isset( $r['headline'] ) ? $r['headline'] : '';
        $person = isset( $r['person'] ) ? $r['person'] : '';
        echo '<article class="group" data-filter-item data-category="' . esc_attr( implode( ' ', $cats ) ) . '">';
        echo '<div class="wix-relative">';
        wixnova_shot( $i );
        if ( '' !== $metric ) {
            echo '<span class="sticker is-line wix-sticker-abs wix-sticker-sm" style="--r:-4deg">' . esc_html( $metric ) . '</span>';
        }
        echo '</div>';
        if ( '' !== $url ) {
            /* v2.0.10: wix-lh-1 — source work titles are text-3xl leading-none. */
            echo '<h3 class="cond wix-fs-7 wix-lh-1 wix-mt-5"><a href="' . esc_url( $url ) . '">' . esc_html( $client ) . '</a></h3>';
        } else {
            echo '<h3 class="cond wix-fs-7 wix-lh-1 wix-mt-5">' . esc_html( $client ) . '</h3>';
        }
        /* v2.0.10: wix-mt-1 — source service line is mt-1 under the title. */
        echo '<p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700 wix-mt-1">' . esc_html( $service ) . '</p>';
        echo '<p class="text-ink-3 wix-mt-2">' . esc_html( $headline ) . '</p>';
        if ( '' !== $person ) {
            echo '<p class="wix-mt-2 wix-fs-35 text-ink-3">' . esc_html( $person ) . '</p>';
        }
        echo '</article>';
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = isset( $settings['source'] ) ? $settings['source'] : 'data';
        if ( 'manual' === $source ) {
            $items = isset( $settings['items'] ) ? $settings['items'] : array();
        } elseif ( 'cpt' === $source ) {
            $items = wixnova_get_results();
        } else {
            $items = wixnova_data_get( 'results', array() );
        }
        $count = isset( $settings['count'] ) ? intval( $settings['count'] ) : 9;
        if ( $count > 0 ) {
            $items = array_slice( $items, 0, $count );
        }
        $filters = wixnova_data_get( 'resultFilters', array() );
        $layout = isset( $settings['layout'] ) ? $settings['layout'] : 'grid';
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . ' data-filter-group>';
        $this->render_label( $settings );
        $this->render_sticker( $settings );
        if ( 'yes' === $settings['show_filters'] && $filters ) {
            echo '<div class="wix-d-flex wix-flex-wrap wix-gap-2 wix-mt-6 wix-mb-8">';
            foreach ( $filters as $f ) {
                echo '<button type="button" class="chip" aria-pressed="' . ( 'all' === $f['id'] ? 'true' : 'false' ) . '" data-filter="' . esc_attr( $f['id'] ) . '">' . esc_html( $f['label'] ) . '</button>';
            }
            echo '</div>';
            echo '<p class="text-ink-3 wix-fs-35 wix-mb-6" data-filter-count>' . count( $items ) . ' results</p>';
        }
        if ( 'case-feature' === $layout && count( $items ) > 0 ) {
            $first = $items[0];
            $rest = array_slice( $items, 1 );
            echo '<article class="card wix-mb-8 wix-p-6" data-filter-item data-category="' . esc_attr( implode( ' ', isset( $first['cats'] ) ? $first['cats'] : array( 'web' ) ) ) . '">';
            echo '<div class="wix-relative">';
            wixnova_shot( 0 );
            if ( ! empty( $first['metric'] ) ) {
                echo '<span class="sticker is-lime wix-sticker-abs" style="--r:-4deg">' . esc_html( $first['metric'] ) . '</span>';
            }
            echo '</div>';
            echo '<h3 class="cond wix-fs-10 wix-mt-6">' . esc_html( isset( $first['client'] ) ? $first['client'] : '' ) . '</h3>';
            echo '<p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700 wix-mt-1">' . esc_html( isset( $first['service'] ) ? $first['service'] : '' ) . '</p>';
            echo '<p class="lead wix-mt-3">' . esc_html( isset( $first['headline'] ) ? $first['headline'] : '' ) . '</p>';
            if ( ! empty( $first['person'] ) ) {
                echo '<p class="wix-mt-2 wix-fs-35 text-ink-3">' . esc_html( $first['person'] ) . '</p>';
            }
            echo '</article>';
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . '"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $rest as $i => $r ) {
                $this->render_result_card( $r, $i + 1 );
            }
            echo '</div>';
        } else {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . '"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $items as $i => $r ) {
                $this->render_result_card( $r, $i );
            }
            echo '</div>';
        }
        echo '</div>';
    }
    protected function content_template() {
        $this->wixnova_preview_template();
    }
}
