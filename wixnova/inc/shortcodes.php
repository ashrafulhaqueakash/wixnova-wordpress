<?php
/** Shortcodes used by templates and the Elementor Contact Form widget. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_shortcode( 'wixnova_contact_form', 'wixnova_contact_form_shortcode' );
function wixnova_contact_form_shortcode( $atts ) {
    $atts = shortcode_atts( array( 'title' => __( 'Send us a message', 'wixnova' ), 'button_text' => __( 'Send message', 'wixnova' ), 'show_title' => 'yes' ), $atts, 'wixnova_contact_form' );
    $sent = false; $error = '';
    if ( isset( $_POST['wixnova_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wixnova_contact_nonce'] ) ), 'wixnova_contact' ) ) {
        $first = isset( $_POST['cf_first'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_first'] ) ) : '';
        $email = isset( $_POST['cf_email'] ) ? sanitize_email( wp_unslash( $_POST['cf_email'] ) ) : '';
        $message = isset( $_POST['cf_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cf_message'] ) ) : '';
        if ( '' === $first || ! is_email( $email ) || strlen( $message ) < 10 ) {
            $error = __( 'Please add your first name, a valid email and a message of 10+ characters.', 'wixnova' );
        } else {
            $to = get_theme_mod( 'wixnova_email', 'hello@wixnova.com' );
            $headers = array( 'Reply-To: ' . $first . ' <' . $email . '>' );
            $body = "Name: $first " . ( isset( $_POST['cf_last'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_last'] ) ) : '' ) . "\nEmail: $email\nCompany: " . ( isset( $_POST['cf_company'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_company'] ) ) : '' ) . "\nWebsite: " . ( isset( $_POST['cf_website'] ) ? esc_url_raw( wp_unslash( $_POST['cf_website'] ) ) : '' ) . "\nPlan: " . ( isset( $_POST['cf_plan'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_plan'] ) ) : '' ) . "\nServices: " . implode( ', ', array_map( 'sanitize_text_field', ( isset( $_POST['cf_services'] ) ? (array) $_POST['cf_services'] : array() ) ) ) . "\n\n$message";
            wp_mail( $to, __( 'New Wixnova enquiry from ', 'wixnova' ) . $first, $body, $headers );
            $sent = true;
        }
    }
    ob_start();
    if ( $sent ) {
        echo '<div class="wix-py-16 wix-center" role="status"><span class="wix-success-badge">&#10003;</span><h2 class="cond wix-fs-14 wix-mt-6">' . esc_html__( 'Got it!', 'wixnova' ) . '</h2><p class="text-ink-3 wix-mt-3">' . esc_html__( 'Thanks — we’ll respond within 24 hours.', 'wixnova' ) . '</p></div>';
        return ob_get_clean();
    }
    $services = wixnova_get_services();
    $plans = array( 'Essentials', 'Growth', 'Full Growth Package', __( 'One-time project', 'wixnova' ), __( 'Not sure yet', 'wixnova' ) );
    echo '<form method="post" data-validate class="wix-relative wix-rounded-xl wix-border-ink wix-bg-paper wix-p-6" novalidate>';
    if ( '' !== $error ) { echo '<p role="alert" class="wix-c-red wix-fw-500">' . esc_html( $error ) . '</p>'; }
    echo '<span class="sticker wix-absolute wix-top-n5 wix-left-8" style="--r:-4deg">' . esc_html__( 'Response within 24h', 'wixnova' ) . '</span>';
    /* v2.0.17: the Contact Form widget already prints this title + intro in
       its left column, so the shortcode hides them when show_title="no" —
       otherwise "Send us a message" appears twice on /contact/. */
    if ( 'yes' === $atts['show_title'] ) {
        echo '<h2 class="cond wix-fs-12">' . esc_html( $atts['title'] ) . '</h2><p class="text-ink-3 wix-mt-2">' . esc_html__( 'Prefer email? Fill this in and we’ll respond within 24 hours.', 'wixnova' ) . '</p>';
    }
    echo '<input type="hidden" name="wixnova_contact_nonce" value="' . esc_attr( wp_create_nonce( 'wixnova_contact' ) ) . '">';
    echo '<div class="wix-grid wix-cols-2 wix-mt-8">';
    echo '<div><label class="field-label" for="cf-first">' . esc_html__( 'First name *', 'wixnova' ) . '</label><input id="cf-first" name="cf_first" class="field" placeholder="Jane" autocomplete="given-name" required></div>';
    echo '<div><label class="field-label" for="cf-last">' . esc_html__( 'Last name', 'wixnova' ) . '</label><input id="cf-last" name="cf_last" class="field" placeholder="Cooper" autocomplete="family-name"></div>';
    echo '<div class="wix-span-all"><label class="field-label" for="cf-email">' . esc_html__( 'Email address *', 'wixnova' ) . '</label><input id="cf-email" name="cf_email" type="email" class="field" placeholder="jane@company.com" autocomplete="email" required></div>';
    echo '<div><label class="field-label" for="cf-company">' . esc_html__( 'Company name', 'wixnova' ) . '</label><input id="cf-company" name="cf_company" class="field" placeholder="Company Inc." autocomplete="organization"></div>';
    echo '<div><label class="field-label" for="cf-website">' . esc_html__( 'Website (optional)', 'wixnova' ) . '</label><input id="cf-website" name="cf_website" class="field" placeholder="company.com" autocomplete="url"></div>';
    echo '</div>';
    echo '<fieldset class="wix-mt-7 wix-border-0 wix-p-0"><legend class="field-label">' . esc_html__( 'What can we help with?', 'wixnova' ) . '</legend><div class="wix-d-flex wix-flex-wrap wix-gap-2">';
    foreach ( $services as $s ) { echo '<label class="wix-cursor-pointer"><input type="checkbox" name="cf_services[]" value="' . esc_attr( $s['id'] ) . '" class="wix-sr-input"><span class="chip">' . esc_html( $s['name'] ) . '</span></label>'; }
    echo '<label class="wix-cursor-pointer"><input type="checkbox" name="cf_services[]" value="careers" class="wix-sr-input"><span class="chip">' . esc_html__( 'Careers / joining the team', 'wixnova' ) . '</span></label>';
    echo '</div></fieldset>';
    echo '<fieldset class="wix-mt-7 wix-border-0 wix-p-0"><legend class="field-label">' . esc_html__( 'Plan you’re considering', 'wixnova' ) . '</legend><div class="wix-d-flex wix-flex-wrap wix-gap-2">';
    foreach ( $plans as $p ) { echo '<label class="wix-cursor-pointer"><input type="radio" name="cf_plan" value="' . esc_attr( $p ) . '" class="wix-sr-input"><span class="chip">' . esc_html( $p ) . '</span></label>'; }
    echo '</div></fieldset>';
    echo '<div class="wix-mt-7"><label class="field-label" for="cf-message">' . esc_html__( 'Message *', 'wixnova' ) . '</label><textarea id="cf-message" name="cf_message" rows="5" maxlength="1000" class="field" placeholder="' . esc_attr__( 'Goals, timeline, current website, what success looks like…', 'wixnova' ) . '" required></textarea></div>';
    echo '<div class="wix-mt-8 wix-d-flex wix-flex-wrap wix-justify-between wix-gap-4 wix-items-center"><p class="wix-fs-3 text-ink-3">' . esc_html__( 'By sending you agree to our privacy policy.', 'wixnova' ) . '</p><button type="submit" class="btn-talk is-lg">' . esc_html( $atts['button_text'] ) . '<span class="dot">&nearr;</span></button></div>';
    echo '</form>';
    return ob_get_clean();
}

