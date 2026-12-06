<?php
/**
 * Elementor data layer (v2 — Elementor-first).
 * Builds real Elementor pages (_elementor_data) from the registered
 * Wixnova widgets, and Elementor Library templates (header, footer,
 * singles, archives, 404). Layouts are generated from a single spec by
 * tools/generate-elementor-data.py — edit the spec there and re-run it,
 * do not hand-edit the layout functions below.
 *
 * Every widget referenced here exists in inc/elementor-widgets/ and is
 * registered in inc/elementor.php. All copy is the real wixnova.com copy.
 *
 * @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Unique 7-character Elementor element ID. */
function wixnova_el_id() {
    static $used = array();
    do {
        $id = strtolower( substr( str_replace( array( '+', '/', '=' ), '', base64_encode( random_bytes( 6 ) ) ), 0, 7 ) );
    } while ( isset( $used[ $id ] ) );
    $used[ $id ] = true;
    return $id;
}

/** One Elementor widget element. Repeater items get their own IDs. */
function wixnova_el_widget( $type, $settings = array() ) {
    foreach ( $settings as $key => $val ) {
        if ( is_array( $val ) && ! empty( $val ) && isset( $val[0] ) && is_array( $val[0] ) ) {
            foreach ( $val as $i => $item ) {
                $settings[ $key ][ $i ] = array_merge( array( '_id' => wixnova_el_id() ), $item );
            }
        }
    }
    return array(
        'id' => wixnova_el_id(),
        'elType' => 'widget',
        'widgetType' => $type,
        'settings' => $settings,
        'elements' => array(),
    );
}

/** One Elementor column holding widgets. */
function wixnova_el_column( $widgets, $width = 100 ) {
    return array(
        'id' => wixnova_el_id(),
        'elType' => 'column',
        'settings' => array( '_column_size' => $width, '_inline_size' => $width ),
        'elements' => $widgets,
        'isInner' => false,
    );
}

/** One Elementor section holding columns. */
function wixnova_el_section( $columns, $settings = array() ) {
    return array(
        'id' => wixnova_el_id(),
        'elType' => 'section',
        'settings' => $settings,
        'elements' => $columns,
        'isInner' => false,
    );
}

