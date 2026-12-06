<?php
/** Custom post types + taxonomies for the Wixnova clone. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', 'wixnova_register_cpts' );
function wixnova_register_cpts() {
    $cpts = array(
        'service' => array( 'singular' => __( 'Service', 'wixnova' ), 'plural' => __( 'Services', 'wixnova' ), 'icon' => 'dashicons-admin-tools', 'slug' => 'services', 'archive' => 'all-services', 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ) ),
        'work' => array( 'singular' => __( 'Work / Result', 'wixnova' ), 'plural' => __( 'Work', 'wixnova' ), 'icon' => 'dashicons-portfolio', 'slug' => 'work', 'archive' => 'all-work', 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ) ),
        'team' => array( 'singular' => __( 'Team Member', 'wixnova' ), 'plural' => __( 'Team', 'wixnova' ), 'icon' => 'dashicons-groups', 'slug' => 'team', 'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ),
        'job' => array( 'singular' => __( 'Job', 'wixnova' ), 'plural' => __( 'Jobs', 'wixnova' ), 'icon' => 'dashicons-businessman', 'slug' => 'careers', 'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ),
        'testimonial' => array( 'singular' => __( 'Testimonial', 'wixnova' ), 'plural' => __( 'Testimonials', 'wixnova' ), 'icon' => 'dashicons-format-quote', 'slug' => 'testimonials', 'supports' => array( 'title', 'editor', 'page-attributes' ) ),
        'pricing_plan' => array( 'singular' => __( 'Pricing Plan', 'wixnova' ), 'plural' => __( 'Pricing Plans', 'wixnova' ), 'icon' => 'dashicons-tag', 'slug' => 'pricing-plans', 'supports' => array( 'title', 'editor', 'page-attributes' ) ),
    );
    foreach ( $cpts as $type => $c ) {
        register_post_type( $type, array(
            'labels' => array( 'name' => $c['plural'], 'singular_name' => $c['singular'], 'add_new_item' => sprintf( __( 'Add New %s', 'wixnova' ), $c['singular'] ), 'edit_item' => sprintf( __( 'Edit %s', 'wixnova' ), $c['singular'] ) ),
            'public' => true, 'show_in_rest' => true, 'menu_icon' => $c['icon'],
            'supports' => $c['supports'], 'has_archive' => isset( $c['archive'] ) ? $c['archive'] : false,
            'rewrite' => array( 'slug' => $c['slug'] ),
        ) );
    }
    register_taxonomy( 'service_category', 'service', array(
        'labels' => array( 'name' => __( 'Service Categories', 'wixnova' ), 'singular_name' => __( 'Service Category', 'wixnova' ) ),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => array( 'slug' => 'service-category' ),
    ) );
    register_taxonomy( 'work_category', 'work', array(
        'labels' => array( 'name' => __( 'Work Categories', 'wixnova' ), 'singular_name' => __( 'Work Category', 'wixnova' ) ),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => array( 'slug' => 'work-category' ),
    ) );
    /* v2.0.14: estimate requests from the Estimate Calculator widget.
       Not public — visible only in wp-admin, like the live redesign
       site's stored estimate / application submissions. */
    register_post_type( 'estimate_request', array(
        'labels' => array( 'name' => __( 'Estimate Requests', 'wixnova' ), 'singular_name' => __( 'Estimate Request', 'wixnova' ), 'add_new_item' => __( 'Add New Estimate Request', 'wixnova' ), 'edit_item' => __( 'Edit Estimate Request', 'wixnova' ) ),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'show_in_rest' => false,
        'menu_icon' => 'dashicons-calculator', 'supports' => array( 'title' ),
    ) );
    /* v2.0.15: job applications from the Careers application form
       (single-job.php / [wixnova_job_application]). Not public — visible
       only in wp-admin, like estimate requests. The CV file itself is
       stored in the uploads folder; its URL is kept in post meta. */
    register_post_type( 'job_application', array(
        'labels' => array( 'name' => __( 'Job Applications', 'wixnova' ), 'singular_name' => __( 'Job Application', 'wixnova' ), 'add_new_item' => __( 'Add New Job Application', 'wixnova' ), 'edit_item' => __( 'Edit Job Application', 'wixnova' ) ),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'show_in_rest' => false,
        'menu_icon' => 'dashicons-id', 'supports' => array( 'title' ),
    ) );
}

