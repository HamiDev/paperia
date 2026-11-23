<?php
/**
 * Proceed to checkout button
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button button alt wc-forward<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>">
	<?php esc_html_e( 'تسویه حساب', 'paperia' ); ?>
</a>
