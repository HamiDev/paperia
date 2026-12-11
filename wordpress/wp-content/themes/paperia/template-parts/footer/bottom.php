<?php
/**
 * Footer bottom bar: centered copyright.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="site-footer__bottom">
	<p class="site-footer__copy">
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		— <?php esc_html_e( 'تمامی حقوق محفوظ است.', 'paperia' ); ?>
	</p>
</div>