add_shortcode( 'wixnova_newsletter', 'wixnova_newsletter_shortcode' );
function wixnova_newsletter_shortcode() {
    return '<p class="wix-fs-3 wix-c-olive">' . esc_html__( 'Monthly growth notes — use the form in the footer.', 'wixnova' ) . '</p>';
}

/**
 * Newsletter submissions (v2.0.2 fix): the footer form and the Newsletter
 * widget both POST wixnova_newsletter_email, but nothing ever handled it —
 * the email was silently lost on every submit. This handler verifies the
 * nonce, validates the address, stores it in the
 * wixnova_newsletter_subscribers option (visible under Tools → Wixnova
 * Demo Import data is separate; subscribers live in wp_options), then
 * redirects back with ?wixnova_subscribed=1 so the form shows a
 * confirmation instead of silently reloading.
 */
add_action( 'template_redirect', 'wixnova_handle_newsletter' );
function wixnova_handle_newsletter() {
    if ( ! isset( $_POST['wixnova_newsletter_nonce'] ) ) { return; }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wixnova_newsletter_nonce'] ) ), 'wixnova_newsletter' ) ) { return; }
    $email = isset( $_POST['wixnova_newsletter_email'] ) ? sanitize_email( wp_unslash( $_POST['wixnova_newsletter_email'] ) ) : '';
    $status = '0';
    if ( is_email( $email ) ) {
        $list = get_option( 'wixnova_newsletter_subscribers', array() );
        if ( ! is_array( $list ) ) { $list = array(); }
        if ( ! in_array( $email, $list, true ) ) {
            $list[] = $email;
            if ( count( $list ) > 5000 ) { $list = array_slice( $list, -5000 ); }
            update_option( 'wixnova_newsletter_subscribers', $list );
        }
        $status = '1';
    }
    $base = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' );
    wp_safe_redirect( add_query_arg( 'wixnova_subscribed', $status, $base ) );
    exit;
}