function wixnova_el_page_elements( $key ) {
    switch ( $key ) {
        case 'home':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'hero_showreel', array(
                'label' => 'Full-stack growth partner',
                'line1' => 'Design without',
                'line2' => 'limits.',
                'lead' => 'From stunning websites and immersive brand identities to AI-powered marketing and paid advertising — Wixnova delivers scalable digital solutions engineered for compounding growth.',
                'showreel_source' => 'data',
                'primary_text' => 'Book a strategy call',
                'primary_url' => array(
                    'url' => '/contact/',
                ),
                'secondary_text' => 'See capabilities',
                'secondary_url' => array(
                    'url' => '/services/',
                ),
                'stickers' => array(
                    array(
                        'text' => 'Full-stack growth partner',
                        'variant' => '',
                        'rotate' => array(
                            'unit' => 'deg',
                            'size' => -7,
                        ),
                    ),
                    array(
                        'text' => '14 services · 1 team',
                        'variant' => 'lime',
                        'rotate' => array(
                            'unit' => 'deg',
                            'size' => 5,
                        ),
                    ),
                    array(
                        'text' => '0 lock-in contracts',
                        'variant' => '',
                        'rotate' => array(
                            'unit' => 'deg',
                            'size' => -4,
                        ),
                    ),
                ),
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'stats_countup', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'marquee', array(
                'band1_phrases' => array(
                    array(
                        'phrase' => 'Design without limits',
                    ),
                    array(
                        'phrase' => 'Build',
                    ),
                    array(
                        'phrase' => 'Grow',
                    ),
                    array(
                        'phrase' => 'No lock-in',
                    ),
                    array(
                        'phrase' => 'Onboard in 48h',
                    ),
                ),
                'band1_style' => 'lime',
                'band1_reverse' => '',
                'band2_phrases' => array(
                    array(
                        'phrase' => '14 services',
                    ),
                    array(
                        'phrase' => 'One seamless engagement',
                    ),
                    array(
                        'phrase' => 'Senior team only',
                    ),
                    array(
                        'phrase' => 'Compounding growth',
                    ),
                ),
                'band2_style' => 'ink',
                'band2_reverse' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'client_roster', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'who_we_are', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'featured_services', array(
                'label' => 'Capabilities',
                'line1' => '14 services.',
                'line2' => 'One engagement.',
                'source' => 'data',
                'cta_text' => 'See all 14 services',
                'cta_url' => array(
                    'url' => '/services/',
                ),
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'process_steps', array(
                'label' => 'The process',
                'line1' => 'Onboarding to growth',
                'line2' => 'in 5 steps.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array( 'background_background' => 'classic', 'background_color' => '#E8EBDD' ) ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'comparison_table', array(
                'label' => 'Why Wixnova',
                'line1' => 'Wixnova vs.',
                'line2' => 'the alternatives',
                'lead' => 'See exactly why a Wixnova subscription outperforms hiring in-house, managing freelancers, or working with a traditional agency.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'work_grid', array(
                'label' => 'Client results',
                'line1' => 'Results you',
                'line2' => 'can measure.',
                'source' => 'data',
                'layout' => 'grid',
                'count' => 9,
                'show_filters' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'brand_interlude', array(
                'line1' => 'ONE BRAND.',
                'line2' => 'ALL SOLUTIONS.',
                'outline' => '',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'principles', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'reviews_stack', array(
                'label' => 'Client reviews',
                'line1' => 'Don\'t take',
                'line2' => 'our word for it.',
                'source' => 'data',
                'show_rating' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'video_quotes', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'team', array(
                'label' => 'The people behind it',
                'line1' => 'Meet the',
                'line2' => 'leadership.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'stack_industries', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'pricing_plans', array(
                'label' => 'Pricing',
                'line1' => 'Flat-monthly plans.',
                'line2' => 'No surprises.',
                'source' => 'data',
                'show_projects' => '',
                'show_tabs' => '',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'faq_chat', array(
                'label' => 'FAQ',
                'line1' => 'Got any',
                'line2' => 'questions?',
                'intro' => 'Straight answers to the things every smart buyer wants to know. Can’t find yours? We’ll reply within a few hours.',
                'set' => 'general',
                'first_open' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'services':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => 'Capabilities',
                'line1' => '14 services.',
                'line2' => 'One engagement.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'services_grid', array(
                'source' => 'data',
                'layout' => 'grid',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'process_steps', array(
                'label' => 'The process',
                'line1' => 'Onboarding to growth',
                'line2' => 'in 5 steps.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array( 'background_background' => 'classic', 'background_color' => '#E8EBDD' ) ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'stack_industries', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'team', array(
                'label' => 'The people behind it',
                'line1' => 'Meet the',
                'line2' => 'leadership.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'comparison_table', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'pricing_plans', array(
                'label' => 'Pricing',
                'line1' => 'Flat-monthly plans.',
                'line2' => 'No surprises.',
                'source' => 'data',
                'show_projects' => 'yes',
                'show_tabs' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'faq_chat', array(
                'label' => 'FAQ',
                'line1' => 'Got any',
                'line2' => 'questions?',
                'set' => 'services',
                'first_open' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'marquee', array(
                'band1_phrases' => array(
                    array(
                        'phrase' => 'Design without limits',
                    ),
                    array(
                        'phrase' => 'Build',
                    ),
                    array(
                        'phrase' => 'Grow',
                    ),
                    array(
                        'phrase' => 'No lock-in',
                    ),
                    array(
                        'phrase' => 'Onboard in 48h',
                    ),
                ),
                'band1_style' => 'lime',
                'band1_reverse' => '',
                'band2_phrases' => array(
                    array(
                        'phrase' => '14 services',
                    ),
                    array(
                        'phrase' => 'One seamless engagement',
                    ),
                    array(
                        'phrase' => 'Senior team only',
                    ),
                    array(
                        'phrase' => 'Compounding growth',
                    ),
                ),
                'band2_style' => 'ink',
                'band2_reverse' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'work':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => 'Client results',
                'line1' => 'Results you',
                'line2' => 'can measure.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'work_grid', array(
                'label' => 'Client results',
                'source' => 'data',
                'layout' => 'case-feature',
                'count' => 9,
                'show_filters' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'brand_interlude', array(
                'line1' => 'ONE BRAND.',
                'line2' => 'ALL SOLUTIONS.',
                'outline' => '',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'reviews_stack', array(
                'source' => 'data',
                'show_rating' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'video_quotes', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'marquee', array(
                'band1_phrases' => array(
                    array(
                        'phrase' => 'Design without limits',
                    ),
                    array(
                        'phrase' => 'Build',
                    ),
                    array(
                        'phrase' => 'Grow',
                    ),
                    array(
                        'phrase' => 'No lock-in',
                    ),
                    array(
                        'phrase' => 'Onboard in 48h',
                    ),
                ),
                'band1_style' => 'lime',
                'band1_reverse' => '',
                'band2_phrases' => array(
                    array(
                        'phrase' => '14 services',
                    ),
                    array(
                        'phrase' => 'One seamless engagement',
                    ),
                    array(
                        'phrase' => 'Senior team only',
                    ),
                    array(
                        'phrase' => 'Compounding growth',
                    ),
                ),
                'band2_style' => 'ink',
                'band2_reverse' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'pricing':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'pricing_plans', array(
                'label' => 'Pricing',
                'line1' => 'Pick a plan.',
                'line2' => 'Queue tickets. Ship.',
                'source' => 'data',
                'show_projects' => 'yes',
                'show_tabs' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'comparison_table', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'process_steps', array(
                'label' => 'The process',
                'line1' => 'Onboarding to growth',
                'line2' => 'in 5 steps.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array( 'background_background' => 'classic', 'background_color' => '#E8EBDD' ) ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'faq_chat', array(
                'label' => 'FAQ',
                'line1' => 'Got any',
                'line2' => 'questions?',
                'set' => 'general',
                'first_open' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'about':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'about_story', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'stats_countup', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'who_we_are', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'principles', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'team', array(
                'label' => 'The people behind it',
                'line1' => 'Meet the',
                'line2' => 'leadership.',
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'stack_industries', array(
                'source' => 'data',
            ) ),
            ), 100 ),
        ), array( 'background_background' => 'classic', 'background_color' => '#E8EBDD' ) ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'reviews_stack', array(
                'source' => 'data',
                'show_rating' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'marquee', array(
                'band1_phrases' => array(
                    array(
                        'phrase' => 'Design without limits',
                    ),
                    array(
                        'phrase' => 'Build',
                    ),
                    array(
                        'phrase' => 'Grow',
                    ),
                    array(
                        'phrase' => 'No lock-in',
                    ),
                    array(
                        'phrase' => 'Onboard in 48h',
                    ),
                ),
                'band1_style' => 'lime',
                'band1_reverse' => '',
                'band2_phrases' => array(
                    array(
                        'phrase' => '14 services',
                    ),
                    array(
                        'phrase' => 'One seamless engagement',
                    ),
                    array(
                        'phrase' => 'Senior team only',
                    ),
                    array(
                        'phrase' => 'Compounding growth',
                    ),
                ),
                'band2_style' => 'ink',
                'band2_reverse' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'careers':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'careers', array(
                'source' => 'data',
                'show_jobs' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'marquee', array(
                'band1_phrases' => array(
                    array(
                        'phrase' => 'Design without limits',
                    ),
                    array(
                        'phrase' => 'Build',
                    ),
                    array(
                        'phrase' => 'Grow',
                    ),
                    array(
                        'phrase' => 'No lock-in',
                    ),
                    array(
                        'phrase' => 'Onboard in 48h',
                    ),
                ),
                'band1_style' => 'lime',
                'band1_reverse' => '',
                'band2_phrases' => array(
                    array(
                        'phrase' => '14 services',
                    ),
                    array(
                        'phrase' => 'One seamless engagement',
                    ),
                    array(
                        'phrase' => 'Senior team only',
                    ),
                    array(
                        'phrase' => 'Compounding growth',
                    ),
                ),
                'band2_style' => 'ink',
                'band2_reverse' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'button_talk', array(
                'text' => 'Introduce yourself',
                'url' => array(
                    'url' => '/contact/',
                ),
                'variant' => 'lime',
                'size' => 'lg',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'contact':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => 'Contact',
                'line1' => 'Let\'s talk',
                'line2' => 'growth.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'contact_form', array(
                'title' => 'Send us a message',
                'intro' => 'Prefer email? Fill this in and we’ll respond within 24 hours.',
                'show_expect' => 'yes',
                'button_text' => 'Send message',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'faq_chat', array(
                'label' => 'FAQ',
                'line1' => 'Got any',
                'line2' => 'questions?',
                'set' => 'contact',
                'first_open' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'estimate':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => 'Estimate',
                'line1' => 'Build your',
                'line2' => 'package.',
                'lead' => 'Pick a plan, add what you need, and see the cost before you ever get on a call.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'stats_countup', array(
                'source' => 'manual',
                'columns' => 3,
                'columns_tablet' => 3,
                'columns_mobile' => 1,
                'stats' => array(
                    array(
                        'value' => 0,
                        'suffix' => '',
                        'label' => 'Lock-in contracts',
                    ),
                    array(
                        'value' => 48,
                        'suffix' => 'h',
                        'label' => 'Onboarding time',
                    ),
                    array(
                        'value' => 14,
                        'suffix' => 'd',
                        'label' => 'Notice to pause',
                    ),
                ),
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'estimate_calculator', array(
                'line1' => '',
                'line2' => '',
                'lead' => '',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'faq_chat', array(
                'label' => 'FAQ',
                'line1' => 'Before you',
                'line2' => 'decide.',
                'intro' => '',
                'set' => 'manual',
                'first_open' => 'yes',
                'items' => array(
                    array(
                        'q' => 'Is there a minimum contract length?',
                        'a' => 'No. Every Wixnova plan is month-to-month with no lock-in contracts and no cancellation penalties. You can upgrade, pause, or cancel at any time. We earn your business every single month through results — not paperwork.',
                    ),
                    array(
                        'q' => 'How quickly can you actually get started?',
                        'a' => 'Extremely quickly. Once you select a plan, we initiate our onboarding process and have your dedicated account contact assigned, your current digital state audited, and your 30/60/90-day growth roadmap in place within 48 hours. Active work begins in the same week.',
                    ),
                    array(
                        'q' => 'What makes Wixnova different from other agencies?',
                        'a' => 'Three things: scope, accountability, and speed. Most agencies specialise in one or two areas and outsource the rest. Wixnova handles everything in-house — design, development, SEO, paid ads, content, and automation — under one monthly subscription with a single point of contact. No finger-pointing, no delays, no hidden costs.',
                    ),
                    array(
                        'q' => 'What if I\'m not happy with the work?',
                        'a' => 'We operate with unlimited revisions within scope until you\'re completely satisfied. If something isn\'t right, we fix it — no arguments, no additional charges. Our 98% client satisfaction rate and month-to-month model means we\'re always incentivised to do great work, not just adequate work.',
                    ),
                    array(
                        'q' => 'Do I need to provide content and copy?',
                        'a' => 'No. On Growth plans and above, our team handles all copywriting, content creation, and creative production. We conduct a thorough onboarding to understand your brand voice and business goals — then we create everything. You simply review and approve.',
                    ),
                    array(
                        'q' => 'How does billing and payment work?',
                        'a' => 'Plans are billed monthly, in advance, via secure payment link. There are no setup fees, no hidden costs, and no surprises. Ad spend (for Meta or Google campaigns) is billed separately directly to your ad accounts — we manage the campaigns, you control the budget.',
                    ),
                    array(
                        'q' => 'Can I upgrade or change my plan later?',
                        'a' => 'Absolutely. You can upgrade at any time and we\'ll immediately expand the scope of services. Downgrading is equally simple — just give us notice before your next billing date. We accommodate your business at every stage of growth.',
                    ),
                    array(
                        'q' => 'What industries do you work with?',
                        'a' => 'We\'ve delivered results across 22+ industries including e-commerce, real estate, SaaS, healthcare, education, hospitality, fitness, legal, finance, and more. Our strategy-first approach means we learn your industry deeply before executing — not a one-size-fits-all template approach.',
                    ),
                ),
            ) ),
            ), 100 ),
        ), array() ),
            );
        default:
            return array();
    }
}

function wixnova_el_library_elements( $key ) {
    switch ( $key ) {
        case 'header':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'heading', array(
                'title' => 'WIXNOVA',
                'header_size' => 'h2',
                'align' => 'left',
            ) ),
            ), 25 ),
            wixnova_el_column( array(
                    wixnova_el_widget( 'text-editor', array(
                'editor' => '<p style="text-align:center"><a href="/services/">Services</a> · <a href="/work/">Results</a> · <a href="/pricing/">Pricing</a> · <a href="/about/">About</a> · <a href="/careers/">Careers</a> · <a href="/contact/">Contact</a></p>',
            ) ),
            ), 50 ),
            wixnova_el_column( array(
                    wixnova_el_widget( 'button_talk', array(
                'text' => 'Book a Call',
                'url' => array(
                    'url' => '/contact/',
                ),
                'variant' => '',
                'size' => '',
            ) ),
            ), 25 ),
        ), array() ),
            );
        case 'footer':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'footer_cta', array(
                'heading' => 'Your growth starts now. Not later.',
                'text' => 'Join ambitious businesses that chose Wixnova to build, create, and grow. No lock-in contracts — just results.',
                'primary_text' => 'Book free discovery call',
                'primary_url' => array(
                    'url' => '/contact/',
                ),
                'secondary_text' => 'View plans',
                'secondary_url' => array(
                    'url' => '/pricing/',
                ),
                'email' => 'hello@wixnova.com',
                'footer_line' => 'A remote-first agency engineering bold brands across the universe of design, code & growth.',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'newsletter', array(
                'title' => 'Monthly growth notes',
                'placeholder' => 'you@company.com',
                'button_label' => 'Subscribe',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'single-service':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'service_detail', array(
                'service_id' => 'current',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'faq_chat', array(
                'label' => 'FAQ',
                'line1' => 'Got any',
                'line2' => 'questions?',
                'set' => 'services',
                'first_open' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'button_talk', array(
                'text' => 'Start with this service',
                'url' => array(
                    'url' => '/contact/',
                ),
                'variant' => 'lime',
                'size' => 'lg',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'single-work':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'work_detail', array() ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'button_talk', array(
                'text' => 'Get results like this',
                'url' => array(
                    'url' => '/contact/',
                ),
                'variant' => '',
                'size' => 'lg',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'archive-services':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => 'Capabilities',
                'line1' => '14 services.',
                'line2' => 'One engagement.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'services_grid', array(
                'source' => 'cpt',
                'layout' => 'grid',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'archive-work':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => 'Client results',
                'line1' => 'Results you',
                'line2' => 'can measure.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'work_grid', array(
                'source' => 'cpt',
                'layout' => 'grid',
                'count' => 9,
                'show_filters' => 'yes',
            ) ),
            ), 100 ),
        ), array() ),
            );
        case 'not-found':
            return array(
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'section_heading', array(
                'label' => '404 — Not found',
                'line1' => 'Lost in',
                'line2' => 'the lime.',
                'align' => 'center',
            ) ),
            ), 100 ),
        ), array() ),
                wixnova_el_section( array(
            wixnova_el_column( array(
                    wixnova_el_widget( 'button_talk', array(
                'text' => 'Back home',
                'url' => array(
                    'url' => '/',
                ),
                'variant' => '',
                'size' => 'lg',
            ) ),
            ), 100 ),
        ), array() ),
            );
        default:
            return array();
    }
}
/** Create a real Elementor page. Returns the post ID.
 * If the page already exists its ID is returned untouched — _elementor_data
 * is NEVER overwritten, so re-running the import can never wipe edits made
 * in Elementor (v2.0.2 hardening; the old code refreshed existing pages). */
function wixnova_create_elementor_page( $slug, $title, $page_key ) {
    $existing = get_page_by_path( $slug, OBJECT, 'page' );
    if ( $existing ) {
        return $existing->ID;
    }
    $elements = wixnova_el_page_elements( $page_key );
    if ( ! $elements ) {
        return 0;
    }
    $args = array(
        'post_type' => 'page',
        'post_title' => $title,
        'post_status' => 'publish',
        'post_content' => '',
        'post_name' => $slug,
    );
    $id = wp_insert_post( $args );
    if ( ! $id || is_wp_error( $id ) ) {
        return 0;
    }
    update_post_meta( $id, '_elementor_edit_mode', 'builder' );
    update_post_meta( $id, '_elementor_template_type', 'wp-page' );
    update_post_meta( $id, '_elementor_data', wp_json_encode( $elements ) );
    update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
    // Full-width theme header/footer (NOT blank canvas): the theme header
    // renders the Elementor header location first and falls back to the
    // Wixnova header, so the page never loses its header/footer.
    update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
    return $id;
}

/** Create an Elementor Library template. Returns the post ID.
 * As with pages, an existing template is returned untouched — its
 * _elementor_data is never overwritten (v2.0.2). */
function wixnova_create_library_template( $slug, $title, $type, $template_key ) {
    $existing = get_page_by_path( $slug, OBJECT, 'elementor_library' );
    if ( $existing ) {
        return $existing->ID;
    }
    $elements = wixnova_el_library_elements( $template_key );
    if ( ! $elements ) {
        return 0;
    }
    $args = array(
        'post_type' => 'elementor_library',
        'post_title' => $title,
        'post_status' => 'publish',
        'post_content' => '',
        'post_name' => $slug,
    );
    $id = wp_insert_post( $args );
    if ( ! $id || is_wp_error( $id ) ) {
        return 0;
    }
    update_post_meta( $id, '_elementor_edit_mode', 'builder' );
    update_post_meta( $id, '_elementor_template_type', $type );
    update_post_meta( $id, '_elementor_data', wp_json_encode( $elements ) );
    update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
    update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
    wixnova_el_apply_template_conditions( $id, $type, $template_key );
    return $id;
}

/**
 * Try to assign Theme Builder conditions (Elementor Pro). Conditions are
 * stored in the _elementor_conditions post meta; if Pro is not active the
 * meta is harmless and the README documents the 2-click manual assignment
 * (Templates > Theme Builder > Header/Footer > Add Condition: Entire Site).
 */
function wixnova_el_apply_template_conditions( $post_id, $type, $template_key ) {
    $conditions = array();
    if ( 'header' === $type || 'footer' === $type ) {
        $conditions = array( 'include/entire_site' );
    } elseif ( 'single' === $type && 'single-service' === $template_key ) {
        $conditions = array( 'include/singular/service' );
    } elseif ( 'single' === $type && 'single-work' === $template_key ) {
        $conditions = array( 'include/singular/work' );
    } elseif ( 'archive' === $type && 'archive-services' === $template_key ) {
        $conditions = array( 'include/archive/service_category', 'include/archive/service' );
    } elseif ( 'archive' === $type && 'archive-work' === $template_key ) {
        $conditions = array( 'include/archive/work_category', 'include/archive/work' );
    } elseif ( 'error-404' === $type ) {
        $conditions = array( 'include/error-404' );
    }
    if ( $conditions ) {
        update_post_meta( $post_id, '_elementor_conditions', $conditions );
    }
    // Elementor Pro's conditions manager reads the same _elementor_conditions
    // meta, so no direct API call is needed here.
}

/** Elementor template-export format for one layout (for the JSON files). */
function wixnova_el_export( $title, $type, $elements ) {
    return array(
        'version' => '0.4',
        'title' => $title,
        'type' => $type,
        'content' => $elements,
        'page_settings' => array( 'hide_title' => 'yes' ),
    );
}
