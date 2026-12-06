<?php
/** Wixnova Pricing Plans — subscriptions with optional one-time project tabs. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_pricing_plans extends Wixnova_Widget_Base {
    public function get_name() { return 'pricing_plans'; }
    public function get_title() { return __( 'Wixnova Pricing Plans', 'wixnova' ); }
    public function get_keywords() { return array( 'pricing', 'plans', 'subscriptions', 'projects' ); }
    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Pricing' );
        $this->add_control( 'line1', array(
            'label' => __( 'Heading line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Flat-monthly plans.',
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Heading line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'No surprises.',
        ) );
        $this->add_control( 'lead', array(
            'label' => __( 'Intro', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Three plans built on our fourteen services. Pick one, queue tickets, and wake up to ready-to-ship work — every business day.',
        ) );
        $this->source_control( __( 'Pricing plans (CPT)', 'wixnova' ) );
        $this->add_control( 'show_projects', array(
            'label' => __( 'Show one-time projects', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $this->add_control( 'show_tabs', array(
            'label' => __( 'Show monthly / one-time tabs', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'label', array(
            'label' => __( 'Label', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Design subscription',
        ) );
        $repeater->add_control( 'name', array(
            'label' => __( 'Plan name', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Essentials',
        ) );
        $repeater->add_control( 'price', array(
            'label' => __( 'Price', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '$2,495',
        ) );
        $repeater->add_control( 'per', array(
            'label' => __( 'Per', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'per month',
        ) );
        $repeater->add_control( 'desc', array(
            'label' => __( 'Description', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'A senior designer on tap for branding, UI/UX and everyday creative — shipped one ticket at a time.',
        ) );
        $repeater->add_control( 'features', array(
            'label' => __( 'Features (one per line)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "UI/UX Design\nGraphic Design\nSocial Media Design\nBranding & Identity\nMotion Design (light)\n1 active request at a time\n48-hour turnaround\nUnlimited revisions",
        ) );
        $repeater->add_control( 'bestFor', array(
            'label' => __( 'Best for', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Founders & solo marketers needing on-demand design.',
        ) );
        $repeater->add_control( 'cta', array(
            'label' => __( 'Button text', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Start Essentials',
        ) );
        $repeater->add_control( 'featured', array(
            'label' => __( 'Featured (Most popular)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array(
                '' => __( 'No', 'wixnova' ),
                'yes' => __( 'Yes', 'wixnova' ),
            ),
            'default' => '',
        ) );
        $this->add_control( 'plans', array(
            'label' => __( 'Plans (manual)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'label' => 'Design subscription', 'name' => 'Essentials', 'price' => '$2,495', 'per' => 'per month', 'desc' => 'A senior designer on tap for branding, UI/UX and everyday creative — shipped one ticket at a time.', 'features' => "UI/UX Design\nGraphic Design\nSocial Media Design\nBranding & Identity\nMotion Design (light)\n1 active request at a time\n48-hour turnaround\nUnlimited revisions", 'bestFor' => 'Founders & solo marketers needing on-demand design.', 'cta' => 'Start Essentials', 'featured' => '' ),
                array( 'label' => 'Design + Build + Marketing', 'name' => 'Growth', 'price' => '$4,995', 'per' => 'per month', 'featured' => 'yes', 'desc' => 'Design, development and performance marketing under one roof. Replace three agencies with one senior team.', 'features' => "Everything in Essentials\nWeb Development & CMS builds\nSEO & AEO optimisation\nMeta Lead Generation\nAd Campaign Management\nDigital Marketing strategy\n2 active requests at a time\n24-hour turnaround on priority tickets", 'bestFor' => 'Scale-ups shipping product & campaigns weekly.', 'cta' => 'Start Growth' ),
                array( 'label' => '★ Best value', 'name' => 'Full Growth Package', 'price' => 'Custom', 'per' => 'tailored to your scope', 'desc' => 'Every Wixnova capability, your dedicated cross-functional team, weekly strategy reviews and custom AI workflows.', 'features' => "All 14 Wixnova services\nDedicated account manager\nDesigners, developers, marketers & strategists\nCustom AI automation & workflows\nWeekly reporting & strategy reviews\n24/7 Dedicated Team coverage\nPriority Slack, ClickUp & WhatsApp\nOnboarding in under 48 hours", 'bestFor' => 'Funded teams replacing an entire in-house stack.', 'cta' => 'Talk to Founder', 'featured' => '' ),
            ),
            'title_field' => '{{{ name }}} — {{{ price }}}',
            'condition' => array( 'source' => 'manual' ),
        ) );
        $this->end_controls_section();
        $this->motion_controls();
        $this->wixnova_layout_controls( 3 );
        /* v2.0.12: the one-time projects panel has its OWN columns control.
           It used to read the shared `columns` setting (default 3), so the
           4 projects laid out 3-across with the 4th orphaned alone on row 2.
           Source lays projects out 2-across (md:grid-cols-2), so the default
           here is 2 / 2 / 1 — changeable like every other grid. */
        $this->start_controls_section( 'projects_layout_section', array(
            'label' => __( 'One-time projects layout', 'wixnova' ),
            'tab'   => \Elementor\Controls_Manager::TAB_LAYOUT,
        ) );
        $this->add_responsive_control( 'project_columns', array(
            'label' => __( 'Project columns', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
            'desktop_default' => '2',
            'tablet_default'  => '2',
            'mobile_default'  => '1',
        ) );
        $this->end_controls_section();
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }
    protected function render_plan_card( $p ) {
        $featured = ! empty( $p['featured'] );
        $features = isset( $p['features'] ) ? $p['features'] : array();
        if ( is_string( $features ) ) {
            $features = array_filter( array_map( 'trim', explode( "\n", $features ) ) );
        }
        $cta = isset( $p['cta'] ) ? $p['cta'] : __( 'Start', 'wixnova' );
        echo '<article class="price-card' . ( $featured ? ' featured' : '' ) . '">';
        if ( $featured ) {
            echo '<span class="sticker is-lime wix-sticker-pop" style="--r:6deg">' . esc_html__( 'Most popular', 'wixnova' ) . '</span>';
        }
        echo '<p class="wix-eyebrow ' . ( $featured ? 'wix-c-lime' : 'wix-c-lime700' ) . '">' . esc_html( isset( $p['label'] ) ? $p['label'] : '' ) . '</p>';
        echo '<h3 class="cond wix-fs-9 wix-mt-2">' . esc_html( isset( $p['name'] ) ? $p['name'] : '' ) . '</h3>';
        /* v2.0.12: price + per on one flex baseline row (as in the source:
           `flex items-baseline gap-2`). The old inline spans let the long
           "tailored to your scope" wrap beside CUSTOM on a mismatched
           baseline; with flex-wrap it drops cleanly under the price. */
        echo '<p class="wix-mt-6 wix-d-flex wix-flex-wrap wix-items-baseline wix-gap-2"><span class="cond wix-fs-18 wix-lh-1">' . esc_html( isset( $p['price'] ) ? $p['price'] : '' ) . '</span> <span class="wix-fs-35">' . esc_html( isset( $p['per'] ) ? $p['per'] : '' ) . '</span></p>';
        echo '<p class="wix-mt-4 ' . ( $featured ? 'text-ink-4' : 'text-ink-3' ) . '">' . esc_html( isset( $p['desc'] ) ? $p['desc'] : '' ) . '</p>';
        echo '<div class="wix-mt-7">';
        wixnova_talk_button( $cta, home_url( '/contact/' ), $featured ? 'lime' : '' );
        echo '</div>';
        echo '<ul class="check-list wix-mt-8 wix-border-top wix-pt-8">';
        foreach ( (array) $features as $f ) {
            echo '<li class="wix-mb-3">' . esc_html( $f ) . '</li>';
        }
        echo '</ul>';
        echo '<p class="wix-mt-auto wix-pt-8 wix-fs-35 ' . ( $featured ? 'text-ink-4' : 'text-ink-3' ) . '"><b class="' . ( $featured ? 'wix-c-paper' : 'wix-c-ink' ) . '">' . esc_html__( 'Best for:', 'wixnova' ) . '</b> ' . esc_html( isset( $p['bestFor'] ) ? $p['bestFor'] : '' ) . '</p>';
        echo '</article>';
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = isset( $settings['source'] ) ? $settings['source'] : 'data';
        if ( 'manual' === $source ) {
            $plans = isset( $settings['plans'] ) ? $settings['plans'] : array();
        } elseif ( 'cpt' === $source ) {
            $plans = wixnova_get_plans();
        } else {
            $plans = wixnova_get_plans();
        }
        if ( ! $plans ) {
            return;
        }
        $show_projects = ( 'yes' === $settings['show_projects'] );
        $show_tabs = ( 'yes' === $settings['show_tabs'] );
        $projects = wixnova_get_projects();
        $line1 = isset( $settings['line1'] ) ? $settings['line1'] : 'Flat-monthly plans.';
        $line2 = isset( $settings['line2'] ) ? $settings['line2'] : 'No surprises.';
        $label = isset( $settings['label'] ) ? $settings['label'] : 'Pricing';
        echo '<div class="wixnova-widget"' . $this->wixnova_motion_attr( $settings ) . ' id="pricing">';
        wixnova_section_head( $label, $line1, $line2, 'pricing-title' );
        if ( ! empty( $settings['lead'] ) ) {
            echo '<p class="lead wix-mt-6 wix-max-w-168">' . esc_html( $settings['lead'] ) . '</p>';
        }
        echo '<div data-pricing-tabs>';
        if ( $show_projects && $show_tabs && $projects ) {
            /* v2.0.12: `pricing-toggle` centres the toggle on mobile and
               right-aligns it on desktop, as in the source
               (`flex justify-center md:justify-end`) — the old
               always-right alignment left it stranded far from the cards. */
            echo '<div class="wix-mt-10 wix-d-flex pricing-toggle"><div class="wix-d-inline-flex wix-rounded-full wix-bg-paper wix-p-1" role="tablist" aria-label="' . esc_attr__( 'Pricing type', 'wixnova' ) . '"><button type="button" class="chip wix-border-0" aria-pressed="true" data-tab="subs">' . esc_html__( 'Monthly plans', 'wixnova' ) . '</button><button type="button" class="chip wix-border-0" aria-pressed="false" data-tab="projects">' . esc_html__( 'One-time projects', 'wixnova' ) . '</button></div></div>';
        }
        echo '<div class="' . $this->wixnova_grid_classes( $settings, 3 ) . ' wix-mt-16"' . $this->wixnova_stagger_attr( $settings ) . ' data-tab-panel="subs">';
        foreach ( $plans as $p ) {
            $this->render_plan_card( $p );
        }
        echo '</div>';
        if ( $show_projects && $projects ) {
            echo '<div class="' . $this->wixnova_grid_classes( $settings, 2, 2, 1, 'project_columns' ) . ' wix-mt-16' . ( $show_tabs ? ' wix-hidden' : '' ) . '"' . $this->wixnova_stagger_attr( $settings ) . ' data-tab-panel="projects">';
            foreach ( $projects as $i => $p ) {
                /* v2.0.12: `wix-items-start` on the header row — the source
                   has `items-start` too. Without it the flex row stretches
                   the price sticker to the full height of the title block,
                   and border-radius:999px turns it into a tall black oval
                   (the "price blob"). The sticker now keeps its own height:
                   a small horizontal pill. */
                echo '<article class="card card-hover wix-d-flex wix-flex-col"><div class="wix-d-flex wix-items-start wix-justify-between wix-gap-4"><div><p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">' . esc_html__( 'One-time project', 'wixnova' ) . ' &middot; ' . esc_html( isset( $p['time'] ) ? $p['time'] : '' ) . '</p><h3 class="cond wix-fs-9 wix-mt-2">' . esc_html( isset( $p['name'] ) ? $p['name'] : '' ) . '</h3></div><span class="sticker" style="--r:' . ( $i % 2 ? '4deg' : '-4deg' ) . '">' . esc_html( isset( $p['price'] ) ? $p['price'] : '' ) . '</span></div>';
                /* v2.0.12: single-column checklist. The source uses two
                   columns here, but at card width the phrases wrapped
                   mid-phrase on 2–3 lines with floating check icons; the
                   user asked for this design to change. One column matches
                   the monthly cards and reads cleanly. */
                echo '<p class="text-ink-3 wix-mt-4">' . esc_html( isset( $p['desc'] ) ? $p['desc'] : '' ) . '</p><ul class="check-list wix-mt-6">';
                foreach ( (array) ( isset( $p['features'] ) ? $p['features'] : array() ) as $f ) {
                    echo '<li class="wix-mb-3">' . esc_html( $f ) . '</li>';
                }
                echo '</ul><div class="wix-mt-auto wix-d-flex wix-flex-wrap wix-justify-between wix-gap-4 wix-pt-8 wix-items-center"><p class="wix-fs-35 text-ink-3"><b class="wix-c-ink">' . esc_html__( 'Best for:', 'wixnova' ) . '</b> ' . esc_html( isset( $p['bestFor'] ) ? $p['bestFor'] : '' ) . '</p>';
                wixnova_talk_button( __( 'Scope this project', 'wixnova' ), home_url( '/contact/' ) );
                echo '</div></article>';
            }
            echo '</div>';
        }
        echo '</div></div>';
    }
    protected function content_template() {
        echo <<<EOT
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label wix-mb-4">{{{ settings.label }}}</p><# } #>
            <h2 class="cond wix-fs-10 wix-mt-5">{{{ settings.line1 }}} <span class="text-lime-700">{{{ settings.line2 }}}</span></h2>
            <# if ( settings.lead ) { #><p class="lead wix-lead wix-mt-6">{{{ settings.lead }}}</p><# } #>
            <div class="wix-grid wix-cols-3 wix-mt-8">
                <# _.each( settings.plans, function( plan ) { #>
                    <article class="price-card">
                        <p class="wix-fs-35 wix-fw-600 wix-uppercase wix-c-lime700">{{{ plan.label }}}</p>
                        <h3 class="cond wix-fs-8 wix-mt-2">{{{ plan.name }}}</h3>
                        <p class="wix-mt-4 wix-d-flex wix-flex-wrap wix-items-baseline wix-gap-2"><span class="cond wix-fs-12">{{{ plan.price }}}</span> {{{ plan.per }}}</p>
                        <p class="text-ink-3 wix-mt-4">{{{ plan.desc }}}</p>
                        <# if ( 'yes' === plan.featured ) { #><span class="sticker is-lime" style="--r:6deg">Most popular</span><# } #>
                    </article>
                <# }); #>
            </div>
            <# if ( 'yes' === settings.show_projects ) { #><p class="text-ink-3 wix-mt-6">One-time projects panel included (Brand Identity Sprint, Website Launch, Launch Campaign, AI Workflow Build).</p><# } #>
        </div>
EOT;
    }
}