/** Meta boxes (work without ACF; ACF field groups in inc/acf-fields.php take over when SCF/ACF is active). */
add_action( 'add_meta_boxes', 'wixnova_meta_boxes' );
function wixnova_meta_boxes() {
    add_meta_box( 'wixnova-service', __( 'Service Details', 'wixnova' ), 'wixnova_meta_service', 'service', 'normal', 'default' );
    add_meta_box( 'wixnova-work', __( 'Result Details', 'wixnova' ), 'wixnova_meta_work', 'work', 'normal', 'default' );
    add_meta_box( 'wixnova-person', __( 'Person Details', 'wixnova' ), 'wixnova_meta_person', array( 'team', 'testimonial' ), 'normal', 'default' );
    add_meta_box( 'wixnova-plan', __( 'Plan Details', 'wixnova' ), 'wixnova_meta_plan', 'pricing_plan', 'normal', 'default' );
    add_meta_box( 'wixnova-estimate', __( 'Estimate Details', 'wixnova' ), 'wixnova_meta_estimate', 'estimate_request', 'normal', 'default' );
    /* v2.0.15: structured job details — shown on the single-job page
       (location / type / salary / deadline + the three lists). */
    add_meta_box( 'wixnova-job', __( 'Job Details', 'wixnova' ), 'wixnova_meta_job', 'job', 'normal', 'default' );
    add_meta_box( 'wixnova-application', __( 'Application Details', 'wixnova' ), 'wixnova_meta_application', 'job_application', 'normal', 'default' );
}
/* v2.0.14: read-only display of a stored estimate request. */
function wixnova_meta_estimate( $post ) {
    $fields = array(
        '_wixnova_est_name' => __( 'Name', 'wixnova' ),
        '_wixnova_est_email' => __( 'Email', 'wixnova' ),
        '_wixnova_est_phone' => __( 'Phone / WhatsApp', 'wixnova' ),
        '_wixnova_est_company' => __( 'Company', 'wixnova' ),
        '_wixnova_est_website' => __( 'Website', 'wixnova' ),
        '_wixnova_est_service' => __( 'Service', 'wixnova' ),
        '_wixnova_est_summary' => __( 'Summary', 'wixnova' ),
        '_wixnova_est_monthly' => __( 'Monthly ($ / mo)', 'wixnova' ),
        '_wixnova_est_onetime' => __( 'One-time ($)', 'wixnova' ),
        '_wixnova_est_total' => __( 'Estimated total ($)', 'wixnova' ),
        '_wixnova_est_message' => __( 'Anything else', 'wixnova' ),
    );
    echo '<table class="form-table"><tbody>';
    foreach ( $fields as $key => $label ) {
        $val = get_post_meta( $post->ID, $key, true );
        echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( '' !== (string) $val ? (string) $val : '—' ) . '</td></tr>';
    }
    echo '</tbody></table>';
}
/* v2.0.15: read-only display of a stored job application. */
function wixnova_meta_application( $post ) {
    $fields = array(
        '_wixnova_app_name' => __( 'Name', 'wixnova' ),
        '_wixnova_app_email' => __( 'Email', 'wixnova' ),
        '_wixnova_app_phone' => __( 'Phone / WhatsApp', 'wixnova' ),
        '_wixnova_app_city' => __( 'Current city / location', 'wixnova' ),
        '_wixnova_app_experience' => __( 'Years of experience', 'wixnova' ),
        '_wixnova_app_availability' => __( 'Available to start', 'wixnova' ),
        '_wixnova_app_portfolio' => __( 'Portfolio / LinkedIn', 'wixnova' ),
        '_wixnova_app_salary' => __( 'Expected salary (BDT / month)', 'wixnova' ),
        '_wixnova_app_job' => __( 'Role applied for', 'wixnova' ),
        '_wixnova_app_cv' => __( 'CV file', 'wixnova' ),
        '_wixnova_app_cover' => __( 'Cover note', 'wixnova' ),
    );
    echo '<table class="form-table"><tbody>';
    foreach ( $fields as $key => $label ) {
        $val = get_post_meta( $post->ID, $key, true );
        echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
        if ( '_wixnova_app_cv' === $key && '' !== (string) $val ) {
            echo '<a href="' . esc_url( $val ) . '">' . esc_html( $val ) . '</a>';
        } else {
            echo esc_html( '' !== (string) $val ? (string) $val : '—' );
        }
        echo '</td></tr>';
    }
    echo '</tbody></table>';
}
/* v2.0.15: structured job details, editable per role. The three lists
   are one item per line; empty lists simply hide their section on the
   single-job page. */
