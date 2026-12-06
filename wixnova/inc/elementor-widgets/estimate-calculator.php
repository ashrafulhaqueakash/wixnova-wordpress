<?php
/** Wixnova Estimate Calculator — Project Estimate wizard + Package Builder.
 * Ported from the live redesign site (wixnova.store/redesign/estimate/),
 * refreshed to the live page's current state (v2.0.18, checked 2026-12-07):
 * Tool A is a 3-step wizard (choose service → pick what you need →
 * your details) with a sticky live estimate. Services are one-time OR
 * monthly, each with several quantity steppers (e.g. extra pages, target
 * keywords, platforms, posts) and add-ons that are either fixed-price
 * checkboxes or per-unit steppers, each one-time or monthly — the summary
 * shows a Monthly total and/or a One-time total. Tool B is a monthly
 * package builder (budget slider $1,000–$12,000 with a live "best fit" →
 * plan → monthly + one-time add-ons → commitment discount of 0/10/15%
 * on the plan + monthly add-ons). Plans are Essentials $2,495, Growth
 * $4,995 and Full Growth Package (Custom — contributes $0, add-ons and
 * discounts still price normally). Prices live in the repeater controls
 * below (live-site defaults), so every figure is editable in Elementor —
 * nothing is hardcoded in JS. The details form submits via admin-ajax
 * (see inc/shortcodes.php wixnova_handle_estimate_request) and is stored
 * as an `estimate_request` post. No payment is taken anywhere.
 * @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/base.php';
class Wixnova_Widget_estimate_calculator extends Wixnova_Widget_Base {
    public function get_name() { return 'estimate_calculator'; }
    public function get_title() { return __( 'Wixnova Estimate Calculator', 'wixnova' ); }
    public function get_keywords() { return array( 'estimate', 'calculator', 'quote', 'price', 'package builder', 'wizard' ); }

    /** "Label|price|kind|billing|default" lines → add-on configs.
     * kind: fixed (checkbox) or qty (per-unit stepper). billing: one-time
     * or monthly; defaults to the service's billing when omitted. */
    protected function parse_addons( $text, $fallback_billing = 'one-time' ) {
        $out = array();
        foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
            $line = trim( $line );
            if ( '' === $line ) { continue; }
            $parts = explode( '|', $line );
            $label = trim( $parts[0] );
            if ( '' === $label ) { continue; }
            $price = isset( $parts[1] ) ? intval( preg_replace( '/[^0-9]/', '', $parts[1] ) ) : 0;
            $kind = isset( $parts[2] ) && 'qty' === strtolower( trim( $parts[2] ) ) ? 'qty' : 'fixed';
            $billing = isset( $parts[3] ) && 'monthly' === strtolower( trim( $parts[3] ) ) ? 'monthly' : ( isset( $parts[3] ) && 'one-time' === strtolower( trim( $parts[3] ) ) ? 'one-time' : $fallback_billing );
            $def = isset( $parts[4] ) ? max( 0, intval( $parts[4] ) ) : 0;
            $out[] = array( 'label' => $label, 'price' => $price, 'kind' => $kind, 'billing' => $billing, 'def' => $def );
        }
        return $out;
    }

    /** "Label|unit|price|default|min|max|note" lines → quantity configs. */
    protected function parse_quantities( $text ) {
        $out = array();
        foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
            $line = trim( $line );
            if ( '' === $line ) { continue; }
            $parts = explode( '|', $line );
            $label = trim( $parts[0] );
            if ( '' === $label ) { continue; }
            $out[] = array(
                'label' => $label,
                'unit'  => isset( $parts[1] ) ? trim( $parts[1] ) : 'units',
                'price' => isset( $parts[2] ) ? intval( preg_replace( '/[^0-9]/', '', $parts[2] ) ) : 0,
                'def'   => isset( $parts[3] ) ? max( 0, intval( $parts[3] ) ) : 0,
                'min'   => isset( $parts[4] ) ? max( 0, intval( $parts[4] ) ) : 0,
                'max'   => isset( $parts[5] ) ? max( 1, intval( $parts[5] ) ) : 100,
                'note'  => isset( $parts[6] ) ? trim( $parts[6] ) : '',
            );
        }
        return $out;
    }

    protected function default_services() {
        return array(
            array( 'name' => 'Web Development', 'desc' => 'Custom website design, development and launch', 'base' => 2500, 'billing' => 'one-time',
                'quantities' => "Extra page|pages|250|0|0|100|Beyond the 5 pages included",
                'addons' => "E-commerce functionality|1800|fixed|one-time\nCMS / blog setup|600|fixed|one-time\nCustom animations & interactions|900|fixed|one-time\nThird-party integration|450|qty|one-time|0\nSpeed & performance optimisation|700|fixed|one-time" ),
            array( 'name' => 'SEO & AEO', 'desc' => 'Technical SEO, content and AI-search visibility', 'base' => 900, 'billing' => 'monthly',
                'quantities' => "Target keyword|keywords|45|10|0|200",
                'addons' => "Technical SEO audit|800|fixed|one-time\nContent article per month|180|qty|monthly|0\nLocal SEO location|150|qty|monthly|0\nBacklink outreach|600|fixed|monthly" ),
            array( 'name' => 'Social Media Management', 'desc' => 'Strategy, content and community management', 'base' => 750, 'billing' => 'monthly',
                'quantities' => "Platform managed|platforms|180|2|0|10\nPosts per month|posts|35|12|0|100\nReels / short video per month|reels|120|4|0|50",
                'addons' => "Community management|400|fixed|monthly\nPaid social management|650|fixed|monthly" ),
            array( 'name' => 'UI/UX Design', 'desc' => 'Research, wireframes and pixel-perfect product UI', 'base' => 1800, 'billing' => 'one-time',
                'quantities' => "Screen designed|screens|120|10|0|100",
                'addons' => "Design system|1200|fixed|one-time\nInteractive prototype|900|fixed|one-time\nMobile app design|1500|fixed|one-time" ),
            array( 'name' => 'Branding & Identity', 'desc' => 'Logo, visual identity and brand guidelines', 'base' => 1500, 'billing' => 'one-time',
                'quantities' => "Logo concept|concepts|250|3|0|20",
                'addons' => "Brand guidelines document|800|fixed|one-time\nStationery & social kit|550|fixed|one-time\nNaming & tagline|700|fixed|one-time" ),
            array( 'name' => 'Ad Campaign Management', 'desc' => 'Paid media strategy, creative and optimisation', 'base' => 700, 'billing' => 'monthly',
                'quantities' => "Ad platform|platforms|250|1|0|10\nAd creatives per month|creatives|90|6|0|100",
                'addons' => "Landing page|1200|fixed|one-time\nConversion tracking setup|450|fixed|one-time" ),
        );
    }
    protected function default_plans() {
        return array(
            array( 'name' => 'Essentials', 'price' => 2495, 'featured' => '', 'desc' => 'A senior designer on tap for branding, UI/UX and everyday creative.' ),
            array( 'name' => 'Growth', 'price' => 4995, 'featured' => 'yes', 'desc' => 'Design, development and performance marketing under one roof.' ),
            array( 'name' => 'Full Growth Package', 'price' => 0, 'featured' => '', 'desc' => 'Every capability, a dedicated cross-functional team and custom AI workflows.' ),
        );
    }
    protected function default_monthly_addons() {
        return array(
            array( 'name' => 'Extra active request', 'price' => 750, 'desc' => 'Run one more ticket in parallel every week.' ),
            array( 'name' => 'Dedicated account manager', 'price' => 900, 'desc' => '' ),
            array( 'name' => 'Priority 24h turnaround', 'price' => 600, 'desc' => '' ),
            array( 'name' => 'Weekly strategy call', 'price' => 450, 'desc' => '' ),
        );
    }
    protected function default_onetime() {
        return array(
            array( 'name' => 'Brand Identity Sprint', 'price' => 3500, 'desc' => '' ),
            array( 'name' => 'Website Launch', 'price' => 7500, 'desc' => 'Up to 8 pages designed, built and launched.' ),
            array( 'name' => 'Launch Campaign', 'price' => 4500, 'desc' => '' ),
            array( 'name' => 'AI Workflow Build', 'price' => 6000, 'desc' => '' ),
        );
    }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => __( 'Content', 'wixnova' ),
        ) );
        $this->label_control( 'Get an Estimate' );
        $this->add_control( 'line1', array(
            'label' => __( 'Heading line 1', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'What do you',
        ) );
        $this->add_control( 'line2', array(
            'label' => __( 'Heading line 2', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'need?',
        ) );
        $this->add_control( 'lead', array(
            'label' => __( 'Intro', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Pick a service, shape the scope, and see the cost before you ever get on a call.',
        ) );
        $this->add_control( 'show_wizard', array(
            'label' => __( 'Show Project Estimate wizard', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $this->add_control( 'show_builder', array(
            'label' => __( 'Show Package Builder', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Show', 'wixnova' ),
            'label_off' => __( 'Hide', 'wixnova' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ) );
        $this->add_control( 'book_url', array(
            'label' => __( '“Book a call” link', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::URL,
            'default' => array( 'url' => '/contact/' ),
            'placeholder' => 'https://example.com/book-a-call/',
        ) );
        $this->add_control( 'disclaimer', array(
            'label' => __( 'Note under the wizard estimate', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Indicative only — the final quote is confirmed after a short call.',
        ) );
        $this->add_control( 'builder_disclaimer', array(
            'label' => __( 'Note under the builder estimate', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Indicative only. Final scope and pricing are confirmed on the discovery call.',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'services_section', array(
            'label' => __( 'Project Estimate — services', 'wixnova' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $svc = new \Elementor\Repeater();
        $svc->add_control( 'name', array( 'label' => __( 'Service name', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Web Development' ) );
        $svc->add_control( 'desc', array( 'label' => __( 'Short description', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Custom website design, development and launch' ) );
        $svc->add_control( 'base', array( 'label' => __( 'Base price ($)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 2500, 'min' => 0 ) );
        $svc->add_control( 'billing', array(
            'label' => __( 'Billing', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( 'one-time' => __( 'One-time', 'wixnova' ), 'monthly' => __( 'Monthly', 'wixnova' ) ),
            'default' => 'one-time',
        ) );
        $svc->add_control( 'quantities', array(
            'label' => __( 'Quantity steppers (one per line: Label|unit|price|default|min|max|note)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "Extra page|pages|250|0|0|100|Beyond the 5 pages included",
        ) );
        $svc->add_control( 'addons', array(
            'label' => __( 'Add-ons (one per line: Label|price|fixed or qty|one-time or monthly|default count)', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "E-commerce functionality|1800|fixed|one-time",
        ) );
        $this->add_control( 'services', array(
            'label' => __( 'Services', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $svc->get_controls(),
            'default' => $this->default_services(),
            'title_field' => '{{{ name }}} — ${{{ base }}}{{{ billing === "monthly" ? "/mo" : "" }}}',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'builder_section', array(
            'label' => __( 'Package Builder — plans & add-ons', 'wixnova' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'budget_min', array( 'label' => __( 'Budget slider minimum ($)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 1000, 'min' => 0 ) );
        $this->add_control( 'budget_max', array( 'label' => __( 'Budget slider maximum ($)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 12000, 'min' => 0 ) );
        $this->add_control( 'budget_default', array( 'label' => __( 'Budget slider default ($)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 3000, 'min' => 0 ) );
        $plan = new \Elementor\Repeater();
        $plan->add_control( 'name', array( 'label' => __( 'Plan name', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Essentials' ) );
        $plan->add_control( 'price', array( 'label' => __( 'Monthly price ($ — 0 = Custom)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 2495, 'min' => 0 ) );
        $plan->add_control( 'desc', array( 'label' => __( 'Short description', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'A senior designer on tap for branding, UI/UX and everyday creative.' ) );
        $plan->add_control( 'featured', array( 'label' => __( 'Most popular', 'wixnova' ), 'type' => \Elementor\Controls_Manager::SELECT, 'options' => array( '' => __( 'No', 'wixnova' ), 'yes' => __( 'Yes', 'wixnova' ) ), 'default' => '' ) );
        $this->add_control( 'plans', array(
            'label' => __( 'Monthly plans', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $plan->get_controls(),
            'default' => $this->default_plans(),
            'title_field' => '{{{ name }}} — {{{ price > 0 ? "$" + price + "/mo" : "Custom" }}}',
        ) );
        $madd = new \Elementor\Repeater();
        $madd->add_control( 'name', array( 'label' => __( 'Add-on name', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Extra active request' ) );
        $madd->add_control( 'price', array( 'label' => __( 'Monthly price ($)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 750, 'min' => 0 ) );
        $madd->add_control( 'desc', array( 'label' => __( 'Short description', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Run one more ticket in parallel every week.' ) );
        $this->add_control( 'monthly_addons', array(
            'label' => __( 'Monthly add-ons', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $madd->get_controls(),
            'default' => $this->default_monthly_addons(),
            'title_field' => '{{{ name }}} — ${{{ price }}}/mo',
        ) );
        $one = new \Elementor\Repeater();
        $one->add_control( 'name', array( 'label' => __( 'Project name', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Website Launch' ) );
        $one->add_control( 'price', array( 'label' => __( 'One-time price ($)', 'wixnova' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 7500, 'min' => 0 ) );
        $one->add_control( 'desc', array( 'label' => __( 'Short description', 'wixnova' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Up to 8 pages designed, built and launched.' ) );
        $this->add_control( 'onetime', array(
            'label' => __( 'One-time projects', 'wixnova' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $one->get_controls(),
            'default' => $this->default_onetime(),
            'title_field' => '{{{ name }}} — ${{{ price }}}',
        ) );
        $this->end_controls_section();

        $this->motion_controls();
        $this->wixnova_layout_controls( 3 );
        $this->style_controls();
        $this->wixnova_common_style_controls();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $services = ! empty( $settings['services'] ) ? $settings['services'] : $this->default_services();
        $plans = ! empty( $settings['plans'] ) ? $settings['plans'] : $this->default_plans();
        $monthly_addons = isset( $settings['monthly_addons'] ) ? $settings['monthly_addons'] : $this->default_monthly_addons();
        $onetime = ! empty( $settings['onetime'] ) ? $settings['onetime'] : $this->default_onetime();
        $show_wizard = isset( $settings['show_wizard'] ) ? 'yes' === $settings['show_wizard'] : true;
        $show_builder = isset( $settings['show_builder'] ) ? 'yes' === $settings['show_builder'] : true;
        $book_url = isset( $settings['book_url']['url'] ) && '' !== $settings['book_url']['url'] ? $settings['book_url']['url'] : '/contact/';
        $disclaimer = isset( $settings['disclaimer'] ) ? $settings['disclaimer'] : '';
        $builder_disclaimer = isset( $settings['builder_disclaimer'] ) ? $settings['builder_disclaimer'] : '';
        $uid = 'est-' . $this->get_id();

        wp_enqueue_script( 'wixnova-estimate' );
        echo '<div class="wixnova-widget estimate-calc"' . $this->wixnova_motion_attr( $settings ) . '>';
        $this->render_label( $settings );
        /* The demo Estimate page puts its own hero above this widget, so
         * the heading is skipped when both lines are empty. */
        $line1 = isset( $settings['line1'] ) ? $settings['line1'] : '';
        $line2 = isset( $settings['line2'] ) ? $settings['line2'] : '';
        if ( '' !== $line1 || '' !== $line2 ) {
            echo '<h2 class="cond text-giant wix-mt-5"' . $this->wixnova_split_attr( $settings ) . '>' . esc_html( $line1 ) . ( '' !== $line1 && '' !== $line2 ? '<br>' : '' ) . '<span class="text-lime-700">' . esc_html( $line2 ) . '</span></h2>';
        }
        if ( ! empty( $settings['lead'] ) ) {
            echo '<p class="lead wix-mt-6 wix-max-w-192"' . $this->wixnova_motion_attr( $settings ) . '>' . esc_html( $settings['lead'] ) . '</p>';
        }

        if ( $show_wizard && $services ) {
            echo '<div class="est-tool est-wizard wix-mt-14" data-est-wizard>';
            echo '<p class="label">' . esc_html__( 'Project estimate', 'wixnova' ) . '</p>';
            echo '<div class="est-steps" aria-hidden="true"><span class="est-step-dot is-current" data-est-step-dot="1"><i>1</i><b>Choose service</b></span><span class="est-step-line"></span><span class="est-step-dot" data-est-step-dot="2"><i>2</i><b>Pick what you need</b></span><span class="est-step-line"></span><span class="est-step-dot" data-est-step-dot="3"><i>3</i><b>Your details</b></span></div>';
            echo '<div class="est-layout">';
            echo '<div class="est-main">';
            /* Step 1 — choose a service. */
            echo '<div class="est-panel is-active" data-est-panel="1"><h3 class="cond wix-fs-8">' . esc_html__( 'What do you need?', 'wixnova' ) . '</h3><p class="text-ink-3 wix-mt-2">' . esc_html__( 'Pick a service, shape the scope, and see the cost before you ever get on a call.', 'wixnova' ) . '</p><div class="est-services wix-mt-6" role="radiogroup" aria-label="' . esc_attr__( 'Choose a service', 'wixnova' ) . '">';
            foreach ( $services as $i => $s ) {
                $billing = isset( $s['billing'] ) && 'monthly' === $s['billing'] ? 'monthly' : 'one-time';
                $cfg = array(
                    'name' => isset( $s['name'] ) ? $s['name'] : '',
                    'desc' => isset( $s['desc'] ) ? $s['desc'] : '',
                    'base' => intval( isset( $s['base'] ) ? $s['base'] : 0 ),
                    'billing' => $billing,
                    'quantities' => $this->parse_quantities( isset( $s['quantities'] ) ? $s['quantities'] : '' ),
                    'addons' => $this->parse_addons( isset( $s['addons'] ) ? $s['addons'] : '', $billing ),
                );
                $price_text = 'monthly' === $billing ? '$' . number_format( $cfg['base'] ) . '/mo' : '$' . number_format( $cfg['base'] ) . ' one-time';
                echo '<label class="est-service"><input type="radio" name="' . esc_attr( $uid ) . '-service" value="' . intval( $i ) . '"' . ( 0 === $i ? ' checked' : '' ) . ' data-est-service=\'' . esc_attr( wp_json_encode( $cfg ) ) . '\'><span class="est-service-name">' . esc_html( $cfg['name'] ) . '</span><span class="est-service-price">' . esc_html( $price_text ) . '</span>' . ( '' !== $cfg['desc'] ? '<span class="est-service-desc">' . esc_html( $cfg['desc'] ) . '</span>' : '' ) . '</label>';
            }
            echo '</div><div class="est-actions"><button type="button" class="btn-talk" data-est-next>' . esc_html__( 'Next step', 'wixnova' ) . ' <span class="dot" aria-hidden="true">&nearr;</span></button></div></div>';
            /* Step 2 — options (filled by JS from the chosen service). */
            echo '<div class="est-panel" data-est-panel="2"><h3 class="cond wix-fs-8">' . esc_html__( 'Pick what you need', 'wixnova' ) . '</h3><p class="text-ink-3 wix-mt-2" data-est-step2-sub></p><div data-est-options class="wix-mt-6"></div><div class="est-actions"><button type="button" class="btn-line" data-est-back>' . esc_html__( 'Back', 'wixnova' ) . '</button><button type="button" class="btn-talk" data-est-next>' . esc_html__( 'Next step', 'wixnova' ) . ' <span class="dot" aria-hidden="true">&nearr;</span></button></div></div>';
            /* Step 3 — details + submit. */
            echo '<div class="est-panel" data-est-panel="3"><h3 class="cond wix-fs-8">' . esc_html__( 'Your details', 'wixnova' ) . '</h3><p class="est-summary-line" data-est-form-summary role="status"></p><form data-est-form novalidate><div class="est-fields"><label class="est-field"><span>' . esc_html__( 'Your name *', 'wixnova' ) . '</span><input name="est_name" type="text" autocomplete="name" required></label><label class="est-field"><span>' . esc_html__( 'Email *', 'wixnova' ) . '</span><input name="est_email" type="email" autocomplete="email" required></label><label class="est-field"><span>' . esc_html__( 'Phone / WhatsApp', 'wixnova' ) . '</span><input name="est_phone" type="tel" autocomplete="tel"></label><label class="est-field"><span>' . esc_html__( 'Company', 'wixnova' ) . '</span><input name="est_company" type="text" autocomplete="organization"></label><label class="est-field"><span>' . esc_html__( 'Website (if any)', 'wixnova' ) . '</span><input name="est_website" type="url" autocomplete="url" placeholder="https://"></label><label class="est-field"><span>' . esc_html__( 'Anything else we should know?', 'wixnova' ) . '</span><textarea name="est_message" rows="4"></textarea></label></div><div class="est-actions"><button type="button" class="btn-line" data-est-back>' . esc_html__( 'Back', 'wixnova' ) . '</button><button type="submit" class="btn-talk">' . esc_html__( 'Send my estimate', 'wixnova' ) . ' <span class="dot" aria-hidden="true">&nearr;</span></button></div><p class="est-form-msg" data-est-form-msg role="status"></p></form></div>';
            echo '</div>';
            /* Sticky live estimate. */
            echo '<aside class="est-summary"><p class="label">' . esc_html__( 'Your estimate', 'wixnova' ) . '</p><p class="est-summary-service" data-est-sum-service>—</p><ul class="est-summary-lines" data-est-sum-lines></ul><p class="est-total" data-est-sum-monthly-row style="display:none"><span>' . esc_html__( 'Monthly', 'wixnova' ) . '</span><b data-est-sum-monthly>$0/mo</b></p><p class="est-total" data-est-sum-onetime-row style="display:none"><span>' . esc_html__( 'One-time', 'wixnova' ) . '</span><b data-est-sum-onetime>$0</b></p><a class="btn-line" href="' . esc_url( $book_url ) . '">' . esc_html__( 'Book a call about this estimate', 'wixnova' ) . '</a>' . ( '' !== $disclaimer ? '<p class="est-note">' . esc_html( $disclaimer ) . '</p>' : '' ) . '</aside>';
            echo '</div></div>';
        }

        if ( $show_builder && $plans ) {
            $bmin = intval( isset( $settings['budget_min'] ) ? $settings['budget_min'] : 1000 );
            $bmax = intval( isset( $settings['budget_max'] ) ? $settings['budget_max'] : 12000 );
            $bdef = intval( isset( $settings['budget_default'] ) ? $settings['budget_default'] : 3000 );
            $bdef = max( $bmin, min( $bmax, $bdef ) );
            echo '<div class="est-tool est-builder wix-mt-16" data-est-builder data-budget-min="' . $bmin . '" data-budget-max="' . $bmax . '" data-budget-default="' . $bdef . '">';
            echo '<p class="label">' . esc_html__( 'Package builder', 'wixnova' ) . '</p>';
            echo '<h3 class="cond wix-fs-8 wix-mt-5">' . esc_html__( 'What do you need?', 'wixnova' ) . '</h3><p class="text-ink-3 wix-mt-2">' . esc_html__( 'Monthly plans cover the ongoing work. One-time projects sit on top.', 'wixnova' ) . '</p>';
            echo '<div class="est-layout"><div class="est-main">';
            /* Step 1 — budget. */
            echo '<h4 class="est-step-title">' . esc_html__( '1 Set your monthly budget', 'wixnova' ) . '</h4>';
            echo '<div class="est-budget"><span class="est-field-label">' . esc_html__( 'Monthly budget', 'wixnova' ) . '</span><input type="range" min="' . $bmin . '" max="' . $bmax . '" step="100" value="' . $bdef . '" data-est-budget aria-label="' . esc_attr__( 'Monthly budget', 'wixnova' ) . '"><b data-est-bestfit></b></div>';
            /* Step 2 — plan. */
            echo '<h4 class="est-step-title">' . esc_html__( '2 Choose a plan', 'wixnova' ) . '</h4><div class="est-plans">';
            foreach ( $plans as $i => $p ) {
                $price = intval( isset( $p['price'] ) ? $p['price'] : 0 );
                $price_text = $price > 0 ? '$' . number_format( $price ) . '/mo' : __( 'Custom', 'wixnova' );
                echo '<label class="est-plan' . ( ! empty( $p['featured'] ) ? ' is-featured' : '' ) . '"><input type="radio" name="' . esc_attr( $uid ) . '-plan" value="' . $price . '" data-est-plan-name="' . esc_attr( isset( $p['name'] ) ? $p['name'] : '' ) . '"' . ( 0 === $i ? ' checked' : '' ) . '><span class="est-plan-name">' . esc_html( isset( $p['name'] ) ? $p['name'] : '' ) . ( ! empty( $p['featured'] ) ? ' <i class="sticker is-lime">' . esc_html__( 'Most popular', 'wixnova' ) . '</i>' : '' ) . '</span><b class="est-plan-price">' . esc_html( $price_text ) . '</b>' . ( ! empty( $p['desc'] ) ? '<span class="est-plan-desc">' . esc_html( $p['desc'] ) . '</span>' : '' ) . '</label>';
            }
            echo '</div>';
            /* Step 3 — add-ons. */
            echo '<h4 class="est-step-title">' . esc_html__( '3 Add what you need', 'wixnova' ) . '</h4>';
            if ( $monthly_addons ) {
                echo '<fieldset class="est-fieldset"><legend>' . esc_html__( 'Monthly add-ons', 'wixnova' ) . '</legend><div class="est-onetime">';
                foreach ( $monthly_addons as $m ) {
                    $price = intval( isset( $m['price'] ) ? $m['price'] : 0 );
                    echo '<label class="est-check"><input type="checkbox" value="' . $price . '" data-est-monthly-name="' . esc_attr( isset( $m['name'] ) ? $m['name'] : '' ) . '"><span class="est-check-name">' . esc_html( isset( $m['name'] ) ? $m['name'] : '' ) . ( ! empty( $m['desc'] ) ? ' <small class="est-check-desc">' . esc_html( $m['desc'] ) . '</small>' : '' ) . '</span><b class="est-check-price">$' . number_format( $price ) . '/mo</b></label>';
                }
                echo '</div></fieldset>';
            }
            if ( $onetime ) {
                echo '<fieldset class="est-fieldset"><legend>' . esc_html__( 'One-time projects', 'wixnova' ) . '</legend><div class="est-onetime">';
                foreach ( $onetime as $o ) {
                    $price = intval( isset( $o['price'] ) ? $o['price'] : 0 );
                    echo '<label class="est-check"><input type="checkbox" value="' . $price . '" data-est-onetime-name="' . esc_attr( isset( $o['name'] ) ? $o['name'] : '' ) . '"><span class="est-check-name">' . esc_html( isset( $o['name'] ) ? $o['name'] : '' ) . ( ! empty( $o['desc'] ) ? ' <small class="est-check-desc">' . esc_html( $o['desc'] ) . '</small>' : '' ) . '</span><b class="est-check-price">$' . number_format( $price ) . ' ' . esc_html__( 'one-time', 'wixnova' ) . '</b></label>';
                }
                echo '</div></fieldset>';
            }
            /* Step 4 — commitment. */
            echo '<h4 class="est-step-title">' . esc_html__( '4 Choose your commitment', 'wixnova' ) . '</h4><div class="est-commit">';
            $commits = array(
                array( 'discount' => 0, 'label' => __( 'Month to month', 'wixnova' ), 'save' => __( 'Pause or cancel with 14 days notice.', 'wixnova' ) ),
                array( 'discount' => 10, 'label' => __( '6 months', 'wixnova' ), 'save' => __( 'Save 10% on the monthly total.', 'wixnova' ) ),
                array( 'discount' => 15, 'label' => __( '12 months', 'wixnova' ), 'save' => __( 'Save 15% on the monthly total.', 'wixnova' ) ),
            );
            foreach ( $commits as $i => $c ) {
                echo '<label class="est-commit-opt"><input type="radio" name="' . esc_attr( $uid ) . '-commit" value="' . intval( $c['discount'] ) . '" data-est-commit-label="' . esc_attr( $c['label'] ) . '"' . ( 0 === $i ? ' checked' : '' ) . '><span>' . esc_html( $c['label'] ) . ( '' !== $c['save'] ? ' <em>' . esc_html( $c['save'] ) . '</em>' : '' ) . '</span></label>';
            }
            echo '</div>';
            /* Step 5 — anything else. */
            echo '<h4 class="est-step-title">' . esc_html__( '5 Anything else?', 'wixnova' ) . '</h4>';
            echo '<label class="est-field"><span class="wix-sr-only">' . esc_html__( 'Anything else we should know?', 'wixnova' ) . '</span><textarea data-est-notes rows="3" placeholder="' . esc_attr__( 'Tell us what else you need and we will scope it on the call...', 'wixnova' ) . '"></textarea></label>';
            echo '</div>';
            echo '<aside class="est-summary"><p class="label">' . esc_html__( 'Your Estimate', 'wixnova' ) . '</p><ul class="est-summary-lines" data-est-out-lines></ul><p class="est-discount" data-est-out-discount></p><p class="est-total"><span>' . esc_html__( 'Monthly', 'wixnova' ) . '</span><b data-est-out-monthly>$0/mo</b></p><p class="est-total"><span>' . esc_html__( 'One-time', 'wixnova' ) . '</span><b data-est-out-onetime>$0</b></p><a class="btn-talk" href="' . esc_url( $book_url ) . '">' . esc_html__( 'Book a Call About This', 'wixnova' ) . ' <span class="dot" aria-hidden="true">&nearr;</span></a>' . ( '' !== $builder_disclaimer ? '<p class="est-note">' . esc_html( $builder_disclaimer ) . '</p>' : '' ) . '</aside>';
            echo '</div></div>';
        }
        echo '</div>';
    }

    protected function content_template() {
        ?>
        <div class="wixnova-widget">
            <# if ( settings.label ) { #><p class="label">{{{ settings.label }}}</p><# } #>
            <# if ( settings.line1 || settings.line2 ) { #><h2 class="cond wix-fs-10 wix-mt-5">{{{ settings.line1 }}} <span class="text-lime-700">{{{ settings.line2 }}}</span></h2><# } #>
            <# if ( settings.lead ) { #><p class="text-ink-3 wix-mt-5">{{{ settings.lead }}}</p><# } #>
            <div class="wix-mt-6">
                <# _.each( settings.services, function( s ) { #>
                    <span class="pill wix-mr-2 wix-mb-2">{{{ s.name }}} — From ${{{ s.base }}}{{{ s.billing === 'monthly' ? '/mo' : '' }}}</span>
                <# }); #>
            </div>
            <div class="wix-mt-4">
                <# _.each( settings.plans, function( p ) { #>
                    <span class="pill wix-mr-2 wix-mb-2">{{{ p.name }}} — {{{ p.price > 0 ? '$' + p.price + '/mo' : 'Custom' }}}</span>
                <# }); #>
            </div>
            <p class="text-ink-3 wix-mt-4"><?php esc_html_e( 'Interactive estimator — open the live page to try the wizard and package builder.', 'wixnova' ); ?></p>
        </div>
        <?php
    }
}
