<?php
/** 404 — Elementor-first (v2): Elementor-built content renders as-is; otherwise a minimal fallback. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
echo '<section class="page-hero"><div class="container"><p class="label">' . esc_html__( '404 — Not found', 'wixnova' ) . '</p><h1 class="cond text-mega wix-mt-6"><span class="wix-d-block">' . esc_html__( 'Lost in', 'wixnova' ) . '</span><span class="wix-d-block text-lime-700">' . esc_html__( 'the lime.', 'wixnova' ) . '</span></h1>';
echo '<p class="lead wix-max-w-168 wix-mt-10 wix-mx-auto">' . esc_html__( 'That page doesn’t exist — but the growth starts here.', 'wixnova' ) . '</p>';
echo '<div class="wix-mt-8 wix-d-flex wix-justify-center wix-gap-3 wix-flex-wrap">'; wixnova_talk_button( __( 'Back home', 'wixnova' ), home_url( '/' ) ); echo '<a class="btn-line" href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'See services', 'wixnova' ) . '</a></div></div></section>';
get_footer();
