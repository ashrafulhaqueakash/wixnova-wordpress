<?php
/**
 * One-click demo import (v2 — Elementor-first).
 * Creates the 8 pages as REAL Elementor pages (_elementor_edit_mode =
 * builder, _elementor_data built only from registered Wixnova widgets,
 * elementor_header_footer template so the theme header/footer — or the
 * Elementor Theme Builder header/footer — always renders), the Elementor
 * Library templates (header, footer, singles, archives, 404), and the
 * CPT content (14 services, 9 results, 6 reviews, team, pricing plans,
 * jobs) from assets/data/wixnova-data.json.
 * Idempotent — re-running skips pages/templates/posts that already exist,
 * so it never wipes edits you made in Elementor.
 * @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', 'wixnova_demo_menu' );
function wixnova_demo_menu() {
    add_management_page( __( 'Wixnova Demo Import', 'wixnova' ), __( 'Wixnova Demo Import', 'wixnova' ), 'manage_options', 'wixnova-demo-import', 'wixnova_demo_page' );
}
function wixnova_demo_page() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    echo '<div class="wrap"><h1>' . esc_html__( 'Wixnova Demo Import', 'wixnova' ) . '</h1>';
    echo '<p>' . esc_html__( 'Creates the Wixnova pages as real Elementor pages (Home, Services, Work, Pricing, About, Careers, Contact, Get an Estimate, Blog), the Elementor Library templates (Header, Footer, Single Service, Single Work, Archive Services, Archive Work, 404), 14 services, 9 client results, 6 reviews, team members, pricing plans and jobs — all with the real copy from wixnova.com. Existing content with the same slug is skipped, so it is safe to run twice and it never overwrites your Elementor edits.', 'wixnova' ) . '</p>';
    if ( ! did_action( 'elementor/loaded' ) && ! class_exists( '\Elementor\Plugin' ) ) {
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'Elementor is not active. The demo pages will be created, but their Elementor layouts will only render once Elementor is installed and activated. Install Elementor from Plugins → Add New first for the full design.', 'wixnova' ) . '</p></div>';
    }
    if ( isset( $_POST['wixnova_import_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wixnova_import_nonce'] ) ), 'wixnova_import' ) ) {
        $result = wixnova_demo_import();
        echo '<div class="notice notice-success"><p>' . esc_html( $result ) . '</p></div>';
    }
    if ( isset( $_POST['wixnova_repair_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wixnova_repair_nonce'] ) ), 'wixnova_repair' ) ) {
        $repaired = wixnova_repair_demo_text();
        echo '<div class="notice notice-success"><p>' . esc_html( $repaired ) . '</p></div>';
    }
    echo '<form method="post"><input type="hidden" name="wixnova_import_nonce" value="' . esc_attr( wp_create_nonce( 'wixnova_import' ) ) . '">';
    submit_button( __( 'Import demo content', 'wixnova' ), 'primary' );
    echo '</form><p>' . esc_html__( 'After import: open any page with “Edit with Elementor” — every section is a Wixnova widget. To use the Elementor header/footer instead of the theme fallback, go to Templates → Theme Builder (Elementor Pro) and add the condition “Entire Site” to the Wixnova Header and Wixnova Footer templates.', 'wixnova' ) . '</p>';
    echo '<hr><h2>' . esc_html__( 'Repair demo text', 'wixnova' ) . '</h2>';
    echo '<p>' . esc_html__( 'Older demo imports stored some dashes and apostrophes literally as “u2014” / “u2019” instead of — / ’, so pages show the code instead of the character. This one-click repair replaces those literal codes in every Elementor page and template, then clears Elementor’s CSS cache. It only touches those exact codes — your own text is left alone.', 'wixnova' ) . '</p>';
    echo '<form method="post"><input type="hidden" name="wixnova_repair_nonce" value="' . esc_attr( wp_create_nonce( 'wixnova_repair' ) ) . '">';
    submit_button( __( 'Repair demo text', 'wixnova' ), 'secondary' );
    echo '</form></div>';
}
/**
 * v2.0.17: repair literal "u2014" / "u2019" text left by old demo imports.
 * Early generator versions stored em dashes / apostrophes as the literal
 * 6-character codes in _elementor_data (WordPress stripslashes had eaten
 * the backslash), so the front-end shows the code instead of — / ’. The
 * theme files themselves are clean — only the stored page data needs
 * fixing, and a theme update cannot touch it, so this targeted replace
 * runs on demand from the Demo Import page instead.
 */
