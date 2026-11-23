<?php
/**
 * Checkout page layout helpers.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mark the checkout screen so checkout styles can target it.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function paperia_checkout_body_class( $classes ) {
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() ) {
		$classes[] = 'paperia-checkout-page';
	}

	return $classes;
}
add_filter( 'body_class', 'paperia_checkout_body_class' );
