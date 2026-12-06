<?php
/** Wixnova Services Grid — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_services_grid extends Wixnova_Widget_Base {
    public function get_name() { return 'services_grid'; }
    public function get_title() { return __( 'Wixnova Services Grid', 'wixnova' ); }
    public function get_keywords() { return array( 'services', 'grid', 'capabilities' ); }

    protected function icon_options() {
        return array(
            'pen' => __( 'Pen (UI/UX)', 'wixnova' ), 'code' => __( 'Code', 'wixnova' ),
            'play' => __( 'Play (Motion)', 'wixnova' ), 'layers' => __( 'Layers', 'wixnova' ),
            'chat' => __( 'Chat', 'wixnova' ), 'star' => __( 'Star', 'wixnova' ),
            'trend' => __( 'Trend', 'wixnova' ), 'users' => __( 'Users', 'wixnova' ),
            'search' => __( 'Search', 'wixnova' ), 'target' => __( 'Target', 'wixnova' ),
            'coin' => __( 'Coin', 'wixnova' ), 'rocket' => __( 'Rocket', 'wixnova' ),
            'clock' => __( 'Clock', 'wixnova' ), 'shield' => __( 'Shield', 'wixnova' ),
        );
    }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->label_control( 'Capabilities' );
        $this->source_control( __( 'Services (CPT posts)', 'wixnova' ) );
        $this->add_control( 'layout', array(
            'label'   => __( 'Layout', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'grid' => __( 'Grid cards', 'wixnova' ),
                'list' => __( 'Numbered list', 'wixnova' ),
            ),
            'default' => 'grid',
        ) );
        $items = new \Elementor\Repeater();
        $items->add_control( 'name', array(
            'label'   => __( 'Service name', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'UI/UX Design', 'wixnova' ),
        ) );
        $items->add_control( 'cat', array(
            'label'   => __( 'Category', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Design', 'wixnova' ),
        ) );
        $items->add_control( 'icon', array(
            'label'   => __( 'Icon', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => $this->icon_options(),
            'default' => 'pen',
        ) );
        $items->add_control( 'pill', array(
            'label'   => __( 'Pill text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Research, flows and high-fidelity UI for web, mobile and apps.', 'wixnova' ),
        ) );
        $items->add_control( 'bullets', array(
            'label'   => __( 'Bullets (one per line)', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( "User research, journey mapping, and behavioral analysis\nWireframes, user flows, and interactive prototypes", 'wixnova' ),
            'rows'    => 4,
        ) );
        $defaults = array();
        foreach ( wixnova_get_services() as $s ) {
            $defaults[] = array(
                'name'    => $s['name'],
                'cat'     => isset( $s['cat'] ) ? $s['cat'] : '',
                'icon'    => isset( $s['icon'] ) ? $s['icon'] : 'star',
                'pill'    => isset( $s['pill'] ) ? $s['pill'] : '',
                'bullets' => isset( $s['bullets'] ) ? implode( "\n", $s['bullets'] ) : '',
            );
        }
        $this->add_control( 'services_list', array(
            'label'       => __( 'Manual services', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $items->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $defaults,
            'title_field' => '{{{ name }}}',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 3 );
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }

    protected function resolve_services_items( $settings ) {
        $items = array();
        if ( 'manual' === $settings['source'] ) {
            foreach ( isset( $settings['services_list'] ) ? $settings['services_list'] : array() as $item ) {
                $bullets = isset( $item['bullets'] ) ? $item['bullets'] : '';
                $items[] = array(
                    'name'    => isset( $item['name'] ) ? $item['name'] : '',
                    'cat'     => isset( $item['cat'] ) ? $item['cat'] : '',
                    'icon'    => isset( $item['icon'] ) ? $item['icon'] : 'star',
                    'pill'    => isset( $item['pill'] ) ? $item['pill'] : '',
                    'bullets' => array_filter( array_map( 'trim', explode( "\n", (string) $bullets ) ) ),
                    'url'     => home_url( '/services/' ),
                );
            }
        } else {
            foreach ( wixnova_get_services() as $s ) {
                $items[] = array(
                    'name'    => $s['name'],
                    'cat'     => isset( $s['cat'] ) ? $s['cat'] : '',
                    'icon'    => isset( $s['icon'] ) ? $s['icon'] : 'star',
                    'pill'    => isset( $s['pill'] ) ? $s['pill'] : '',
                    'bullets' => isset( $s['bullets'] ) ? $s['bullets'] : array(),
                    'url'     => isset( $s['url'] ) ? $s['url'] : home_url( '/services/#' . sanitize_title( $s['id'] ) ),
                );
            }
        }
        return $items;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $items = $this->resolve_services_items( $settings );
        if ( ! $items ) { return; }
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        if ( 'list' === $settings['layout'] ) {
            echo '<ol class="wix-mt-8 wix-list-none wix-p-0"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $items as $i => $s ) {
                echo '<li class="card card-hover wix-mb-6 wix-d-flex wix-gap-6 wix-items-start">';
                echo '<span class="cond wix-fs-12 wix-c-lime700">0' . ( $i + 1 ) . '</span>';
                echo '<div><span class="icon-sticker">' . wixnova_icon_svg( $s['icon'] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG helper.
                echo '<p class="wix-mt-4 wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( $s['cat'] ) . '</p>';
                echo '<h3 class="cond wix-fs-8 wix-mt-1"><a href="' . esc_url( $s['url'] ) . '" class="wix-no-underline wix-c-inherit">' . esc_html( $s['name'] ) . '</a></h3>';
                echo '<p class="text-ink-3 wix-mt-2">' . esc_html( $s['pill'] ) . '</p>';
                if ( $s['bullets'] ) {
                    echo '<ul class="check-list wix-mt-4">';
                    foreach ( $s['bullets'] as $b ) { echo '<li class="wix-mb-2">' . esc_html( $b ) . '</li>'; }
                    echo '</ul>';
                }
                echo '</div></li>';
            }
            echo '</ol>';
        } else {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . ' wix-mt-8"' . $this->wixnova_stagger_attr( $settings ) . '>';
            foreach ( $items as $s ) {
                echo '<article class="card card-hover wix-d-flex wix-flex-col">';
                echo '<span class="icon-sticker">' . wixnova_icon_svg( $s['icon'] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG helper.
                echo '<p class="wix-mt-6 wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html( $s['cat'] ) . '</p>';
                echo '<h3 class="cond wix-fs-8 wix-mt-1"><a href="' . esc_url( $s['url'] ) . '" class="wix-no-underline wix-c-inherit">' . esc_html( $s['name'] ) . '</a></h3>';
                echo '<p class="text-ink-3 wix-mt-3">' . esc_html( $s['pill'] ) . '</p>';
                if ( $s['bullets'] ) {
                    echo '<ul class="check-list wix-mt-5">';
                    foreach ( $s['bullets'] as $b ) { echo '<li class="wix-mb-2">' . esc_html( $b ) . '</li>'; }
                    echo '</ul>';
                }
                echo '</article>';
            }
            echo '</div>';
        }
        echo '</div>';
    }

    protected function content_template() {
        ?>
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label">{{{ settings.label }}}</p><# } #>
            <# if ( settings.services_list && settings.services_list.length ) { #>
                <div class="wix-grid wix-cols-3 wix-mt-8">
                <# _.each( settings.services_list, function( s ) { #>
                    <article class="card"><h3 class="cond wix-fs-6">{{{ s.name }}}</h3><p class="text-ink-3 wix-mt-3">{{{ s.pill }}}</p></article>
                <# } ); #>
                </div>
            <# } else { #>
                <p class="lead wix-mt-8">Services load from Wixnova data (all 14) or the Services CPT.</p>
            <# } #>
        </div>
        <?php
    }
}
