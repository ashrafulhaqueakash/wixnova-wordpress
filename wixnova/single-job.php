<?php
/** Single job — structured role page (v2.0.15).
 * The job CPT had no single template before this version, so a role
 * opened through the generic blog single.php (date, categories, author,
 * comments). Now a role shows its structured details — department,
 * location, type, salary, deadline — the About the Role copy, the
 * Responsibilities / Requirements / Nice to Have lists from the Job
 * Details meta box, the live site's "What happens next" steps, and the
 * application form ([wixnova_job_application], CV upload included) under
 * #apply. Elementor-built job pages still render as-is.
 * @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
    if ( wixnova_is_elementor_built( get_the_ID() ) ) {
        the_content();
    } else {
        $post_id = get_the_ID();
        $department = get_post_meta( $post_id, '_wixnova_job_department', true );
        $location = get_post_meta( $post_id, '_wixnova_job_location', true );
        $type = get_post_meta( $post_id, '_wixnova_job_type', true );
        $salary = get_post_meta( $post_id, '_wixnova_job_salary', true );
        $deadline = get_post_meta( $post_id, '_wixnova_job_deadline', true );
        $is_demo = get_post_meta( $post_id, '_wixnova_job_demo', true );
        $lists = array(
            __( 'What you will do', 'wixnova' ) => get_post_meta( $post_id, '_wixnova_job_responsibilities', true ),
            __( 'What you bring', 'wixnova' ) => get_post_meta( $post_id, '_wixnova_job_requirements', true ),
            __( 'Nice to have', 'wixnova' ) => get_post_meta( $post_id, '_wixnova_job_nice_to_have', true ),
        );
        echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html( $department ? $department : __( 'Careers', 'wixnova' ) ) . '</p><h1 class="cond text-mega wix-mt-6">' . esc_html( get_the_title() ) . '</h1>';
        $meta = array();
        if ( $location ) { $meta[] = $location; }
        if ( $type ) { $meta[] = $type; }
        if ( $salary ) { $meta[] = $salary; }
        if ( $deadline ) { $meta[] = sprintf( __( 'Apply by %s', 'wixnova' ), $deadline ); }
        if ( $meta ) { echo '<p class="lead wix-mt-6">' . esc_html( implode( ' · ', $meta ) ) . '</p>'; }
        echo '<p class="wix-mt-8 wix-d-flex wix-gap-3 wix-flex-wrap"><span class="sticker is-lime" style="--r:-3deg">' . esc_html__( 'Open position', 'wixnova' ) . '</span><span class="sticker" style="--r:2deg">' . esc_html__( 'Wixnova team', 'wixnova' ) . '</span><span class="sticker" style="--r:-2deg">' . esc_html__( 'Apply with your CV', 'wixnova' ) . '</span>';
        if ( $is_demo ) { echo '<span class="sticker" style="--r:3deg">' . esc_html__( 'Demo content', 'wixnova' ) . '</span>'; }
        echo '</p>';
        echo '<p class="wix-mt-8">'; wixnova_talk_button( __( 'Apply now', 'wixnova' ), '#apply', 'lime' ); echo '</p>';
        echo '</div></section>';
        echo '<section class="section"><div class="container wix-max-w-820">';
        if ( get_the_content() ) {
            echo '<h2 class="cond wix-fs-8">' . esc_html__( 'About the Role', 'wixnova' ) . '</h2><div class="card wix-mt-6"><div class="lead">'; the_content(); echo '</div></div>';
        }
        foreach ( $lists as $heading => $raw ) {
            $items = array_filter( array_map( 'trim', explode( "\n", (string) $raw ) ) );
            if ( ! $items ) { continue; }
            echo '<h2 class="cond wix-fs-8 wix-mt-16">' . esc_html( $heading ) . '</h2><ul class="check-list wix-mt-6">';
            foreach ( $items as $item ) { echo '<li class="wix-mb-3">' . esc_html( $item ) . '</li>'; }
            echo '</ul>';
        }
        /* "What happens next" — the live redesign site's three steps. */
        echo '<h2 class="cond wix-fs-8 wix-mt-16">' . esc_html__( 'What happens next', 'wixnova' ) . '</h2><ol class="wix-mt-6 wix-list-none wix-p-0 wix-d-grid wix-gap-4">';
        $steps = array(
            array( 'title' => __( 'Apply', 'wixnova' ), 'desc' => __( 'Send your details and CV using the form.', 'wixnova' ) ),
            array( 'title' => __( 'Review', 'wixnova' ), 'desc' => __( 'Our team reads every application.', 'wixnova' ) ),
            array( 'title' => __( 'Conversation', 'wixnova' ), 'desc' => __( 'Shortlisted candidates get a call from us.', 'wixnova' ) ),
        );
        foreach ( $steps as $i => $step ) {
            echo '<li class="card wix-d-flex wix-gap-5 wix-items-start"><span class="cond wix-fs-8 wix-c-lime700">0' . intval( $i + 1 ) . '</span><span><b class="wix-font-display wix-fs-45">' . esc_html( $step['title'] ) . '</b><br><span class="text-ink-3">' . esc_html( $step['desc'] ) . '</span></span></li>';
        }
        echo '</ol>';
        echo '<div id="apply" class="wix-mt-16">' . do_shortcode( '[wixnova_job_application]' ) . '</div>';
        echo '<p class="wix-mt-8 wix-center"><a class="btn-line" href="' . esc_url( home_url( '/careers/' ) ) . '">&larr; ' . esc_html__( 'All open roles', 'wixnova' ) . '</a></p>';
        echo '</div></section>';
    }
endwhile;
get_footer();
