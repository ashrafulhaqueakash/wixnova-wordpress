<?php
/**
 * Header — Elementor-first (v2).
 * If an Elementor Theme Builder header is assigned, it renders INSTEAD of
 * the theme header (never both). Otherwise the minimal Wixnova fallback
 * header renders: fixed pill nav + fullscreen ink menu.
 * @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js');setTimeout(function(){if(!window.__wixnovaAnimInit){document.documentElement.classList.add('anim-fallback');try{console.info('[Wixnova] safety net: animations.js did not start, showing content')}catch(e){}}},5000);</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'wixnova' ); ?></a>
<div id="progress-bar" data-progress aria-hidden="true"></div>
<?php
$elementor_header = false;
if ( function_exists( 'elementor_theme_do_location' ) ) {
    $elementor_header = elementor_theme_do_location( 'header' );
}
if ( ! $elementor_header ) :
?>
<header id="site-header">
  <div class="wix-d-flex wix-items-center wix-justify-between wix-gap-4 wix-p-4">
    <nav class="wix-d-flex wix-flex-1 wix-items-center wix-gap-2" aria-label="<?php esc_attr_e( 'Primary', 'wixnova' ); ?>">
      <?php
      $nav = array(
          array( 'services', __( 'Services', 'wixnova' ) ),
          array( 'work', __( 'Results', 'wixnova' ) ),
          array( 'pricing', __( 'Pricing', 'wixnova' ) ),
      );
      foreach ( $nav as $item ) {
          $url = home_url( '/' . $item[0] . '/' );
          $cur = ( is_page( $item[0] ) || ( 'work' === $item[0] && is_post_type_archive( 'work' ) ) );
          echo '<a class="pill wix-nav-pill' . ( $cur ? ' current' : '' ) . '" href="' . esc_url( $url ) . '"' . ( $cur ? ' aria-current="page"' : '' ) . '>' . esc_html( $item[1] ) . '</a>';
      }
      ?>
      <button type="button" class="pill" data-menu-open aria-controls="site-menu" aria-expanded="false">
        <span class="wix-burger" aria-hidden="true"><i class="wix-burger-line wix-burger-line-lg"></i><i class="wix-burger-line"></i></span>
        <?php esc_html_e( 'Menu', 'wixnova' ); ?>
      </button>
    </nav>
    <div class="wix-shrink-0"><?php wixnova_logo(); ?></div>
    <div class="wix-d-flex wix-flex-1 wix-items-center wix-justify-end wix-gap-5">
      <p class="menu-onboarding wix-menu-onboarding"><?php esc_html_e( 'Onboarding', 'wixnova' ); ?><br><span class="text-ink-3"><?php esc_html_e( 'in 48 hours', 'wixnova' ); ?></span></p>
      <?php echo wixnova_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <?php wixnova_talk_button( get_theme_mod( 'wixnova_header_cta', __( 'Book a Call', 'wixnova' ) ), home_url( '/contact/' ) ); ?>
    </div>
  </div>
</header>

<div id="site-menu" class="site-menu" hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'wixnova' ); ?>">
  <div class="menu-bg squiggle-bg"></div>
  <div class="wix-relative wix-d-flex wix-h-full wix-flex-col wix-overflow-y-auto wix-p-4">
    <div class="wix-d-flex wix-items-center wix-justify-between">
      <button type="button" class="pill" data-menu-close>&#10005; <?php esc_html_e( 'Close', 'wixnova' ); ?></button>
      <a class="logo-text lime" href="<?php echo esc_url( home_url( '/' ) ); ?>">Wixnova</a>
      <?php wixnova_talk_button( __( 'Book a Call', 'wixnova' ), home_url( '/contact/' ), 'lime' ); ?>
    </div>
    <div class="container wix-mt-12 wix-d-grid wix-gap-12 wix-flex-1 wix-pb-10">
      <?php
      wp_nav_menu( array(
          'theme_location' => 'primary',
          'container' => 'ul',
          'menu_class' => '',
          'fallback_cb' => function() {
              $items = array( array( '/', 'Home' ), array( '/services/', 'Services' ), array( '/work/', 'Results' ), array( '/pricing/', 'Pricing' ), array( '/about/', 'About' ), array( '/careers/', 'Careers' ), array( '/contact/', 'Contact' ) );
              echo '<ul>';
              foreach ( $items as $i => $it ) {
                  echo '<li class="wix-overflow-hidden"><a class="menu-link" href="' . esc_url( home_url( $it[0] ) ) . '"><span class="wix-font-sans wix-fs-35 wix-c-lime">0' . ( $i + 1 ) . '</span>' . esc_html( $it[1] ) . '</a></li>';
              }
              echo '</ul>';
          },
          'items_wrap' => '<ul>%3$s</ul>',
      ) );
      ?>
      <div class="wix-c-paper">
        <p class="wix-font-display wix-fs-8 wix-fw-700 wix-lh-12"><?php esc_html_e( 'Your growth starts', 'wixnova' ); ?><br><span class="text-lime"><?php esc_html_e( 'now. Not later.', 'wixnova' ); ?></span></p>
        <div class="wix-mt-8"><p class="wix-fs-35 wix-c-ink4"><?php esc_html_e( 'Email us', 'wixnova' ); ?></p><a href="mailto:<?php echo esc_attr( get_theme_mod( 'wixnova_email', 'hello@wixnova.com' ) ); ?>" class="wix-fs-5 wix-fw-500 wix-c-paper"><?php echo esc_html( get_theme_mod( 'wixnova_email', 'hello@wixnova.com' ) ); ?></a></div>
        <div class="wix-mt-6"><p class="wix-fs-35 wix-c-ink4"><?php esc_html_e( 'Discovery call', 'wixnova' ); ?></p><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="wix-fs-5 wix-fw-500 wix-c-paper"><?php esc_html_e( 'Book a free, no-obligation call →', 'wixnova' ); ?></a></div>
        <div class="wix-mt-6"><a class="pill" href="<?php echo esc_url( get_theme_mod( 'wixnova_linkedin', 'https://www.linkedin.com/in/itsreallyabdullah/' ) ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a></div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<main id="main">