function wixnova_meta_job( $post ) {
    wp_nonce_field( 'wixnova_meta', 'wixnova_meta_nonce' );
    wixnova_meta_text( $post, '_wixnova_job_department', __( 'Department (e.g. Growth, Design, Engineering)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_job_location', __( 'Location (e.g. Remote, Dhaka)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_job_type', __( 'Employment type (e.g. Full-time, Contract)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_job_salary', __( 'Salary / range (e.g. $2,500 – $3,500 / month — leave blank to hide)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_job_deadline', __( 'Application deadline (e.g. 31 Dec 2026 — leave blank to hide)', 'wixnova' ) );
    wixnova_meta_textarea( $post, '_wixnova_job_responsibilities', __( 'What you will do (one per line)', 'wixnova' ) );
    wixnova_meta_textarea( $post, '_wixnova_job_requirements', __( 'What you bring (one per line)', 'wixnova' ) );
    wixnova_meta_textarea( $post, '_wixnova_job_nice_to_have', __( 'Nice to have (one per line — leave blank to hide)', 'wixnova' ) );
    wixnova_meta_textarea( $post, '_wixnova_job_offers', __( 'What you get (one per line)', 'wixnova' ) );
}
function wixnova_meta_text( $post, $key, $label ) {
    $val = get_post_meta( $post->ID, $key, true );
    echo '<p><label><strong>' . esc_html( $label ) . '</strong><br><input type="text" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" style="width:100%"></label></p>';
}
function wixnova_meta_textarea( $post, $key, $label ) {
    $val = get_post_meta( $post->ID, $key, true );
    echo '<p><label><strong>' . esc_html( $label ) . '</strong><br><textarea name="' . esc_attr( $key ) . '" rows="4" style="width:100%">' . esc_textarea( $val ) . '</textarea></label></p>';
}
function wixnova_meta_service( $post ) {
    wp_nonce_field( 'wixnova_meta', 'wixnova_meta_nonce' );
    wixnova_meta_text( $post, '_wixnova_icon', __( 'Icon name (pen, code, play, layers, chat, star, trend, users, search, target, coin, rocket, clock, shield)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_pill', __( 'Short pill line', 'wixnova' ) );
    wixnova_meta_textarea( $post, '_wixnova_bullets', __( 'Bullets (one per line)', 'wixnova' ) );
}
function wixnova_meta_work( $post ) {
    wp_nonce_field( 'wixnova_meta', 'wixnova_meta_nonce' );
    wixnova_meta_text( $post, '_wixnova_service', __( 'Service label', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_metric', __( 'Metric (e.g. 3× organic traffic)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_headline', __( 'Headline', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_person', __( 'Person (e.g. James Mitchell, CEO)', 'wixnova' ) );
}
function wixnova_meta_person( $post ) {
    wp_nonce_field( 'wixnova_meta', 'wixnova_meta_nonce' );
    wixnova_meta_text( $post, '_wixnova_role', __( 'Role', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_service', __( 'Service (testimonials)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_email', __( 'Email', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_linkedin', __( 'LinkedIn URL', 'wixnova' ) );
}
function wixnova_meta_plan( $post ) {
    wp_nonce_field( 'wixnova_meta', 'wixnova_meta_nonce' );
    wixnova_meta_text( $post, '_wixnova_label', __( 'Label', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_price', __( 'Price', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_per', __( 'Per (e.g. per month)', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_cta', __( 'Button text', 'wixnova' ) );
    wixnova_meta_text( $post, '_wixnova_best_for', __( 'Best for', 'wixnova' ) );
    wixnova_meta_textarea( $post, '_wixnova_features', __( 'Features (one per line)', 'wixnova' ) );
    $feat = get_post_meta( $post->ID, '_wixnova_featured', true );
    echo '<p><label><input type="checkbox" name="_wixnova_featured" value="1"' . checked( $feat, '1', false ) . '> ' . esc_html__( 'Featured plan', 'wixnova' ) . '</label></p>';
}
add_action( 'save_post', 'wixnova_save_meta' );
function wixnova_save_meta( $post_id ) {
    if ( ! isset( $_POST['wixnova_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wixnova_meta_nonce'] ) ), 'wixnova_meta' ) ) { return; }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
    $keys = array( '_wixnova_icon', '_wixnova_pill', '_wixnova_bullets', '_wixnova_service', '_wixnova_metric', '_wixnova_headline', '_wixnova_person', '_wixnova_role', '_wixnova_email', '_wixnova_linkedin', '_wixnova_label', '_wixnova_price', '_wixnova_per', '_wixnova_cta', '_wixnova_best_for', '_wixnova_features', '_wixnova_job_department', '_wixnova_job_location', '_wixnova_job_type', '_wixnova_job_salary', '_wixnova_job_deadline', '_wixnova_job_responsibilities', '_wixnova_job_requirements', '_wixnova_job_nice_to_have', '_wixnova_job_offers' );
    foreach ( $keys as $k ) {
        if ( isset( $_POST[ $k ] ) ) {
            update_post_meta( $post_id, $k, sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) );
        }
    }
    update_post_meta( $post_id, '_wixnova_featured', isset( $_POST['_wixnova_featured'] ) ? '1' : '' );
}
