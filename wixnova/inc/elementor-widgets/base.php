<?php
/**
 * Shared base for Wixnova Elementor widgets (v2 — Elementor-first).
 * Every widget extends this: .label / .sticker / .pill / .chip / .card
 * styles, token colours, rotation + typography controls, and a live
 * editor preview. @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

abstract class Wixnova_Widget_Base extends \Elementor\Widget_Base {
    public function get_categories() { return array( 'wixnova' ); }
    public function get_icon() { return 'eicon-star'; }

    /** Token colour options used by every widget style section. */
    protected function token_colours() {
        return array(
            ''          => __( 'Default (inherit)', 'wixnova' ),
            '#B5E96B'   => __( 'Lime', 'wixnova' ),
            '#10140C'   => __( 'Ink', 'wixnova' ),
            '#F3F4EC'   => __( 'Paper', 'wixnova' ),
            '#FBFCF7'   => __( 'Paper white', 'wixnova' ),
            '#E8EBDD'   => __( 'Paper 2', 'wixnova' ),
            '#2A3024'   => __( 'Ink 2', 'wixnova' ),
            '#5D6553'   => __( 'Ink 3', 'wixnova' ),
            '#4F7A1C'   => __( 'Lime 700', 'wixnova' ),
        );
    }

    protected function label_control( $default = 'Wixnova' ) {
        $this->add_control( 'label', array(
            'label' => __( 'Label (.label)', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => $default,
        ) );
    }

    /** ShadePro-style label/sticker controls: text, variant, rotation -7..7deg, size, alignment. */
    protected function sticker_controls( $default_text = '' ) {
        $this->add_control( 'sticker', array(
            'label' => __( 'Sticker text', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => $default_text,
        ) );
        $this->add_control( 'sticker_variant', array(
            'label' => __( 'Sticker variant', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                ''        => __( 'Ink', 'wixnova' ),
                'is-lime' => __( 'Lime', 'wixnova' ),
                'is-line' => __( 'Outline', 'wixnova' ),
            ),
            'default' => '',
        ) );
        $this->add_control( 'sticker_rotate', array(
            'label' => __( 'Sticker rotation (deg)', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'deg' ),
            'range' => array( 'deg' => array( 'min' => -7, 'max' => 7, 'step' => 1 ) ),
            'default' => array( 'unit' => 'deg', 'size' => -4 ),
        ) );
        $this->add_control( 'sticker_size', array(
            'label' => __( 'Sticker size', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                ''      => __( 'Default', 'wixnova' ),
                'small' => __( 'Small', 'wixnova' ),
                'large' => __( 'Large', 'wixnova' ),
            ),
            'default' => '',
        ) );
        $this->add_control( 'align', array(
            'label' => __( 'Alignment', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left'   => array( 'title' => __( 'Left', 'wixnova' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => __( 'Center', 'wixnova' ), 'icon' => 'eicon-text-align-center' ),
                'right'  => array( 'title' => __( 'Right', 'wixnova' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'default' => 'left',
            'selectors' => array( '{{WRAPPER}} .wixnova-widget' => 'text-align: {{VALUE}};' ),
        ) );
    }

    /** Data source selector: real JSON defaults / CPT posts / SCF fields / manual repeater. */
    protected function source_control( $cpt_label = '' ) {
        $options = array(
            'data'   => __( 'Wixnova data (real wixnova.com copy)', 'wixnova' ),
            'manual' => __( 'Manual (repeater below)', 'wixnova' ),
        );
        if ( $cpt_label ) {
            $options['cpt'] = $cpt_label;
        }
        $options['scf'] = __( 'SCF / ACF fields', 'wixnova' );
        $this->add_control( 'source', array(
            'label' => __( 'Content source', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SELECT,
            'options' => $options,
            'default' => 'data',
        ) );
    }

    /** Motion section: per-widget on/off switch for GSAP/scroll animations.
     * When off, the widget emits no data-* attributes at all. */
    protected function motion_controls() {
        $this->start_controls_section( 'motion_section', array(
            'label' => __( 'Motion (scroll animations)', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'enable_animations', array(
            'label'   => __( 'Enable scroll animations', 'wixnova' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                'yes' => __( 'Yes — animate this widget on scroll', 'wixnova' ),
                'no'  => __( 'No — show it statically', 'wixnova' ),
            ),
            'default' => 'yes',
        ) );
        $this->end_controls_section();
    }

    protected function wixnova_motion_enabled( $settings ) {
        return ! isset( $settings['enable_animations'] ) || 'no' !== $settings['enable_animations'];
    }

    /** Wrapper attribute: data-reveal when motion is on, empty string when off. */
    protected function wixnova_motion_attr( $settings ) {
        return $this->wixnova_motion_enabled( $settings ) ? ' data-reveal' : '';
    }

    protected function wixnova_split_attr( $settings ) {
        return $this->wixnova_motion_enabled( $settings ) ? ' data-split' : '';
    }

    protected function wixnova_pop_attr( $settings ) {
        return $this->wixnova_motion_enabled( $settings ) ? ' data-pop' : '';
    }

    protected function wixnova_stagger_attr( $settings ) {
        return $this->wixnova_motion_enabled( $settings ) ? ' data-stagger' : '';
    }

    /** Style tab: typography + token colours + spacing, scoped to this widget. */
    protected function style_controls( $selector = '{{WRAPPER}} .wixnova-widget' ) {
        $this->start_controls_section( 'style_section', array(
            'label' => __( 'Style', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'typography',
            'label' => __( 'Typography', 'wixnova' ),
            'selector' => $selector,
        ) );
        $this->add_control( 'text_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SELECT,
            'options' => $this->token_colours(),
            'default' => '',
            'selectors' => array( $selector => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'bg_color', array(
            'label' => __( 'Background colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SELECT,
            'options' => $this->token_colours(),
            'default' => '',
            'selectors' => array( $selector => 'background-color: {{VALUE}};' ),
        ) );
        /* v2.0.9: no widget_padding control here on purpose — the Style
           tab → Section → Padding control (section_padding, in
           wixnova_common_style_controls()) is the ONLY source of section
           padding. A second padding control on the same element would
           fight it and confuse the editor. */
        $this->end_controls_section();
    }

    /** v2.0.5: grid classes driven by the Layout tab columns control.
     * Defaults reproduce the old .grid-N behaviour exactly: 1 column on
     * mobile, 2 on tablet, N on desktop.
     * v2.0.6: range extended to 5 columns (stats / process have 5 items);
     * per-widget tablet/mobile defaults so a widget can match the source
     * breakpoints (e.g. stats: 5 desktop / 5 tablet / 2 mobile). */
    protected function wixnova_grid_classes( $settings, $default = 3, $tablet_default = null, $mobile_default = null, $key = 'columns' ) {
        $d = isset( $settings[ $key ] ) && '' !== $settings[ $key ] ? intval( $settings[ $key ] ) : $default;
        $t = isset( $settings[ $key . '_tablet' ] ) && '' !== $settings[ $key . '_tablet' ] ? intval( $settings[ $key . '_tablet' ] ) : ( null !== $tablet_default ? $tablet_default : min( $default, 2 ) );
        $m = isset( $settings[ $key . '_mobile' ] ) && '' !== $settings[ $key . '_mobile' ] ? intval( $settings[ $key . '_mobile' ] ) : ( null !== $mobile_default ? $mobile_default : 1 );
        $d = max( 1, min( 5, $d ) );
        $t = max( 1, min( 5, $t ) );
        $m = max( 1, min( 5, $m ) );
        return 'wix-grid wix-cols-' . $d . ' wix-cols-t-' . $t . ' wix-cols-m-' . $m;
    }

    /** v2.0.5: Layout tab — responsive columns, gap, alignment.
     * Gap default matches the old .grid-N CSS (1.5rem, 1.25rem for 4-col grids).
     * v2.0.6: columns range extended to 5; optional per-widget tablet /
     * mobile / gap defaults (source-faithful: stats 5/5/2 with a 2rem gap). */
    protected function wixnova_layout_controls( $default = 3, $tablet_default = null, $mobile_default = null, $gap_default = null ) {
        $this->start_controls_section( 'layout_section', array(
            'label' => __( 'Layout', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_LAYOUT,
        ) );
        $options = array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5' );
        $this->add_responsive_control( 'columns', array(
            'label' => __( 'Columns', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SELECT,
            'options' => $options,
            'desktop_default' => (string) $default,
            'tablet_default'  => (string) ( null !== $tablet_default ? $tablet_default : min( $default, 2 ) ),
            'mobile_default'  => (string) ( null !== $mobile_default ? $mobile_default : 1 ),
        ) );
        $gap_default = null !== $gap_default ? $gap_default : ( $default >= 4 ? 1.25 : 1.5 );
        $this->add_responsive_control( 'grid_gap', array(
            'label' => __( 'Gap between items', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'rem', 'em' ),
            'range' => array(
                'px'  => array( 'min' => 0, 'max' => 80 ),
                'rem' => array( 'min' => 0, 'max' => 5, 'step' => .25 ),
                'em'  => array( 'min' => 0, 'max' => 5, 'step' => .25 ),
            ),
            'default' => array( 'unit' => 'rem', 'size' => $gap_default ),
            'selectors' => array( '{{WRAPPER}} .wix-grid' => '--wix-gap: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_control( 'grid_align', array(
            'label' => __( 'Content alignment', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left'   => array( 'title' => __( 'Left', 'wixnova' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => __( 'Center', 'wixnova' ), 'icon' => 'eicon-text-align-center' ),
                'right'  => array( 'title' => __( 'Right', 'wixnova' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'default' => 'left',
            'selectors' => array( '{{WRAPPER}} .wix-grid' => 'text-align: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
    }

    /** v2.0.9: build responsive DIMENSIONS defaults for section_padding.
     * Mobile values apply below 768px; desktop values apply at tablet
     * (768px+) and desktop — matching the old .section/.hero/.page-hero
     * CSS, which had a single 768px breakpoint. Pass the array as the
     * first argument of wixnova_common_style_controls().
     * v2.0.11: defaults tightened to 3rem mobile / 4rem desktop (the
     * source's 6rem/9rem read as wasted space on the live site); the
     * control itself is unchanged, so any section can still be raised. */
    protected function section_padding_defaults( $mobile_top, $mobile_bottom, $desktop_top, $desktop_bottom, $unit = 'rem' ) {
        $d = array( 'top' => (string) $desktop_top, 'right' => '0', 'bottom' => (string) $desktop_bottom, 'left' => '0', 'unit' => $unit );
        $m = array( 'top' => (string) $mobile_top, 'right' => '0', 'bottom' => (string) $mobile_bottom, 'left' => '0', 'unit' => $unit );
        return array( 'desktop' => $d, 'tablet' => $d, 'mobile' => $m );
    }

    /** v2.0.5: per-element Style tab sections shared by every widget.
     * All rules go through Elementor selectors on {{WRAPPER}} — nothing here
     * writes inline styles, so the user's Style tab edits always win.
     * v2.0.9: section_padding is the ONLY source of section padding.
     * $section_padding: null = control with no default (widget never had
     * theme padding); array from section_padding_defaults() = control with
     * the old hardcoded value as its responsive default; false = no
     * section_padding control at all (the widget has its own bespoke
     * padding control, e.g. Marquee). $section_selector: which element
     * the padding lands on — the wrapper by default, or the inner
     * <section> for widgets whose section has a background that must
     * cover the padding area (Process Steps bg-paper-2, Client Roster
     * wix-bg-paper). */
    protected function wixnova_common_style_controls( $section_padding = null, $section_selector = '{{WRAPPER}} .wixnova-widget' ) {
        // Section (the widget wrapper).
        $this->start_controls_section( 'style_section_section', array(
            'label' => __( 'Section', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Background::get_type(), array(
            'name' => 'section_bg',
            'label' => __( 'Background', 'wixnova' ),
            'types' => array( 'classic', 'gradient' ),
            'selector' => '{{WRAPPER}} .wixnova-widget',
        ) );
        if ( false !== $section_padding ) {
            $padding_args = array(
                'label' => __( 'Padding', 'wixnova' ),
                'type'  => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem', '%' ),
                'selectors' => array( $section_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
            );
            if ( is_array( $section_padding ) ) {
                if ( isset( $section_padding['desktop'] ) ) { $padding_args['desktop_default'] = $section_padding['desktop']; }
                if ( isset( $section_padding['tablet'] ) ) { $padding_args['tablet_default'] = $section_padding['tablet']; }
                if ( isset( $section_padding['mobile'] ) ) { $padding_args['mobile_default'] = $section_padding['mobile']; }
            }
            $this->add_responsive_control( 'section_padding', $padding_args );
        }
        $this->end_controls_section();

        // Heading.
        $this->start_controls_section( 'style_section_heading', array(
            'label' => __( 'Heading', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'heading_typography',
            'label' => __( 'Typography', 'wixnova' ),
            'selector' => '{{WRAPPER}} .wix-heading',
        ) );
        $this->add_control( 'heading_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .wix-heading' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'heading_align', array(
            'label' => __( 'Alignment', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left'   => array( 'title' => __( 'Left', 'wixnova' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => __( 'Center', 'wixnova' ), 'icon' => 'eicon-text-align-center' ),
                'right'  => array( 'title' => __( 'Right', 'wixnova' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'selectors' => array( '{{WRAPPER}} .wix-heading' => 'text-align: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        // Lead / intro text.
        $this->start_controls_section( 'style_section_lead', array(
            'label' => __( 'Lead / Text', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'lead_typography',
            'label' => __( 'Typography', 'wixnova' ),
            'selector' => '{{WRAPPER}} .wix-lead',
        ) );
        $this->add_control( 'lead_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .wix-lead' => 'color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        // Label / sticker.
        $this->start_controls_section( 'style_section_sticker', array(
            'label' => __( 'Label / Sticker', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'sticker_typography',
            'label' => __( 'Typography', 'wixnova' ),
            'selector' => '{{WRAPPER}} .sticker, {{WRAPPER}} .label',
        ) );
        $this->add_control( 'sticker_text_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .sticker, {{WRAPPER}} .label' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'sticker_bg_color', array(
            'label' => __( 'Background colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .sticker, {{WRAPPER}} .label' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array(
            'name' => 'sticker_border',
            'label' => __( 'Border', 'wixnova' ),
            'selector' => '{{WRAPPER}} .sticker, {{WRAPPER}} .label',
        ) );
        $this->add_responsive_control( 'sticker_radius', array(
            'label' => __( 'Border radius', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors' => array( '{{WRAPPER}} .sticker, {{WRAPPER}} .label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        // Card.
        $this->start_controls_section( 'style_section_card', array(
            'label' => __( 'Card', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'card_bg_color', array(
            'label' => __( 'Background colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .card' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array(
            'name' => 'card_border',
            'label' => __( 'Border', 'wixnova' ),
            'selector' => '{{WRAPPER}} .card',
        ) );
        $this->add_responsive_control( 'card_radius', array(
            'label' => __( 'Border radius', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors' => array( '{{WRAPPER}} .card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), array(
            'name' => 'card_shadow',
            'label' => __( 'Box shadow', 'wixnova' ),
            'selector' => '{{WRAPPER}} .card',
        ) );
        $this->add_responsive_control( 'card_padding', array(
            'label' => __( 'Padding', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors' => array( '{{WRAPPER}} .card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        // Button.
        $this->start_controls_section( 'style_section_button', array(
            'label' => __( 'Button', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'btn_typography',
            'label' => __( 'Typography', 'wixnova' ),
            'selector' => '{{WRAPPER}} .btn, {{WRAPPER}} .btn-talk, {{WRAPPER}} .btn-line',
        ) );
        $this->start_controls_tabs( 'btn_style_tabs' );
        $this->start_controls_tab( 'btn_normal', array( 'label' => __( 'Normal', 'wixnova' ) ) );
        $this->add_control( 'btn_text_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .btn, {{WRAPPER}} .btn-talk, {{WRAPPER}} .btn-line' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'btn_bg_color', array(
            'label' => __( 'Background colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .btn, {{WRAPPER}} .btn-talk, {{WRAPPER}} .btn-line' => 'background-color: {{VALUE}};' ),
        ) );
        $this->end_controls_tab();
        $this->start_controls_tab( 'btn_hover', array( 'label' => __( 'Hover', 'wixnova' ) ) );
        $this->add_control( 'btn_hover_text_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .btn:hover, {{WRAPPER}} .btn-talk:hover, {{WRAPPER}} .btn-line:hover' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'btn_hover_bg_color', array(
            'label' => __( 'Background colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .btn:hover, {{WRAPPER}} .btn-talk:hover, {{WRAPPER}} .btn-line:hover' => 'background-color: {{VALUE}};' ),
        ) );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array(
            'name' => 'btn_border',
            'label' => __( 'Border', 'wixnova' ),
            'selector' => '{{WRAPPER}} .btn, {{WRAPPER}} .btn-talk, {{WRAPPER}} .btn-line',
        ) );
        $this->add_responsive_control( 'btn_radius', array(
            'label' => __( 'Border radius', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors' => array( '{{WRAPPER}} .btn, {{WRAPPER}} .btn-talk, {{WRAPPER}} .btn-line' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'btn_padding', array(
            'label' => __( 'Padding', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors' => array( '{{WRAPPER}} .btn, {{WRAPPER}} .btn-talk, {{WRAPPER}} .btn-line' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        // Tag / chip.
        $this->start_controls_section( 'style_section_tag', array(
            'label' => __( 'Tag / Chip', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'tag_typography',
            'label' => __( 'Typography', 'wixnova' ),
            'selector' => '{{WRAPPER}} .tag, {{WRAPPER}} .chip',
        ) );
        $this->add_control( 'tag_text_color', array(
            'label' => __( 'Text colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .tag, {{WRAPPER}} .chip' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tag_bg_color', array(
            'label' => __( 'Background colour', 'wixnova' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .tag, {{WRAPPER}} .chip' => 'background-color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
    }

    protected function render_label( $settings ) {
        if ( ! empty( $settings['label'] ) ) {
            /* v2.0.10: wix-mb-4 keeps the label's old ~15px gap to a following
               sticker (label-sticker / work-grid render a bare <span> next);
               everywhere else it collapses harmlessly under the next
               element's wix-mt-* (all >= 1rem). */
            echo '<p class="label wix-mb-4">' . esc_html( $settings['label'] ) . '</p>';
        }
    }

    /** v2.0.5: sticker rotation is data-driven ONLY — a CSS custom property.
     * Size is a class now (wix-sticker-sm / wix-sticker-lg), never an inline
     * font-size/padding, so Elementor's Style tab can override it. */
    protected function sticker_style_attr( $settings ) {
        $deg = isset( $settings['sticker_rotate']['size'] ) ? intval( $settings['sticker_rotate']['size'] ) : -4;
        return '--r:' . $deg . 'deg;';
    }

    protected function sticker_size_class( $settings ) {
        if ( ! empty( $settings['sticker_size'] ) && 'small' === $settings['sticker_size'] ) {
            return ' wix-sticker-sm';
        }
        if ( ! empty( $settings['sticker_size'] ) && 'large' === $settings['sticker_size'] ) {
            return ' wix-sticker-lg';
        }
        return '';
    }

    protected function render_sticker( $settings ) {
        if ( ! empty( $settings['sticker'] ) ) {
            echo '<span class="sticker ' . esc_attr( isset( $settings['sticker_variant'] ) ? $settings['sticker_variant'] : '' ) . esc_attr( $this->sticker_size_class( $settings ) ) . '" style="' . esc_attr( $this->sticker_style_attr( $settings ) ) . '"' . $this->wixnova_pop_attr( $settings ) . '>' . esc_html( $settings['sticker'] ) . '</span>';
        }
    }

    /** Live-editor preview fallback: label + title, so no widget is ever blank in Elementor.
     * Named wixnova_preview_template() (not content_template()) on purpose:
     * content_template() is Elementor's own live-preview method, and widgets
     * call this fallback from inside their own content_template(). */
    protected function wixnova_preview_template() {
        ?>
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label wix-mb-4">{{{ settings.label }}}</p><# } #>
            <# if ( settings.sticker ) { #><span class="sticker">{{{ settings.sticker }}}</span><# } #>
            <# if ( settings.title || settings.line1 ) { #><h2 class="cond wix-fs-8 wix-mt-5">{{{ settings.title || settings.line1 }}}</h2><# } #>
            <# if ( settings.lead ) { #><p class="lead wix-lead wix-mt-6">{{{ settings.lead }}}</p><# } #>
        </div>
        <?php
    }
}
