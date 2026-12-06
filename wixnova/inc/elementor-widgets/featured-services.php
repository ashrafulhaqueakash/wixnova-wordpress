<?php
/** Wixnova Featured Services — Wixnova Elementor widget (v2). @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';

class Wixnova_Widget_featured_services extends Wixnova_Widget_Base {
    public function get_name() { return 'featured_services'; }
    public function get_title() { return __( 'Wixnova Featured Services', 'wixnova' ); }
    public function get_keywords() { return array( 'services', 'featured', 'capabilities' ); }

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
        $this->source_control( __( 'Services (CPT posts)', 'wixnova' ) );
        $items = new \Elementor\Repeater();
        $items->add_control( 'name', array(
            'label'   => __( 'Service name', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'UI/UX Design', 'wixnova' ),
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
        $items->add_control( 'url', array(
            'label'   => __( 'Link', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/services/' ) ),
        ) );
        $defaults = array();
        $services = wixnova_get_services();
        $featured_ids = wixnova_data_get( 'featuredServices', array() );
        foreach ( $featured_ids as $fid ) {
            foreach ( $services as $s ) {
                if ( $s['id'] === $fid ) {
                    $defaults[] = array(
                        'name' => $s['name'],
                        'icon' => isset( $s['icon'] ) ? $s['icon'] : 'star',
                        'pill' => isset( $s['pill'] ) ? $s['pill'] : '',
                        'url'  => array( 'url' => home_url( '/services/#' . sanitize_title( $s['id'] ) ) ),
                    );
                }
            }
        }
        $this->add_control( 'items', array(
            'label'       => __( 'Manual featured services', 'wixnova' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $items->get_controls(),
            'condition'   => array( 'source' => 'manual' ),
            'default'     => $defaults,
            'title_field' => '{{{ name }}}',
        ) );
        $this->add_control( 'cta_text', array(
            'label'   => __( 'CTA button text', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'See all 14 services', 'wixnova' ),
        ) );
        $this->add_control( 'cta_url', array(
            'label'   => __( 'CTA button link', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => home_url( '/services/' ) ),
        ) );
        /* v2.0.7: the wire + zigzag are the section's design — both are
           Content controls with source-faithful defaults (flexible, not fixed). */
        $this->add_control( 'wire_enabled', array(
            'label'        => __( 'Scroll-drawn wire', 'wixnova' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => __( 'On', 'wixnova' ),
            'label_off'    => __( 'Off', 'wixnova' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ) );
        $this->add_control( 'zigzag_enabled', array(
            'label'        => __( 'Zigzag layout', 'wixnova' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => __( 'On', 'wixnova' ),
            'label_off'    => __( 'Off', 'wixnova' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->style_controls();
        $this->wixnova_common_style_controls( $this->section_padding_defaults( '3', '3', '4', '4' ) );
    }

    /** v2.0.7: the scroll-drawn wire — copied verbatim from the source
     * (components/sections.tsx, WIRE constant). Fixed content, not a control. */
    protected function wire_path() {
        return 'M1040 20 C 820 60 640 10 520 120 S 760 300 640 330 S 120 300 160 470 S 600 520 820 560 S 980 760 700 800 S 120 760 160 940 S 560 1000 800 1040 S 900 1260 560 1280 S 60 1300 -40 1380';
    }

    /** v2.0.7: zigzag offsets (source OFFSETS) + pill tilts (source PILL_TILT),
     * cycled when there are more than 6 items. */
    protected function svc_offsets() { return array( '4%', '38%', '10%', '44%', '6%', '36%' ); }
    protected function svc_tilts() { return array( '-3deg', '3deg', '-2deg', '2deg', '-4deg', '3deg' ); }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $featured = array();
        if ( 'manual' === $settings['source'] ) {
            foreach ( isset( $settings['items'] ) ? $settings['items'] : array() as $item ) {
                $featured[] = array(
                    'name' => isset( $item['name'] ) ? $item['name'] : '',
                    'icon' => isset( $item['icon'] ) ? $item['icon'] : 'star',
                    'pill' => isset( $item['pill'] ) ? $item['pill'] : '',
                    'url'  => isset( $item['url']['url'] ) ? $item['url']['url'] : home_url( '/services/' ),
                );
            }
        } else {
            $services = wixnova_get_services();
            $featured_ids = wixnova_data_get( 'featuredServices', array() );
            foreach ( $featured_ids as $fid ) {
                foreach ( $services as $s ) {
                    if ( $s['id'] === $fid ) {
                        $featured[] = array(
                            'name' => $s['name'],
                            'icon' => isset( $s['icon'] ) ? $s['icon'] : 'star',
                            'pill' => isset( $s['pill'] ) ? $s['pill'] : '',
                            'url'  => isset( $s['url'] ) ? $s['url'] : home_url( '/services/#' . sanitize_title( $s['id'] ) ),
                        );
                    }
                }
            }
            if ( ! $featured ) { $featured = array_slice( $services, 0, 6 ); }
        }
        /* v2.0.7: structure now matches the source (sections.tsx ServicesPath):
           heading in its own container, the list in a relative wrapper with the
           wire SVG behind it, CTA in its own centred container. */
        $wire = 'yes' === ( isset( $settings['wire_enabled'] ) ? $settings['wire_enabled'] : 'yes' );
        $zigzag = 'yes' === ( isset( $settings['zigzag_enabled'] ) ? $settings['zigzag_enabled'] : 'yes' );
        $tilts = $this->svc_tilts();
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . '><section class="section wix-relative wix-overflow-hidden" aria-labelledby="svc-title"' . ( $wire ? ' data-draw-wrap' : '' ) . '><div class="container">';
        wixnova_section_head( isset( $settings['label'] ) ? $settings['label'] : '', isset( $settings['line1'] ) ? $settings['line1'] : '', isset( $settings['line2'] ) ? $settings['line2'] : '', 'svc-title' );
        echo '</div><div class="wix-relative wix-svc-list-wrap">';
        if ( $wire ) {
            $d = $this->wire_path();
            echo '<svg class="wix-wire" viewBox="0 0 1000 1400" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="' . esc_attr( $d ) . '" stroke="#DCE1CC" stroke-width="14" stroke-linecap="round" vector-effect="non-scaling-stroke" /><path d="' . esc_attr( $d ) . '" stroke="#B5E96B" stroke-width="14" stroke-linecap="round" vector-effect="non-scaling-stroke" data-draw /></svg>';
        }
        echo '<ol class="container wix-relative wix-svc-list wix-list-none wix-p-0"' . $this->wixnova_stagger_attr( $settings ) . '>';
        foreach ( $featured as $i => $s ) {
            $parts = explode( ' ', $s['name'], 2 );
            echo '<li class="wix-relative wix-svc-item' . ( $zigzag ? ' wix-svc-off-' . ( $i % 6 ) : '' ) . '">';
            echo '<a href="' . esc_url( $s['url'] ) . '" class="group wix-d-inline-flex wix-flex-wrap wix-items-center wix-gap-5 wix-no-underline">';
            echo '<span class="cond text-big">' . esc_html( $parts[0] ) . '</span>';
            echo '<span class="icon-sticker">' . wixnova_icon_svg( isset( $s['icon'] ) ? $s['icon'] : 'star' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG helper.
            if ( isset( $parts[1] ) ) { echo '<span class="cond text-big">' . esc_html( $parts[1] ) . '</span>'; }
            echo '</a>';
            if ( ! empty( $s['pill'] ) ) {
                echo '<p class="wix-svc-pill-wrap"><span class="sticker is-line wix-normal wix-svc-pill" style="--r:' . esc_attr( $tilts[ $i % 6 ] ) . '">' . esc_html( $s['pill'] ) . '</span></p>';
            }
            echo '</li>';
        }
        echo '</ol></div>';
        $cta_url = isset( $settings['cta_url']['url'] ) ? $settings['cta_url']['url'] : '';
        if ( '' === $cta_url ) { $cta_url = home_url( '/services/' ); }
        echo '<div class="container wix-mt-20 wix-center"' . $this->wixnova_motion_attr( $settings ) . '>';
        wixnova_talk_button( isset( $settings['cta_text'] ) ? $settings['cta_text'] : __( 'See all 14 services', 'wixnova' ), $cta_url );
        echo '</div></section></div>';
    }

    /** v2.0.7: live-editor preview shows the wire + zigzag, not just the heading. */
    protected function content_template() {
        $wire = $this->wire_path();
        ?>
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label">{{{ settings.label }}}</p><# } #>
            <# if ( settings.line1 ) { #><h2 class="cond wix-fs-8">{{{ settings.line1 }}}<br><span class="text-lime-700">{{{ settings.line2 }}}</span></h2><# } #>
            <div class="wix-relative wix-svc-list-wrap">
                <# if ( settings.wire_enabled ) { #>
                <svg class="wix-wire" viewBox="0 0 1000 1400" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="<?php echo esc_attr( $wire ); ?>" stroke="#DCE1CC" stroke-width="14" stroke-linecap="round" vector-effect="non-scaling-stroke" /><path d="<?php echo esc_attr( $wire ); ?>" stroke="#B5E96B" stroke-width="14" stroke-linecap="round" vector-effect="non-scaling-stroke" /></svg>
                <# } #>
                <ol class="container wix-relative wix-svc-list wix-list-none wix-p-0">
                    <# var tilts = ['-3deg', '3deg', '-2deg', '2deg', '-4deg', '3deg']; var items = ( settings.items && settings.items.length ) ? settings.items : [ { name: 'UI/UX Design', pill: 'Research, flows and high-fidelity UI for web, mobile and apps.' }, { name: 'Web Development', pill: 'Custom builds that load fast, convert better, and scale without limits.' }, { name: 'Branding', pill: 'Logo, visual identity, voice and strategy that make you unforgettable.' }, { name: 'Animation & Motion', pill: 'Explainers, branded motion graphics, 2D/3D visuals and reels.' }, { name: 'SEO & AEO', pill: 'Technical SEO, intent research and answer-engine optimisation.' }, { name: 'Ad Campaign Management', pill: 'Google, Meta, LinkedIn and YouTube ads — precision-aligned to revenue.' } ]; _.each( items, function( item, i ) { var parts = ( item.name || '' ).split( ' ' ); var first = parts.shift(); var rest = parts.join( ' ' ); #>
                    <li class="wix-relative wix-svc-item<# if ( settings.zigzag_enabled ) { #> wix-svc-off-{{{ i % 6 }}}<# } #>">
                        <span class="cond text-big">{{{ first }}}</span>
                        <span class="icon-sticker">&#9733;</span>
                        <# if ( rest ) { #><span class="cond text-big">{{{ rest }}}</span><# } #>
                        <# if ( item.pill ) { #><p class="wix-svc-pill-wrap"><span class="sticker is-line wix-normal wix-svc-pill" style="--r:{{{ tilts[ i % 6 ] }}}">{{{ item.pill }}}</span></p><# } #>
                    </li>
                    <# } ); #>
                </ol>
            </div>
            <# if ( settings.cta_text ) { #><div class="container wix-mt-20 wix-center"><span class="btn-talk">{{{ settings.cta_text }}}</span></div><# } #>
        </div>
        <?php
    }
}
