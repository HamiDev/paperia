<?php
/**
 * Cart page layout helpers.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mark the cart screen so cart styles can target it.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function paperia_cart_body_class( $classes ) {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		$classes[] = 'paperia-cart-page';
	}

	return $classes;
}
add_filter( 'body_class', 'paperia_cart_body_class' );

/**
 * Cross-sells sit under the cart, not inside the summary column.
 *
 * @return void
 */
function paperia_cart_cross_sells() {
	if ( ! function_exists( 'woocommerce_cross_sell_display' ) ) {
		return;
	}

	woocommerce_cross_sell_display( 3, 3 );
}

/**
 * Move cross-sells out of the totals column on the cart page.
 *
 * @return void
 */
function paperia_cart_layout_hooks() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}

	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	add_action( 'woocommerce_after_cart', 'paperia_cart_cross_sells', 20 );
}
add_action( 'wp', 'paperia_cart_layout_hooks' );

/**
 * Whether this request is drawing checkout shipping, including the review refresh.
 *
 * @return bool
 */
function paperia_is_checkout_shipping_request() {
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() ) {
		return true;
	}

	if ( ! wp_doing_ajax() || ! isset( $_REQUEST['wc-ajax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}

	return 'update_order_review' === sanitize_key( wp_unslash( $_REQUEST['wc-ajax'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

/**
 * Name the shipping package on the cart summary.
 *
 * Checkout keeps WooCommerce's shipping label.
 *
 * @param string $name Package name.
 * @return string
 */
function paperia_cart_shipping_package_name( $name ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $name;
	}

	if ( paperia_is_checkout_shipping_request() ) {
		return $name;
	}

	return __( 'آدرس', 'paperia' );
}
add_filter( 'woocommerce_shipping_package_name', 'paperia_cart_shipping_package_name' );

/**
 * Whether the floating cart peek control should render on this request.
 *
 * @return bool
 */
function paperia_should_render_floating_cart() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}

	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return false;
	}

	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return false;
	}

	return true;
}

/**
 * Print the floating cart peek button before scripts close the document.
 *
 * @return void
 */
function paperia_render_floating_cart() {
	if ( ! paperia_should_render_floating_cart() ) {
		return;
	}

	get_template_part( 'template-parts/components/floating', 'cart' );
}
add_action( 'wp_footer', 'paperia_render_floating_cart' );

/**
 * Keep the floating cart count in sync after AJAX add-to-cart.
 *
 * Empty-state classes are toggled in theme.js so the toast node is preserved.
 *
 * @param array<string, string> $fragments Cart fragments keyed by CSS selector.
 * @return array<string, string>
 */
function paperia_floating_cart_fragments( $fragments ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}

	$paperia_count = (int) WC()->cart->get_cart_contents_count();

	$fragments['span.floating-cart__count'] = sprintf(
		'<span class="floating-cart__count">%s</span>',
		esc_html( number_format_i18n( $paperia_count ) )
	);

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'paperia_floating_cart_fragments' );
