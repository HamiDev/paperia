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
