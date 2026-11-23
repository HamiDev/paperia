<?php
/**
 * Empty cart.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

$paperia_button_class = wc_wp_theme_get_element_class_name( 'button' );
$paperia_button_class = $paperia_button_class ? ' ' . $paperia_button_class : '';
?>

<div class="paperia-cart-empty">
	<span class="paperia-cart-empty__icon icon-ShoppingCartSimple" aria-hidden="true"></span>

	<?php do_action( 'woocommerce_cart_is_empty' ); ?>

	<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
		<p class="return-to-shop">
			<a class="button wc-backward<?php echo esc_attr( $paperia_button_class ); ?>" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
				<span class="icon-ShoppingCartSimple" aria-hidden="true"></span>
				<?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Return to shop', 'woocommerce' ) ) ); ?>
			</a>
		</p>
	<?php endif; ?>
</div>