function wixnova_repair_demo_text() {
    $map = array(
        'u2014' => '—',
        'u2019' => '’',
        'u2018' => '‘',
        'u201c' => '“',
        'u201d' => '”',
    );
    $posts = get_posts( array( 'post_type' => array( 'page', 'post', 'elementor_library' ), 'numberposts' => -1, 'post_status' => 'any', 'meta_key' => '_elementor_data' ) );
    $fixed_posts = 0;
    $fixed_strings = 0;
    foreach ( $posts as $p ) {
        $data = get_post_meta( $p->ID, '_elementor_data', true );
        if ( ! is_string( $data ) || '' === $data ) { continue; }
        $new = str_replace( array_keys( $map ), array_values( $map ), $data, $count );
        if ( $count > 0 ) {
            update_post_meta( $p->ID, '_elementor_data', $new );
            $fixed_posts++;
            $fixed_strings += $count;
        }
    }
    if ( class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
        \Elementor\Plugin::$instance->files_manager->clear_cache();
    }
    /* translators: %1$d fixes, %2$d pages/templates */
    return sprintf( __( 'Demo text repaired: %1$d literal codes fixed in %2$d pages/templates. If any page still shows the old text, open Elementor → Settings → Advanced → Regenerate Files & Data.', 'wixnova' ), $fixed_strings, $fixed_posts );
}
function wixnova_demo_import() {
    $data = wixnova_get_data();
    $created = 0; $skipped = 0; $last_created = false;
    // $last_created is set by $insert: meta/terms are only written for posts
    // created by THIS run, so re-running the import never overwrites edits
    // made to an existing service / result / review / team member / plan.
    $insert = function( $args ) use ( &$created, &$skipped, &$last_created ) {
        $existing = get_page_by_path( $args['post_name'], OBJECT, $args['post_type'] );
        if ( $existing ) { $skipped++; $last_created = false; return $existing->ID; }
        $id = wp_insert_post( $args );
        $last_created = ( $id && ! is_wp_error( $id ) );
        if ( $last_created ) { $created++; }
        return $id;
    };
    // Elementor pages (real Elementor data, not plain pages).
    $pages = array(
        array( 'slug' => 'home', 'title' => 'Home', 'key' => 'home' ),
        array( 'slug' => 'services', 'title' => 'Services', 'key' => 'services' ),
        array( 'slug' => 'work', 'title' => 'Work', 'key' => 'work' ),
        array( 'slug' => 'pricing', 'title' => 'Pricing', 'key' => 'pricing' ),
        array( 'slug' => 'about', 'title' => 'About', 'key' => 'about' ),
        array( 'slug' => 'careers', 'title' => 'Careers', 'key' => 'careers' ),
        array( 'slug' => 'contact', 'title' => 'Contact', 'key' => 'contact' ),
        array( 'slug' => 'estimate', 'title' => 'Get an Estimate', 'key' => 'estimate' ),
    );
    $home_id = 0; $blog_id = 0;
    foreach ( $pages as $pg ) {
        if ( get_page_by_path( $pg['slug'], OBJECT, 'page' ) ) { $skipped++; continue; }
        $id = wixnova_create_elementor_page( $pg['slug'], $pg['title'], $pg['key'] );
        if ( $id ) { $created++; if ( 'home' === $pg['slug'] ) { $home_id = $id; } }
    }
    // Blog is the posts page: a plain page (posts render through index.php).
    $blog_id = $insert( array( 'post_type' => 'page', 'post_name' => 'blog', 'post_title' => 'Blog', 'post_status' => 'publish', 'post_content' => '' ) );
    if ( $home_id ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $home_id ); }
    if ( $blog_id ) { update_option( 'page_for_posts', $blog_id ); }
    // Elementor Library templates (header, footer, singles, archives, 404).
    $templates = array(
        array( 'slug' => 'wixnova-header', 'title' => 'Wixnova Header', 'type' => 'header', 'key' => 'header' ),
        array( 'slug' => 'wixnova-footer', 'title' => 'Wixnova Footer', 'type' => 'footer', 'key' => 'footer' ),
        array( 'slug' => 'wixnova-single-service', 'title' => 'Wixnova Single Service', 'type' => 'single', 'key' => 'single-service' ),
        array( 'slug' => 'wixnova-single-work', 'title' => 'Wixnova Single Work', 'type' => 'single', 'key' => 'single-work' ),
        array( 'slug' => 'wixnova-archive-services', 'title' => 'Wixnova Archive Services', 'type' => 'archive', 'key' => 'archive-services' ),
        array( 'slug' => 'wixnova-archive-work', 'title' => 'Wixnova Archive Work', 'type' => 'archive', 'key' => 'archive-work' ),
        array( 'slug' => 'wixnova-404', 'title' => 'Wixnova 404', 'type' => 'error-404', 'key' => 'not-found' ),
    );
    foreach ( $templates as $tpl ) {
        if ( get_page_by_path( $tpl['slug'], OBJECT, 'elementor_library' ) ) { $skipped++; continue; }
        $id = wixnova_create_library_template( $tpl['slug'], $tpl['title'], $tpl['type'], $tpl['key'] );
        if ( $id ) { $created++; }
    }
    // Apply the Elementor Kit defaults (container 1360px, schemes off).
    if ( function_exists( 'wixnova_apply_elementor_kit' ) ) {
        wixnova_apply_elementor_kit();
    }
    // Service categories + services.
    $cats = array();
    foreach ( (array) wixnova_data_get( 'services', array() ) as $s ) {
        $term = term_exists( $s['cat'], 'service_category' );
        if ( ! $term ) { $term = wp_insert_term( $s['cat'], 'service_category' ); }
        $cats[ $s['cat'] ] = is_array( $term ) ? $term['term_id'] : 0;
        $id = $insert( array( 'post_type' => 'service', 'post_name' => sanitize_title( $s['id'] ), 'post_title' => $s['name'], 'post_status' => 'publish', 'post_content' => $s['pill'], 'menu_order' => 0 ) );
        if ( $id && $last_created ) {
            wp_set_post_terms( $id, array( $cats[ $s['cat'] ] ), 'service_category' );
            update_post_meta( $id, '_wixnova_icon', $s['icon'] );
            update_post_meta( $id, '_wixnova_pill', $s['pill'] );
            update_post_meta( $id, '_wixnova_bullets', implode( "\n", $s['bullets'] ) );
        }
    }
    // v2.0.16: the bundled case studies were replaced with the live site's 9
    // (CloudBase, Lumen Health, AINC, AuxiAgents, Metadata ONE, MGT Gear,
    // Quantminds, GoFast, Northwind Outfitters). Remove the old bundled work
    // posts — but ONLY when they still carry the exact old demo values, so a
    // case study the user edited (or created herself) is never touched.
    // CloudBase is in both sets: it is removed here and re-created below
    // with the live copy, so its card matches the live site.
    $legacy_work = array(
        'retailflow' => array( 'SEO & Web Dev', '3× organic traffic', 'Organic traffic tripled within 3 months' ),
        'nexarealty' => array( 'Meta Lead Gen', '−62% cost per lead', 'Meta ads rebuilt from targeting to landing pages' ),
        'fitforge' => array( 'Branding', 'New identity', 'A sharp, consistent identity that elevated perception' ),
        'techsprint' => array( 'Growth Plan', 'One team', 'Design, dev, SEO and ads under one contact point' ),
        'tastehub' => array( 'Social Campaign', '+12,000 followers', '12,000+ new followers in 45 days' ),
        'cloudbase' => array( 'UI/UX Design', '+200% trial signups', 'Bounce −38%, time on site doubled' ),
        'northwind-saas' => array( 'Funnel rebuild', '2× trial signups', 'Funnel rebuilt in 6 weeks' ),
        'aster-health' => array( 'Branding', '−31% CAC', 'A premium brand — CAC down 31% in one quarter' ),
        'halo-fintech' => array( 'Website', 'Seed closed', 'Investor-grade site in a month' ),
    );
    $removed = 0;
    foreach ( $legacy_work as $slug => $legacy ) {
        $old = get_page_by_path( $slug, OBJECT, 'work' );
        if ( ! $old || 'publish' !== $old->post_status ) { continue; }
        if ( get_post_meta( $old->ID, '_wixnova_service', true ) !== $legacy[0]
            || get_post_meta( $old->ID, '_wixnova_metric', true ) !== $legacy[1]
            || get_post_meta( $old->ID, '_wixnova_headline', true ) !== $legacy[2] ) { continue; }
        if ( wp_delete_post( $old->ID, true ) ) { $removed++; }
    }
    // Work results.
    foreach ( (array) wixnova_data_get( 'results', array() ) as $r ) {
        $quote = '';
        $all_reviews = wixnova_data_get( 'reviews', array() );
        $all_video = wixnova_data_get( 'videoQuotes', array() );
        if ( isset( $r['reviewIndex'] ) && isset( $all_reviews[ $r['reviewIndex'] ]['quote'] ) ) { $quote = $all_reviews[ $r['reviewIndex'] ]['quote']; }
        if ( isset( $r['videoIndex'] ) && isset( $all_video[ $r['videoIndex'] ]['quote'] ) ) { $quote = $all_video[ $r['videoIndex'] ]['quote']; }
        $id = $insert( array( 'post_type' => 'work', 'post_name' => sanitize_title( $r['client'] ), 'post_title' => $r['client'], 'post_status' => 'publish', 'post_content' => $quote ) );
        if ( $id && $last_created ) {
            $term_ids = array();
            foreach ( (array) $r['cats'] as $cat ) {
                $label = $cat;
                foreach ( (array) wixnova_data_get( 'resultFilters', array() ) as $f ) { if ( $f['id'] === $cat ) { $label = $f['label']; } }
                $t = term_exists( $label, 'work_category' );
                if ( ! $t ) { $t = wp_insert_term( $label, 'work_category', array( 'slug' => $cat ) ); }
                if ( is_array( $t ) ) { $term_ids[] = $t['term_id']; }
            }
            if ( $term_ids ) { wp_set_post_terms( $id, $term_ids, 'work_category' ); }
            update_post_meta( $id, '_wixnova_service', $r['service'] );
            update_post_meta( $id, '_wixnova_metric', $r['metric'] );
            update_post_meta( $id, '_wixnova_headline', $r['headline'] );
            update_post_meta( $id, '_wixnova_person', $r['person'] );
        }
    }
    // Reviews.
    foreach ( (array) wixnova_data_get( 'reviews', array() ) as $t ) {
        $id = $insert( array( 'post_type' => 'testimonial', 'post_name' => sanitize_title( $t['name'] ), 'post_title' => $t['name'], 'post_status' => 'publish', 'post_content' => $t['quote'] ) );
        if ( $id && $last_created ) { update_post_meta( $id, '_wixnova_role', $t['role'] ); update_post_meta( $id, '_wixnova_service', $t['service'] ); }
    }
    // Team.
    foreach ( (array) wixnova_data_get( 'team', array() ) as $m ) {
        $id = $insert( array( 'post_type' => 'team', 'post_name' => sanitize_title( $m['name'] ), 'post_title' => $m['name'], 'post_status' => 'publish', 'post_content' => $m['bio'] ) );
        if ( $id && $last_created ) {
            update_post_meta( $id, '_wixnova_role', $m['role'] );
            if ( ! empty( $m['email'] ) ) { update_post_meta( $id, '_wixnova_email', $m['email'] ); }
            if ( ! empty( $m['linkedin'] ) ) { update_post_meta( $id, '_wixnova_linkedin', $m['linkedin'] ); }
        }
    }
    // Pricing plans.
    $pricing_data = wixnova_data_get( 'pricing', array() );
    $subscriptions = isset( $pricing_data['subscriptions'] ) ? $pricing_data['subscriptions'] : array();
    foreach ( (array) $subscriptions as $p ) {
        $id = $insert( array( 'post_type' => 'pricing_plan', 'post_name' => sanitize_title( $p['name'] ), 'post_title' => $p['name'], 'post_status' => 'publish', 'post_content' => $p['desc'] ) );
        if ( $id && $last_created ) {
            update_post_meta( $id, '_wixnova_label', $p['label'] );
            update_post_meta( $id, '_wixnova_price', $p['price'] );
            update_post_meta( $id, '_wixnova_per', $p['per'] );
            update_post_meta( $id, '_wixnova_cta', $p['cta'] );
            update_post_meta( $id, '_wixnova_best_for', $p['bestFor'] );
            update_post_meta( $id, '_wixnova_features', implode( "\n", $p['features'] ) );
            update_post_meta( $id, '_wixnova_featured', ! empty( $p['featured'] ) ? '1' : '' );
        }
    }
    // Jobs (v2.0.15): the three roles from the live redesign site
    // (wixnova.store/redesign/careers/, read 2026-12-05) — each Remote,
    // Full-time, marked "(Demo content)" on the live site itself, so the
    // import marks them the same way (_wixnova_job_demo) and the Careers
    // widget + single-job page show the sticker. The live site shows no
    // department, salary or deadline for any role, so those stay blank
    // (blank fields hide on the page) instead of inventing values.
    // post_content is the live "About the Role" paragraph; the lists go
    // into the Job Details meta box. The general application stays: the
    // live site closes with "Do not see the right role? Send your CV
    // anyway — we keep strong profiles on file for future openings."
    $live_jobs = array(
        array(
            'slug' => 'digital-marketing-executive',
            'title' => __( 'Digital Marketing Executive', 'wixnova' ),
            'about' => __( 'You will manage campaigns for our clients, from strategy and setup to reporting and optimisation.', 'wixnova' ),
            'responsibilities' => "Plan and manage Meta, Google and SEO campaigns\nTrack results and report on performance weekly\nSuggest improvements and new campaign ideas\nWork with the design team on ad creatives",
            'requirements' => "Experience running paid ads and organic campaigns\nComfortable with Meta Ads and Google Ads\nGood written and spoken English",
            'nice_to_have' => '',
        ),
        array(
            'slug' => 'graphic-motion-designer',
            'title' => __( 'Graphic & Motion Designer', 'wixnova' ),
            'about' => __( 'You will design branding, social media creatives and short animations for a range of clients, from first concept to final files.', 'wixnova' ),
            'responsibilities' => "Design branding, social posts and marketing visuals\nCreate short animations and motion graphics\nPrepare files for print and digital use\nFollow brand guidelines and project briefs",
            'requirements' => "Strong portfolio in graphic and motion design\nConfident using Figma, Illustrator and After Effects\nCareful with details and deadlines",
            'nice_to_have' => '',
        ),
        array(
            'slug' => 'wordpress-elementor-developer',
            'title' => __( 'WordPress & Elementor Developer', 'wixnova' ),
            'about' => __( 'You will build and maintain client websites on WordPress, working closely with our designers and project managers to turn approved designs into fast, accessible pages.', 'wixnova' ),
            'responsibilities' => "Build pages and templates with Elementor and custom code\nDevelop and maintain custom post types and fields\nOptimise sites for speed, security and SEO\nTest across devices and fix issues quickly",
            'requirements' => "Solid experience with WordPress, PHP, HTML, CSS and JavaScript\nComfortable with Elementor and ACF or similar tools\nGood communication and attention to detail",
            'nice_to_have' => "WooCommerce experience\nFamiliarity with Tailwind CSS",
        ),
    );
    foreach ( $live_jobs as $job ) {
        $id = $insert( array( 'post_type' => 'job', 'post_name' => $job['slug'], 'post_title' => $job['title'], 'post_status' => 'publish', 'post_content' => $job['about'] ) );
        if ( $id && $last_created ) {
            update_post_meta( $id, '_wixnova_job_location', 'Remote' );
            update_post_meta( $id, '_wixnova_job_type', 'Full-time' );
            update_post_meta( $id, '_wixnova_job_responsibilities', $job['responsibilities'] );
            update_post_meta( $id, '_wixnova_job_requirements', $job['requirements'] );
            if ( '' !== $job['nice_to_have'] ) { update_post_meta( $id, '_wixnova_job_nice_to_have', $job['nice_to_have'] ); }
            update_post_meta( $id, '_wixnova_job_demo', '1' );
        }
    }
    $insert( array( 'post_type' => 'job', 'post_name' => 'general-application', 'post_title' => __( 'General Application — Introduce Yourself', 'wixnova' ), 'post_status' => 'publish', 'post_content' => __( 'We hire for trajectory, not titles. Send a short note, a few links, and what you’d want to build with us. We read every message and reply within five business days.', 'wixnova' ) ) );
    // Menus: Primary + Footer.
    $menu = wp_get_nav_menu_object( 'Primary' );
    if ( ! $menu ) {
        $menu_id = wp_create_nav_menu( 'Primary' );
        $items = array( 'Home' => '/', 'Services' => '/services/', 'Work' => '/work/', 'Pricing' => '/pricing/', 'About' => '/about/', 'Careers' => '/careers/', 'Contact' => '/contact/' );
        foreach ( $items as $label => $url ) {
            wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $label, 'menu-item-url' => home_url( $url ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
        }
        $locs = get_theme_mod( 'nav_menu_locations' );
        $locs['primary'] = $menu_id; $locs['footer'] = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locs );
    }
    update_option( 'wixnova_demo_imported', time() );
    flush_rewrite_rules();
    /* translators: %1$d created, %2$d skipped */
    $message = sprintf( __( 'Demo import complete: %1$d items created, %2$d skipped (already existed).', 'wixnova' ), $created, $skipped );
    if ( $removed > 0 ) {
        /* translators: %d removed */
        $message .= ' ' . sprintf( __( '%d old bundled case studies removed.', 'wixnova' ), $removed );
    }
    return $message;
}