/** Success / error notice shown by the footer + Newsletter widget forms. */
function wixnova_newsletter_notice() {
    if ( ! isset( $_GET['wixnova_subscribed'] ) ) { return ''; }
    $status = sanitize_text_field( wp_unslash( $_GET['wixnova_subscribed'] ) );
    if ( '1' === $status ) {
        return '<p role="status" class="wix-mt-4 wix-fw-600 wix-c-lime700">' . esc_html__( 'Thanks — you’re subscribed to the monthly growth notes.', 'wixnova' ) . '</p>';
    }
    if ( '0' === $status ) {
        return '<p role="alert" class="wix-mt-4 wix-fw-600 wix-c-red">' . esc_html__( 'Please enter a valid email address.', 'wixnova' ) . '</p>';
    }
    return '';
}

/**
 * Estimate Calculator submissions (v2.0.14, refreshed v2.0.18): the
 * wizard's step-3 form posts here via admin-ajax (see
 * assets/js/estimate.js). Verifies the nonce, validates name/email,
 * stores the request as an `estimate_request` post (visible in wp-admin,
 * like the live redesign site's stored submissions) with the monthly /
 * one-time split, phone and website, and emails the site admin. No
 * payment is ever taken. Returns JSON — the wizard never reloads.
 */
add_action( 'wp_ajax_wixnova_estimate_request', 'wixnova_handle_estimate_request' );
add_action( 'wp_ajax_nopriv_wixnova_estimate_request', 'wixnova_handle_estimate_request' );
function wixnova_handle_estimate_request() {
    check_ajax_referer( 'wixnova_estimate', 'nonce' );
    $name = isset( $_POST['est_name'] ) ? sanitize_text_field( wp_unslash( $_POST['est_name'] ) ) : '';
    $email = isset( $_POST['est_email'] ) ? sanitize_email( wp_unslash( $_POST['est_email'] ) ) : '';
    $phone = isset( $_POST['est_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['est_phone'] ) ) : '';
    $company = isset( $_POST['est_company'] ) ? sanitize_text_field( wp_unslash( $_POST['est_company'] ) ) : '';
    $website = isset( $_POST['est_website'] ) ? esc_url_raw( wp_unslash( $_POST['est_website'] ) ) : '';
    $message = isset( $_POST['est_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['est_message'] ) ) : '';
    $service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
    $summary = isset( $_POST['summary'] ) ? sanitize_text_field( wp_unslash( $_POST['summary'] ) ) : '';
    $monthly = isset( $_POST['monthly'] ) ? absint( wp_unslash( $_POST['monthly'] ) ) : 0;
    $onetime = isset( $_POST['onetime'] ) ? absint( wp_unslash( $_POST['onetime'] ) ) : 0;
    $total = isset( $_POST['total'] ) ? absint( wp_unslash( $_POST['total'] ) ) : $monthly + $onetime;
    if ( '' === $name || ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => __( 'Please enter your name and a valid email address.', 'wixnova' ) ) );
    }
    $title = $name . ' — ' . $service;
    $id = wp_insert_post( array(
        'post_type' => 'estimate_request',
        'post_title' => $title,
        'post_status' => 'publish',
    ) );
    if ( $id && ! is_wp_error( $id ) ) {
        update_post_meta( $id, '_wixnova_est_name', $name );
        update_post_meta( $id, '_wixnova_est_email', $email );
        update_post_meta( $id, '_wixnova_est_phone', $phone );
        update_post_meta( $id, '_wixnova_est_company', $company );
        update_post_meta( $id, '_wixnova_est_website', $website );
        update_post_meta( $id, '_wixnova_est_service', $service );
        update_post_meta( $id, '_wixnova_est_summary', $summary );
        update_post_meta( $id, '_wixnova_est_monthly', $monthly );
        update_post_meta( $id, '_wixnova_est_onetime', $onetime );
        update_post_meta( $id, '_wixnova_est_total', $total );
        update_post_meta( $id, '_wixnova_est_message', $message );
    }
    $admin = get_option( 'admin_email' );
    if ( $admin ) {
        $body = "New estimate request\n\nName: {$name}\nEmail: {$email}\nPhone / WhatsApp: {$phone}\nCompany: {$company}\nWebsite: {$website}\nService: {$service}\nSummary: {$summary}\nMonthly: $" . number_format( $monthly ) . "/mo\nOne-time: $" . number_format( $onetime ) . "\n\nAnything else:\n{$message}";
        wp_mail( $admin, sprintf( __( 'New estimate request: %s', 'wixnova' ), $title ), $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
    }
    wp_send_json_success( array( 'message' => __( 'Thanks — your estimate request is in. We reply within one business day.', 'wixnova' ) ) );
}

/**
 * Careers application form (v2.0.15): mirrors the live redesign site's
 * 3-step form — Step 1 details, Step 2 experience, Step 3 CV + message —
 * as one page with three grouped sections (no JS stepper, so it works
 * with JS off). The CV must be PDF, DOC or DOCX, up to 5 MB, exactly as
 * the live form states. On submit (plain POST + nonce, like the contact
 * form) the application is stored as a non-public `job_application` post
 * (visible in wp-admin with a read-only details box) and emailed to the
 * site admin with the CV attached. Nothing is ever published.
 */
add_shortcode( 'wixnova_job_application', 'wixnova_job_application_shortcode' );
function wixnova_job_application_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'job_id' => 0,
        'title' => __( 'Apply for this role', 'wixnova' ),
        'button_text' => __( 'Submit Application', 'wixnova' ),
    ), $atts, 'wixnova_job_application' );
    $job_id = absint( $atts['job_id'] );
    if ( ! $job_id && is_singular( 'job' ) ) {
        $job_id = get_the_ID();
    }
    $job_title = $job_id ? get_the_title( $job_id ) : '';
    $sent = false; $error = '';
    if ( isset( $_POST['wixnova_apply_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wixnova_apply_nonce'] ) ), 'wixnova_job_apply' ) ) {
        $name = isset( $_POST['app_name'] ) ? sanitize_text_field( wp_unslash( $_POST['app_name'] ) ) : '';
        $email = isset( $_POST['app_email'] ) ? sanitize_email( wp_unslash( $_POST['app_email'] ) ) : '';
        $phone = isset( $_POST['app_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['app_phone'] ) ) : '';
        $city = isset( $_POST['app_city'] ) ? sanitize_text_field( wp_unslash( $_POST['app_city'] ) ) : '';
        $experience = isset( $_POST['app_experience'] ) ? sanitize_text_field( wp_unslash( $_POST['app_experience'] ) ) : 'Fresher';
        $availability = isset( $_POST['app_availability'] ) ? sanitize_text_field( wp_unslash( $_POST['app_availability'] ) ) : 'Immediately';
        $portfolio = isset( $_POST['app_portfolio'] ) ? esc_url_raw( wp_unslash( $_POST['app_portfolio'] ) ) : '';
        $salary = isset( $_POST['app_salary'] ) ? sanitize_text_field( wp_unslash( $_POST['app_salary'] ) ) : '';
        $cover = isset( $_POST['app_cover'] ) ? sanitize_textarea_field( wp_unslash( $_POST['app_cover'] ) ) : '';
        $consent = isset( $_POST['app_consent'] ) ? '1' === sanitize_text_field( wp_unslash( $_POST['app_consent'] ) ) : false;
        $allowed_exp = array( 'Fresher', 'Under 1 year', '1-2 years', '3-5 years', '5+ years' );
        $allowed_avail = array( 'Immediately', 'Within 2 weeks', 'Within 1 month', '1+ month' );
        if ( ! in_array( $experience, $allowed_exp, true ) ) { $experience = 'Fresher'; }
        if ( ! in_array( $availability, $allowed_avail, true ) ) { $availability = 'Immediately'; }
        $cv_url = ''; $cv_file = '';
        if ( '' === $name || ! is_email( $email ) || '' === $phone || strlen( $cover ) < 10 || ! $consent ) {
            $error = __( 'Please add your full name, a valid email, your phone / WhatsApp, a few lines on why you fit, and tick the consent box.', 'wixnova' );
        } elseif ( ! isset( $_FILES['app_cv'] ) || ! isset( $_FILES['app_cv']['error'] ) || UPLOAD_ERR_OK !== (int) $_FILES['app_cv']['error'] ) {
            $error = __( 'Please upload your CV (PDF, DOC or DOCX, up to 5 MB).', 'wixnova' );
        } else {
            $file = $_FILES['app_cv'];
            $type = wp_check_filetype( sanitize_file_name( $file['name'] ), array( 'pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ) );
            if ( empty( $type['ext'] ) ) {
                $error = __( 'Your CV must be a PDF, DOC or DOCX file.', 'wixnova' );
            } elseif ( $file['size'] > 5 * 1024 * 1024 ) {
                $error = __( 'Your CV must be under 5 MB.', 'wixnova' );
            } else {
                $upload = wp_handle_upload( $file, array( 'test_form' => false, 'mimes' => array( 'pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ) ) );
                if ( isset( $upload['error'] ) ) {
                    $error = __( 'Your CV could not be uploaded — please try again.', 'wixnova' );
                } else {
                    $cv_url = $upload['url']; $cv_file = $upload['file'];
                }
            }
        }
        if ( '' === $error ) {
            $title = $name . ' — ' . ( $job_title ? $job_title : __( 'General application', 'wixnova' ) );
            $id = wp_insert_post( array( 'post_type' => 'job_application', 'post_title' => $title, 'post_status' => 'publish' ) );
            if ( $id && ! is_wp_error( $id ) ) {
                update_post_meta( $id, '_wixnova_app_name', $name );
                update_post_meta( $id, '_wixnova_app_email', $email );
                update_post_meta( $id, '_wixnova_app_phone', $phone );
                update_post_meta( $id, '_wixnova_app_city', $city );
                update_post_meta( $id, '_wixnova_app_experience', $experience );
                update_post_meta( $id, '_wixnova_app_availability', $availability );
                update_post_meta( $id, '_wixnova_app_portfolio', $portfolio );
                update_post_meta( $id, '_wixnova_app_salary', $salary );
                update_post_meta( $id, '_wixnova_app_job', $job_title );
                update_post_meta( $id, '_wixnova_app_cv', $cv_url );
                update_post_meta( $id, '_wixnova_app_cover', $cover );
            }
            $admin = get_option( 'admin_email' );
            if ( $admin ) {
                $body = "New job application\n\nRole: {$job_title}\nName: {$name}\nEmail: {$email}\nPhone / WhatsApp: {$phone}\nCurrent city / location: {$city}\nYears of experience: {$experience}\nAvailable to start: {$availability}\nPortfolio / LinkedIn: {$portfolio}\nExpected salary (BDT / month): {$salary}\nCV: {$cv_url}\n\nWhy a good fit:\n{$cover}";
                $attachments = $cv_file ? array( $cv_file ) : array();
                wp_mail( $admin, sprintf( __( 'New job application: %s', 'wixnova' ), $title ), $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ), $attachments );
            }
            $sent = true;
        }
    }
    ob_start();
    if ( $sent ) {
        echo '<div class="wix-py-16 wix-center" role="status"><span class="wix-success-badge">&#10003;</span><h2 class="cond wix-fs-14 wix-mt-6">' . esc_html__( 'Application sent!', 'wixnova' ) . '</h2><p class="text-ink-3 wix-mt-3">' . esc_html__( 'Thanks — we read every application and reply to every applicant.', 'wixnova' ) . '</p></div>';
        return ob_get_clean();
    }
    $exp_options = array( 'Fresher', 'Under 1 year', '1-2 years', '3-5 years', '5+ years' );
    $avail_options = array( 'Immediately', 'Within 2 weeks', 'Within 1 month', '1+ month' );
    echo '<form method="post" enctype="multipart/form-data" data-validate class="wix-relative wix-rounded-xl wix-border-ink wix-bg-paper wix-p-6" novalidate>';
    if ( '' !== $error ) { echo '<p role="alert" class="wix-c-red wix-fw-500">' . esc_html( $error ) . '</p>'; }
    echo '<span class="sticker wix-absolute wix-top-n5 wix-left-8" style="--r:-4deg">' . esc_html__( 'We reply to every application', 'wixnova' ) . '</span>';
    echo '<h2 class="cond wix-fs-12">' . esc_html( $atts['title'] ) . '</h2><p class="text-ink-3 wix-mt-2">' . esc_html__( 'Fill in your details and upload your CV. We review every application.', 'wixnova' ) . '</p>';
    if ( $job_title ) { echo '<p class="wix-mt-4"><span class="sticker is-lime" style="--r:-2deg">' . esc_html( $job_title ) . '</span></p>'; }
    echo '<input type="hidden" name="wixnova_apply_nonce" value="' . esc_attr( wp_create_nonce( 'wixnova_job_apply' ) ) . '">';
    echo '<input type="hidden" name="app_job_id" value="' . esc_attr( $job_id ) . '">';
    /* Step 1 — Your details. */
    echo '<h3 class="cond wix-fs-6 wix-mt-8">' . esc_html__( 'Step 1 — Your details', 'wixnova' ) . '</h3><p class="text-ink-3 wix-mt-1">' . esc_html__( 'How can we reach you?', 'wixnova' ) . '</p>';
    echo '<div class="wix-grid wix-cols-2 wix-mt-6">';
    echo '<div><label class="field-label" for="app-name">' . esc_html__( 'Full name *', 'wixnova' ) . '</label><input id="app-name" name="app_name" class="field" placeholder="' . esc_attr__( 'Your full name', 'wixnova' ) . '" autocomplete="name" required></div>';
    echo '<div><label class="field-label" for="app-email">' . esc_html__( 'Email address *', 'wixnova' ) . '</label><input id="app-email" name="app_email" type="email" class="field" placeholder="you@example.com" autocomplete="email" required></div>';
    echo '<div><label class="field-label" for="app-phone">' . esc_html__( 'Phone / WhatsApp *', 'wixnova' ) . '</label><input id="app-phone" name="app_phone" type="tel" class="field" placeholder="+880 ..." autocomplete="tel" required></div>';
    echo '<div><label class="field-label" for="app-city">' . esc_html__( 'Current city / location', 'wixnova' ) . '</label><input id="app-city" name="app_city" class="field" placeholder="' . esc_attr__( 'e.g. Dhaka', 'wixnova' ) . '" autocomplete="address-level2"></div>';
    echo '</div>';
    /* Step 2 — Experience. */
    echo '<h3 class="cond wix-fs-6 wix-mt-8">' . esc_html__( 'Step 2 — Experience', 'wixnova' ) . '</h3><p class="text-ink-3 wix-mt-1">' . esc_html__( 'A quick snapshot of your background.', 'wixnova' ) . '</p>';
    echo '<fieldset class="wix-mt-6 wix-border-0 wix-p-0"><legend class="field-label">' . esc_html__( 'Years of experience', 'wixnova' ) . '</legend><div class="wix-d-flex wix-flex-wrap wix-gap-2">';
    foreach ( $exp_options as $opt ) { echo '<label class="wix-cursor-pointer"><input type="radio" name="app_experience" value="' . esc_attr( $opt ) . '" class="wix-sr-input"' . ( 'Fresher' === $opt ? ' checked' : '' ) . '><span class="chip">' . esc_html( $opt ) . '</span></label>'; }
    echo '</div></fieldset>';
    echo '<fieldset class="wix-mt-6 wix-border-0 wix-p-0"><legend class="field-label">' . esc_html__( 'Available to start', 'wixnova' ) . '</legend><div class="wix-d-flex wix-flex-wrap wix-gap-2">';
    foreach ( $avail_options as $opt ) { echo '<label class="wix-cursor-pointer"><input type="radio" name="app_availability" value="' . esc_attr( $opt ) . '" class="wix-sr-input"' . ( 'Immediately' === $opt ? ' checked' : '' ) . '><span class="chip">' . esc_html( $opt ) . '</span></label>'; }
    echo '</div></fieldset>';
    echo '<div class="wix-grid wix-cols-2 wix-mt-6">';
    echo '<div><label class="field-label" for="app-portfolio">' . esc_html__( 'Portfolio / LinkedIn URL', 'wixnova' ) . '</label><input id="app-portfolio" name="app_portfolio" type="url" class="field" placeholder="https://"></div>';
    echo '<div><label class="field-label" for="app-salary">' . esc_html__( 'Expected salary (BDT / month)', 'wixnova' ) . '</label><input id="app-salary" name="app_salary" class="field" placeholder="' . esc_attr__( 'e.g. 50000', 'wixnova' ) . '" inputmode="numeric"></div>';
    echo '</div>';
    /* Step 3 — CV & message. */
    echo '<h3 class="cond wix-fs-6 wix-mt-8">' . esc_html__( 'Step 3 — CV & message', 'wixnova' ) . '</h3><p class="text-ink-3 wix-mt-1">' . esc_html__( 'Upload your CV and tell us why you are a great fit.', 'wixnova' ) . '</p>';
    echo '<div class="wix-mt-6"><label class="field-label" for="app-cv">' . esc_html__( 'Upload your CV / resume *', 'wixnova' ) . '</label><input id="app-cv" name="app_cv" type="file" accept=".pdf,.doc,.docx" class="field" required><p class="text-ink-3 wix-fs-3 wix-mt-2">' . esc_html__( 'PDF, DOC or DOCX · up to 5 MB', 'wixnova' ) . '</p></div>';
    echo '<div class="wix-mt-6"><label class="field-label" for="app-cover">' . esc_html__( 'Why are you a good fit for this role? *', 'wixnova' ) . '</label><textarea id="app-cover" name="app_cover" rows="5" maxlength="2000" class="field" placeholder="' . esc_attr__( 'A few lines about you, your work and why this role…', 'wixnova' ) . '" required></textarea></div>';
    echo '<label class="wix-d-flex wix-gap-3 wix-items-start wix-mt-6 wix-cursor-pointer"><input type="checkbox" name="app_consent" value="1" required><span class="text-ink-3 wix-fs-3">' . esc_html__( 'I agree that Wixnova may store and use my details to assess my application.', 'wixnova' ) . '</span></label>';
    echo '<div class="wix-mt-8 wix-d-flex wix-flex-wrap wix-justify-between wix-gap-4 wix-items-center"><p class="wix-fs-3 text-ink-3">' . esc_html__( 'By sending you agree to our privacy policy.', 'wixnova' ) . '</p><button type="submit" class="btn-talk is-lg">' . esc_html( $atts['button_text'] ) . ' <span class="dot">&nearr;</span></button></div>';
    echo '</form>';
    return ob_get_clean();
}
