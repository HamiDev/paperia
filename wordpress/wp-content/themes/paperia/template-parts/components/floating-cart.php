<?php
/**
 * Floating cart peek button (fixed bottom-left).
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
	return;
}

$paperia_count     = (int) WC()->cart->get_cart_contents_count();
$paperia_cart_url  = paperia_get_cart_url();
$paperia_is_empty  = 0 === $paperia_count;
$paperia_classes   = array( 'floating-cart' );

if ( $paperia_is_empty ) {
	$paperia_classes[] = 'is-empty';
}

$paperia_count_label = sprintf(
	/* translators: %d: number of items in the cart. */
	__( 'سبد خرید (%d)', 'paperia' ),
	$paperia_count
);
?>
<div
	class="<?php echo esc_attr( implode( ' ', $paperia_classes ) ); ?>"
	data-floating-cart
	aria-hidden="<?php echo $paperia_is_empty ? 'true' : 'false'; ?>"
>
	<a
		class="floating-cart__button"
		href="<?php echo esc_url( $paperia_cart_url ); ?>"
		aria-label="<?php echo esc_attr( $paperia_count_label ); ?>"
	>
		<span class="icon-ShoppingCartSimple floating-cart__icon" aria-hidden="true"></span>
		<span class="floating-cart__count"><?php echo esc_html( number_format_i18n( $paperia_count ) ); ?></span>
	</a>
	<span class="floating-cart__tooltip" aria-hidden="true">
		<?php esc_html_e( 'مشاهده سبد خرید', 'paperia' ); ?>
	</span>
	<p class="floating-cart__toast" data-floating-cart-toast role="status" aria-live="polite" hidden></p>
</div>
