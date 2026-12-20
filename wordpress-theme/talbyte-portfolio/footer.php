<?php
/**
 * Theme footer.
 *
 * @package Talbyte_Portfolio
 */

defined( 'ABSPATH' ) || exit;

$d           = talbyte_defaults();
$brand_first = talbyte_option( 'brand_first', $d['brand_first'] );
$brand_last  = talbyte_option( 'brand_last', $d['brand_last'] );
$display     = talbyte_option( 'display_name', $d['display_name'] );
$github_url   = talbyte_option( 'github_url', $d['github_url'] );
$linkedin_url = talbyte_option( 'linkedin_url', $d['linkedin_url'] );
$gravatar_url = talbyte_option( 'gravatar_url', $d['gravatar_url'] );
?>
    <footer class="footer site-section">
      <div class="footer__grid">
        <h2 class="footer__brand" data-fx="rise" data-fx-out="drop"><?php echo esc_html( $brand_first . ' ' . $brand_last ); ?></h2>
        <p class="footer__copy" data-fx="slide-right" data-fx-out="slide-left" data-fx-delay="60">© <span id="year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> <?php echo esc_html( $display ); ?>. All rights reserved.</p>
        <div class="footer__socials" data-fx="zoom-blur" data-fx-out="spin" data-fx-delay="100">
          <a href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noreferrer noopener" aria-label="GitHub">
            <?php echo talbyte_icon( 'github' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </a>
          <a href="<?php echo esc_url( $linkedin_url ); ?>" target="_blank" rel="noreferrer noopener" aria-label="LinkedIn">
            <?php echo talbyte_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </a>
          <a href="<?php echo esc_url( $gravatar_url ); ?>" target="_blank" rel="me noreferrer noopener" aria-label="Gravatar">
            <?php echo talbyte_icon( 'gravatar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </a>
        </div>
      </div>
    </footer>
  </div><!-- .site-shell -->

<?php wp_footer(); ?>
</body>
</html>
