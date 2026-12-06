<?php
/**
 * Footer — Elementor-first (v2).
 * If an Elementor Theme Builder footer is assigned, it renders INSTEAD of
 * the theme footer (never both). Otherwise the minimal Wixnova fallback
 * footer renders: lime CTA + link columns + newsletter + giant wordmark.
 * @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
</main>
<?php
$elementor_footer = false;
if ( function_exists( 'elementor_theme_do_location' ) ) {
    $elementor_footer = elementor_theme_do_location( 'footer' );
}
if ( ! $elementor_footer ) :
    $services = wixnova_get_services();
    $footer_services = array_slice( $services, 0, 6 );
    $email = get_theme_mod( 'wixnova_email', 'hello@wixnova.com' );
?>
<footer class="site-footer">
  <div class="container wix-pt-24">
    <div class="wix-grid wix-cols-2 wix-gap-14">
      <div>
        <h2 class="wix-font-display wix-fs-display wix-fw-800 wix-lh-95 wix-ls-tight wix-mt-0"><?php esc_html_e( 'Your growth starts now. Not later.', 'wixnova' ); ?></h2>
        <p class="wix-mt-6 wix-max-w-112 wix-fs-45 wix-c-ink2"><?php esc_html_e( 'Join ambitious businesses that chose Wixnova to build, create, and grow. No lock-in contracts — just results.', 'wixnova' ); ?></p>
        <div class="wix-mt-10 wix-d-flex wix-flex-wrap wix-gap-4">
          <?php wixnova_talk_button( __( 'Book free discovery call', 'wixnova' ), home_url( '/contact/' ), '', 'lg' ); ?>
          <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="btn-line"><?php esc_html_e( 'View plans', 'wixnova' ); ?></a>
        </div>
        <div class="wix-mt-12">
          <p class="wix-fs-35 wix-fw-500 wix-c-olive wix-mb-0"><?php esc_html_e( 'Email us', 'wixnova' ); ?></p>
          <a href="mailto:<?php echo esc_attr( $email ); ?>" class="wix-font-display wix-fs-6 wix-fw-700 wix-underline wix-underline-thick wix-underline-offset-4"><?php echo esc_html( $email ); ?></a>
        </div>
      </div>
      <div class="wix-grid wix-cols-3 footer-links">
        <div>
          <p class="wix-fs-35 wix-fw-500 wix-c-olive"><?php esc_html_e( 'Important links', 'wixnova' ); ?></p>
          <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => '', 'fallback_cb' => false, 'items_wrap' => '<ul class="wix-mt-4 wix-list-none wix-p-0 wix-fs-45 wix-fw-500">%3$s</ul>' ) ); ?>
          <?php if ( ! has_nav_menu( 'footer' ) ) : ?>
          <ul class="wix-mt-4 wix-list-none wix-p-0 wix-fs-45 wix-fw-500">
            <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'wixnova' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Results', 'wixnova' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"><?php esc_html_e( 'Pricing Plans', 'wixnova' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Wixnova', 'wixnova' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>"><?php esc_html_e( 'Careers', 'wixnova' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'wixnova' ); ?></a></li>
          </ul>
          <?php endif; ?>
        </div>
        <div>
          <p class="wix-fs-35 wix-fw-500 wix-c-olive"><?php esc_html_e( 'Services', 'wixnova' ); ?></p>
          <ul class="wix-mt-4 wix-list-none wix-p-0 wix-fs-45 wix-fw-500">
            <?php foreach ( $footer_services as $s ) : ?>
            <li><a href="<?php echo esc_url( home_url( '/services/#' . sanitize_title( $s['id'] ) ) ); ?>"><?php echo esc_html( $s['name'] ); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <p class="wix-fs-35 wix-fw-500 wix-c-olive"><?php esc_html_e( 'Follow', 'wixnova' ); ?></p>
          <ul class="wix-mt-4 wix-list-none wix-p-0 wix-fs-45 wix-fw-500">
            <li><a href="<?php echo esc_url( get_theme_mod( 'wixnova_linkedin', 'https://www.linkedin.com/in/itsreallyabdullah/' ) ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a></li>
          </ul>
          <?php echo do_shortcode( '[wixnova_newsletter]' ); ?>
          <?php echo wixnova_newsletter_notice(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes. ?>
          <form method="post" data-validate class="wix-mt-8">
            <?php wp_nonce_field( 'wixnova_newsletter', 'wixnova_newsletter_nonce' ); ?>
            <label class="field-label wix-c-olive" for="nl-email-footer"><?php esc_html_e( 'Monthly growth notes', 'wixnova' ); ?></label>
            <div class="wix-mt-2 wix-d-flex wix-rounded-full wix-bg-ink wix-p-1">
              <input id="nl-email-footer" type="email" name="wixnova_newsletter_email" required placeholder="you@company.com" class="wix-min-w-0 wix-flex-1 wix-bg-transparent wix-border-0 wix-py-2 wix-px-4 wix-fs-35 wix-c-paper">
              <button class="arrow-dot" aria-label="<?php esc_attr_e( 'Subscribe', 'wixnova' ); ?>">&nearr;</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?><div class="wix-mt-16"><?php dynamic_sidebar( 'footer-1' ); ?></div><?php endif; ?>
    <div class="wix-mt-20 wix-d-flex wix-flex-wrap wix-justify-between wix-gap-3 wix-fs-35 wix-fw-500">
      <p class="wix-my-0">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Wixnova. <?php echo esc_html( get_theme_mod( 'wixnova_footer_text', __( 'A remote-first agency engineering bold brands across the universe of design, code & growth.', 'wixnova' ) ) ); ?></p>
      <p class="wix-my-0"><a href="https://wixnova.com/privacy-policy"><?php esc_html_e( 'Privacy', 'wixnova' ); ?></a> &middot; <a href="https://wixnova.com/terms-of-service"><?php esc_html_e( 'Terms', 'wixnova' ); ?></a></p>
    </div>
  </div>
  <div class="wix-overflow-hidden wix-p-8-4-0" aria-hidden="true"><div class="footer-word center" data-footer-logo>WIXNOVA</div></div>
  <div class="wix-h-6"></div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
