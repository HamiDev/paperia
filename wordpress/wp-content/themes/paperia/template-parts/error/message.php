<?php
/**
 * 404 copy and recovery actions.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$paperia_home_url = home_url( '/' );
$paperia_shop_url = paperia_get_shop_url();
$paperia_has_shop = untrailingslashit( $paperia_shop_url ) !== untrailingslashit( $paperia_home_url );
?>
<div class="error-404__copy">
	<h1 class="error-404__title">
		<span class="screen-reader-text"><?php esc_html_e( 'خطای ۴۰۴.', 'paperia' ); ?> </span>
		<?php esc_html_e( 'صفحه یافت نشد', 'paperia' ); ?>
	</h1>
	<p class="error-404__text">
		<?php esc_html_e( 'صفحه‌ای که دنبالش بودید پیدا نشد. ممکن است جابه‌جا شده باشد یا نشانی‌اش اشتباه باشد.', 'paperia' ); ?>
	</p>
	<div class="error-404__actions">
		<a class="button error-404__home" href="<?php echo esc_url( $paperia_home_url ); ?>" rel="home">
			<?php esc_html_e( 'بازگشت به خانه', 'paperia' ); ?>
		</a>
		<?php if ( $paperia_has_shop ) : ?>
			<a class="button error-404__shop" href="<?php echo esc_url( $paperia_shop_url ); ?>">
				<?php esc_html_e( 'مشاهده فروشگاه', 'paperia' ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
