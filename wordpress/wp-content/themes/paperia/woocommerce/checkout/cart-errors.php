<?php
/**
 * Cart errors shown before checkout can continue.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="paperia-checkout-gate paperia-checkout-panel">
	<p><?php esc_html_e( 'There are some issues with the items in your cart. Please go back to the cart page and resolve these issues before checking out.', 'woocommerce' ); ?></p>

	<?php do_action( 'woocommerce_cart_has_errors' ); ?>

	<p class="paperia-checkout-gate__action">
		<a class="button wc-backward<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Return to cart', 'woocommerce' ); ?></a>
	</p>
</div>
